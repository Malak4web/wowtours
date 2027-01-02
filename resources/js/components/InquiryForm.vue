<script setup>
import { computed, reactive, ref, watch } from 'vue';
import BrandIcon from './BrandIcon.vue';
import { lang, siteStore } from '../store/siteStore';
import { UI_COPY } from '../data/uiCopy';
import { getAttribution, trackEvent } from '../utils/tracking';

const props = defineProps({
  tour: { type: Object, default: null },
  initialItem: { type: String, default: '' },
  initialRegion: { type: String, default: '' },
  unitPriceEur: { type: Number, default: 0 },
  compact: { type: Boolean, default: false },
  hideHeader: { type: Boolean, default: false },
});

const dateFocused = ref(false);

const form = reactive({
  guest_name: '',
  guest_email: '',
  guest_phone: '',
  region: props.initialRegion || 'Hurghada',
  hotel: '',
  item_requested: props.tour?.title?.[lang.value] || props.initialItem || siteStore.preselectedItem || '',
  preferred_date: '',
  adults: 2,
  children_half: 0,
  children_free: 0,
  notes: '',
});

watch(
  () => props.tour,
  (val) => {
    if (val) {
      form.item_requested = val.title?.[lang.value] || val.title?.de || form.item_requested;
    }
  }
);

watch(
  () => props.initialItem,
  (val) => {
    if (val) form.item_requested = val;
  }
);

watch(
  () => siteStore.preselectedItem,
  (val) => {
    if (val && !props.initialItem && !props.tour) form.item_requested = val;
  }
);

watch(
  () => props.initialRegion,
  (val) => {
    if (val) form.region = val;
  }
);

const submitting = ref(false);
const feedback = ref('');
const feedbackError = ref(false);
const lastWhatsappUrl = ref('');

const resolvedTour = computed(() => {
  if (props.tour) return props.tour;
  const q = (form.item_requested || '').trim().toLowerCase();
  if (!q) return null;
  return (
    (siteStore.tours || []).find((t) => {
      const titles = [t.title?.de, t.title?.en, t.title?.fr].filter(Boolean).map((s) => s.toLowerCase());
      return titles.some((title) => title === q || q.includes(title));
    }) || null
  );
});

const totalGuests = computed(() => form.adults + form.children_half + form.children_free);

function parseTierRange(label) {
  const s = (label || '').toLowerCase();
  // Range like "3-4 Personen" or "9–11 persons"
  const rangeMatch = s.match(/(\d+)\s*[-–]\s*(\d+)\s*(?:pers|person|personen|personnes)/);
  if (rangeMatch) {
    return { min: Number(rangeMatch[1]), max: Number(rangeMatch[2]), isGroupSized: true };
  }
  // "ab 2 Personen" / "from 2 persons" / "dès 2 personnes"
  const fromMatch = s.match(/(?:ab|from|dès)\s*(\d+)\s*(?:pers|person|personen|personnes)/);
  if (fromMatch) {
    return { min: Number(fromMatch[1]), max: 99, isGroupSized: true };
  }
  // Exact like "2 Personen" or "2 persons" or "1 Person"
  const exactMatch = s.match(/\b(\d+)\s*(?:pers|person|persons|personen|personnes)\b/);
  if (exactMatch) {
    const n = Number(exactMatch[1]);
    return { min: n, max: n === 1 ? 99 : n, isGroupSized: n > 1 };
  }
  return null;
}

