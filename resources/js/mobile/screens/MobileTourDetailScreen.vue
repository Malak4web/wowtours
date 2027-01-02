<script setup>
import { computed, onUnmounted, ref, watch } from 'vue';
import { RouterLink, useRoute, useRouter } from 'vue-router';
import BrandIcon from '../../components/BrandIcon.vue';
import InquiryForm from '../../components/InquiryForm.vue';
import { CATEGORY_LABELS, buildWhatsAppUrl, getReviewsForCategory, lang, localizePath, siteStore } from '../../store/siteStore';
import { UI_COPY } from '../../data/uiCopy';
import { trackEvent } from '../../utils/tracking';

const route = useRoute();
const router = useRouter();
const activeTab = ref('overview'); // overview | included | itinerary
const bookingOpen = ref(false);

const tour = computed(() => siteStore.tours.find((t) => t.slug === route.params.slug));

const tourOverview = computed(() => {
  if (!tour.value) return '';
  return tour.value.overview?.[lang.value] || tour.value.overview?.de || tour.value.summary?.[lang.value] || tour.value.summary?.de || '';
});

const tourPriceTiers = computed(() => tour.value?.price_tiers || []);

const tourExclusions = computed(() => {
  if (!tour.value) return [];
  const dbExc = tour.value.exclusions?.[lang.value] || tour.value.exclusions?.de;
  return Array.isArray(dbExc) ? dbExc : [];
});

const tourGoodToKnow = computed(() => {
  if (!tour.value) return [];
  const dbGtk = tour.value.good_to_know?.[lang.value] || tour.value.good_to_know?.de;
  return Array.isArray(dbGtk) ? dbGtk : [];
});

const tourChildPolicy = computed(() => {
  const cp = tour.value?.child_policy;
  if (!cp) return null;
  return {
    free: cp.free_label?.[lang.value] || cp.free_label?.de || '',
    half: cp.half_label?.[lang.value] || cp.half_label?.de || '',
  };
});

const tourPickupNote = computed(() => tour.value?.pickup_note?.[lang.value] || tour.value?.pickup_note?.de || '');

const relatedTours = computed(() => {
  if (!tour.value) return [];
  return siteStore.tours
    .filter((t) => t.category === tour.value.category && t.slug !== tour.value.slug)
    .slice(0, 4);
});

const tourReviews = computed(() => {
  if (!tour.value) return [];
  return getReviewsForCategory(tour.value.category, 3);
});

watch(tour, (val) => {
  activeTab.value = 'overview';
  if (!val) return;
  trackEvent('view_item', {
    currency: 'EUR',
    value: val.price_eur,
    items: [{ item_id: val.slug, item_name: val.title.de, item_category: val.category, price: val.price_eur }],
  });
}, { immediate: true });

watch(bookingOpen, (val) => {
  document.body.style.overflow = val ? 'hidden' : '';
});

onUnmounted(() => {
  document.body.style.overflow = '';
});

const tourWaUrl = computed(() => {
  if (!tour.value) return buildWhatsAppUrl('', 'eg');
  const title = tour.value.title?.[lang.value] || tour.value.title?.de || '';
  const msg =
    lang.value === 'en'
      ? `Hello Wow Tour team, I am interested in "${title}". Could you please send me details & availability?`
      : lang.value === 'fr'
        ? `Bonjour l’équipe Wow Tour, je suis intéressé(e) par « ${title} ». Pouvez-vous m’envoyer les disponibilités ?`
        : `Hallo liebes Wow Tour Team, ich interessiere mich für „${title}“. Können Sie mir bitte ein Angebot senden?`;
  return buildWhatsAppUrl(msg, 'eg', lang.value);
});

const goBack = () => {
  if (window.history.length > 1) router.back();
  else router.push('/ausfluege');
};
</script>

