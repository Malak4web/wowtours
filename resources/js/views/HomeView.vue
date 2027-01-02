<script setup>
import { computed, onBeforeUnmount, onMounted, ref, watch } from 'vue';
import { RouterLink, useRouter } from 'vue-router';
import BrandIcon from '../components/BrandIcon.vue';
import LivingSky from '../components/LivingSky.vue';
import RegionShowcase from '../components/RegionShowcase.vue';
import { CATEGORY_LABELS, buildWhatsAppUrl, getReviewTourLink, lang, localizePath, matchesTourCategory, siteStore } from '../store/siteStore';
import { UI_COPY } from '../data/uiCopy';

const router = useRouter();
const openFaq = ref('faq-shopping');

const heroSlides = [
  {
    image: '/assets/images/w/WowTour-live-giza-group.webp?v=20270102b',
    palette: 'dawn',
    line1: {
      de: 'Ägypten erleben,',
      en: 'Experience Egypt,',
      fr: 'Vivez l’Égypte,',
    },
    line2: {
      de: 'als Gast, nicht Kunde.',
      en: 'as a guest, not a customer.',
      fr: 'en hôte, pas en client.',
    },
  },
  {
    image: '/assets/images/w/WowTour-live-giza-welcome.webp?v=20270102b',
    palette: 'gold',
    line1: { de: 'Kairo, Luxor & Abu Simbel', en: 'Cairo, Luxor & Abu Simbel', fr: 'Le Caire, Louxor & Abou Simbel' },
    line2: {
      de: 'Privat, ruhig & ohne Verkaufsstopps.',
      en: 'Private, calm & zero shopping stops.',
      fr: 'Privé, serein & sans arrêt shopping.',
    },
  },
  {
    image: '/assets/images/w/WowTour-live-sphinx-welcome.webp?v=20270102b',
    palette: 'reef',
    line1: { de: 'Rotes Meer & Wüstensafari', en: 'Red Sea & Desert Safaris', fr: 'Mer Rouge & safaris dans le désert' },
    line2: {
      de: 'Ab Hurghada, El Gouna, Makadi & Marsa Alam.',
      en: 'From Hurghada, El Gouna, Makadi & Marsa Alam.',
      fr: 'Depuis Hurghada, El Gouna, Makadi & Marsa Alam.',
    },
  },
];

const liveGalleryPhotos = [
  {
    src: '/assets/images/w/WowTour-live-giza-welcome.webp?v=20270102b',
    caption: { de: 'Pyramiden von Gizeh · Echte Gäste', en: 'Giza Pyramids · Real Guests', fr: 'Pyramides de Gizeh · Vrais voyageurs' },
  },
  {
    src: '/assets/images/w/WowTour-live-sphinx-welcome.webp?v=20270102b',
    caption: { de: 'Große Sphinx von Gizeh', en: 'Great Sphinx of Giza', fr: 'Grand Sphinx de Gizeh' },
  },
  {
    src: '/assets/images/w/WowTour-live-gem-museum.webp?v=20270102b',
    caption: { de: 'Grand Egyptian Museum (GEM)', en: 'Grand Egyptian Museum (GEM)', fr: 'Grand Musée Égyptien (GEM)' },
  },
  {
    src: '/assets/images/w/WowTour-live-saqqara-pyramid.webp?v=20270102b',
    caption: { de: 'Stufenpyramide von Sakkara', en: 'Step Pyramid of Saqqara', fr: 'Pyramide à degrés de Saqqarah' },
  },
  {
    src: '/assets/images/w/WowTour-live-giza-family.webp?v=20270102b',
    caption: { de: 'Familien-Privattour Kairo', en: 'Private Family Cairo Tour', fr: 'Visite privée en famille au Caire' },
  },
  {
    src: '/assets/images/w/WowTour-live-giza-wall.webp?v=20270102b',
    caption: { de: 'Panorama-Punkt Gizeh', en: 'Giza Panorama Point', fr: 'Point panoramique de Gizeh' },
  },
];

const SLIDE_DURATION = 6500;
const slideIdx = ref(0);
const activeCat = ref('all');
const heroImages = heroSlides.map((slide) => slide.image);
const paused = ref(window.matchMedia('(prefers-reduced-motion: reduce)').matches);
const tabHidden = ref(typeof document !== 'undefined' ? document.hidden : false);

