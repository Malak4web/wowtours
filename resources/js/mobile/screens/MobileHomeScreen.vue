<script setup>
import { computed, ref } from 'vue';
import { RouterLink, useRoute, useRouter } from 'vue-router';
import BrandIcon from '../../components/BrandIcon.vue';
import { CATEGORY_LABELS, buildWhatsAppUrl, lang, localizePath, matchesTourCategory, siteStore } from '../../store/siteStore';
import { trackEvent } from '../../utils/tracking';

const route = useRoute();
const router = useRouter();
const searchQuery = ref('');
const activeCat = ref('all');

const logoWhite = computed(() => '/assets/logo/WowTour-Latin-horizontal-one-colour-white.svg');

const langOptions = [
  { code: 'de', label: 'DE' },
  { code: 'en', label: 'EN' },
  { code: 'fr', label: 'FR' },
];

const socialLinks = computed(() => ({
  facebook: siteStore.contact?.social?.facebook || 'https://www.facebook.com/WowTourAegypten/',
  instagram: siteStore.contact?.social?.instagram || 'https://www.instagram.com/wow_tour_aegypten/',
  tiktok: siteStore.contact?.social?.tiktok || 'https://www.tiktok.com/@wowtoureg',
}));

const selectLang = (code) => {
  lang.value = code;
  const target = localizePath(route.path, code);
  if (target !== route.path) {
    router.push({ path: target, query: route.query, hash: route.hash });
  }
};

const categories = [
  { key: 'all', icon: 'compass' },
  { key: 'culture', icon: 'destination' },
  { key: 'desert', icon: 'on-time' },
  { key: 'sea', icon: 'heart' },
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
  return siteStore.tours.filter((t) => matchesTourCategory(t, activeCat.value)).slice(0, 8);
});

const tipGuides = computed(() => siteStore.guides.filter((g) => g.type === 'tip').slice(0, 3));
</script>

