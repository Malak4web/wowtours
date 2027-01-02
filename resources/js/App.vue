<script setup>
import { computed, nextTick, onMounted, onUnmounted, ref, watch } from 'vue';
import { RouterLink, RouterView, useRoute, useRouter } from 'vue-router';
import BrandIcon from './components/BrandIcon.vue';
import ConsentBanner from './components/ConsentBanner.vue';
import MobileAppSheet from './components/MobileAppSheet.vue';
import MobileAppShell from './mobile/MobileAppShell.vue';
import { buildWhatsAppUrl, lang, loadSiteData, localizePath, siteStore } from './store/siteStore';
import { UI_COPY } from './data/uiCopy';
import { captureAttribution, trackEvent } from './utils/tracking';
import { syncRouteSeo } from './utils/seo';

const route = useRoute();
const router = useRouter();
const mobileMenuOpen = ref(false);
const showFloatingWa = ref(false);
const scrolled = ref(false);
const isMobileViewport = ref(typeof window !== 'undefined' && window.innerWidth <= 768);
let mq = null;
const onMqChange = (e) => {
  isMobileViewport.value = e.matches;
};
const headerClear = computed(
  () => route.name === 'home' && !scrolled.value && !mobileMenuOpen.value && !isMobileViewport.value
);
const isSubPage = computed(() => route.name !== 'home');

const mobileScreenTitle = computed(() => {
  const map = {
    excursions: UI_COPY.nav.excursions[lang.value],
    'tour-detail': lang.value === 'de' ? 'Ausflug' : lang.value === 'fr' ? 'Excursion' : 'Excursion',
    regions: lang.value === 'de' ? 'Regionen' : lang.value === 'fr' ? 'Régions' : 'Regions',
    destinations: lang.value === 'de' ? 'Regionen' : lang.value === 'fr' ? 'Régions' : 'Regions',
    'region-detail': lang.value === 'de' ? 'Region' : lang.value === 'fr' ? 'Région' : 'Region',
    'destination-detail': lang.value === 'de' ? 'Region' : lang.value === 'fr' ? 'Région' : 'Region',
    transfers: lang.value === 'de' ? 'Transfer' : lang.value === 'fr' ? 'Transfert' : 'Transfer',
    pricelist: lang.value === 'de' ? 'Preisliste' : lang.value === 'fr' ? 'Tarifs' : 'Prices',
    'price-list': lang.value === 'de' ? 'Preisliste' : lang.value === 'fr' ? 'Tarifs' : 'Prices',
    guides: lang.value === 'de' ? 'Tipps & FAQ' : lang.value === 'fr' ? 'Conseils & FAQ' : 'Guides',
    reviews: UI_COPY.nav.reviews[lang.value],
    guestbook: UI_COPY.nav.reviews[lang.value],
    about: UI_COPY.nav.about[lang.value],
    contact: lang.value === 'de' ? 'Kontakt' : lang.value === 'fr' ? 'Contact' : 'Contact',
    impressum: lang.value === 'fr' ? 'Mentions légales' : 'Impressum',
    datenschutz: lang.value === 'fr' ? 'Confidentialité' : 'Datenschutz',
  };
  return map[route.name] || 'Wow Tour';
});

const goBack = () => {
  if (window.history.length > 1) {
    router.back();
  } else {
    router.push('/');
  }
};

const onScroll = () => {
  showFloatingWa.value = window.scrollY > 420;
  scrolled.value = window.scrollY > 24;
};