let slideTimer = null;

const clearSlideTimer = () => {
  if (slideTimer !== null) {
    clearTimeout(slideTimer);
    slideTimer = null;
  }
};

const scheduleNextSlide = () => {
  clearSlideTimer();
  if (paused.value || tabHidden.value) return;
  slideTimer = setTimeout(() => {
    slideIdx.value = (slideIdx.value + 1) % heroSlides.length;
  }, SLIDE_DURATION);
};

const selectSlide = (index) => {
  slideIdx.value = index;
  scheduleNextSlide();
};

const onVisibilityChange = () => {
  tabHidden.value = document.hidden;
};

watch([slideIdx, paused, tabHidden], scheduleNextSlide, { immediate: true });

onMounted(() => {
  document.addEventListener('visibilitychange', onVisibilityChange);
});

onBeforeUnmount(() => {
  clearSlideTimer();
  document.removeEventListener('visibilitychange', onVisibilityChange);
});

const displayedTours = computed(() => {
  if (activeCat.value === 'all') {
    const picks = [
      'privater-ausflug-kairo',
      'privater-ausflug-luxor',
      'paradise-insel-schnorchel-tour',
      'quad-tour-vormittag-nachmittag',
      '3-tage-kairo-weisse-wueste',
    ];
    const map = new Map(siteStore.tours.map((t) => [t.slug, t]));
    const selected = picks.map((s) => map.get(s)).filter(Boolean);
    return selected.length ? selected : siteStore.tours.slice(0, 5);
  }
  return siteStore.tours.filter((t) => matchesTourCategory(t, activeCat.value)).slice(0, 6);
});

const tipGuides = computed(() => siteStore.guides.filter((g) => g.type === 'tip').slice(0, 3));
</script>