const pricingCalculation = computed(() => {
  const tourObj = resolvedTour.value;
  const tiers = tourObj?.price_tiers || [];
  const adults = Math.max(1, Number(form.adults) || 1);
  const cHalf = Math.max(0, Number(form.children_half) || 0);

  if (tiers.length) {
    const groupTiers = [];
    let flatTierPrice = null;

    for (const tier of tiers) {
      if (!tier.price_eur) continue;
      const lbl = tier.label?.de || tier.label?.en || tier.label?.fr || '';
      const range = parseTierRange(lbl);
      if (range && range.isGroupSized) {
        groupTiers.push({ ...range, price: Number(tier.price_eur) });
      } else if (flatTierPrice === null && !lbl.toLowerCase().includes('kinder') && !lbl.toLowerCase().includes('child') && !lbl.toLowerCase().includes('enfant')) {
        flatTierPrice = Number(tier.price_eur);
      }
    }

    if (groupTiers.length) {
      const minGroup = Math.min(...groupTiers.map((g) => g.min));
      const maxGroup = Math.max(...groupTiers.map((g) => g.max));
      if (adults < minGroup || (maxGroup < 99 && adults > maxGroup)) {
        return {
          onRequest: true,
          perAdult: null,
          totalEur: 0,
          maxGroup,
        };
      }
      const matched = groupTiers.find((g) => adults >= g.min && adults <= g.max);
      if (matched) {
        const totalEur = matched.price * adults + Math.round((matched.price / 2) * cHalf);
        return {
          onRequest: false,
          perAdult: matched.price,
          totalEur,
          maxGroup,
        };
      }
    }

    if (flatTierPrice) {
      const totalEur = flatTierPrice * adults + Math.round((flatTierPrice / 2) * cHalf);
      return {
        onRequest: false,
        perAdult: flatTierPrice,
        totalEur,
        maxGroup: 99,
      };
    }
  }

  const baseUnit = Number(tourObj?.price_eur || props.unitPriceEur || 0);
  if (!baseUnit) {
    return { onRequest: false, perAdult: null, totalEur: 0, maxGroup: 99 };
  }
  return {
    onRequest: false,
    perAdult: baseUnit,
    totalEur: baseUnit * adults + Math.round((baseUnit / 2) * cHalf),
    maxGroup: 99,
  };
});

const estimatedTotalEur = computed(() => pricingCalculation.value.totalEur);

const guestsSummaryText = computed(() => {
  const parts = [];
  if (lang.value === 'de') {
    parts.push(`${form.adults} ${form.adults === 1 ? 'Erwachsener' : 'Erwachsene'}`);
    if (form.children_half > 0) parts.push(`${form.children_half} Kind${form.children_half > 1 ? 'er' : ''} (6–12)`);
    if (form.children_free > 0) parts.push(`${form.children_free} Kind${form.children_free > 1 ? 'er' : ''} (< 6)`);
  } else if (lang.value === 'fr') {
    parts.push(`${form.adults} ${form.adults === 1 ? 'adulte' : 'adultes'}`);
    if (form.children_half > 0) parts.push(`${form.children_half} enfant${form.children_half > 1 ? 's' : ''} (6–12)`);
    if (form.children_free > 0) parts.push(`${form.children_free} enfant${form.children_free > 1 ? 's' : ''} (< 6)`);
  } else {
    parts.push(`${form.adults} ${form.adults === 1 ? 'Adult' : 'Adults'}`);
    if (form.children_half > 0) parts.push(`${form.children_half} ${form.children_half === 1 ? 'Child' : 'Children'} (6–12)`);
    if (form.children_free > 0) parts.push(`${form.children_free} ${form.children_free === 1 ? 'Child' : 'Children'} (< 6)`);
  }
  return parts.join(' + ');
});

const stepCounter = (field, delta, min, max) => {
  form[field] = Math.min(max, Math.max(min, Number(form[field]) + delta));
};