const REVEAL = '.tour-card, .dest-card, .review-card, .guide-card, .promise-row, .faq-item, .region-strip';
let observer = null;
let restObserver = null;
const setupScrollReveal = () => {
  observer?.disconnect();
  restObserver?.disconnect();

  // Looping animations only run in the sections you can see.
  restObserver = new IntersectionObserver(
    (entries) => entries.forEach((e) => e.target.classList.toggle('is-resting', !e.isIntersecting)),
    { rootMargin: '120px' }
  );
  document.querySelectorAll('main section, main .tour-card').forEach((el) => restObserver.observe(el));

  if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;
  observer = new IntersectionObserver(
    (entries) => {
      entries
        .filter((entry) => entry.isIntersecting)
        .forEach(({ target }, i) => {
          observer.unobserve(target);
          target.animate(
            [
              { opacity: 0, transform: 'translate3d(0, 18px, 0)' },
              { opacity: 1, transform: 'none' },
            ],
            { duration: 520, delay: Math.min(i, 3) * 50, easing: 'cubic-bezier(0.16, 1, 0.3, 1)', fill: 'backwards' }
          );
        });
    },
    { rootMargin: '160px 0px' }
  );
  document.querySelectorAll(REVEAL).forEach((el) => {
    if (el.getBoundingClientRect().top > window.innerHeight + 80) observer.observe(el);
  });
};

watch(
  [() => route.fullPath, lang, () => siteStore.loaded],
  () => {
    syncRouteSeo(route, lang.value, siteStore);
  },
  { immediate: true }
);

onMounted(async () => {
  mq = window.matchMedia('(max-width: 768px)');
  isMobileViewport.value = mq.matches;
  mq.addEventListener('change', onMqChange);
  captureAttribution();
  window.addEventListener('scroll', onScroll, { passive: true });
  onScroll();
  await loadSiteData();
  await nextTick();
  setupScrollReveal();
});

onUnmounted(() => {
  mq?.removeEventListener('change', onMqChange);
  window.removeEventListener('scroll', onScroll);
});

const page = ref(null);

watch(
  () => route.fullPath,
  async () => {
    await nextTick();
    if (page.value && !window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
      page.value.animate(
        [
          { opacity: 0, transform: 'translate3d(0, 12px, 0)' },
          { opacity: 1, transform: 'none' },
        ],
        { duration: 420, easing: 'cubic-bezier(0.16, 1, 0.3, 1)' }
      );
    }
    // Measuring can wait until the new page is on screen.
    setTimeout(setupScrollReveal, 450);
  }
);

const langOptions = [
  { code: 'de', label: 'Deutsch', short: 'DE' },
  { code: 'en', label: 'English', short: 'EN' },
  { code: 'fr', label: 'Français', short: 'FR' },
];

const socialLinks = computed(() => ({
  facebook: siteStore.contact?.social?.facebook || 'https://www.facebook.com/WowTourAegypten/',
  instagram: siteStore.contact?.social?.instagram || 'https://www.instagram.com/wow_tour_aegypten/',
  tiktok: siteStore.contact?.social?.tiktok || 'https://www.tiktok.com/@wowtoureg',
}));

const switchLang = (code) => {
  lang.value = code;
  const target = localizePath(route.path, code);
  if (target !== route.path) {
    router.push({ path: target, query: route.query, hash: route.hash });
  }
};

const activeTourTitle = computed(() => {
  const slug = route.params.tourSlug || route.params.slug;
  if (!slug || (route.name !== 'tour-detail' && route.name !== 'local-tour')) return '';
  const tour = (siteStore.tours || []).find((t) => t.slug === slug);
  return tour ? (tour.title?.[lang.value] || tour.title?.de || '') : '';
});

const floatingWaUrl = computed(() => {
  if (activeTourTitle.value) {
    const msg =
      lang.value === 'en'
        ? `Hello Wow Tour team, I am interested in "${activeTourTitle.value}". Could you please send me details & availability?`
        : lang.value === 'fr'
          ? `Bonjour l’équipe Wow Tour, je suis intéressé(e) par « ${activeTourTitle.value} ». Pouvez-vous m’envoyer les disponibilités ?`
          : `Hallo liebes Wow Tour Team, ich interessiere mich für „${activeTourTitle.value}“. Können Sie mir bitte ein Angebot senden?`;
    return buildWhatsAppUrl(msg, 'eg', lang.value);
  }
  return buildWhatsAppUrl('', 'eg', lang.value);
});

const isStickyFormPage = computed(() =>
  ['tour-detail', 'local-tour', 'destination-detail'].includes(route.name)
);

const headerLogoColor = computed(() => '/assets/logo/WowTour-Latin-horizontal-full-colour.svg');