<template>
  <div>
    <!-- 1. Full-Bleed Auto-Rotating Hero Carousel + Floating Hospitality Card -->
    <section class="hero">
      <LivingSky :palette="heroSlides[slideIdx].palette" :images="heroImages" :active="slideIdx" />

      <div class="container hero-content">
        <div class="hero-grid">
          <div style="max-width: 660px">

            <h1 class="hero-title">
              <span
                v-for="(slide, i) in heroSlides"
                :key="i"
                class="hero-title-slide"
                :class="{ 'is-active': slideIdx === i }"
                :aria-hidden="slideIdx !== i"
              >
                <span class="hero-line"><span>{{ slide.line1[lang] }}</span></span>
                <span class="hero-line hero-line--accent"><span>{{ slide.line2[lang] }}</span></span>
              </span>
            </h1>

            <p class="hero-lead">{{ UI_COPY.hero.lead[lang] }}</p>

            <div class="hero-actions">
              <RouterLink :to="localizePath('/ausfluege')" class="btn btn-sun">
                {{ lang === 'de' ? 'Alle Ausflüge entdecken' : lang === 'fr' ? 'Découvrir nos excursions' : 'Explore all excursions' }}
              </RouterLink>
              <RouterLink :to="localizePath('/kontakt')" class="btn btn-ghost-light">
                {{ UI_COPY.hero.ctaPrimary[lang] }}
              </RouterLink>
            </div>

            <div class="hero-trust-strip tabular">
              <RouterLink :to="localizePath('/gaestebuch')" class="hero-trust-item" style="text-decoration: none">
                <span class="hero-trust-dot" />
                {{
                  lang === 'de'
                    ? `5,0 ★ (${siteStore.reviewProfiles.totalCount}+ Bewertungen)`
                    : lang === 'fr'
                      ? `5,0 ★ (${siteStore.reviewProfiles.totalCount}+ avis vérifiés)`
                      : `5.0 ★ (${siteStore.reviewProfiles.totalCount}+ verified reviews)`
                }}
              </RouterLink>
              <RouterLink :to="localizePath('/gaestebuch')" class="hero-trust-item" style="text-decoration: none">
                <span class="hero-trust-dot" />
                {{ UI_COPY.hero.trust1[lang] }}
              </RouterLink>
              <a
                :href="siteStore.reviewProfiles.tripadvisor.url"
                target="_blank"
                rel="noopener noreferrer"
                class="hero-trust-item"
                style="text-decoration: none"
              >
                <span class="hero-trust-dot" />
                4,9 ★ TripAdvisor ({{ siteStore.reviewProfiles.tripadvisor.count }}) ↗
              </a>
            </div>
          </div>

          <aside class="hero-founder-card">
            <img
              src="/assets/images/w/WowTour-live-giza-panorama.webp?v=20270102b"
              alt="Echte Wow Tour Gäste an den Pyramiden von Gizeh — We do with love"
              class="hero-founder-avatar"
            />
            <div>
              <p class="hero-founder-quote">{{ UI_COPY.hero.cardQuote[lang] }}</p>
              <p class="hero-founder-name">{{ UI_COPY.hero.cardSignature[lang] }}</p>
            </div>
          </aside>
        </div>
      </div>

      <div class="container hero-progress">
        <button
          v-for="(slide, i) in heroSlides"
          :key="i"
          type="button"
          class="hero-tick"
          :aria-label="slide.line1[lang]"
          :aria-current="slideIdx === i"
          @click="selectSlide(i)"
        >
          <span
            v-if="slideIdx === i"
            class="hero-tick-fill"
            :style="paused || tabHidden ? { animationPlayState: 'paused' } : undefined"
          />
        </button>
        <button type="button" class="hero-pause" :aria-label="paused ? 'Play' : 'Pause'" @click="paused = !paused">
          <svg width="14" height="14" viewBox="0 0 14 14" fill="currentColor" aria-hidden="true">
            <path v-if="paused" d="M3 1.5v11l9-5.5z" />
            <path v-else d="M2.5 1.5h3v11h-3zM8.5 1.5h3v11h-3z" />
          </svg>
        </button>
      </div>
    </section>

    <!-- 2. Overlapping Floating 5-Card Quick-Links Bar (Dithar Signature) -->
    <section class="quick-links-wrap" aria-label="Quick navigation">
      <div class="container">
        <div class="quick-links-grid">
          <RouterLink :to="localizePath('/ausfluege')" class="quick-card">
            <span class="quick-tile quick-tile--teal-orange">
              <BrandIcon name="compass" :size="26" animate="compass" />
            </span>
            <div>
              <div class="quick-card-title">{{ UI_COPY.nav.excursions[lang] }}</div>
              <div class="quick-card-sub">{{ lang === 'de' ? 'Privat & individuell' : lang === 'fr' ? 'Privé & sur mesure' : 'Private & tailored' }}</div>
            </div>
          </RouterLink>

          <RouterLink :to="localizePath('/regionen')" class="quick-card">
            <span class="quick-tile quick-tile--azure">
              <BrandIcon name="destination" :size="26" animate="pin" />
            </span>
            <div>
              <div class="quick-card-title">{{ lang === 'de' ? '9 Regionen' : lang === 'fr' ? '9 régions' : '9 Regions' }}</div>
              <div class="quick-card-sub">Hurghada – Marsa Alam</div>
            </div>
          </RouterLink>

          <RouterLink :to="localizePath('/flughafentransfer')" class="quick-card">
            <span class="quick-tile quick-tile--mocha-orange">
              <BrandIcon name="pickup" :size="26" animate="float" />
            </span>
            <div>
              <div class="quick-card-title">{{ UI_COPY.nav.transfers[lang] }}</div>
              <div class="quick-card-sub">
                {{ lang === 'de' ? 'ab €15 privat' : lang === 'fr' ? 'dès 15 € privé' : 'from €15 private' }}
              </div>
            </div>
          </RouterLink>

          <RouterLink :to="localizePath('/preisliste')" class="quick-card">
            <span class="quick-tile quick-tile--orange-mocha">
              <BrandIcon name="all-inclusive" :size="26" animate="breathe" />
            </span>
            <div>
              <div class="quick-card-title">{{ lang === 'de' ? 'Preisliste' : lang === 'fr' ? 'Tarifs' : 'Price List' }}</div>
              <div class="quick-card-sub">{{ lang === 'de' ? 'Festpreise' : lang === 'fr' ? 'Prix fixes' : 'Fixed prices' }}</div>
            </div>
          </RouterLink>

          <RouterLink :to="localizePath('/kontakt')" class="quick-card">
            <span class="quick-tile quick-tile--teal-azure">
              <BrandIcon name="whatsapp" :size="26" animate="sway" />
            </span>
            <div>
              <div class="quick-card-title">{{ lang === 'de' ? 'Kontakt 24/7' : lang === 'fr' ? 'Contact 24/7' : 'Contact 24/7' }}</div>
              <div class="quick-card-sub">WhatsApp &amp; Mail</div>
            </div>
          </RouterLink>
        </div>
      </div>
    </section>

    <!-- 3. Curated Excursions with Editorial Featured Card + Live Category Tabs -->
    <section class="section">
      <div class="container">
        <div class="section-head">
          <div class="section-head-copy">
            <span class="horizon-rule" style="margin-bottom: 14px" />
            <div style="display: flex; align-items: center; gap: 14px">
              <span class="section-badge-icon">
                <BrandIcon name="compass" :size="20" animate="compass" />
              </span>
              <h2>{{ UI_COPY.catalog.heading[lang] }}</h2>
            </div>
            <p class="section-sub">{{ UI_COPY.catalog.sub[lang] }}</p>
          </div>
          <div style="display: flex; gap: 12px; flex-wrap: wrap">
            <RouterLink :to="localizePath('/ausfluege')" class="btn btn-nile">
              {{ lang === 'de' ? 'Alle Ausflüge' : lang === 'fr' ? 'Toutes les excursions' : 'All Excursions' }}
            </RouterLink>
            <RouterLink :to="localizePath('/preisliste')" class="btn btn-outline">
              {{ lang === 'de' ? 'Komplette Preisliste' : lang === 'fr' ? 'Liste des tarifs complète' : 'Full Price List' }}
            </RouterLink>
          </div>
        </div>

        <div class="filter-bar" role="group" aria-label="Quick category filter">
          <button
            v-for="cat in ['all', 'culture', 'desert', 'sea', 'multiday']"
            :key="cat"
            type="button"
            class="filter-pill"
            :aria-pressed="activeCat === cat"
            @click="activeCat = cat"
          >
            {{ CATEGORY_LABELS[cat][lang] }}
          </button>
        </div>

        <div class="tours-grid">
          <article
            v-for="(tour, index) in displayedTours"
            :key="tour.slug"
            class="tour-card"
            :class="{ 'tour-card--featured': activeCat === 'all' && index === 0 }"
            style="cursor: pointer"
            @click="router.push(localizePath(`/ausfluege/${tour.slug}`))"
          >
            <div class="tour-media">
              <img
                :src="tour.image"
                :alt="tour.image_alt[lang]"
                :loading="index === 0 ? 'eager' : 'lazy'"
                :fetchpriority="index === 0 ? 'high' : undefined"
                decoding="async"
              />
              <span class="tour-badge">{{ tour.badge[lang] }}</span>
            </div>

            <div class="tour-body">
              <div class="tour-meta">
                <span class="tour-meta-item">
                  <BrandIcon name="on-time" :size="15" animate="breathe" />
                  {{ tour.duration[lang] }}
                </span>
                <span class="tour-meta-item">
                  <BrandIcon name="destination" :size="15" animate="pin" />
                  {{ CATEGORY_LABELS[tour.category]?.[lang] || tour.category }}
                </span>
              </div>

              <h3 class="tour-title">{{ tour.title[lang] }}</h3>
              <p class="tour-summary">{{ tour.summary[lang] }}</p>

              <ul
                v-if="activeCat === 'all' && index === 0 && tour.inclusions?.[lang]"
                class="tour-featured-points"
              >
                <li
                  v-for="(inc, idx) in tour.inclusions[lang].slice(0, 3)"
                  :key="idx"
                  class="tour-featured-point"
                >
                  <span style="color: var(--primary-600); flex-shrink: 0; margin-top: 2px">
                    <BrandIcon name="all-inclusive" :size="15" />
                  </span>
                  <span>{{ inc }}</span>
                </li>
              </ul>

              <div class="tour-footer">
                <div>
                  <div class="tour-price-value tabular">
                    {{ UI_COPY.catalog.fromPrefix[lang] }}
                    <span class="ltr-isolate">€{{ tour.price_eur }}</span>
                  </div>
                  <div class="tour-price-incl">{{ tour.price_note[lang] }}</div>
                </div>

                <RouterLink :to="localizePath(`/ausfluege/${tour.slug}`)" class="btn btn-nile" @click.stop>
                  {{ UI_COPY.catalog.detailsBtn[lang] }}
                </RouterLink>
              </div>
            </div>
          </article>
        </div>
      </div>
    </section>

    <!-- 4. Departure regions showcase -->
    <section class="section section--regions">
      <div class="container">
        <div class="section-head">
          <div class="section-head-copy">
            <h2>
                {{
                  lang === 'de'
                    ? 'Abholung in 9 Regionen — von El Gouna bis Marsa Alam & Kairo'
                    : lang === 'fr'
                      ? 'Prise en charge dans 9 régions — d’El Gouna à Marsa Alam & Le Caire'
                      : 'Pick-Up Across 9 Regions — From El Gouna to Marsa Alam & Cairo'
                }}
              </h2>
            <p class="section-sub">
              {{
                lang === 'de'
                  ? 'Wählen Sie Ihren Urlaubsort für passende Ausflüge, Fahrzeiten und direkte Flughafentransfers.'
                  : lang === 'fr'
                    ? 'Choisissez votre lieu de séjour pour découvrir les excursions, temps de trajet et transferts privés depuis l’aéroport.'
                    : 'Select your holiday region for matching excursions, drive times, and direct private airport transfers.'
              }}
            </p>
          </div>
          <RouterLink :to="localizePath('/regionen')" class="btn btn-outline">
            {{ lang === 'de' ? 'Alle 9 Regionen (+3 weitere)' : lang === 'fr' ? 'Les 9 régions (+3 autres)' : 'All 9 Regions (+3 more)' }}
          </RouterLink>
        </div>

        <div class="region-shell">
          <RegionShowcase />
        </div>
      </div>
    </section>


    <!-- 5. The Wow Tour Promise — Animated Teal ↔ Mocha ↔ Princeton Orange Band -->
    <section class="section section--nile">
      <div class="flow" aria-hidden="true" />
      <div class="container">
        <div class="promise-grid">
          <div class="promise-visual">
            <div class="sun-arch">
              <img
                src="/assets/images/w/WowTour-10-abu-simbel-aswan.webp"
                alt="Abu Simbel im Morgenlicht — Wow Tour"
                class="promise-arch-img"
                loading="lazy" decoding="async"
              />
            </div>
            <div style="margin-top: 16px; display: flex; align-items: center; gap: 12px; color: var(--silver-200)">
              <span class="horizon-rule" style="width: 42px" />
              <span>{{ UI_COPY.promise.caption[lang] }}</span>
            </div>
          </div>

          <div>
            <div style="display: flex; justify-content: space-between; align-items: flex-start">
              <span class="horizon-rule" style="margin-bottom: 16px" />
              <BrandIcon name="sun-rays" />
            </div>
            <h2>{{ UI_COPY.promise.heading[lang] }}</h2>
            <p class="section-sub">{{ UI_COPY.promise.sub[lang] }}</p>

            <div class="promise-list">
              <div v-for="item in UI_COPY.promise.items" :key="item.icon" class="promise-row">
                <div class="promise-row-icon">
                  <BrandIcon
                    :name="item.icon"
                    :size="24"
                    :animate="item.icon === 'whatsapp' ? 'sway' : 'float'"
                  />
                </div>
                <div>
                  <h3>{{ item.title[lang] }}</h3>
                  <p>{{ item.text[lang] }}</p>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- 5b. Real Live Guest Moments Gallery -->
    <section class="section section--live-gallery">
      <div class="container">
        <div class="section-head">
          <div class="section-head-copy">
            <span class="horizon-rule" style="margin-bottom: 14px" />
            <h2>
              {{
                lang === 'de'
                  ? 'Echte Momente mit unseren Gästen'
                  : lang === 'fr'
                    ? 'Moments réels avec nos voyageurs'
                    : 'Real Moments with Our Guests'
              }}
            </h2>
            <p class="section-sub">
              {{
                lang === 'de'
                  ? '100 % echte Live-Fotos von unseren privaten Ausflügen — keine Stockbilder, sondern echte Erinnerungen.'
                  : lang === 'fr'
                    ? '100 % de vraies photos prises lors de nos excursions privées — aucune image générique.'
                    : '100% real photos captured on our private excursions — authentic memories, zero stock imagery.'
              }}
            </p>
          </div>
        </div>

        <div class="live-gallery-grid">
          <figure v-for="(photo, idx) in liveGalleryPhotos" :key="idx" class="live-gallery-card">
            <img :src="photo.src" :alt="photo.caption[lang]" loading="lazy" decoding="async" />
            <figcaption>{{ photo.caption[lang] }}</figcaption>
          </figure>
        </div>
      </div>
    </section>

    <!-- 6. Verified Guestbook Reviews with Platform Pills + Animated 5-Star Sparkles -->
    <section class="section section--testimonials">
      <div class="container">
        <div class="section-head">
          <div class="section-head-copy">
            <span class="horizon-rule" style="margin-bottom: 14px" />
            <div style="display: flex; align-items: center; gap: 14px">
              <span class="section-badge-icon">
                <BrandIcon name="heart" :size="20" animate="breathe" />
              </span>
              <h2>{{ UI_COPY.reviews.heading[lang] }}</h2>
            </div>
            <p class="section-sub">{{ UI_COPY.reviews.sub[lang] }}</p>
          </div>

          <div class="ratings-summary tabular">
            <a
              :href="siteStore.reviewProfiles.google.url"
              target="_blank"
              rel="noopener noreferrer"
              class="rating-pill rating-pill--link"
            >
              <span class="rating-score">5,0 / 5</span>
              <span class="rating-source">Google (171) ↗</span>
            </a>
            <a
              :href="siteStore.reviewProfiles.facebook.url"
              target="_blank"
              rel="noopener noreferrer"
              class="rating-pill rating-pill--link"
            >
              <span class="rating-score">100 %</span>
              <span class="rating-source">Facebook (407) ↗</span>
            </a>
            <a
              :href="siteStore.reviewProfiles.tripadvisor.url"
              target="_blank"
              rel="noopener noreferrer"
              class="rating-pill rating-pill--link"
            >
              <span class="rating-score">4,9 / 5</span>
              <span class="rating-source">TripAdvisor ↗</span>
            </a>
          </div>
        </div>

        <div class="reviews-grid">
          <article v-for="rev in siteStore.reviews.slice(0, 6)" :key="rev.id" class="review-card">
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
              <div style="flex: 1; min-width: 0">
                <div class="review-author">{{ rev.author }}</div>
                <div class="review-meta">{{ rev.origin[lang] }}</div>
              </div>
              <RouterLink :to="getReviewTourLink(rev)" class="review-card-cta">
                {{ lang === 'de' ? 'Tour →' : lang === 'fr' ? 'Voir →' : 'View →' }}
              </RouterLink>
            </div>
          </article>
        </div>

        <div class="section-cta-center">
          <RouterLink :to="localizePath('/gaestebuch')" class="btn btn-nile">
            {{
              lang === 'de'
                ? `Alle ${siteStore.reviewProfiles.totalCount}+ Bewertungen entdecken`
                : lang === 'fr'
                  ? `Découvrir nos ${siteStore.reviewProfiles.totalCount}+ avis vérifiés`
                  : `Explore all ${siteStore.reviewProfiles.totalCount}+ verified reviews`
            }}
          </RouterLink>
          <a
            :href="siteStore.reviewProfiles.facebook.url"
            target="_blank"
            rel="noopener noreferrer"
            class="btn btn-outline"
          >
            {{ lang === 'de' ? '407 Facebook-Empfehlungen ↗' : lang === 'fr' ? '407 avis Facebook ↗' : '407 Facebook Reviews ↗' }}
          </a>
        </div>
      </div>
    </section>

    <!-- 7. Egypt Travel Guides & Tips -->
    <section class="section">
      <div class="container">
        <div class="section-head">
          <div class="section-head-copy">
            <span class="horizon-rule" style="margin-bottom: 14px" />
            <div style="display: flex; align-items: center; gap: 14px">
              <span class="section-badge-icon">
                <BrandIcon name="book" :size="20" animate="float" />
              </span>
              <h2>
                {{ lang === 'de' ? 'Ägypten-Ratgeber & Urlaubstipps' : lang === 'fr' ? 'Guides & conseils pour l’Égypte' : 'Egypt Travel Guides & Tips' }}
              </h2>
            </div>
          </div>
          <RouterLink :to="localizePath('/tipps')" class="btn btn-outline">
            {{ lang === 'de' ? 'Alle Tipps & FAQ' : lang === 'fr' ? 'Tous les conseils & FAQ' : 'All Guides & FAQ' }}
          </RouterLink>
        </div>

        <div class="guides-grid">
          <article v-for="(guide, gIdx) in tipGuides" :key="guide.slug" class="guide-card">
            <img
              v-if="guide.image"
              :src="guide.image"
              :alt="guide.title[lang]"
              class="guide-card-img"
              :loading="gIdx === 0 ? 'eager' : 'lazy'"
              decoding="async"
            />
            <div class="guide-card-body">
              <span class="guide-tag">{{ lang === 'de' ? 'Reisetipp' : lang === 'fr' ? 'Guide pratique' : 'Travel Guide' }}</span>
              <h3>{{ guide.title[lang] }}</h3>
              <p style="color: var(--mocha-500); font-size: 0.94rem; line-height: 1.6">{{ guide.summary[lang] }}</p>
              <RouterLink :to="localizePath(`/tipps/${guide.slug}`)" style="font-weight: 700; color: var(--primary-600); text-decoration: none">
                {{ lang === 'de' ? 'Mehr lesen →' : lang === 'fr' ? 'Lire la suite →' : 'Read more →' }}
              </RouterLink>
            </div>
          </article>
        </div>
      </div>
    </section>

    <!-- 7b. Visible FAQ Section (Matches FAQPage JSON-LD & Speakable .faq-item) -->
    <section v-if="siteStore.faqs.length" class="section section--sand-light">
      <div class="container">
        <div class="section-head">
          <div class="section-head-copy">
            <span class="horizon-rule" style="margin-bottom: 14px" />
            <h2>{{ UI_COPY.faq.heading[lang] }}</h2>
          </div>
          <RouterLink :to="localizePath('/tipps')" class="btn btn-outline">
            {{ lang === 'de' ? 'Alle Tipps & FAQ' : lang === 'fr' ? 'Tous les conseils & FAQ' : 'All Guides & FAQ' }}
          </RouterLink>
        </div>

        <div class="faq-list">
          <div v-for="faq in siteStore.faqs" :key="faq.slug" class="faq-item">
            <button
              type="button"
              class="faq-trigger"
              :aria-expanded="openFaq === faq.slug"
              @click="openFaq = openFaq === faq.slug ? '' : faq.slug"
            >
              <span>{{ faq.question[lang] || faq.question.de }}</span>
              <BrandIcon name="chevron" :size="20" :open="openFaq === faq.slug" />
            </button>
            <div v-show="openFaq === faq.slug" class="faq-answer">
              {{ faq.answer[lang] || faq.answer.de }}
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- 8. Pre-Footer Full-Bleed Animated CTA Banner -->
    <section class="cta-banner">
      <img
        src="/assets/images/w/WowTour-05-luxor-balloons.webp"
        alt="Luxor im Morgenlicht"
        class="cta-banner-bg"
        loading="lazy" decoding="async"
      />
      <div class="cta-banner-overlay" />
      <div class="container cta-banner-inner">
        <h2>
          {{ lang === 'de' ? 'Bereit für Ihr nächstes Ägypten-Erlebnis?' : lang === 'fr' ? 'Prêt pour votre prochaine aventure en Égypte ?' : 'Ready for Your Next Egypt Experience?' }}
        </h2>
        <p class="cta-banner-sub">
          {{ lang === 'de' ? 'Schreiben Sie uns direkt auf WhatsApp oder senden Sie Ihre unverbindliche Anfrage — We do with love.' : lang === 'fr' ? 'Écrivez-nous directement sur WhatsApp ou envoyez votre demande sans engagement — We do with love.' : 'Message us directly on WhatsApp or send your no-obligation inquiry — We do with love.' }}
        </p>
        <div class="section-cta-center" style="margin-top: 32px">
          <a
            :href="buildWhatsAppUrl()"
            target="_blank"
            rel="noopener noreferrer"
            class="btn btn-white-wa"
          >
            <span class="floating-wa-icon">
              <BrandIcon name="whatsapp" :size="20" animate="sway" />
            </span>
            WhatsApp 24/7
          </a>
          <RouterLink :to="localizePath('/kontakt')" class="btn btn-ghost-light">
            {{ UI_COPY.nav.request[lang] }}
          </RouterLink>
        </div>
      </div>
    </section>
  </div>
</template>
