<script setup>
import { computed, onUnmounted, ref, watch } from 'vue';
import { RouterLink, useRoute, useRouter } from 'vue-router';
import BrandIcon from '../components/BrandIcon.vue';
import InquiryForm from '../components/InquiryForm.vue';
import { CATEGORY_LABELS, buildWhatsAppUrl, getReviewsForCategory, lang, localizePath, siteStore } from '../store/siteStore';
import { UI_COPY } from '../data/uiCopy';
import { trackEvent } from '../utils/tracking';

const route = useRoute();
const router = useRouter();
const bookingSheetOpen = ref(false);
const seaVideoRef = ref(null);
const seaVideoPaused = ref(false);

const toggleSeaVideo = () => {
  const v = seaVideoRef.value;
  if (!v) return;
  if (v.paused) {
    v.play().catch(() => {});
    seaVideoPaused.value = false;
  } else {
    v.pause();
    seaVideoPaused.value = true;
  }
};

watch(bookingSheetOpen, (val) => {
  document.body.style.overflow = val ? 'hidden' : '';
});

onUnmounted(() => {
  document.body.style.overflow = '';
});

const tour = computed(() => siteStore.tours.find((t) => t.slug === route.params.slug));

watch(
  tour,
  (val) => {
    if (!val) return;
    trackEvent('view_item', {
      currency: 'EUR',
      value: val.price_eur,
      items: [{ item_id: val.slug, item_name: val.title.de, item_category: val.category, price: val.price_eur }],
    });
  },
  { immediate: true }
);

const relatedTours = computed(() => {
  if (!tour.value) return [];
  return siteStore.tours
    .filter((t) => t.category === tour.value.category && t.slug !== tour.value.slug)
    .slice(0, 3);
});

const tourOverview = computed(() => {
  if (!tour.value) return '';
  return tour.value.overview?.[lang.value] || tour.value.overview?.de || tour.value.summary?.[lang.value] || tour.value.summary?.de || '';
});

const tourPriceTiers = computed(() => tour.value?.price_tiers || []);

const tourExclusions = computed(() => {
  if (!tour.value) return [];
  const dbExc = tour.value.exclusions?.[lang.value] || tour.value.exclusions?.de;
  if (Array.isArray(dbExc) && dbExc.length) return dbExc;
  return [];
});

const tourGoodToKnow = computed(() => {
  if (!tour.value) return [];
  const dbGtk = tour.value.good_to_know?.[lang.value] || tour.value.good_to_know?.de;
  if (Array.isArray(dbGtk) && dbGtk.length) return dbGtk;
  return [];
});

const tourChildPolicy = computed(() => {
  const cp = tour.value?.child_policy;
  if (!cp) return null;
  return {
    free: cp.free_label?.[lang.value] || cp.free_label?.de || '',
    half: cp.half_label?.[lang.value] || cp.half_label?.de || '',
  };
});

const tourPickupNote = computed(() => {
  return tour.value?.pickup_note?.[lang.value] || tour.value?.pickup_note?.de || '';
});

const tourWaGroupUrl = computed(() => {
  const title = tour.value?.title?.[lang.value] || tour.value?.title?.de || 'Wow Tour';
  const msg =
    lang.value === 'en'
      ? `Hello Wow Tour team, I would like a custom quote for "${title}" (1 person or 11+ guests).`
      : lang.value === 'fr'
        ? `Bonjour l’équipe Wow Tour, je souhaite un devis personnalisé pour « ${title} » (1 personne ou plus de 11 personnes).`
        : `Hallo liebes Wow Tour Team, ich hätte gern ein individuelles Angebot für „${title}“ (1 Person oder mehr als 11 Personen).`;
  return buildWhatsAppUrl(msg, 'de', lang.value);
});