const buildInquiryMessage = (refCode) => {
  const code = lang.value;
  const priceLine = pricingCalculation.value.onRequest
    ? code === 'de'
      ? 'Preis: Auf Anfrage (1 Pers. oder > 11 Pers.)'
      : code === 'fr'
        ? 'Tarif : Sur demande (1 pers. ou > 11 pers.)'
        : 'Price: On request (1 adult or > 11 guests)'
    : estimatedTotalEur.value
      ? code === 'de'
        ? `Gesamtpreis (lt. Preistabelle): €${estimatedTotalEur.value}`
        : code === 'fr'
          ? `Total estimé (selon grille tarifaire) : ${estimatedTotalEur.value} €`
          : `Total (from price table): €${estimatedTotalEur.value}`
      : '';

  if (code === 'de') {
    return [
      'Guten Tag liebes Wow Tour Team,',
      `ich möchte gerne die Verfügbarkeit prüfen & buchen (Ref: ${refCode}):`,
      '',
      `Ausflug / Transfer: ${form.item_requested}`,
      `Wunschdatum: ${form.preferred_date || 'flexibel'}`,
      `Gäste: ${guestsSummaryText.value}`,
      priceLine,
      `Abholregion: ${form.region}`,
      `Hotel: ${form.hotel || '—'}`,
      `Name: ${form.guest_name}`,
      form.guest_phone ? `Telefon / WhatsApp: ${form.guest_phone}` : '',
      form.guest_email ? `E-Mail: ${form.guest_email}` : '',
      form.notes ? `Hinweise: ${form.notes}` : '',
      '',
      'Vielen Dank für Ihre schnelle Rückmeldung!',
    ]
      .filter(Boolean)
      .join('\n');
  }
  if (code === 'fr') {
    return [
      'Bonjour l’équipe Wow Tour,',
      `Je souhaite vérifier la disponibilité & réserver (Réf. : ${refCode}) :`,
      '',
      `Excursion / Transfert : ${form.item_requested}`,
      `Date souhaitée : ${form.preferred_date || 'flexible'}`,
      `Participants : ${guestsSummaryText.value}`,
      priceLine,
      `Région de prise en charge : ${form.region}`,
      `Hôtel : ${form.hotel || '—'}`,
      `Nom : ${form.guest_name}`,
      form.guest_phone ? `Téléphone / WhatsApp : ${form.guest_phone}` : '',
      form.guest_email ? `E-mail : ${form.guest_email}` : '',
      form.notes ? `Remarques : ${form.notes}` : '',
      '',
      'Merci beaucoup pour votre réponse rapide !',
    ]
      .filter(Boolean)
      .join('\n');
  }
  return [
    'Hello Wow Tour team,',
    `I would like to check availability & book (Ref: ${refCode}):`,
    '',
    `Excursion / Transfer: ${form.item_requested}`,
    `Preferred date: ${form.preferred_date || 'flexible'}`,
    `Guests: ${guestsSummaryText.value}`,
    priceLine,
    `Pick-up region: ${form.region}`,
    `Hotel: ${form.hotel || '—'}`,
    `Name: ${form.guest_name}`,
    form.guest_phone ? `Phone / WhatsApp: ${form.guest_phone}` : '',
    form.guest_email ? `Email: ${form.guest_email}` : '',
    form.notes ? `Notes: ${form.notes}` : '',
    '',
    'Thank you for your quick reply!',
  ]
    .filter(Boolean)
    .join('\n');
};

