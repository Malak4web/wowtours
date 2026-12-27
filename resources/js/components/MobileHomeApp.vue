<script setup>
import { computed, ref } from 'vue';
import { RouterLink } from 'vue-router';
import BrandIcon from './BrandIcon.vue';
import { CATEGORY_LABELS, lang, siteStore } from '../store/siteStore';
import { UI_COPY } from '../data/uiCopy';
import { trackEvent } from '../utils/tracking';

const searchQuery = ref('');
const activeCat = ref('all');

const categoryChips = [
  { key: 'all', icon: 'compass' },
  { key: 'cairo', icon: 'destination' },
  { key: 'luxor', icon: 'sparkle' },
  { key: 'sea', icon: 'heart' },
  { key: 'desert', icon: 'on-time' },
  { key: 'multiday', icon: 'book' },
];

const searchResults = computed(() => {
  const q = searchQuery.value.trim().toLowerCase();
  if (!q) return [];
  return siteStore.tours
    .filter(
      (t) =>
        t.title[lang.value]?.toLowerCase().includes(q) ||
        t.summary[lang.value]?.toLowerCase().includes(q) ||
        t.badge[lang.value]?.toLowerCase().includes(q)
    )
    .slice(0, 6);
});

const featuredTours = computed(() => {
  if (activeCat.value === 'all') {
    const picks = [
      'privater-ausflug-kairo',
      'privater-ausflug-luxor',
      'paradise-insel-schnorchel-tour',
      'quad-tour-vormittag-nachmittag',
      '3-tage-kairo-weisse-wueste',
      'abu-simbel-assuan-2-tage',
    ];
    const map = new Map(siteStore.tours.map((t) => [t.slug, t]));
    const selected = picks.map((s) => map.get(s)).filter(Boolean);
    return selected.length ? selected : siteStore.tours.slice(0, 6);
  }
  return siteStore.tours.filter((t) => t.category === activeCat.value).slice(0, 8);
});

const tipGuides = computed(() => siteStore.guides.filter((g) => g.type === 'tip').slice(0, 3));

const trustCards = [
  {
    icon: 'no-shopping',
    title: { de: '0 Verkaufsstopps', en: '0 Shopping Stops', fr: '0 arrêt shopping' },
    sub: { de: '100 % Urlaubszeit', en: '100% pure holiday', fr: '100 % pur plaisir' },
  },
  {
    icon: 'guide',
    title: { de: 'Deutschsprachig', en: 'German & English', fr: 'Guides diplômés' },
    sub: { de: 'Eigene Ägyptologen', en: 'Licensed Egyptologists', fr: 'Égyptologues agréés' },
  },
  {
    icon: 'all-inclusive',
    title: { de: 'Bar vor Ort', en: 'Pay on Pick-Up', fr: 'Paiement sur place' },
    sub: { de: 'Keine Anzahlung', en: 'No prepayment needed', fr: 'Sans acompte' },
  },
  {
    icon: 'whatsapp',
    title: { de: '24/7 WhatsApp', en: '24/7 WhatsApp', fr: 'WhatsApp 24/7' },
    sub: { de: 'Antwort in Minuten', en: 'Reply in minutes', fr: 'Réponse en minutes' },
  },
];
</script>