const trustHighlights = computed(() => [
  {
    icon: 'small-groups',
    text:
      lang.value === 'de'
        ? 'Privat-Tour, nur Sie & Ihr Guide'
        : lang.value === 'fr'
          ? 'Tour privé, vous et votre guide'
          : 'Private tour, just you & your guide',
  },
  {
    icon: 'guide',
    text:
      lang.value === 'de'
        ? 'Deutschsprachiger, lizenzierter Guide'
        : lang.value === 'fr'
          ? 'Guide diplômé francophone / germanophone'
          : 'Licensed German & English-speaking guide',
  },
  {
    icon: 'no-shopping',
    text:
      lang.value === 'de'
        ? 'Garantiert 0 Verkaufsstopps'
        : lang.value === 'fr'
          ? 'Garanti 0 arrêt shopping'
          : 'Guaranteed 0 shopping stops',
  },
  {
    icon: 'all-inclusive',
    text:
      lang.value === 'de'
        ? 'Barzahlung bei Abholung, keine Vorkasse'
        : lang.value === 'fr'
          ? 'Paiement sur place, sans acompte'
          : 'Pay cash on pick-up, no prepayment',
  },
  {
    icon: 'on-time',
    text:
      lang.value === 'de'
        ? 'Kostenlose Stornierung bis 24h vorher'
        : lang.value === 'fr'
          ? 'Annulation gratuite jusqu’à 24h avant'
          : 'Free cancellation up to 24h before',
  },
]);

const splitItineraryStep = (step) => {
  const idx = step.indexOf(':');
  if (idx > 0 && idx <= 26) {
    return {
      time: step.slice(0, idx).trim(),
      body: step.slice(idx + 1).trim(),
    };
  }
  return { time: '', body: step };
};

const tourReviews = computed(() => {
  if (!tour.value) return [];
  return getReviewsForCategory(tour.value.category, 3);
});
</script>