const headerLogoWhite = computed(() => '/assets/logo/WowTour-Latin-horizontal-one-colour-white.svg');

const footerLogo = computed(() => '/assets/logo/WowTour-Latin-horizontal-one-colour-white.svg');
</script>

<template>
  <!-- 100% Standalone Native Mobile App Experience (<= 768px) -->
  <MobileAppShell v-if="isMobileViewport" />

  <!-- Full Editorial Desktop Website (> 768px — untouched) -->
  <template v-else>
  <!-- Persistent Multi-Page Header -->
  <header class="site-header" :class="{ 'is-clear': headerClear, 'is-subpage': isSubPage }">
    <!-- Top Utility Bar: German WhatsApp Number, Social Media Icons & Flag Language Switcher -->
    <div class="header-topbar">
      <div class="container header-topbar-inner">
        <div class="topbar-left">
          <a
            :href="buildWhatsAppUrl('', 'de', lang)"
            target="_blank"
            rel="noopener noreferrer"
            class="topbar-phone-pill tabular"
            aria-label="WhatsApp Deutschland +49 176 87338564"
            @click="trackEvent('contact_whatsapp', { placement: 'header_topbar_de' })"
          >
            <span class="topbar-wa-dot" aria-hidden="true">
              <BrandIcon name="whatsapp" :size="14" />
            </span>
            <svg class="flag-ico" viewBox="0 0 24 16" aria-hidden="true">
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
            class="topbar-phone-pill tabular"
            aria-label="Vor Ort Anruf/WhatsApp Ägypten +20 102 238 8594"
            @click="trackEvent('contact_whatsapp', { placement: 'header_topbar_eg' })"
          >
            <span class="topbar-wa-dot" aria-hidden="true">
              <BrandIcon name="whatsapp" :size="14" />
            </span>
            <svg class="flag-ico" viewBox="0 0 24 16" aria-hidden="true">
              <rect width="24" height="5.33" fill="#CE1126" />
              <rect y="5.33" width="24" height="5.34" fill="#FFFFFF" />
              <rect y="10.67" width="24" height="5.33" fill="#000000" />
              <circle cx="12" cy="8" r="1.4" fill="#C09300" />
            </svg>
            <span class="ltr-isolate">{{ lang === 'de' ? 'Vor Ort:' : 'Egypt:' }} {{ siteStore.contact.whatsappEg || '+20 102 238 8594' }}</span>
          </a>

          <span class="topbar-divider" aria-hidden="true" />

          <div class="topbar-socials" aria-label="Social Media">
            <a
              :href="socialLinks.facebook"
              target="_blank"
              rel="noopener noreferrer"
              class="social-icon-btn social-icon-btn--fb"
              aria-label="Wow Tour auf Facebook"
              title="Facebook"
            >
              <svg width="15" height="15" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                <path d="M13.5 22v-8.2h2.8l.4-3.2h-3.2V8.5c0-.9.3-1.6 1.6-1.6h1.7V4c-.3 0-1.3-.1-2.5-.1-2.5 0-4.2 1.5-4.2 4.3v2.4H7.3v3.2h2.8V22h3.4Z" />
              </svg>
            </a>
            <a
              :href="socialLinks.instagram"
              target="_blank"
              rel="noopener noreferrer"
              class="social-icon-btn social-icon-btn--ig"
              aria-label="Wow Tour auf Instagram"
              title="Instagram"
            >
              <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <rect x="2.5" y="2.5" width="19" height="19" rx="5.5" />
                <circle cx="12" cy="12" r="4.2" />
                <circle cx="17.5" cy="6.5" r="1" fill="currentColor" stroke="none" />
              </svg>
            </a>
            <a
              :href="socialLinks.tiktok"
              target="_blank"
              rel="noopener noreferrer"
              class="social-icon-btn social-icon-btn--tt"
              aria-label="Wow Tour auf TikTok"
              title="TikTok"
            >
              <svg width="14" height="14" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                <path d="M19.59 6.69a4.83 4.83 0 0 1-3.77-4.25V2h-3.45v13.67a2.89 2.89 0 0 1-2.88 2.5 2.89 2.89 0 0 1-2.89-2.89 2.89 2.89 0 0 1 2.89-2.89c.28 0 .54.04.79.1V9.01a6.33 6.33 0 0 0-.79-.05 6.34 6.34 0 0 0-6.34 6.34 6.34 6.34 0 0 0 6.34 6.34 6.34 6.34 0 0 0 6.33-6.34V8.69a8.18 8.18 0 0 0 4.78 1.52V6.76a4.85 4.85 0 0 1-1.01-.07Z" />
              </svg>
            </a>
          </div>
        </div>

        <div class="topbar-right">
          <div class="lang-switcher lang-switcher--flags" role="group" aria-label="Language switcher">
            <button
              v-for="opt in langOptions"
              :key="opt.code"
              type="button"
              class="lang-btn"
              :aria-pressed="lang === opt.code"
              @click="switchLang(opt.code)"
            >
              <svg v-if="opt.code === 'de'" class="flag-ico" viewBox="0 0 24 16" aria-hidden="true">
                <rect width="24" height="5.33" fill="#111111" />
                <rect y="5.33" width="24" height="5.34" fill="#DD0000" />
                <rect y="10.67" width="24" height="5.33" fill="#FFCE00" />
              </svg>
              <svg v-else-if="opt.code === 'en'" class="flag-ico" viewBox="0 0 24 16" aria-hidden="true">
                <rect width="24" height="16" fill="#012169" />
                <path d="M0 0L24 16M24 0L0 16" stroke="#FFFFFF" stroke-width="3" />
                <path d="M0 0L24 16M24 0L0 16" stroke="#C8102E" stroke-width="1.5" />
                <path d="M12 0V16M0 8H24" stroke="#FFFFFF" stroke-width="5" />
                <path d="M12 0V16M0 8H24" stroke="#C8102E" stroke-width="3" />
              </svg>
              <svg v-else class="flag-ico" viewBox="0 0 24 16" aria-hidden="true">
                <rect width="8" height="16" fill="#002395" />
                <rect x="8" width="8" height="16" fill="#FFFFFF" />
                <rect x="16" width="8" height="16" fill="#ED2939" />
              </svg>
              <span class="lang-label">{{ opt.label }}</span>
            </button>
          </div>
        </div>
      </div>
    </div>

    <div class="container header-inner">
      <!-- Native Mobile Back Button on Subpages (< 768px) -->
      <button
        v-if="isSubPage"
        type="button"
        class="mobile-back-btn"
        :aria-label="lang === 'fr' ? 'Retour' : lang === 'en' ? 'Back' : 'Zurück'"
        @click="goBack"
      >
        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round">
          <path d="m15 18-6-6 6-6" />
        </svg>
      </button>

      <span v-if="isSubPage" class="mobile-screen-title">{{ mobileScreenTitle }}</span>

      <RouterLink :to="localizePath('/')" class="brand-logo-link brand-logo-stack" :class="{ 'hide-on-mobile-subpage': isSubPage }" aria-label="Wow Tour Home">
        <img :src="headerLogoColor" alt="Wow Tour" class="brand-logo-img brand-logo--color" />
        <img :src="headerLogoWhite" alt="" aria-hidden="true" class="brand-logo-img brand-logo--white" />
      </RouterLink>

      <nav class="main-nav" aria-label="Main navigation">
        <RouterLink :to="localizePath('/ausfluege')" class="nav-link">{{ UI_COPY.nav.excursions[lang] }}</RouterLink>
        <RouterLink :to="localizePath('/regionen')" class="nav-link">
          {{ lang === 'de' ? 'Regionen' : lang === 'fr' ? 'Régions' : 'Regions' }}
        </RouterLink>
        <RouterLink :to="localizePath('/flughafentransfer')" class="nav-link">{{ UI_COPY.nav.transfers[lang] }}</RouterLink>
        <RouterLink :to="localizePath('/preisliste')" class="nav-link">
          {{ lang === 'de' ? 'Preisliste' : lang === 'fr' ? 'Tarifs' : 'Prices' }}
        </RouterLink>
        <RouterLink :to="localizePath('/tipps')" class="nav-link">
          {{ lang === 'de' ? 'Tipps & FAQ' : lang === 'fr' ? 'Conseils & FAQ' : 'Guides' }}
        </RouterLink>
        <RouterLink :to="localizePath('/gaestebuch')" class="nav-link">{{ UI_COPY.nav.reviews[lang] }}</RouterLink>
        <RouterLink :to="localizePath('/ueber-uns')" class="nav-link">{{ UI_COPY.nav.about[lang] }}</RouterLink>
      </nav>

      <div class="header-actions">
        <RouterLink :to="localizePath('/kontakt')" class="btn btn-primary header-cta">
          {{ UI_COPY.nav.request[lang] }}
        </RouterLink>

        <button
          type="button"
          class="mobile-menu-btn"
          :aria-expanded="mobileMenuOpen"
          aria-label="Toggle menu"
          @click="mobileMenuOpen = !mobileMenuOpen"
        >
          <BrandIcon name="menu" :size="22" />
        </button>
      </div>
    </div>

    <div class="mobile-nav-panel" :class="{ 'is-open': mobileMenuOpen }">
      <RouterLink :to="localizePath('/ausfluege')" class="nav-link" @click="mobileMenuOpen = false">
        {{ UI_COPY.nav.excursions[lang] }}
      </RouterLink>
      <RouterLink :to="localizePath('/regionen')" class="nav-link" @click="mobileMenuOpen = false">
        {{ lang === 'de' ? 'Regionen' : lang === 'fr' ? 'Régions' : 'Regions' }}
      </RouterLink>
      <RouterLink :to="localizePath('/flughafentransfer')" class="nav-link" @click="mobileMenuOpen = false">
        {{ UI_COPY.nav.transfers[lang] }}
      </RouterLink>
      <RouterLink :to="localizePath('/preisliste')" class="nav-link" @click="mobileMenuOpen = false">
        {{ lang === 'de' ? 'Preisliste' : lang === 'fr' ? 'Tarifs' : 'Price List' }}
      </RouterLink>
      <RouterLink :to="localizePath('/tipps')" class="nav-link" @click="mobileMenuOpen = false">
        {{ lang === 'de' ? 'Tipps & FAQ' : lang === 'fr' ? 'Conseils & FAQ' : 'Guides & FAQ' }}
      </RouterLink>
      <RouterLink :to="localizePath('/gaestebuch')" class="nav-link" @click="mobileMenuOpen = false">
        {{ UI_COPY.nav.reviews[lang] }}
      </RouterLink>
      <RouterLink :to="localizePath('/ueber-uns')" class="nav-link" @click="mobileMenuOpen = false">
        {{ UI_COPY.nav.about[lang] }}
      </RouterLink>
      <RouterLink :to="localizePath('/kontakt')" class="btn btn-primary" @click="mobileMenuOpen = false">
        {{ UI_COPY.nav.request[lang] }}
      </RouterLink>
    </div>
  </header>

  <!-- Active Route Page with Smooth Transition -->
  <main ref="page">
    <!-- The two heaviest pages stay in memory, so going back to them is instant -->
    <RouterView v-slot="{ Component }">
      <KeepAlive :include="['HomeView', 'ExcursionsView']">
        <component :is="Component" />
      </KeepAlive>
    </RouterView>
  </main>

  <!-- Persistent Footer -->
  <footer class="site-footer">
    <div class="container">
      <div class="footer-grid">
        <div>
          <img :src="footerLogo" alt="Wow Tour" class="footer-logo" />
          <p style="max-width: 34ch; font-size: 0.94rem">
            {{ UI_COPY.footer.tagline[lang] }}
          </p>
          <div class="footer-socials" aria-label="Social Media">
            <a :href="socialLinks.facebook" target="_blank" rel="noopener noreferrer" class="footer-social-btn" aria-label="Facebook">
              <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                <path d="M13.5 22v-8.2h2.8l.4-3.2h-3.2V8.5c0-.9.3-1.6 1.6-1.6h1.7V4c-.3 0-1.3-.1-2.5-.1-2.5 0-4.2 1.5-4.2 4.3v2.4H7.3v3.2h2.8V22h3.4Z" />
              </svg>
            </a>
            <a :href="socialLinks.instagram" target="_blank" rel="noopener noreferrer" class="footer-social-btn" aria-label="Instagram">
              <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <rect x="2.5" y="2.5" width="19" height="19" rx="5.5" />
                <circle cx="12" cy="12" r="4.2" />
                <circle cx="17.5" cy="6.5" r="1" fill="currentColor" stroke="none" />
              </svg>
            </a>
            <a :href="socialLinks.tiktok" target="_blank" rel="noopener noreferrer" class="footer-social-btn" aria-label="TikTok">
              <svg width="15" height="15" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                <path d="M19.59 6.69a4.83 4.83 0 0 1-3.77-4.25V2h-3.45v13.67a2.89 2.89 0 0 1-2.88 2.5 2.89 2.89 0 0 1-2.89-2.89 2.89 2.89 0 0 1 2.89-2.89c.28 0 .54.04.79.1V9.01a6.33 6.33 0 0 0-.79-.05 6.34 6.34 0 0 0-6.34 6.34 6.34 6.34 0 0 0 6.34 6.34 6.34 6.34 0 0 0 6.33-6.34V8.69a8.18 8.18 0 0 0 4.78 1.52V6.76a4.85 4.85 0 0 1-1.01-.07Z" />
              </svg>
            </a>
          </div>
        </div>

        <div>
          <div class="footer-heading">{{ UI_COPY.footer.colNav[lang] }}</div>
          <ul class="footer-links">
            <li><RouterLink :to="localizePath('/ausfluege')">{{ UI_COPY.nav.excursions[lang] }}</RouterLink></li>
            <li><RouterLink :to="localizePath('/flughafentransfer')">{{ UI_COPY.nav.transfers[lang] }}</RouterLink></li>
            <li><RouterLink :to="localizePath('/preisliste')">{{ lang === 'de' ? 'Preisliste' : lang === 'fr' ? 'Tarifs' : 'Price List' }}</RouterLink></li>
            <li><RouterLink :to="localizePath('/tipps')">{{ lang === 'de' ? 'Tipps & Visum' : lang === 'fr' ? 'Conseils & Visa' : 'Guides & Visa' }}</RouterLink></li>
            <li><RouterLink :to="localizePath('/gaestebuch')">{{ UI_COPY.nav.reviews[lang] }}</RouterLink></li>
            <li><RouterLink :to="localizePath('/ueber-uns')">{{ UI_COPY.nav.about[lang] }}</RouterLink></li>
          </ul>
        </div>

        <div>
          <div class="footer-heading">{{ UI_COPY.footer.colRegions[lang] }}</div>
          <ul class="footer-links">
            <li v-for="r in siteStore.pickupRegions" :key="r.slug">
              <RouterLink :to="localizePath(`/regionen/${r.slug}`)">{{ r[lang] }}</RouterLink>
            </li>
          </ul>
        </div>

        <div>
          <div class="footer-heading">{{ UI_COPY.footer.colContact[lang] }}</div>
          <ul class="footer-links tabular">
            <li>
              <a :href="buildWhatsAppUrl('', 'eg')" target="_blank" rel="noopener noreferrer">
                <span class="ltr-isolate">{{ siteStore.contact.whatsappEg }}</span> (24/7)
              </a>
            </li>
            <li>
              <a :href="buildWhatsAppUrl('', 'de')" target="_blank" rel="noopener noreferrer">
                <span class="ltr-isolate">{{ siteStore.contact.whatsappDe }}</span>
              </a>
            </li>
            <li>
              <a :href="`mailto:${siteStore.contact.email}`">
                <span class="ltr-isolate">{{ siteStore.contact.email }}</span>
              </a>
            </li>
            <li>
              <span v-if="lang === 'fr'">16 Makadi Resort, Makadi Bay, Mer Rouge, Égypte</span>
              <span v-else class="ltr-isolate">{{ siteStore.contact.address }}</span>
            </li>
            <li style="margin-top: 8px; display: flex; gap: 14px">
              <RouterLink :to="localizePath('/impressum')">
                {{ lang === 'fr' ? 'Mentions légales' : lang === 'en' ? 'Legal Notice' : 'Impressum' }}
              </RouterLink>
              <RouterLink :to="localizePath('/datenschutz')">
                {{ lang === 'fr' ? 'Confidentialité' : lang === 'en' ? 'Privacy Policy' : 'Datenschutz' }}
              </RouterLink>
            </li>
          </ul>
        </div>
      </div>

      <div class="footer-bottom">
        <span>{{ UI_COPY.footer.copyright[lang] }}</span>
        <span class="ltr-isolate">{{ siteStore.contact.domain }}</span>
      </div>
    </div>
  </footer>

  <!-- Floating 24/7 WhatsApp Button (Desktop — appears after scrolling past hero, shifts left on sticky-form pages to prevent overlap) -->
  <a
    :href="floatingWaUrl"
    target="_blank"
    rel="noopener noreferrer"
    class="floating-wa"
    :class="{ 'is-visible': showFloatingWa, 'floating-wa--left': isStickyFormPage }"
    aria-label="WhatsApp 24/7"
    @click="trackEvent('contact_whatsapp', { placement: 'floating_desktop' })"
  >
    <span class="floating-wa-icon">
      <BrandIcon name="whatsapp" :size="22" animate="sway" />
    </span>
    <span class="floating-wa-text">WhatsApp 24/7</span>
  </a>

  <!-- GDPR / Google Consent Mode v2 Banner -->
  <ConsentBanner />

  <!-- Native Mobile Bottom Sheet Menu (< 768px) -->
  <MobileAppSheet :open="mobileMenuOpen" @close="mobileMenuOpen = false" />

  <!-- Modern Mobile App-Style 5-Tab Bottom Navigation Bar (< 768px) -->
  <nav class="mobile-bottom-nav" aria-label="Mobile navigation">
    <RouterLink :to="localizePath('/')" class="mobile-tab" exact-active-class="router-link-active">
      <span class="mobile-tab-pill"><BrandIcon name="compass" :size="20" /></span>
      <span>{{ lang === 'de' ? 'Start' : lang === 'fr' ? 'Accueil' : 'Home' }}</span>
    </RouterLink>
    <RouterLink :to="localizePath('/ausfluege')" class="mobile-tab">
      <span class="mobile-tab-pill"><BrandIcon name="destination" :size="20" /></span>
      <span>{{ lang === 'de' ? 'Ausflüge' : lang === 'fr' ? 'Excursions' : 'Tours' }}</span>
    </RouterLink>
    <RouterLink :to="localizePath('/flughafentransfer')" class="mobile-tab">
      <span class="mobile-tab-pill"><BrandIcon name="pickup" :size="20" /></span>
      <span>{{ lang === 'de' ? 'Transfer' : lang === 'fr' ? 'Transfert' : 'Transfer' }}</span>
    </RouterLink>
    <a
      :href="floatingWaUrl"
      target="_blank"
      rel="noopener noreferrer"
      class="mobile-tab mobile-tab--wa"
      @click="trackEvent('contact_whatsapp', { placement: 'mobile_dock' })"
    >
      <span class="mobile-tab-pill"><BrandIcon name="whatsapp" :size="20" /></span>
      <span>WhatsApp</span>
    </a>
    <button
      type="button"
      class="mobile-tab"
      :class="{ 'router-link-active': mobileMenuOpen }"
      :aria-expanded="mobileMenuOpen"
      @click="mobileMenuOpen = !mobileMenuOpen"
    >
      <span class="mobile-tab-pill"><BrandIcon name="menu" :size="20" /></span>
      <span>{{ lang === 'de' ? 'Mehr' : lang === 'fr' ? 'Plus' : 'More' }}</span>
    </button>
  </nav>
  </template>
</template>