<template>
  <div v-if="tour" class="ma-detail">
    <!-- Edge-to-Edge Hero Image or Real Red Sea Video with Floating Glass Controls -->
    <div class="ma-detail-hero">
      <video
        v-if="tour.category === 'sea'"
        src="/assets/videos/wowtour-red-sea-dolphins.mp4"
        :poster="tour.image"
        autoplay
        muted
        loop
        playsinline
        preload="metadata"
        class="ma-detail-hero-img"
        style="filter: saturate(1.16) contrast(1.06) brightness(1.03)"
      />
      <img v-else :src="tour.image" :alt="tour.title[lang]" class="ma-detail-hero-img" />
      <div class="ma-detail-hero-scrim" />

      <div class="ma-detail-float-bar">
        <button type="button" class="ma-float-circle" :aria-label="lang === 'fr' ? 'Retour' : 'Back'" @click="goBack">
          <svg class="ma-rtl-flip" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round">
            <path d="m15 18-6-6 6-6" />
          </svg>
        </button>

        <a
          :href="tourWaUrl"
          target="_blank"
          rel="noopener noreferrer"
          class="ma-float-circle ma-float-circle--wa"
          aria-label="WhatsApp"
          @click="trackEvent('contact_whatsapp', { placement: 'mobile_tour_hero' })"
        >
          <BrandIcon name="whatsapp" :size="20" />
        </a>
      </div>

      <span class="ma-detail-hero-badge">{{ tour.badge[lang] }}</span>
    </div>

    <!-- Overlapping Rounded Native Content Sheet -->
    <div class="ma-detail-sheet">
      <h1 class="ma-detail-title">{{ tour.title[lang] }}</h1>

      <div class="ma-spec-pills">
        <span class="ma-spec-pill">
          <BrandIcon name="on-time" :size="15" />
          {{ tour.duration[lang] }}
        </span>
        <span class="ma-spec-pill">
          <BrandIcon name="small-groups" :size="15" />
          {{ tour.group_type[lang] }}
        </span>
        <span class="ma-spec-pill">
          <BrandIcon name="destination" :size="15" />
          {{ tour.pickup[lang] }}
        </span>
      </div>

      <!-- Native 3-Tab Segmented Switcher -->
      <div class="ma-seg-3" role="tablist">
        <button type="button" role="tab" :aria-selected="activeTab === 'overview'" class="ma-seg-btn" @click="activeTab = 'overview'">
          {{ lang === 'de' ? 'Überblick' : lang === 'fr' ? 'Aperçu' : 'Overview' }}
        </button>
        <button type="button" role="tab" :aria-selected="activeTab === 'included'" class="ma-seg-btn" @click="activeTab = 'included'">
          {{ lang === 'de' ? 'Inklusive' : lang === 'fr' ? 'Inclus' : 'Included' }}
        </button>
        <button type="button" role="tab" :aria-selected="activeTab === 'itinerary'" class="ma-seg-btn" @click="activeTab = 'itinerary'">
          {{ lang === 'de' ? 'Ablauf' : lang === 'fr' ? 'Programme' : 'Itinerary' }}
        </button>
      </div>

      <div v-if="activeTab === 'overview'" class="ma-tab-pane">
        <p class="ma-detail-prose">{{ tourOverview }}</p>
        <div class="ma-guarantee-box">
          <BrandIcon name="no-shopping" :size="18" />
          <span>
            {{
              lang === 'de'
                ? 'Garantiert 0 Verkaufsstopps · Barzahlung erst bei Abholung · Kostenlos stornierbar (24h)'
                : lang === 'fr'
                  ? 'Garanti 0 arrêt commercial · Paiement en espèces sur place · Annulation gratuite (24h)'
                  : 'Guaranteed 0 shopping stops · Pay cash upon pick-up · Free cancellation (24h)'
            }}
          </span>
        </div>

        <!-- Mobile Tiered Price Table -->
        <div v-if="tourPriceTiers.length" class="ma-tiers-card">
          <div class="ma-tiers-head">
            <strong>{{ lang === 'de' ? 'Preise pro Person' : lang === 'fr' ? 'Tarifs par personne' : 'Price per person' }}</strong>
            <span class="ma-tiers-badge">{{ lang === 'de' ? 'Bestpreis' : lang === 'fr' ? 'Meilleur prix' : 'Best price' }}</span>
          </div>
          <div class="ma-tiers-list tabular">
            <div v-for="(tier, idx) in tourPriceTiers" :key="idx" class="ma-tier-row" :class="{ 'is-best': tier.highlight }">
              <span>{{ tier.label?.[lang] || tier.label?.de }}</span>
              <strong>
                <template v-if="tier.price_eur">€{{ tier.price_eur }}<span v-if="tier.highlight"> ★</span></template>
                <template v-else>{{ tier.price_text?.[lang] || tier.price_text?.de || 'WhatsApp' }}</template>
              </strong>
            </div>
          </div>
          <div v-if="tourChildPolicy && (tourChildPolicy.free || tourChildPolicy.half)" class="ma-child-row">
            <span v-if="tourChildPolicy.free" class="ma-child-pill ma-child-pill--free">{{ tourChildPolicy.free }}</span>
            <span v-if="tourChildPolicy.half" class="ma-child-pill ma-child-pill--half">{{ tourChildPolicy.half }}</span>
          </div>
          <p v-if="tourPickupNote" class="ma-pickup-note">{{ tourPickupNote }}</p>
        </div>

        <!-- Mobile Good to Know -->
        <div v-if="tourGoodToKnow.length" class="ma-gtk-box">
          <div class="ma-gtk-head">
            💡 {{ lang === 'de' ? 'Gut zu wissen' : lang === 'fr' ? 'Bon à savoir' : 'Good to know' }}
          </div>
          <ul class="ma-gtk-list">
            <li v-for="(tip, idx) in tourGoodToKnow" :key="idx">{{ tip }}</li>
          </ul>
        </div>
      </div>

      <div v-else-if="activeTab === 'included'" class="ma-tab-pane">
        <div v-for="(inc, idx) in tour.inclusions[lang]" :key="idx" class="ma-check-item">
          <span class="ma-check-ico"><BrandIcon name="all-inclusive" :size="17" /></span>
          <span>{{ inc }}</span>
        </div>
        <div v-if="tourExclusions.length" style="margin-top: 16px; padding-top: 14px; border-top: 1px solid rgba(32, 22, 19, 0.08)">
          <div style="font-size: 0.84rem; font-weight: 800; color: var(--mocha-700); margin-bottom: 8px">
            {{ lang === 'de' ? 'Nicht inklusive' : lang === 'fr' ? 'Non inclus' : 'Not Included' }}
          </div>
          <div v-for="(exc, idx) in tourExclusions" :key="idx" class="ma-check-item" style="color: var(--mocha-600)">
            <span style="width: 17px; text-align: center; flex-shrink: 0" aria-hidden="true">–</span>
            <span>{{ exc }}</span>
          </div>
        </div>
      </div>

      <div v-else class="ma-tab-pane">
        <ol class="ma-timeline">
          <li v-for="(step, idx) in tour.itinerary[lang]" :key="idx" class="ma-timeline-row">
            <span class="ma-timeline-dot tabular">{{ idx + 1 }}</span>
            <span>{{ step }}</span>
          </li>
        </ol>
      </div>

      <!-- Verified Guest Reviews for This Experience -->
      <div v-if="tourReviews.length" class="ma-detail-related">
        <div class="ma-sec-head" style="padding-inline: 0; margin-bottom: 10px">
          <h2 class="ma-sec-title">
            {{ lang === 'de' ? '5,0 ★ Gästestimmen' : lang === 'fr' ? '5,0 ★ Avis clients' : '5.0 ★ Guest Reviews' }}
          </h2>
          <RouterLink to="/gaestebuch" class="ma-sec-link">
            {{ siteStore.reviewProfiles.totalCount }}+ ↗
          </RouterLink>
        </div>
        <div class="ma-deck ma-deck--flush">
          <article v-for="rev in tourReviews" :key="rev.id" class="ma-rev-card">
            <div class="ma-rev-head">
              <span class="ma-rev-stars">★★★★★</span>
              <span class="platform-badge" :class="`platform-badge--${(rev.platform || 'google').toLowerCase()}`">
                {{ rev.platform }} ✓
              </span>
            </div>
            <p class="ma-rev-quote">„{{ rev.quote[lang] }}“</p>
            <div class="ma-rev-foot">
              <span class="ma-rev-av">{{ rev.author.charAt(0) }}</span>
              <div>
                <div class="ma-rev-name">{{ rev.author }}</div>
                <div class="ma-rev-loc">{{ rev.origin[lang] }}</div>
              </div>
            </div>
          </article>
        </div>
      </div>

      <!-- Related Tours Mini-Deck -->
      <div v-if="relatedTours.length" class="ma-detail-related">
        <h2 class="ma-sec-title" style="margin-bottom: 12px">
          {{ lang === 'de' ? `Ähnliche Touren` : lang === 'fr' ? 'Excursions similaires' : 'Similar Tours' }}
        </h2>
        <div class="ma-deck ma-deck--flush">
          <RouterLink v-for="rel in relatedTours" :key="rel.slug" :to="`/ausfluege/${rel.slug}`" class="ma-mini-tour">
            <img :src="rel.image" :alt="rel.title[lang]" loading="lazy" />
            <span class="ma-mini-tour-price tabular">€{{ rel.price_eur }}</span>
            <span class="ma-mini-tour-name">{{ rel.title[lang] }}</span>
          </RouterLink>
        </div>
      </div>
    </div>

    <!-- Dedicated Fixed Bottom Booking Dock (Matches Client Availability CTA) -->
    <div class="ma-book-dock">
      <div class="ma-book-dock-price">
        <span class="ma-book-dock-lbl">{{ UI_COPY.catalog.fromPrefix[lang] }}</span>
        <strong class="tabular">{{ lang === 'de' ? `${tour.price_eur} €` : `€${tour.price_eur}` }}</strong>
        <span class="ma-book-dock-note">{{ tour.price_note[lang] }}</span>
      </div>
      <div class="ma-book-dock-actions">
        <button type="button" class="ma-book-dock-cta ma-book-dock-cta--green" @click="bookingOpen = true">
          <span>
            {{
              lang === 'de'
                ? 'Verfügbarkeit prüfen & buchen'
                : lang === 'fr'
                  ? 'Vérifier & réserver'
                  : 'Check availability & book'
            }}
          </span>
          <span aria-hidden="true">›</span>
        </button>
        <a
          :href="tourWaUrl"
          target="_blank"
          rel="noopener noreferrer"
          class="ma-book-wa-circle"
          aria-label="WhatsApp"
          @click="trackEvent('contact_whatsapp', { placement: 'mobile_book_dock' })"
        >
          <BrandIcon name="whatsapp" :size="20" />
        </a>
      </div>
    </div>

    <!-- Native Booking Bottom Sheet -->
    <Teleport to="body">
      <div class="app-sheet-backdrop" :class="{ 'is-open': bookingOpen }" :aria-hidden="!bookingOpen" @click.self="bookingOpen = false">
        <div class="app-sheet" role="dialog" aria-modal="true" :aria-label="tour.title[lang]">
          <div class="app-sheet-handle-wrap" @click="bookingOpen = false"><span class="app-sheet-handle" /></div>
          <div class="app-sheet-header">
            <div>
              <div class="app-sheet-title">{{ tour.title[lang] }}</div>
            </div>
            <button type="button" class="app-sheet-close" aria-label="Close" @click="bookingOpen = false">×</button>
          </div>
          <div class="app-sheet-booking-body">
            <InquiryForm :tour="tour" :initial-item="tour.title[lang]" :unit-price-eur="tour.price_eur" compact hide-header />
          </div>
        </div>
      </div>
    </Teleport>
  </div>

  <div v-else class="ma-pad" style="padding-top: 80px; text-align: center">
    {{ siteStore.loading ? UI_COPY.catalog.loading[lang] : 'Tour nicht gefunden.' }}
  </div>
</template>