<template>
  <div v-if="tour">
    <section class="page-hero">
      <div class="container">
        <div class="breadcrumbs">
          <RouterLink :to="localizePath('/')">Home</RouterLink>
          <span>/</span>
          <RouterLink :to="localizePath('/ausfluege')">{{ UI_COPY.nav.excursions[lang] }}</RouterLink>
          <span>/</span>
          <span>{{ tour.title[lang] }}</span>
        </div>
        <span class="horizon-rule horizon-rule--sun" style="margin-bottom: 16px" />
        <h1>{{ tour.title[lang] }}</h1>
        <div class="hero-trust-strip tabular" style="margin-top: 18px">
          <span class="hero-trust-item">
            <BrandIcon name="on-time" :size="18" />
            {{ tour.duration[lang] }}
          </span>
          <span class="hero-trust-item">
            <BrandIcon name="small-groups" :size="18" />
            {{ tour.group_type[lang] }}
          </span>
          <span class="hero-trust-item">
            <BrandIcon name="destination" :size="18" />
            {{ tour.pickup[lang] }}
          </span>
        </div>
      </div>
    </section>

    <section class="section">
      <div class="container">
        <div class="tour-detail-layout">
          <div style="display: grid; gap: 32px">
            <div style="position: relative; border-radius: var(--radius-lg); overflow: hidden; border: 1px solid var(--border-subtle); background: #041d26">
              <template v-if="tour.category === 'sea'">
                <video
                  ref="seaVideoRef"
                  src="/assets/videos/wowtour-red-sea-dolphins.mp4"
                  :poster="tour.image"
                  autoplay
                  muted
                  loop
                  playsinline
                  preload="metadata"
                  style="width: 100%; aspect-ratio: 16/9; object-fit: cover; display: block; filter: saturate(1.16) contrast(1.06) brightness(1.03)"
                />
                <div style="position: absolute; inset: 0; pointer-events: none; background: linear-gradient(180deg, rgba(4,29,38,0.18) 0%, transparent 35%, transparent 68%, rgba(4,29,38,0.45) 100%)" />
                <span style="position: absolute; top: 14px; left: 14px; display: inline-flex; align-items: center; gap: 6px; padding: 6px 12px; border-radius: 999px; background: rgba(15,79,76,0.78); backdrop-filter: blur(8px); color: #fff; font-size: 0.78rem; font-weight: 700; letter-spacing: 0.02em">
                  <span style="width: 7px; height: 7px; border-radius: 50%; background: #4ade80; box-shadow: 0 0 8px #4ade80" />
                  {{ lang === 'de' ? 'Echte Aufnahme · Rotes Meer' : lang === 'fr' ? 'Vidéo réelle · Mer Rouge' : 'Real Footage · Red Sea' }}
                </span>
                <button
                  type="button"
                  :aria-label="seaVideoPaused ? 'Play video' : 'Pause video'"
                  style="position: absolute; bottom: 14px; right: 14px; width: 38px; height: 38px; border-radius: 50%; border: 1px solid rgba(255,255,255,0.3); background: rgba(4,29,38,0.62); backdrop-filter: blur(8px); color: #fff; display: grid; place-items: center; cursor: pointer"
                  @click="toggleSeaVideo"
                >
                  <svg width="14" height="14" viewBox="0 0 14 14" fill="currentColor" aria-hidden="true">
                    <path v-if="seaVideoPaused" d="M3 1.5v11l9-5.5z" />
                    <path v-else d="M2.5 1.5h3v11h-3zM8.5 1.5h3v11h-3z" />
                  </svg>
                </button>
              </template>
              <img v-else :src="tour.image" :alt="tour.image_alt[lang]" style="width: 100%; aspect-ratio: 16/9; object-fit: cover; display: block" fetchpriority="high" decoding="async" />
            </div>

            <!-- AEO / GEO Quick Facts Box & Private vs. Group Comparison -->
            <aside class="drawer-inclusions" style="border-left: 4px solid var(--primary-600)">
              <p style="font-weight: 800; color: var(--nile-green); margin-bottom: 8px; font-size: 0.9rem; text-transform: uppercase; letter-spacing: 0.04em">
                {{ lang === 'de' ? 'Kurzüberblick · Auf einen Blick' : lang === 'fr' ? 'En un coup d’œil · Faits clés' : 'At a Glance · Quick Facts' }}
              </p>
              <dl style="display: grid; grid-template-columns: repeat(auto-fit, minmax(155px, 1fr)); gap: 10px; margin: 0 0 14px; font-size: 0.93rem">
                <div>
                  <dt style="color: var(--ink-muted); font-size: 0.8rem">{{ lang === 'de' ? 'Festpreis' : lang === 'fr' ? 'Tarif fixe' : 'Fixed Price' }}</dt>
                  <dd style="margin: 2px 0 0; font-weight: 800; color: var(--nile-green)">{{ UI_COPY.catalog.fromPrefix[lang] }} €{{ tour.price_eur }}</dd>
                </div>
                <div>
                  <dt style="color: var(--ink-muted); font-size: 0.8rem">{{ lang === 'de' ? 'Dauer' : lang === 'fr' ? 'Durée' : 'Duration' }}</dt>
                  <dd style="margin: 2px 0 0; font-weight: 700">{{ tour.duration[lang] }}</dd>
                </div>
                <div>
                  <dt style="color: var(--ink-muted); font-size: 0.8rem">{{ lang === 'de' ? 'Verkaufsstopps' : lang === 'fr' ? 'Arrêts shopping' : 'Shopping Stops' }}</dt>
                  <dd style="margin: 2px 0 0; font-weight: 700">{{ lang === 'de' ? '0 % (Garantiert keine)' : lang === 'fr' ? '0 % (Garanti sans)' : '0% (Guaranteed none)' }}</dd>
                </div>
                <div>
                  <dt style="color: var(--ink-muted); font-size: 0.8rem">{{ lang === 'de' ? 'Stornierung' : lang === 'fr' ? 'Annulation' : 'Cancellation' }}</dt>
                  <dd style="margin: 2px 0 0; font-weight: 700">{{ lang === 'de' ? 'Kostenlos bis 24h vorher' : lang === 'fr' ? 'Gratuite jusqu’à 24h avant' : 'Free up to 24h before' }}</dd>
                </div>
              </dl>
              <div style="overflow-x: auto">
                <table style="width: 100%; border-collapse: collapse; font-size: 0.88rem">
                  <thead>
                    <tr style="border-bottom: 1px solid var(--border-subtle); text-align: left">
                      <th style="padding: 6px 8px">{{ lang === 'de' ? 'Vergleich' : lang === 'fr' ? 'Comparaison' : 'Comparison' }}</th>
                      <th style="padding: 6px 8px; color: var(--nile-green)">Wow Tour (Privat)</th>
                      <th style="padding: 6px 8px; color: var(--ink-muted)">{{ lang === 'de' ? 'Massen-Busausflug' : lang === 'fr' ? 'Bus touristique classique' : 'Standard Group Bus' }}</th>
                    </tr>
                  </thead>
                  <tbody>
                    <tr style="border-bottom: 1px solid var(--border-subtle)">
                      <td style="padding: 6px 8px">{{ lang === 'de' ? 'Verkaufsstopps' : lang === 'fr' ? 'Arrêts shopping' : 'Shopping stops' }}</td>
                      <td style="padding: 6px 8px; font-weight: 700; color: var(--nile-green)">{{ lang === 'de' ? 'Keine (100 % Garantie)' : lang === 'fr' ? 'Aucun (garanti 100 %)' : 'None (100% guaranteed)' }}</td>
                      <td style="padding: 6px 8px; color: var(--ink-muted)">{{ lang === 'de' ? 'Oft 2–3 Stunden Umweg' : lang === 'fr' ? 'Souvent 2–3 h de détour' : 'Often 2–3 hrs detours' }}</td>
                    </tr>
                    <tr style="border-bottom: 1px solid var(--border-subtle)">
                      <td style="padding: 6px 8px">{{ lang === 'de' ? 'Hotel-Abholung' : lang === 'fr' ? 'Prise en charge' : 'Hotel pick-up' }}</td>
                      <td style="padding: 6px 8px; font-weight: 700; color: var(--nile-green)">{{ lang === 'de' ? 'Direkt, ohne Umwege' : lang === 'fr' ? 'Directe sans détour' : 'Direct, zero hotel-hopping' }}</td>
                      <td style="padding: 6px 8px; color: var(--ink-muted)">{{ lang === 'de' ? '45–90 Min. Hotelsammeln' : lang === 'fr' ? '45–90 min de ramassage' : '45–90 min bus collection' }}</td>
                    </tr>
                    <tr>
                      <td style="padding: 6px 8px">{{ lang === 'de' ? 'Bezahlung' : lang === 'fr' ? 'Paiement' : 'Payment' }}</td>
                      <td style="padding: 6px 8px; font-weight: 700; color: var(--nile-green)">{{ lang === 'de' ? 'Bar bei Abholung' : lang === 'fr' ? 'Espèces sur place' : 'Cash on pick-up' }}</td>
                      <td style="padding: 6px 8px; color: var(--ink-muted)">{{ lang === 'de' ? 'Vorkasse erforderlich' : lang === 'fr' ? 'Prépaiement obligatoire' : 'Prepayment required' }}</td>
                    </tr>
                  </tbody>
                </table>
              </div>
            </aside>

            <!-- 5 Core Trust Highlights Strip -->
            <div class="tour-trust-pillars">
              <div v-for="(item, idx) in trustHighlights" :key="idx" class="tour-trust-pillar">
                <span class="tour-trust-pillar-ico">
                  <BrandIcon :name="item.icon" :size="18" />
                </span>
                <span>{{ item.text }}</span>
              </div>
            </div>

            <!-- Detailed Overview -->
            <div class="tour-detail-card">
              <h2 class="tour-section-heading">
                {{ lang === 'de' ? 'Überblick & Besonderheiten' : lang === 'fr' ? 'Aperçu & points forts' : 'Overview & Highlights' }}
              </h2>
              <p style="font-size: 1.05rem; color: var(--ink-secondary); line-height: 1.7; margin: 0">
                {{ tourOverview }}
              </p>
            </div>

            <!-- Step-by-Step Timeline Itinerary -->
            <div class="tour-detail-card">
              <h2 class="tour-section-heading">
                {{ UI_COPY.drawer.itineraryTitle[lang] }}
              </h2>
              <ol class="itinerary-timeline">
                <li v-for="(step, idx) in tour.itinerary[lang]" :key="idx" class="itinerary-step">
                  <span class="itinerary-num tabular">{{ idx + 1 }}</span>
                  <div class="itinerary-step-content">
                    <span v-if="splitItineraryStep(step).time" class="itinerary-time-badge tabular">
                      {{ splitItineraryStep(step).time }}
                    </span>
                    <span style="color: var(--night-ink)">{{ splitItineraryStep(step).body }}</span>
                  </div>
                </li>
              </ol>
            </div>

            <!-- Official Tiered Price Per Person Table (Matching wow-tour.de) -->
            <div v-if="tourPriceTiers.length" class="tour-pricing-card">
              <div class="tour-pricing-head">
                <div>
                  <h2 class="tour-pricing-title">
                    {{ lang === 'de' ? 'Preise pro Person' : lang === 'fr' ? 'Tarifs par personne' : 'Price per person' }}
                  </h2>
                  <p class="tour-pricing-sub">
                    {{ tour.price_note[lang] }}
                  </p>
                </div>
                <span class="tour-best-price-seal">
                  {{ lang === 'de' ? 'BESTPREIS' : lang === 'fr' ? 'MEILLEUR PRIX' : 'BEST PRICE' }}
                </span>
              </div>

              <div class="tour-tiers-wrap">
                <table class="tour-tiers-table tabular">
                  <thead>
                    <tr>
                      <th>{{ lang === 'de' ? 'Gruppengröße / Option' : lang === 'fr' ? 'Taille du groupe / Option' : 'Group size / Option' }}</th>
                      <th style="text-align: right">{{ lang === 'de' ? 'Preis pro Person' : lang === 'fr' ? 'Prix par personne' : 'Price per person' }}</th>
                    </tr>
                  </thead>
                  <tbody>
                    <tr v-for="(tier, idx) in tourPriceTiers" :key="idx" :class="{ 'is-best': tier.highlight }">
                      <td>{{ tier.label?.[lang] || tier.label?.de }}</td>
                      <td class="tour-tier-price">
                        <template v-if="tier.price_eur">
                          €{{ tier.price_eur }}
                          <span v-if="tier.highlight" class="tour-tier-star" aria-label="Best price">★</span>
                        </template>
                        <template v-else>
                          {{ tier.price_text?.[lang] || tier.price_text?.de || 'WhatsApp' }}
                        </template>
                      </td>
                    </tr>
                  </tbody>
                </table>
              </div>

              <div v-if="tourChildPolicy && (tourChildPolicy.free || tourChildPolicy.half)" class="tour-child-badges">
                <span v-if="tourChildPolicy.free" class="tour-child-pill tour-child-pill--free">
                  {{ tourChildPolicy.free }}
                </span>
                <span v-if="tourChildPolicy.half" class="tour-child-pill tour-child-pill--half">
                  {{ tourChildPolicy.half }}
                </span>
              </div>

              <p v-if="tourPickupNote" class="tour-pickup-note">
                {{ tourPickupNote }}
              </p>

              <div class="tour-group-wa-row">
                <span>
                  {{
                    lang === 'de'
                      ? '1 Person oder mehr als 11 Personen?'
                      : lang === 'fr'
                        ? '1 personne ou plus de 11 personnes ?'
                        : '1 person or more than 11 guests?'
                  }}
                </span>
                <a
                  :href="tourWaGroupUrl"
                  target="_blank"
                  rel="noopener noreferrer"
                  class="tour-group-wa-btn"
                  @click="trackEvent('contact_whatsapp', { placement: 'tour_price_table' })"
                >
                  <BrandIcon name="whatsapp" :size="16" />
                  WhatsApp
                </a>
              </div>
            </div>

            <!-- Two-Column Side-by-Side Included vs Not Included -->
            <div class="tour-inc-exc-grid">
              <div class="tour-box tour-box--included">
                <div class="tour-box-head tour-box-head--included">
                  <BrandIcon name="all-inclusive" :size="18" />
                  <h3>{{ UI_COPY.drawer.includedTitle[lang] }}</h3>
                </div>
                <div class="tour-box-body">
                  <div v-for="(inc, idx) in tour.inclusions[lang]" :key="idx" class="drawer-check-row">
                    <span class="tour-check-mark tour-check-mark--yes" aria-hidden="true">✓</span>
                    <span>{{ inc }}</span>
                  </div>
                </div>
              </div>

              <div v-if="tourExclusions.length" class="tour-box tour-box--excluded">
                <div class="tour-box-head tour-box-head--excluded">
                  <BrandIcon name="close" :size="16" />
                  <h3>
                    {{ lang === 'de' ? 'Nicht inklusive' : lang === 'fr' ? 'Non inclus' : 'Not included' }}
                  </h3>
                </div>
                <div class="tour-box-body">
                  <div v-for="(exc, idx) in tourExclusions" :key="idx" class="drawer-check-row">
                    <span class="tour-check-mark tour-check-mark--no" aria-hidden="true">✕</span>
                    <span style="color: var(--ink-secondary)">{{ exc }}</span>
                  </div>
                </div>
              </div>
            </div>

            <!-- Good to Know Checklist -->
            <div v-if="tourGoodToKnow.length" class="tour-good-to-know">
              <h3 class="tour-gtk-title">
                <span aria-hidden="true">💡</span>
                {{ lang === 'de' ? 'Gut zu wissen & Mitzubringen' : lang === 'fr' ? 'Bon à savoir & à prévoir' : 'Good to know & what to bring' }}
              </h3>
              <ul class="tour-gtk-list">
                <li v-for="(tip, idx) in tourGoodToKnow" :key="idx">{{ tip }}</li>
              </ul>
            </div>
          </div>

          <aside class="tour-detail-sticky">
            <!-- Availability & Book CTA Card (Matches Client Design) -->
            <div class="avail-cta-card">
              <div class="avail-cta-price-col">
                <div class="avail-cta-price tabular">
                  <span class="avail-cta-from">{{ UI_COPY.catalog.fromPrefix[lang] }}</span>
                  <strong>{{ lang === 'de' ? `${tour.price_eur} €` : `€${tour.price_eur}` }}</strong>
                  <span class="avail-cta-per">{{ lang === 'de' ? 'pro Person' : lang === 'fr' ? 'par personne' : 'per person' }}</span>
                </div>
                <div class="avail-cta-note">
                  <span class="avail-cta-check" aria-hidden="true">✓</span>
                  <span>{{ tour.price_note[lang] }}</span>
                </div>
              </div>

              <div class="avail-cta-actions">
                <button type="button" class="avail-cta-btn" @click="bookingSheetOpen = true">
                  <span>
                    {{
                      lang === 'de'
                        ? 'Verfügbarkeit prüfen & buchen'
                        : lang === 'fr'
                          ? 'Vérifier la disponibilité & réserver'
                          : 'Check availability & book'
                    }}
                  </span>
                  <span class="avail-cta-chev" aria-hidden="true">›</span>
                </button>
                <a
                  :href="tourWaGroupUrl"
                  target="_blank"
                  rel="noopener noreferrer"
                  class="avail-wa-circle"
                  aria-label="WhatsApp"
                  @click="trackEvent('contact_whatsapp', { placement: 'tour_sticky_cta' })"
                >
                  <BrandIcon name="whatsapp" :size="22" />
                </a>
              </div>
            </div>

            <InquiryForm :tour="tour" :initial-item="tour.title[lang]" :unit-price-eur="tour.price_eur" compact />
          </aside>
        </div>
      </div>
    </section>

    <!-- Verified Guest Reviews Matching This Tour -->
    <section v-if="tourReviews.length" class="section section--testimonials">
      <div class="container">
        <div class="section-head">
          <div class="section-head-copy">
            <span class="horizon-rule" style="margin-bottom: 12px" />
            <h2>
              {{
                lang === 'de'
                  ? 'Echte Erfahrungen unserer Gäste'
                  : lang === 'fr'
                    ? 'Avis vérifiés de nos voyageurs'
                    : 'Verified Guest Reviews'
              }}
            </h2>
            <p class="section-sub">
              {{
                lang === 'de'
                  ? '5,0 ★ auf Google (171) · 100 % auf Facebook (407) · 4,9 ★ auf TripAdvisor'
                  : lang === 'fr'
                    ? '5,0 ★ sur Google (171) · 100 % sur Facebook (407) · 4,9 ★ sur TripAdvisor'
                    : '5.0 ★ on Google (171) · 100% on Facebook (407) · 4.9 ★ on TripAdvisor'
              }}
            </p>
          </div>
          <RouterLink :to="localizePath('/gaestebuch')" class="btn btn-outline">
            {{
              lang === 'de'
                ? `Alle ${siteStore.reviewProfiles.totalCount}+ Bewertungen`
                : lang === 'fr'
                  ? `Tous les ${siteStore.reviewProfiles.totalCount}+ avis`
                  : `All ${siteStore.reviewProfiles.totalCount}+ Reviews`
            }}
          </RouterLink>
        </div>

        <div class="reviews-grid">
          <article v-for="rev in tourReviews" :key="rev.id" class="review-card">
            <div>
              <div class="review-card-top" style="margin-bottom: 12px">
                <span class="platform-badge" :class="`platform-badge--${(rev.platform || 'google').toLowerCase()}`">
                  {{ rev.platform }} ✓
                </span>
                <div class="review-stars" aria-label="5 out of 5 stars">
                  <span v-for="n in 5" :key="n" class="star-glyph">★</span>
                </div>
              </div>
              <div class="review-tour-chip">{{ rev.tour_name[lang] }}</div>
              <p class="review-quote">„{{ rev.quote[lang] }}“</p>
            </div>

            <div class="review-footer">
              <span class="review-avatar-badge">{{ rev.author.charAt(0) }}</span>
              <div>
                <div class="review-author">{{ rev.author }}</div>
                <div class="review-meta">{{ rev.origin[lang] }}</div>
              </div>
            </div>
          </article>
        </div>
      </div>
    </section>

    <section v-if="relatedTours.length" class="section section--sand-light">
      <div class="container">
        <div class="section-head">
          <div class="section-head-copy">
            <span class="horizon-rule" />
            <h2>
              {{
                lang === 'de'
                  ? `Weitere Ausflüge: ${CATEGORY_LABELS[tour.category]?.de}`
                  : lang === 'fr'
                    ? `Autres excursions : ${CATEGORY_LABELS[tour.category]?.fr}`
                    : `More in ${CATEGORY_LABELS[tour.category]?.en}`
              }}
            </h2>
          </div>
        </div>

        <div class="tours-grid">
          <article
            v-for="rel in relatedTours"
            :key="rel.slug"
            class="tour-card"
            style="cursor: pointer"
            @click="router.push(localizePath(`/ausfluege/${rel.slug}`))"
          >
            <div class="tour-media">
              <img :src="rel.image" :alt="rel.image_alt[lang]" loading="lazy" decoding="async" />
              <span class="tour-badge">{{ rel.badge[lang] }}</span>
            </div>
            <div class="tour-body">
              <h3 class="tour-title">{{ rel.title[lang] }}</h3>
              <p class="tour-summary">{{ rel.summary[lang] }}</p>
              <div class="tour-footer">
                <div class="tour-price-value tabular">
                  {{ UI_COPY.catalog.fromPrefix[lang] }} €{{ rel.price_eur }}
                </div>
                <RouterLink :to="localizePath(`/ausfluege/${rel.slug}`)" class="btn btn-nile" @click.stop>
                  {{ UI_COPY.catalog.detailsBtn[lang] }}
                </RouterLink>
              </div>
            </div>
          </article>
        </div>
      </div>
    </section>

    <!-- Native Mobile Sticky Booking Action Bar (< 768px) -->
    <div class="mobile-book-bar">
      <div class="mobile-book-price">
        <span class="mobile-book-from">{{ UI_COPY.catalog.fromPrefix[lang] }}</span>
        <strong class="tabular">€{{ tour.price_eur }}</strong>
        <span class="mobile-book-note">{{ tour.price_note[lang] }}</span>
      </div>
      <button type="button" class="avail-cta-btn avail-cta-btn--sm" @click="bookingSheetOpen = true">
        <span>
          {{
            lang === 'de'
              ? 'Verfügbarkeit prüfen & buchen'
              : lang === 'fr'
                ? 'Vérifier & réserver'
                : 'Check availability & book'
          }}
        </span>
        <span class="avail-cta-chev" aria-hidden="true">›</span>
      </button>
    </div>

    <!-- Native Mobile Booking Bottom Sheet -->
    <Teleport to="body">
      <div
        class="app-sheet-backdrop"
        :class="{ 'is-open': bookingSheetOpen }"
        :aria-hidden="!bookingSheetOpen"
        @click.self="bookingSheetOpen = false"
      >
        <div class="app-sheet app-sheet--booking" role="dialog" aria-modal="true" :aria-label="tour.title[lang]">
          <div class="app-sheet-handle-wrap" @click="bookingSheetOpen = false">
            <span class="app-sheet-handle" />
          </div>
          <div class="app-sheet-header">
            <div>
              <div class="app-sheet-title">{{ tour.title[lang] }}</div>
            </div>
            <button type="button" class="app-sheet-close" :aria-label="lang === 'fr' ? 'Fermer' : 'Close'" @click="bookingSheetOpen = false">
              <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round">
                <path d="M18 6 6 18M6 6l12 12" />
              </svg>
            </button>
          </div>
          <div class="app-sheet-booking-body">
            <InquiryForm :tour="tour" :initial-item="tour.title[lang]" :unit-price-eur="tour.price_eur" compact hide-header />
          </div>
        </div>
      </div>
    </Teleport>
  </div>

  <div v-else class="container section">
    <div class="loading-banner">
      {{ siteStore.loading ? UI_COPY.catalog.loading[lang] : 'Tour nicht gefunden.' }}
    </div>
  </div>
</template>