<template>
  <div class="mapp-home">
    <!-- 1. App Greeting + Location + Rating Pill -->
    <section class="mapp-top-wrap">
      <div class="mapp-greeting-row">
        <div class="mapp-location-pill">
          <BrandIcon name="destination" :size="14" />
          <span>{{ lang === 'fr' ? 'Hurghada · Mer Rouge' : 'Hurghada · Red Sea' }}</span>
        </div>
        <RouterLink to="/gaestebuch" class="mapp-rating-chip tabular">
          <span class="mapp-star">★</span>
          <strong>5,0</strong>
          <span>(171)</span>
        </RouterLink>
      </div>

      <!-- Native App Search Pill -->
      <div class="mapp-search-box">
        <svg class="mapp-search-icon" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round">
          <circle cx="11" cy="11" r="7" />
          <path d="m20 20-3.5-3.5" />
        </svg>
        <input
          v-model="searchQuery"
          type="text"
          inputmode="search"
          class="mapp-search-input"
          :placeholder="
            lang === 'de'
              ? 'Wohin geht’s? Kairo, Luxor, Quad…'
              : lang === 'fr'
                ? 'Où aller ? Le Caire, Louxor, Quad, Îles…'
                : 'Where to? Cairo, Luxor, Quad, Islands…'
          "
        />
        <button
          v-if="searchQuery"
          type="button"
          class="mapp-search-clear"
          aria-label="Clear search"
          @click="searchQuery = ''"
        >
          ×
        </button>
      </div>

      <!-- Instant Search Dropdown Results -->
      <div v-if="searchQuery.trim()" class="mapp-search-results">
        <div v-if="searchResults.length === 0" class="mapp-search-empty">
          {{ lang === 'de' ? 'Keine passenden Ausflüge gefunden.' : lang === 'fr' ? 'Aucune excursion trouvée.' : 'No matching tours found.' }}
        </div>
        <RouterLink
          v-for="t in searchResults"
          :key="t.slug"
          :to="`/ausfluege/${t.slug}`"
          class="mapp-search-item"
        >
          <img :src="t.image" :alt="t.title[lang]" class="mapp-search-thumb" />
          <div class="mapp-search-copy">
            <span class="mapp-search-title">{{ t.title[lang] }}</span>
            <span class="mapp-search-meta">{{ t.duration[lang] }}</span>
          </div>
          <span class="mapp-search-price tabular">€{{ t.price_eur }}</span>
        </RouterLink>
      </div>
    </section>

    <!-- 2. Native App Category Icon Rail -->
    <section class="mapp-cat-rail" aria-label="Tour categories">
      <button
        v-for="c in categoryChips"
        :key="c.key"
        type="button"
        class="mapp-cat-item"
        :aria-pressed="activeCat === c.key"
        @click="activeCat = c.key"
      >
        <span class="mapp-cat-circle">
          <BrandIcon :name="c.icon" :size="20" />
        </span>
        <span class="mapp-cat-label">{{ CATEGORY_LABELS[c.key]?.[lang] }}</span>
      </button>
    </section>

    <!-- 3. Compact App Spotlight Banner Card (Fits Above the Fold!) -->
    <section class="mapp-section-pad">
      <RouterLink to="/ausfluege" class="mapp-spotlight">
        <img
          src="/assets/images/w/WowTour-01-hero-desert-sunrise.webp"
          alt="Wow Tour Hurghada"
          class="mapp-spotlight-img"
          fetchpriority="high"
        />
        <div class="mapp-spotlight-scrim" />
        <div class="mapp-spotlight-body">
          <span class="mapp-spotlight-pill">We do with love</span>
          <h2 class="mapp-spotlight-title">
            {{
              lang === 'de'
                ? 'Private Ausflüge ab Hurghada'
                : lang === 'fr'
                  ? 'Excursions privées depuis Hurghada'
                  : 'Private Excursions from Hurghada'
            }}
          </h2>
          <div class="mapp-spotlight-foot">
            <span>
              {{
                lang === 'de'
                  ? 'Ohne Verkaufsstopps · ab €25'
                  : lang === 'fr'
                    ? 'Sans arrêt shopping · dès 25 €'
                    : 'Zero shopping stops · from €25'
              }}
            </span>
            <span class="mapp-spotlight-go">
              {{ lang === 'de' ? 'Entdecken' : lang === 'fr' ? 'Découvrir' : 'Explore' }}
            </span>
          </div>
        </div>
      </RouterLink>
    </section>

    <!-- 4. 4-Column Quick App Shortcuts (Zero Scroll) -->
    <section class="mapp-section-pad">
      <div class="mapp-shortcuts">
        <RouterLink to="/ausfluege" class="mapp-shortcut">
          <span class="mapp-shortcut-icon mapp-shortcut-icon--teal">
            <BrandIcon name="compass" :size="22" />
          </span>
          <span class="mapp-shortcut-label">
            {{ lang === 'de' ? `${siteStore.tours.length} Touren` : lang === 'fr' ? `${siteStore.tours.length} tours` : `${siteStore.tours.length} Tours` }}
          </span>
        </RouterLink>

        <RouterLink to="/flughafentransfer" class="mapp-shortcut">
          <span class="mapp-shortcut-icon mapp-shortcut-icon--orange">
            <BrandIcon name="pickup" :size="22" />
          </span>
          <span class="mapp-shortcut-label">
            {{ lang === 'de' ? 'Transfer €15' : lang === 'fr' ? 'Transfert 15 €' : 'Transfer €15' }}
          </span>
        </RouterLink>

        <RouterLink to="/regionen" class="mapp-shortcut">
          <span class="mapp-shortcut-icon mapp-shortcut-icon--teal">
            <BrandIcon name="destination" :size="22" />
          </span>
          <span class="mapp-shortcut-label">
            {{ lang === 'de' ? '9 Regionen' : lang === 'fr' ? '9 régions' : '9 Regions' }}
          </span>
        </RouterLink>

        <RouterLink to="/preisliste" class="mapp-shortcut">
          <span class="mapp-shortcut-icon mapp-shortcut-icon--orange">
            <BrandIcon name="all-inclusive" :size="22" />
          </span>
          <span class="mapp-shortcut-label">
            {{ lang === 'de' ? 'Preise' : lang === 'fr' ? 'Tarifs' : 'Prices' }}
          </span>
        </RouterLink>
      </div>
    </section>

    <!-- 5. Popular Tours Horizontal App Deck -->
    <section class="mapp-block">
      <div class="mapp-block-head">
        <h2 class="mapp-block-title">
          {{
            activeCat === 'all'
              ? (lang === 'de' ? 'Beliebte Ausflüge' : lang === 'fr' ? 'Excursions populaires' : 'Popular Excursions')
              : CATEGORY_LABELS[activeCat]?.[lang]
          }}
        </h2>
        <RouterLink to="/ausfluege" class="mapp-block-more">
          {{ lang === 'de' ? `Alle ${siteStore.tours.length}` : lang === 'fr' ? `Toutes (${siteStore.tours.length})` : `All ${siteStore.tours.length}` }}
          <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round">
            <path d="m9 18 6-6-6-6" />
          </svg>
        </RouterLink>
      </div>

      <div class="mapp-hscroll">
        <RouterLink
          v-for="tour in featuredTours"
          :key="tour.slug"
          :to="`/ausfluege/${tour.slug}`"
          class="mapp-tour-card"
        >
          <div class="mapp-tour-img-wrap">
            <img :src="tour.image" :alt="tour.title[lang]" loading="lazy" decoding="async" />
            <span class="mapp-tour-price-tag tabular">ab €{{ tour.price_eur }}</span>
          </div>
          <div class="mapp-tour-info">
            <div class="mapp-tour-meta">{{ tour.duration[lang] }}</div>
            <h3 class="mapp-tour-name">{{ tour.title[lang] }}</h3>
            <div class="mapp-tour-sub">{{ tour.price_note[lang] }}</div>
          </div>
        </RouterLink>
      </div>
    </section>

    <!-- 6. Pickup Regions Visual Story Strip -->
    <section class="mapp-block">
      <div class="mapp-block-head">
        <h2 class="mapp-block-title">
          {{ lang === 'de' ? 'Abholregionen' : lang === 'fr' ? 'Zones de prise en charge' : 'Pick-Up Regions' }}
        </h2>
        <RouterLink to="/regionen" class="mapp-block-more">
          {{ lang === 'de' ? 'Alle 9' : lang === 'fr' ? 'Toutes (9)' : 'All 9' }}
          <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round">
            <path d="m9 18 6-6-6-6" />
          </svg>
        </RouterLink>
      </div>

      <div class="mapp-hscroll mapp-hscroll--tight">
        <RouterLink
          v-for="dest in siteStore.destinations"
          :key="dest.slug"
          :to="`/regionen/${dest.slug}`"
          class="mapp-region-tile"
        >
          <img :src="dest.image" :alt="dest.name[lang]" loading="lazy" decoding="async" />
          <div class="mapp-region-scrim" />
          <div class="mapp-region-copy">
            <span class="mapp-region-name">{{ dest.name[lang] }}</span>
            <span v-if="dest.transfer_from_eur" class="mapp-region-price tabular">
              €{{ dest.transfer_from_eur }}
            </span>
          </div>
        </RouterLink>
      </div>
    </section>

    <!-- 7. Compact Dark Airport Transfer Action Card -->
    <section class="mapp-section-pad">
      <RouterLink to="/flughafentransfer" class="mapp-transfer-banner">
        <span class="mapp-transfer-icon">
          <BrandIcon name="pickup" :size="24" />
        </span>
        <div class="mapp-transfer-copy">
          <div class="mapp-transfer-title">
            {{ lang === 'de' ? 'Flughafentransfer HRG · ab €15' : lang === 'fr' ? 'Transfert aéroport HRG · dès 15 €' : 'HRG Airport Transfer · from €15' }}
          </div>
          <div class="mapp-transfer-sub">
            {{ lang === 'de' ? 'Privatwagen direkt zum Hotel · Bar vor Ort' : lang === 'fr' ? 'Voiture privée jusqu’à l’hôtel · Paiement sur place' : 'Private car directly to your hotel · Pay on arrival' }}
          </div>
        </div>
        <span class="mapp-transfer-arrow" aria-hidden="true">
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round">
            <path d="m9 18 6-6-6-6" />
          </svg>
        </span>
      </RouterLink>
    </section>

    <!-- 8. Compact Trust Strip (Horizontal Mini-Cards) -->
    <section class="mapp-block">
      <div class="mapp-block-head">
        <h2 class="mapp-block-title">
          {{ lang === 'de' ? 'Warum Wow Tour?' : lang === 'fr' ? 'Pourquoi Wow Tour ?' : 'Why Wow Tour?' }}
        </h2>
      </div>
      <div class="mapp-hscroll mapp-hscroll--tight">
        <div v-for="tc in trustCards" :key="tc.icon" class="mapp-trust-card">
          <span class="mapp-trust-icon">
            <BrandIcon :name="tc.icon" :size="20" />
          </span>
          <div class="mapp-trust-title">{{ tc.title[lang] }}</div>
          <div class="mapp-trust-sub">{{ tc.sub[lang] }}</div>
        </div>
      </div>
    </section>

    <!-- 9. Verified Guest Reviews Horizontal Strip -->
    <section class="mapp-block">
      <div class="mapp-block-head">
        <h2 class="mapp-block-title">
          {{ lang === 'de' ? '5,0 ★ Gästebuch' : lang === 'fr' ? '5,0 ★ Avis clients' : '5.0 ★ Guest Reviews' }}
        </h2>
        <RouterLink to="/gaestebuch" class="mapp-block-more">
          {{ lang === 'de' ? 'Alle' : lang === 'fr' ? 'Tous' : 'All' }}
          <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round">
            <path d="m9 18 6-6-6-6" />
          </svg>
        </RouterLink>
      </div>

      <div class="mapp-hscroll">
        <article v-for="rev in siteStore.reviews.slice(0, 4)" :key="rev.id" class="mapp-review-card">
          <div class="mapp-review-top">
            <span class="mapp-review-stars">★★★★★</span>
            <span class="mapp-review-plat">{{ rev.platform }}</span>
          </div>
          <p class="mapp-review-quote">„{{ rev.quote[lang] }}“</p>
          <div class="mapp-review-author">
            <span class="mapp-review-avatar">{{ rev.author.charAt(0) }}</span>
            <div>
              <div class="mapp-review-name">{{ rev.author }}</div>
              <div class="mapp-review-origin">{{ rev.origin[lang] }}</div>
            </div>
          </div>
        </article>
      </div>
    </section>

    <!-- 10. Egypt Tips & Visa Native List Rows -->
    <section class="mapp-block">
      <div class="mapp-block-head">
        <h2 class="mapp-block-title">
          {{ lang === 'de' ? 'Ägypten-Tipps & Visum' : lang === 'fr' ? 'Conseils Égypte & Visa' : 'Egypt Tips & Visa' }}
        </h2>
        <RouterLink to="/tipps" class="mapp-block-more">
          {{ lang === 'de' ? 'Alle' : lang === 'fr' ? 'Tous' : 'All' }}
          <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round">
            <path d="m9 18 6-6-6-6" />
          </svg>
        </RouterLink>
      </div>

      <div class="mapp-guide-list">
        <RouterLink
          v-for="guide in tipGuides"
          :key="guide.slug"
          :to="`/tipps#${guide.slug}`"
          class="mapp-guide-row"
        >
          <img
            v-if="guide.image"
            :src="guide.image"
            :alt="guide.title[lang]"
            class="mapp-guide-thumb"
            loading="lazy"
            decoding="async"
          />
          <div class="mapp-guide-copy">
            <span class="mapp-guide-title">{{ guide.title[lang] }}</span>
            <span class="mapp-guide-sub">{{ guide.summary[lang] }}</span>
          </div>
          <span class="mapp-guide-chevron" aria-hidden="true">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
              <path d="m9 18 6-6-6-6" />
            </svg>
          </span>
        </RouterLink>
      </div>
    </section>

    <!-- 11. Direct 24/7 Concierge Card -->
    <section class="mapp-section-pad mapp-bottom-pad">
      <div class="mapp-concierge">
        <div class="mapp-concierge-title">
          {{ lang === 'de' ? 'Persönliche Beratung 24/7' : lang === 'fr' ? 'Conseil personnalisé 24/7' : 'Personal Support 24/7' }}
        </div>
        <div class="mapp-concierge-sub">
          {{ lang === 'de' ? 'We do with love — direkt per WhatsApp oder Anfrage.' : lang === 'fr' ? 'We do with love — directement par WhatsApp ou demande.' : 'We do with love — directly via WhatsApp or inquiry.' }}
        </div>
        <div class="mapp-concierge-actions">
          <a
            :href="`https://wa.me/${siteStore.contact.whatsappEgDigits}`"
            target="_blank"
            rel="noopener noreferrer"
            class="mapp-concierge-wa"
            @click="trackEvent('contact_whatsapp', { placement: 'mobile_home_concierge' })"
          >
            <BrandIcon name="whatsapp" :size="18" />
            <span>WhatsApp</span>
          </a>
          <RouterLink to="/kontakt" class="mapp-concierge-btn">
            {{ UI_COPY.nav.request[lang] }}
          </RouterLink>
        </div>
      </div>
    </section>
  </div>
</template>