const submitInquiry = async (channel = 'form') => {
  feedback.value = '';
  feedbackError.value = false;
  lastWhatsappUrl.value = '';

  const hasContact = Boolean(form.guest_email.trim() || form.guest_phone.trim());
  if (!form.guest_name.trim() || !form.item_requested.trim() || !form.hotel.trim() || !hasContact) {
    feedbackError.value = true;
    feedback.value = !form.hotel.trim()
      ? (lang.value === 'de'
          ? 'Bitte geben Sie Ihren Hotelnamen für die Abholung an.'
          : lang.value === 'fr'
            ? 'Veuillez indiquer le nom de votre hôtel pour la prise en charge.'
            : 'Please enter your hotel name for pick-up.')
      : UI_COPY.inquiry.feedbackError[lang.value];
    return;
  }

  submitting.value = true;
  const attr = getAttribution();
  const estValue = estimatedTotalEur.value || null;
  const compiledNotes = [
    `Guests: ${guestsSummaryText.value}`,
    form.notes.trim(),
  ]
    .filter(Boolean)
    .join(' | ');

  try {
    const res = await fetch('/api/inquiries', {
      method: 'POST',
      headers: {
        'Content-Type': 'application/json',
        Accept: 'application/json',
      },
      body: JSON.stringify({
        language: lang.value,
        guest_name: form.guest_name.trim(),
        guest_email: form.guest_email.trim() || null,
        guest_phone: form.guest_phone.trim() || null,
        region: form.region,
        hotel: form.hotel.trim() || null,
        item_requested: form.item_requested.trim(),
        preferred_date: form.preferred_date || null,
        guests_count: totalGuests.value,
        notes: compiledNotes || null,
        channel,
        gclid: attr.gclid || null,
        utm_source: attr.utm_source || null,
        utm_medium: attr.utm_medium || null,
        utm_campaign: attr.utm_campaign || null,
        utm_term: attr.utm_term || null,
        landing_page: attr.landing_page || window.location.pathname,
        estimated_value_eur: estValue,
      }),
    });

    if (!res.ok) {
      feedbackError.value = true;
      feedback.value = UI_COPY.inquiry.feedbackError[lang.value];
      return;
    }

    const result = await res.json();
    const refCode = result.reference_code;
    const message = buildInquiryMessage(refCode);
    const waDigits = siteStore.contact.whatsappDeDigits || siteStore.contact.whatsappEgDigits;
    const waUrl = `https://wa.me/${waDigits}?text=${encodeURIComponent(message)}`;
    lastWhatsappUrl.value = waUrl;

    trackEvent('generate_lead', {
      currency: 'EUR',
      value: estValue || 99,
      transaction_id: refCode,
      item_name: form.item_requested.trim(),
      lead_channel: channel,
      guests_count: totalGuests.value,
    });
    if (channel === 'whatsapp') {
      trackEvent('contact_whatsapp', {
        placement: 'booking_form',
        reference_code: refCode,
      });
    }

    feedback.value = UI_COPY.inquiry.feedbackSaved[lang.value].replace('{ref}', refCode);

    if (channel === 'whatsapp') {
      window.open(waUrl, '_blank', 'noopener,noreferrer');
    }
  } finally {
    submitting.value = false;
  }
};
</script>