<template>
  <div class="ma-home">
    <!-- 1. Immersive Curved Brand Canvas Header (Zero Website Nav!) -->
    <section class="ma-hero-canvas">
      <img
        src="/assets/images/w/WowTour-live-giza-group.webp?v=20270102b"
        alt=""
        aria-hidden="true"
        class="ma-hero-bg"
        fetchpriority="high"
      />
      <div class="ma-hero-overlay" />

      <div class="ma-hero-inner">
        <div class="ma-hero-bar">
          <img :src="logoWhite" alt="Wow Tour" class="ma-hero-logo" />
          <div class="ma-hero-bar-right">
            <div class="ma-lang-segment" role="group" aria-label="Language switcher">
              <button
                v-for="opt in langOptions"
                :key="opt.code"
                type="button"
                class="ma-lang-seg-btn"
                :aria-pressed="lang === opt.code"
                @click="selectLang(opt.code)"
              >
                <svg v-if="opt.code === 'de'" class="ma-flag-ico" viewBox="0 0 24 16" aria-hidden="true">
                  <rect width="24" height="5.33" fill="#111111" />
                  <rect y="5.33" width="24" height="5.34" fill="#DD0000" />
                  <rect y="10.67" width="24" height="5.33" fill="#FFCE00" />
                </svg>
                <svg v-else-if="opt.code === 'en'" class="ma-flag-ico" viewBox="0 0 24 16" aria-hidden="true">
                  <rect width="24" height="16" fill="#012169" />
                  <path d="M0 0L24 16M24 0L0 16" stroke="#FFFFFF" stroke-width="3" />
                  <path d="M0 0L24 16M24 0L0 16" stroke="#C8102E" stroke-width="1.5" />
                  <path d="M12 0V16M0 8H24" stroke="#FFFFFF" stroke-width="5" />
                  <path d="M12 0V16M0 8H24" stroke="#C8102E" stroke-width="3" />
                </svg>
                <svg v-else class="ma-flag-ico" viewBox="0 0 24 16" aria-hidden="true">
                  <rect width="8" height="16" fill="#002395" />
                  <rect x="8" width="8" height="16" fill="#FFFFFF" />
                  <rect x="16" width="8" height="16" fill="#ED2939" />
                </svg>
                <span>{{ opt.label }}</span>
              </button>
            </div>
          </div>
        </div>

        <!-- Mobile Top Bar: German + Egyptian WhatsApp Numbers + Social Media Icons -->
        <div class="ma-hero-contact-strip" style="flex-wrap: wrap; gap: 6px">
          <div style="display: flex; align-items: center; gap: 6px; flex-wrap: wrap">
            <a
              :href="buildWhatsAppUrl('', 'de', lang)"
              target="_blank"
              rel="noopener noreferrer"
              class="ma-hero-phone-pill tabular"
              aria-label="WhatsApp Deutschland +49 176 87338564"
              @click="trackEvent('contact_whatsapp', { placement: 'mobile_header_de' })"
            >
              <span class="ma-wa-badge" aria-hidden="true"><BrandIcon name="whatsapp" :size="13" /></span>
              <svg class="ma-flag-ico" viewBox="0 0 24 16" aria-hidden="true">
                <rect width="24" height="5.33" fill="#111111" />
                <rect y="5.33" width="24" height="5.34" fill="#DD0000" />
                <rect y="10.67" width="24" height="5.33" fill="#FFCE00" />
              </svg>
              <span class="ltr-isolate">{{ siteStore.contact.whatsappDe || '+49 176 87338564' }}</span>
            </a>

            <a
              :href="buildWhatsAppUrl('', 'eg', lang)"
              target="_blank"
              rel="noopener noreferrer"
              class="ma-hero-phone-pill tabular"
              aria-label="Vor Ort Anruf/WhatsApp Ägypten +20 102 238 8594"
              @click="trackEvent('contact_whatsapp', { placement: 'mobile_header_eg' })"
            >
              <span class="ma-wa-badge" aria-hidden="true"><BrandIcon name="whatsapp" :size="13" /></span>
              <svg class="ma-flag-ico" viewBox="0 0 24 16" aria-hidden="true">
                <rect width="24" height="5.33" fill="#CE1126" />
                <rect y="5.33" width="24" height="5.34" fill="#FFFFFF" />
                <rect y="10.67" width="24" height="5.33" fill="#000000" />
                <circle cx="12" cy="8" r="1.4" fill="#C09300" />
              </svg>
              <span class="ltr-isolate">{{ siteStore.contact.whatsappEg || '+20 102 238 8594' }}</span>
            </a>
          </div>

          <div class="ma-hero-socials" aria-label="Social Media">
            <a :href="socialLinks.facebook" target="_blank" rel="noopener noreferrer" class="ma-social-pill" aria-label="Facebook">
              <svg width="14" height="14" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                <path d="M13.5 22v-8.2h2.8l.4-3.2h-3.2V8.5c0-.9.3-1.6 1.6-1.6h1.7V4c-.3 0-1.3-.1-2.5-.1-2.5 0-4.2 1.5-4.2 4.3v2.4H7.3v3.2h2.8V22h3.4Z" />
              </svg>
            </a>
            <a :href="socialLinks.instagram" target="_blank" rel="noopener noreferrer" class="ma-social-pill" aria-label="Instagram">
              <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <rect x="2.5" y="2.5" width="19" height="19" rx="5.5" />
                <circle cx="12" cy="12" r="4.2" />
                <circle cx="17.5" cy="6.5" r="1" fill="currentColor" stroke="none" />
              </svg>
            </a>
            <a :href="socialLinks.tiktok" target="_blank" rel="noopener noreferrer" class="ma-social-pill" aria-label="TikTok">
              <svg width="13" height="13" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                <path d="M19.59 6.69a4.83 4.83 0 0 1-3.77-4.25V2h-3.45v13.67a2.89 2.89 0 0 1-2.88 2.5 2.89 2.89 0 0 1-2.89-2.89 2.89 2.89 0 0 1 2.89-2.89c.28 0 .54.04.79.1V9.01a6.33 6.33 0 0 0-.79-.05 6.34 6.34 0 0 0-6.34 6.34 6.34 6.34 0 0 0 6.34 6.34 6.34 6.34 0 0 0 6.33-6.34V8.69a8.18 8.18 0 0 0 4.78 1.52V6.76a4.85 4.85 0 0 1-1.01-.07Z" />
              </svg>
            </a>
          </div>
        </div>

        <div class="ma-hero-copy">
          <span class="ma-slogan-tag">We do with love · Hurghada</span>
          <h1 class="ma-hero-h1">
            {{
              lang === 'de'
                ? 'Ägypten erleben — als Gast, nicht Kunde.'
                : lang === 'fr'
                  ? 'Vivez l’Égypte en hôte, pas en client.'
                  : 'Experience Egypt as a guest, not a customer.'
            }}
          </h1>
          <p class="ma-hero-sub">
            {{
              lang === 'de'
                ? 'Private Ausflüge · 0 Verkaufsstopps · Bar vor Ort'
                : lang === 'fr'
                  ? 'Excursions privées · 0 arrêt commercial · Paiement sur place'
                  : 'Private tours · Zero shopping stops · Pay on pick-up'
            }}
          </p>
          <RouterLink
            to="/gaestebuch"
            class="ma-hero-rating-pill tabular"
            style="display: inline-flex; align-items: center; gap: 6px; margin-top: 8px; padding: 5px 11px; border-radius: 999px; background: rgba(255,255,255,0.16); backdrop-filter: blur(8px); color: #fff; font-size: 0.8rem; font-weight: 700; text-decoration: none"
          >
            <span style="color: #FFCE00; letter-spacing: 1px">★★★★★</span>
            <span>
              {{
                lang === 'de'
                  ? `5,0 (${siteStore.reviewProfiles.totalCount}+ Bewertungen)`
                  : lang === 'fr'
                    ? `5,0 (${siteStore.reviewProfiles.totalCount}+ avis)`
                    : `5.0 (${siteStore.reviewProfiles.totalCount}+ reviews)`
              }}
            </span>
          </RouterLink>
        </div>
      </div>
    </section>

    <!-- 2. Overlapping Floating Glass Search Pill -->
    <section class="ma-search-overlap">
      <div class="ma-search-card">
        <svg class="ma-search-ico" width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.3" stroke-linecap="round">
          <circle cx="11" cy="11" r="7" />
          <path d="m20 20-3.5-3.5" />
        </svg>
        <input
          v-model="searchQuery"
          type="text"
          inputmode="search"
          class="ma-search-field"
          :placeholder="
            lang === 'de'
              ? 'Wohin geht’s? Kairo, Luxor, Quad…'
              : lang === 'fr'
                ? 'Où aller ? Le Caire, Louxor, Quad…'
                : 'Where to? Cairo, Luxor, Islands, Quad…'
          "
        />
        <button
          v-if="searchQuery"
          type="button"
          class="ma-search-x"
          aria-label="Clear"
          @click="searchQuery = ''"
        >
          ×
        </button>
      </div>

      <div v-if="searchQuery.trim()" class="ma-search-drop">
        <div v-if="searchResults.length === 0" class="ma-search-empty">
          {{ lang === 'de' ? 'Keine Treffer.' : lang === 'fr' ? 'Aucun résultat.' : 'No results.' }}
        </div>
        <RouterLink
          v-for="t in searchResults"
          :key="t.slug"
          :to="`/ausfluege/${t.slug}`"
          class="ma-search-hit"
        >
          <img :src="t.image" :alt="t.title[lang]" class="ma-search-hit-img" />
          <div class="ma-search-hit-info">
            <span class="ma-search-hit-title">{{ t.title[lang] }}</span>
            <span class="ma-search-hit-meta">{{ t.duration[lang] }}</span>
          </div>
          <span class="ma-search-hit-price tabular">€{{ t.price_eur }}</span>
        </RouterLink>
      </div>
    </section>

    <!-- 3. Horizontal Category Pill Rail -->
    <section class="ma-cat-scroll" aria-label="Categories">
      <button
        v-for="c in categories"
        :key="c.key"
        type="button"
        class="ma-cat-pill"
        :class="{ 'is-active': activeCat === c.key }"
        @click="activeCat = c.key"
      >
        <BrandIcon :name="c.icon" :size="16" />
        <span>{{ CATEGORY_LABELS[c.key]?.[lang] }}</span>
      </button>
    </section>

    <!-- 4. Luxury Full-Bleed Portrait Tour Cards (Editorial App Deck) -->
    <section class="ma-sec">
      <div class="ma-sec-head">
        <h2 class="ma-sec-title">
          {{
            activeCat === 'all'
              ? (lang === 'de' ? 'Top Ausflüge' : lang === 'fr' ? 'Meilleures excursions' : 'Top Experiences')
              : CATEGORY_LABELS[activeCat]?.[lang]
          }}
        </h2>
        <RouterLink to="/ausfluege" class="ma-sec-link">
          {{ lang === 'de' ? 'Alle' : lang === 'fr' ? 'Toutes' : 'All' }}
          <svg class="ma-rtl-flip" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
            <path d="m9 18 6-6-6-6" />
          </svg>
        </RouterLink>
      </div>

      <div class="ma-deck">
        <RouterLink
          v-for="tour in featuredTours"
          :key="tour.slug"
          :to="`/ausfluege/${tour.slug}`"
          class="ma-story-card"
        >
          <img :src="tour.image" :alt="tour.title[lang]" class="ma-story-img" loading="lazy" decoding="async" />
          <div class="ma-story-scrim" />
          <div class="ma-story-top">
            <span class="ma-story-badge">{{ tour.duration[lang] }}</span>
            <span class="ma-story-price tabular">{{ lang === 'de' ? 'ab' : lang === 'fr' ? 'dès' : 'from' }} €{{ tour.price_eur }}</span>
          </div>
          <div class="ma-story-bottom">
            <span class="ma-story-cat">{{ tour.badge[lang] }}</span>
            <h3 class="ma-story-title">{{ tour.title[lang] }}</h3>
            <span class="ma-story-note">{{ tour.price_note[lang] }}</span>
          </div>
        </RouterLink>
      </div>
    </section>

    <!-- 5. 2x2 Bento Quick-Action App Grid -->
    <section class="ma-pad">
      <div class="ma-bento">
        <RouterLink to="/flughafentransfer" class="ma-bento-card ma-bento-card--dark">
          <span class="ma-bento-ico ma-bento-ico--teal"><BrandIcon name="pickup" :size="20" /></span>
          <div class="ma-bento-title">{{ lang === 'de' ? 'Flughafentransfer' : lang === 'fr' ? 'Transfert HRG' : 'HRG Transfer' }}</div>
          <div class="ma-bento-sub tabular">{{ lang === 'de' ? 'Privat ab €15' : lang === 'fr' ? 'Privé dès 15 €' : 'Private from €15' }}</div>
        </RouterLink>

        <RouterLink to="/regionen" class="ma-bento-card">
          <span class="ma-bento-ico ma-bento-ico--orange"><BrandIcon name="destination" :size="20" /></span>
          <div class="ma-bento-title">{{ lang === 'de' ? '9 Regionen' : lang === 'fr' ? '9 Régions' : '9 Regions' }}</div>
          <div class="ma-bento-sub">Hurghada – Marsa Alam</div>
        </RouterLink>

        <RouterLink to="/preisliste" class="ma-bento-card">
          <span class="ma-bento-ico ma-bento-ico--teal"><BrandIcon name="all-inclusive" :size="20" /></span>
          <div class="ma-bento-title">{{ lang === 'de' ? 'Preisliste' : lang === 'fr' ? 'Tarifs' : 'Price List' }}</div>
          <div class="ma-bento-sub">{{ lang === 'de' ? 'Festpreise + PDF' : lang === 'fr' ? 'Prix fixes + PDF' : 'Fixed rates + PDF' }}</div>
        </RouterLink>

        <a
          :href="buildWhatsAppUrl('', 'eg')"
          target="_blank"
          rel="noopener noreferrer"
          class="ma-bento-card ma-bento-card--wa"
          @click="trackEvent('contact_whatsapp', { placement: 'mobile_home_bento' })"
        >
          <span class="ma-bento-ico ma-bento-ico--wa"><BrandIcon name="whatsapp" :size="20" /></span>
          <div class="ma-bento-title">WhatsApp 24/7</div>
          <div class="ma-bento-sub">{{ lang === 'de' ? 'Direkt schreiben' : lang === 'fr' ? 'Écrire en direct' : 'Chat instantly' }}</div>
        </a>
      </div>
    </section>

    <!-- 6. Pickup Regions Visual Story Bubbles -->
    <section class="ma-sec">
      <div class="ma-sec-head">
        <h2 class="ma-sec-title">{{ lang === 'de' ? 'Abholregionen' : lang === 'fr' ? 'Régions de départ' : 'Pick-Up Regions' }}</h2>
        <RouterLink to="/regionen" class="ma-sec-link">
          {{ lang === 'de' ? 'Alle 9' : lang === 'fr' ? 'Les 9' : 'All 9' }}
          <svg class="ma-rtl-flip" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
            <path d="m9 18 6-6-6-6" />
          </svg>
        </RouterLink>
      </div>

      <div class="ma-deck ma-deck--tight">
        <RouterLink
          v-for="dest in siteStore.destinations"
          :key="dest.slug"
          :to="`/regionen/${dest.slug}`"
          class="ma-bubble"
        >
          <span class="ma-bubble-ring">
            <img :src="dest.image" :alt="dest.name[lang]" loading="lazy" decoding="async" />
          </span>
          <span class="ma-bubble-name">{{ dest.name[lang] }}</span>
          <span v-if="dest.transfer_from_eur" class="ma-bubble-price tabular">€{{ dest.transfer_from_eur }}</span>
        </RouterLink>
      </div>
    </section>

    <!-- 7. Verified 5.0 ★ Guestbook Deck -->
    <section class="ma-sec">
      <div class="ma-sec-head">
        <h2 class="ma-sec-title">{{ lang === 'de' ? '5,0 ★ Gästebuch' : lang === 'fr' ? '5,0 ★ Avis clients' : '5.0 ★ Guest Reviews' }}</h2>
        <RouterLink to="/gaestebuch" class="ma-sec-link tabular">
          {{
            lang === 'de'
              ? `${siteStore.reviewProfiles.totalCount}+ Bewertungen`
              : lang === 'fr'
                ? `${siteStore.reviewProfiles.totalCount}+ avis`
                : `${siteStore.reviewProfiles.totalCount}+ reviews`
          }}
          <svg class="ma-rtl-flip" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
            <path d="m9 18 6-6-6-6" />
          </svg>
        </RouterLink>
      </div>

      <div class="ma-deck">
        <article v-for="rev in siteStore.reviews.slice(0, 4)" :key="rev.id" class="ma-rev-card">
          <div class="ma-rev-head">
            <span class="ma-rev-stars">★★★★★</span>
            <span class="ma-rev-plat">{{ rev.platform }}</span>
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
    </section>

    <!-- 8. Egypt Visa & Travel Guides Native Rows -->
    <section class="ma-sec">
      <div class="ma-sec-head">
        <h2 class="ma-sec-title">{{ lang === 'de' ? 'Tipps & Visum' : lang === 'fr' ? 'Conseils & Visa' : 'Tips & Visa' }}</h2>
        <RouterLink to="/tipps" class="ma-sec-link">
          {{ lang === 'de' ? 'Alle' : lang === 'fr' ? 'Tous' : 'All' }}
          <svg class="ma-rtl-flip" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
            <path d="m9 18 6-6-6-6" />
          </svg>
        </RouterLink>
      </div>

      <div class="ma-pad ma-stack-sm">
        <RouterLink
          v-for="guide in tipGuides"
          :key="guide.slug"
          :to="`/tipps#${guide.slug}`"
          class="ma-list-row"
        >
          <img v-if="guide.image" :src="guide.image" :alt="guide.title[lang]" class="ma-list-thumb" loading="lazy" />
          <div class="ma-list-copy">
            <span class="ma-list-title">{{ guide.title[lang] }}</span>
            <span class="ma-list-sub">{{ guide.summary[lang] }}</span>
          </div>
          <svg class="ma-rtl-flip ma-list-chev" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
            <path d="m9 18 6-6-6-6" />
          </svg>
        </RouterLink>
      </div>
    </section>
  </div>
</template>
