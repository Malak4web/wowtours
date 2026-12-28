<script setup>
import { computed, reactive, ref, watch } from 'vue';
import BrandIcon from './BrandIcon.vue';
import { lang, siteStore } from '../store/siteStore';
import { UI_COPY } from '../data/uiCopy';
import { getAttribution, trackEvent } from '../utils/tracking';

const props = defineProps({
  initialItem: { type: String, default: '' },
  initialRegion: { type: String, default: '' },
  unitPriceEur: { type: Number, default: 0 },
  compact: { type: Boolean, default: false },
});

const form = reactive({
  guest_name: '',
  guest_email: '',
  guest_phone: '',
  region: props.initialRegion || 'Hurghada',
  hotel: '',
  item_requested: props.initialItem || siteStore.preselectedItem || '',
  preferred_date: '',
  guests_count: 2,
  notes: '',
});

watch(
  () => props.initialItem,
  (val) => {
    if (val) form.item_requested = val;
  }
);

watch(
  () => siteStore.preselectedItem,
  (val) => {
    if (val && !props.initialItem) form.item_requested = val;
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

const estimatedTotalEur = computed(() => {
  if (!props.unitPriceEur) return 0;
  return props.unitPriceEur * (Math.max(1, Number(form.guests_count) || 1));
});

const buildInquiryMessage = (refCode) => {
  const code = lang.value;
  if (code === 'de') {
    return [
      'Guten Tag liebes Wow Tour Team,',
      `ich möchte gerne folgenden Ausflug / Transfer anfragen (Ref: ${refCode}):`,
      '',
      `Ausflug / Transfer: ${form.item_requested}`,
      `Name: ${form.guest_name}`,
      form.guest_email ? `E-Mail: ${form.guest_email}` : '',
      form.guest_phone ? `Telefon / WhatsApp: ${form.guest_phone}` : '',
      `Hotel: ${form.hotel || '—'} (${form.region})`,
      `Wunschdatum: ${form.preferred_date || 'flexibel'}`,
      `Personen: ${form.guests_count}`,
      form.notes ? `Hinweise: ${form.notes}` : '',
      '',
      'Vielen Dank für Ihr schriftliches Angebot.',
    ]
      .filter(Boolean)
      .join('\n');
  }
  if (code === 'fr') {
    return [
      'Bonjour l’équipe Wow Tour,',
      `Je souhaite demander un devis pour l’excursion / le transfert suivant (Réf. : ${refCode}) :`,
      '',
      `Excursion / Transfert : ${form.item_requested}`,
      `Nom : ${form.guest_name}`,
      form.guest_email ? `E-mail : ${form.guest_email}` : '',
      form.guest_phone ? `Téléphone / WhatsApp : ${form.guest_phone}` : '',
      `Hôtel : ${form.hotel || '—'} (${form.region})`,
      `Date souhaitée : ${form.preferred_date || 'flexible'}`,
      `Participants : ${form.guests_count}`,
      form.notes ? `Remarques : ${form.notes}` : '',
      '',
      'Merci beaucoup pour votre offre écrite.',
    ]
      .filter(Boolean)
      .join('\n');
  }
  return [
    'Hello Wow Tour team,',
    `I would like to request the following excursion / transfer (Ref: ${refCode}):`,
    '',
    `Excursion / Transfer: ${form.item_requested}`,
    `Name: ${form.guest_name}`,
    form.guest_email ? `Email: ${form.guest_email}` : '',
    form.guest_phone ? `Phone / WhatsApp: ${form.guest_phone}` : '',
    `Hotel: ${form.hotel || '—'} (${form.region})`,
    `Preferred date: ${form.preferred_date || 'flexible'}`,
    `Guests: ${form.guests_count}`,
    form.notes ? `Notes: ${form.notes}` : '',
    '',
    'Thank you for your written quote.',
  ]
    .filter(Boolean)
    .join('\n');
};

const submitInquiry = async (channel = 'form') => {
  feedback.value = '';
  feedbackError.value = false;
  lastWhatsappUrl.value = '';

  const hasContact = Boolean(form.guest_email.trim() || form.guest_phone.trim());
  if (!form.guest_name.trim() || !form.item_requested.trim() || (channel === 'form' && !hasContact)) {
    feedbackError.value = true;
    feedback.value = UI_COPY.inquiry.feedbackError[lang.value];
    return;
  }

  submitting.value = true;
  const attr = getAttribution();
  const estValue = estimatedTotalEur.value || null;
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
        guests_count: Number(form.guests_count) || 2,
        notes: form.notes.trim() || null,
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
    const waUrl = `https://wa.me/${siteStore.contact.whatsappEgDigits}?text=${encodeURIComponent(message)}`;
    lastWhatsappUrl.value = waUrl;

    // Fire Google Ads / GA4 Conversion Events
    trackEvent('generate_lead', {
      currency: 'EUR',
      value: estValue || 99,
      transaction_id: refCode,
      item_name: form.item_requested.trim(),
      lead_channel: channel,
      guests_count: Number(form.guests_count) || 2,
    });
    if (channel === 'whatsapp' || channel === 'email') {
      trackEvent(channel === 'whatsapp' ? 'contact_whatsapp' : 'contact_email', {
        placement: 'inquiry_form',
        reference_code: refCode,
      });
    }

    feedback.value = UI_COPY.inquiry.feedbackSaved[lang.value].replace('{ref}', refCode);

    if (channel === 'whatsapp') {
      window.open(waUrl, '_blank', 'noopener,noreferrer');
    } else if (channel === 'email') {
      const subject =
        lang.value === 'de'
          ? `Anfrage Wow Tour (${refCode}): ${form.item_requested}`
          : lang.value === 'fr'
            ? `Demande Wow Tour (${refCode}) : ${form.item_requested}`
            : `Wow Tour Inquiry (${refCode}): ${form.item_requested}`;
      window.location.href = `mailto:${siteStore.contact.email}?subject=${encodeURIComponent(subject)}&body=${encodeURIComponent(message)}`;
    }
  } finally {
    submitting.value = false;
  }
};
</script>

<template>
  <form class="inquiry-form-card" @submit.prevent="submitInquiry('form')">
    <div class="form-grid" :class="{ 'form-grid--compact': compact }">
      <div class="form-field">
        <label>{{ UI_COPY.inquiry.fields.name[lang] }}</label>
        <input
          v-model="form.guest_name"
          type="text"
          autocomplete="name"
          required
          :placeholder="UI_COPY.inquiry.fields.namePh[lang]"
        />
      </div>

      <div class="form-field">
        <label>{{ UI_COPY.inquiry.fields.region[lang] }}</label>
        <select v-model="form.region">
          <option v-for="r in siteStore.pickupRegions" :key="r.slug" :value="r[lang]">
            {{ r[lang] }}
          </option>
        </select>
      </div>

      <div class="form-field">
        <label>{{ UI_COPY.inquiry.fields.email[lang] }}</label>
        <input
          v-model="form.guest_email"
          type="email"
          autocomplete="email"
          :placeholder="UI_COPY.inquiry.fields.emailPh[lang]"
        />
      </div>

      <div class="form-field">
        <label>{{ UI_COPY.inquiry.fields.phone[lang] }}</label>
        <input
          v-model="form.guest_phone"
          type="tel"
          autocomplete="tel"
          :placeholder="UI_COPY.inquiry.fields.phonePh[lang]"
        />
      </div>

      <div class="form-field form-field--full">
        <label>{{ UI_COPY.inquiry.fields.hotel[lang] }}</label>
        <input
          v-model="form.hotel"
          type="text"
          :placeholder="UI_COPY.inquiry.fields.hotelPh[lang]"
        />
      </div>

      <div class="form-field form-field--full">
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

      <div class="form-field">
        <label>{{ UI_COPY.inquiry.fields.date[lang] }}</label>
        <input v-model="form.preferred_date" type="date" />
      </div>

      <div class="form-field">
        <label>{{ UI_COPY.inquiry.fields.guests[lang] }}</label>
        <input v-model.number="form.guests_count" type="number" min="1" max="30" />
      </div>

      <div class="form-field form-field--full">
        <label>{{ UI_COPY.inquiry.fields.notes[lang] }}</label>
        <textarea v-model="form.notes" rows="3" />
      </div>
    </div>

    <!-- Live Total Price Estimator (when on Tour Detail page) -->
    <div v-if="estimatedTotalEur" class="cro-estimate-row tabular">
      <span>
        {{ lang === 'de' ? `Geschätzter Festpreis (${form.guests_count} Pers.)` : lang === 'fr' ? `Tarif estimé (${form.guests_count} pers.)` : `Estimated total (${form.guests_count} guests)` }}
      </span>
      <strong class="ltr-isolate">{{ UI_COPY.catalog.fromPrefix[lang] }} €{{ estimatedTotalEur }}</strong>
    </div>

    <!-- High-Conversion Risk-Reversal Trust Strip -->
    <div class="cro-trust-strip">
      <span>
        <BrandIcon name="all-inclusive" :size="15" />
        {{ lang === 'de' ? 'Kostenlos stornierbar (24h)' : lang === 'fr' ? 'Annulation gratuite (24 h)' : 'Free cancellation (24h)' }}
      </span>
      <span>
        <BrandIcon name="on-time" :size="15" />
        {{ lang === 'de' ? 'Antwort meist < 15 Min.' : lang === 'fr' ? 'Réponse souvent < 15 min' : 'Reply usually < 15 min' }}
      </span>
      <span>
        <BrandIcon name="no-shopping" :size="15" />
        {{ lang === 'de' ? 'Keine Anzahlung vorab' : lang === 'fr' ? 'Paiement sur place' : 'Pay cash on pick-up' }}
      </span>
    </div>

    <!-- Verified Social Proof Micro-Bar -->
    <div class="inquiry-proof-bar tabular">
      <span class="inquiry-proof-stars">★★★★★</span>
      <span>
        {{
          lang === 'de'
            ? `${siteStore.reviewProfiles.totalCount}+ echte Bewertungen · 100 % Facebook · 5,0 Google · 4,9 TripAdvisor`
            : lang === 'fr'
              ? `${siteStore.reviewProfiles.totalCount}+ avis vérifiés · 100 % Facebook · 5,0 Google · 4,9 TripAdvisor`
              : `${siteStore.reviewProfiles.totalCount}+ verified reviews · 100% Facebook · 5.0 Google · 4.9 TripAdvisor`
        }}
      </span>
    </div>

    <div class="form-actions">
      <button type="submit" class="btn btn-primary" :disabled="submitting">
        <BrandIcon name="mail" :size="18" />
        {{ submitting ? UI_COPY.inquiry.fields.saving[lang] : UI_COPY.inquiry.fields.submitForm[lang] }}
      </button>
      <button
        type="button"
        class="btn btn-outline"
        :disabled="submitting"
        @click="submitInquiry('whatsapp')"
      >
        <BrandIcon name="whatsapp" :size="19" />
        {{ UI_COPY.inquiry.fields.submitWa[lang] }}
      </button>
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
          {{ lang === 'de' ? 'Optional zusätzlich direkt per WhatsApp senden →' : lang === 'fr' ? 'Optionnel : envoyer aussi directement sur WhatsApp →' : 'Optional: also send directly via WhatsApp →' }}
        </a>
      </div>
    </div>
  </form>
</template>