<template>
  <form class="booking-form-card" @submit.prevent="submitInquiry('form')">
    <!-- Booking Card Header -->
    <div v-if="(resolvedTour || initialItem) && !hideHeader" class="bf-header">
      <h3 class="bf-title">{{ resolvedTour ? (resolvedTour.title?.[lang] || resolvedTour.title?.de) : form.item_requested }}</h3>
      <p class="bf-sub">
        <BrandIcon name="guide" :size="15" />
        <span>
          {{
            lang === 'de'
              ? 'Private Tour mit deutschsprachigem Guide'
              : lang === 'fr'
                ? 'Tour privé avec guide francophone'
                : 'Private tour with an English-speaking guide'
          }}
        </span>
      </p>
    </div>
    <p v-else-if="(resolvedTour || initialItem) && hideHeader" class="bf-sub" style="margin: 0">
      <BrandIcon name="guide" :size="15" />
      <span>
        {{
          lang === 'de'
            ? 'Private Tour mit deutschsprachigem Guide'
            : lang === 'fr'
              ? 'Tour privé avec guide francophone'
              : 'Private tour with an English-speaking guide'
        }}
      </span>
    </p>

    <!-- Tour Selector (shown when no tour pre-bound, e.g. Contact page) -->
    <div v-if="!tour && !initialItem" class="form-field">
      <label>{{ UI_COPY.inquiry.fields.tour[lang] }}</label>
      <input
        v-model="form.item_requested"
        type="text"
        list="global-tour-options"
        required
      />
      <datalist id="global-tour-options">
        <option v-for="t in siteStore.tours" :key="t.slug" :value="t.title[lang]" />
      </datalist>
    </div>

    <!-- Preferred Date -->
    <div class="form-field">
      <label>
        {{ lang === 'de' ? 'Wunschdatum *' : lang === 'fr' ? 'Date souhaitée *' : 'Preferred date *' }}
      </label>
      <input
        v-model="form.preferred_date"
        :type="dateFocused || form.preferred_date ? 'date' : 'text'"
        :placeholder="lang === 'de' ? 'Datum wählen' : lang === 'fr' ? 'Choisir une date' : 'Select date'"
        @focus="dateFocused = true"
        @blur="dateFocused = false"
      />
    </div>

    <!-- Guests 3-Counter Row: Adults | Children 6–12 | Children under 6 -->
    <div class="bf-guests-section">
      <label class="bf-section-lbl">
        {{ lang === 'de' ? 'Gäste' : lang === 'fr' ? 'Participants' : 'Guests' }}
      </label>
      <div class="bf-counters-grid">
        <div class="bf-counter-box">
          <span class="bf-counter-lbl">
            {{ lang === 'de' ? 'Erwachsene' : lang === 'fr' ? 'Adultes' : 'Adults' }}
          </span>
          <div class="bf-counter-ctrl">
            <strong class="tabular">{{ form.adults }}</strong>
            <div class="bf-counter-btns">
              <button type="button" class="bf-step-btn" aria-label="Decrease adults" @click="stepCounter('adults', -1, 1, 20)">−</button>
              <button type="button" class="bf-step-btn" aria-label="Increase adults" @click="stepCounter('adults', 1, 1, 20)">+</button>
            </div>
          </div>
        </div>

        <div class="bf-counter-box">
          <span class="bf-counter-lbl">
            {{ lang === 'de' ? 'Kinder 6–12' : lang === 'fr' ? 'Enfants 6–12' : 'Children 6–12' }}
          </span>
          <div class="bf-counter-ctrl">
            <strong class="tabular">{{ form.children_half }}</strong>
            <div class="bf-counter-btns">
              <button type="button" class="bf-step-btn" aria-label="Decrease children 6-12" @click="stepCounter('children_half', -1, 0, 15)">−</button>
              <button type="button" class="bf-step-btn" aria-label="Increase children 6-12" @click="stepCounter('children_half', 1, 0, 15)">+</button>
            </div>
          </div>
        </div>

        <div class="bf-counter-box">
          <span class="bf-counter-lbl">
            {{ lang === 'de' ? 'Kinder < 6' : lang === 'fr' ? 'Enfants < 6' : 'Children < 6' }}
          </span>
          <div class="bf-counter-ctrl">
            <strong class="tabular">{{ form.children_free }}</strong>
            <div class="bf-counter-btns">
              <button type="button" class="bf-step-btn" aria-label="Decrease children under 6" @click="stepCounter('children_free', -1, 0, 10)">−</button>
              <button type="button" class="bf-step-btn" aria-label="Increase children under 6" @click="stepCounter('children_free', 1, 0, 10)">+</button>
            </div>
          </div>
        </div>
      </div>

      <!-- Live Total Bar calculated from exact Price Table -->
      <div v-if="pricingCalculation.onRequest || estimatedTotalEur" class="bf-total-bar tabular">
        <span class="bf-total-left">
          {{ lang === 'de' ? 'Gesamt:' : lang === 'fr' ? 'Total :' : 'Total:' }}
          <strong>{{ guestsSummaryText }}</strong>
        </span>
        <span class="bf-total-price">
          <template v-if="pricingCalculation.onRequest">WhatsApp</template>
          <template v-else>€{{ estimatedTotalEur }}</template>
        </span>
      </div>

      <p class="bf-price-hint">
        {{
          lang === 'de'
            ? 'Preis berechnet nach Preistabelle & Anzahl Erwachsener. Kinder 6–12 halber Preis, unter 6 frei. 1 Person oder mehr als 11: WhatsApp.'
            : lang === 'fr'
              ? 'Prix calculé selon la grille tarifaire par nombre d’adultes. Enfants 6–12 demi-tarif, < 6 ans gratuits. 1 adulte ou > 11 : WhatsApp.'
              : 'Price calculated from the price table by number of adults. Children 6–12 half price, under 6 free. 1 adult or more than 11: WhatsApp.'
        }}
      </p>
    </div>

    <!-- Pick-up Region -->
    <div class="form-field">
      <label>{{ lang === 'de' ? 'Abholregion' : lang === 'fr' ? 'Région de prise en charge' : 'Pick-up region' }}</label>
      <select v-model="form.region">
        <option v-for="r in siteStore.pickupRegions" :key="r.slug" :value="r[lang]">
          {{ r[lang] }}
        </option>
      </select>
      <span class="bf-field-note">
        {{
          lang === 'de'
            ? '📍 Hurghada inklusive · Makadi / Sahl Hasheesh / El Gouna geringer Aufpreis je nach Lage'
            : lang === 'fr'
              ? '📍 Hurghada inclus · Makadi / Sahl Hasheesh / El Gouna supplément selon la zone'
              : '📍 Hurghada included · Makadi / Sahl Hasheesh / El Gouna extra charge depending on location'
        }}
      </span>
    </div>

    <!-- Hotel Name (required) -->
    <div class="form-field">
      <label>{{ lang === 'de' ? 'Hotelname *' : lang === 'fr' ? 'Nom de l’hôtel *' : 'Hotel name *' }}</label>
      <input
        v-model="form.hotel"
        type="text"
        required
        :placeholder="lang === 'de' ? 'z. B. Hilton Hurghada Plaza' : lang === 'fr' ? 'ex. Hilton Hurghada Plaza' : 'e.g. Hilton Hurghada Plaza'"
      />
    </div>

    <!-- Name -->
    <div class="form-field">
      <label>{{ lang === 'de' ? 'Ihr Name *' : lang === 'fr' ? 'Votre nom *' : 'Your name *' }}</label>
      <input
        v-model="form.guest_name"
        type="text"
        autocomplete="name"
        required
        :placeholder="lang === 'de' ? 'z. B. Familie Müller' : lang === 'fr' ? 'ex. Famille Dupont' : 'e.g. Smith Family'"
      />
    </div>

    <!-- Phone / WhatsApp -->
    <div class="form-field">
      <label>{{ lang === 'de' ? 'Telefon / WhatsApp *' : lang === 'fr' ? 'Téléphone / WhatsApp *' : 'Phone / WhatsApp *' }}</label>
      <input
        v-model="form.guest_phone"
        type="tel"
        autocomplete="tel"
        required
        placeholder="e.g. +49 176 87338564"
      />
    </div>

    <!-- Email (optional) -->
    <div class="form-field">
      <label>{{ lang === 'de' ? 'E-Mail (optional)' : lang === 'fr' ? 'E-mail (optionnel)' : 'Email (optional)' }}</label>
      <input
        v-model="form.guest_email"
        type="email"
        autocomplete="email"
        placeholder="name@example.com"
      />
    </div>

    <!-- Notes (optional) -->
    <div class="form-field">
      <label>{{ lang === 'de' ? 'Hinweise (optional)' : lang === 'fr' ? 'Remarques (optionnel)' : 'Notes (optional)' }}</label>
      <textarea
        v-model="form.notes"
        rows="2"
        :placeholder="lang === 'de' ? 'z. B. Kindersitz, Rollstuhl, Allergien' : lang === 'fr' ? 'ex. siège enfant, fauteuil roulant, allergies' : 'e.g. child seat, wheelchair, allergies'"
      />
    </div>

    <!-- 3-Column Trust Micro-Strip -->
    <div class="bf-trust-row">
      <div class="bf-trust-item">
        <BrandIcon name="all-inclusive" :size="16" />
        <span>
          <strong>{{ lang === 'de' ? 'Kostenlos stornierbar' : lang === 'fr' ? 'Annulation gratuite' : 'Free cancellation' }}</strong>
          <small>{{ lang === 'de' ? 'bis 24h vor Abholung' : lang === 'fr' ? 'jusqu’à 24h avant' : 'up to 24h before pick-up' }}</small>
        </span>
      </div>
      <div class="bf-trust-item">
        <BrandIcon name="on-time" :size="16" />
        <span>
          <strong>{{ lang === 'de' ? 'Antwort in 15 Min.' : lang === 'fr' ? 'Réponse en 15 min' : 'Reply within 15 min' }}</strong>
          <small>24/7 WhatsApp</small>
        </span>
      </div>
      <div class="bf-trust-item">
        <BrandIcon name="no-shopping" :size="16" />
        <span>
          <strong>{{ lang === 'de' ? 'Bar bei Abholung' : lang === 'fr' ? 'Espèces sur place' : 'Pay cash on pick-up' }}</strong>
          <small>{{ lang === 'de' ? 'keine Vorkasse' : lang === 'fr' ? 'sans acompte' : 'no prepayment' }}</small>
        </span>
      </div>
    </div>

    <!-- Primary Emerald WhatsApp CTA + Secondary Clean Inquiry CTA -->
    <div class="bf-actions">
      <button
        type="button"
        class="bf-btn-wa"
        :disabled="submitting"
        @click="submitInquiry('whatsapp')"
      >
        <BrandIcon name="whatsapp" :size="20" />
        <span>
          {{
            submitting
              ? UI_COPY.inquiry.fields.saving[lang]
              : lang === 'de'
                ? 'Per WhatsApp senden'
                : lang === 'fr'
                  ? 'Envoyer via WhatsApp'
                  : 'Send via WhatsApp'
          }}
        </span>
      </button>

      <button type="submit" class="bf-btn-email" :disabled="submitting">
        <BrandIcon name="mail" :size="18" />
        <span>
          {{
            lang === 'de'
              ? 'Anfrage senden'
              : lang === 'fr'
                ? 'Envoyer la demande'
                : 'Send Inquiry'
          }}
        </span>
      </button>
    </div>

    <!-- German & Egyptian Direct Phone / WhatsApp Links -->
    <div style="display: flex; flex-wrap: wrap; justify-content: center; gap: 10px 16px">
      <a
        :href="`tel:${siteStore.contact.whatsappDeDigits || '4917687338564'}`"
        class="bf-direct-phone tabular"
      >
        📞 🇩🇪 <span class="ltr-isolate">{{ siteStore.contact.whatsappDe || '+49 176 87338564' }}</span>
      </a>
      <a
        :href="`https://wa.me/${siteStore.contact.whatsappEgDigits || '201022388594'}`"
        target="_blank"
        rel="noopener noreferrer"
        class="bf-direct-phone tabular"
      >
        📞 🇪🇬 <span class="ltr-isolate">{{ siteStore.contact.whatsappEg || '+20 102 238 8594' }}</span>
      </a>
    </div>

    <!-- Warm Gold Verified Reviews Pill -->
    <div class="bf-reviews-pill tabular">
      <span class="bf-stars">★★★★★</span>
      <div>
        <strong>
          {{
            lang === 'de'
              ? `${siteStore.reviewProfiles.totalCount}+ echte Bewertungen`
              : lang === 'fr'
                ? `${siteStore.reviewProfiles.totalCount}+ avis vérifiés`
                : `${siteStore.reviewProfiles.totalCount}+ verified reviews`
          }}
        </strong>
        <small>Private tours · Hurghada · Cairo · Luxor</small>
      </div>
    </div>

    <div
      v-if="feedback"
      class="form-feedback"
      :class="{ 'form-feedback--error': feedbackError }"
    >
      <div>{{ feedback }}</div>
      <div v-if="!feedbackError && lastWhatsappUrl" style="margin-top: 8px">
        <a
          :href="lastWhatsappUrl"
          target="_blank"
          rel="noopener noreferrer"
          style="font-weight: 700; color: var(--primary-700); text-decoration: underline"
        >
          {{ lang === 'de' ? 'Zusätzlich direkt per WhatsApp öffnen →' : lang === 'fr' ? 'Ouvrir aussi directement sur WhatsApp →' : 'Also open directly in WhatsApp →' }}
        </a>
      </div>
    </div>
  </form>
</template>
