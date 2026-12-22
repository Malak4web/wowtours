<script setup>
import { computed, ref } from 'vue';
import { RouterLink, useRoute, useRouter } from 'vue-router';
import BrandIcon from '../components/BrandIcon.vue';
import MobileAppSheet from '../components/MobileAppSheet.vue';
import ConsentBanner from '../components/ConsentBanner.vue';
import MobileHomeScreen from './screens/MobileHomeScreen.vue';
import MobileExcursionsScreen from './screens/MobileExcursionsScreen.vue';
import MobileTourDetailScreen from './screens/MobileTourDetailScreen.vue';
import MobileTransfersScreen from './screens/MobileTransfersScreen.vue';
import MobileRegionsScreen from './screens/MobileRegionsScreen.vue';
import MobilePriceListScreen from './screens/MobilePriceListScreen.vue';
import MobileContentScreens from './screens/MobileContentScreens.vue';
import { lang, siteStore } from '../store/siteStore';
import { UI_COPY } from '../data/uiCopy';
import { trackEvent } from '../utils/tracking';

const route = useRoute();
const router = useRouter();
const sheetOpen = ref(false);

const activeScreen = computed(() => {
  const n = route.name;
  if (n === 'home') return MobileHomeScreen;
  if (n === 'excursions') return MobileExcursionsScreen;
  if (n === 'tour-detail') return MobileTourDetailScreen;
  if (n === 'transfers') return MobileTransfersScreen;
  if (n === 'regions' || n === 'destinations' || n === 'region-detail' || n === 'destination-detail') {
    return MobileRegionsScreen;
  }
  if (n === 'pricelist' || n === 'price-list') return MobilePriceListScreen;
  return MobileContentScreens;
});

// Full-bleed hero screens render their own floating glass back button & sticky bottom booking dock
const isImmersiveDetail = computed(
  () =>
    route.name === 'tour-detail' ||
    route.name === 'region-detail' ||
    route.name === 'destination-detail'
);

const isHome = computed(() => route.name === 'home');

const screenTitle = computed(() => {
  const map = {
    excursions: UI_COPY.nav.excursions[lang.value],
    transfers: lang.value === 'de' ? 'Flughafentransfer' : lang.value === 'ar' ? 'توصيل المطار' : 'Airport Transfer',
    regions: lang.value === 'de' ? '9 Regionen' : lang.value === 'ar' ? '9 مناطق' : '9 Regions',
    destinations: lang.value === 'de' ? '9 Regionen' : lang.value === 'ar' ? '9 مناطق' : '9 Regions',
    pricelist: lang.value === 'de' ? 'Preisliste' : lang.value === 'ar' ? 'قائمة الأسعار' : 'Price List',
    'price-list': lang.value === 'de' ? 'Preisliste' : lang.value === 'ar' ? 'قائمة الأسعار' : 'Price List',
    guides: lang.value === 'de' ? 'Tipps & FAQ' : lang.value === 'ar' ? 'نصائح وتأشيرة' : 'Tips & FAQ',
    reviews: UI_COPY.nav.reviews[lang.value],
    guestbook: UI_COPY.nav.reviews[lang.value],
    about: UI_COPY.nav.about[lang.value],
    contact: lang.value === 'de' ? 'Kontakt & Anfrage' : lang.value === 'ar' ? 'تواصل وحجز' : 'Contact & Inquiry',
    impressum: lang.value === 'ar' ? 'البيانات القانونية' : 'Impressum',
    datenschutz: lang.value === 'ar' ? 'سياسة الخصوصية' : 'Datenschutz',
  };
  return map[route.name] || 'Wow Tour';
});

const goBack = () => {
  if (window.history.length > 1) router.back();
  else router.push('/');
};

const cycleLang = () => {
  const order = ['de', 'en', 'ar'];
  lang.value = order[(order.indexOf(lang.value) + 1) % order.length];
};
</script>

<template>
  <div class="ma-shell" :class="{ 'ma-shell--detail': isImmersiveDetail }">
    <!-- Minimal Native Top Bar for Standard Inner Screens (NOT Home, NOT Immersive Detail) -->
    <header v-if="!isHome && !isImmersiveDetail" class="ma-topbar">
      <button
        type="button"
        class="ma-icon-btn"
        :aria-label="lang === 'ar' ? 'رجوع' : lang === 'en' ? 'Back' : 'Zurück'"
        @click="goBack"
      >
        <svg class="ma-rtl-flip" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round">
          <path d="m15 18-6-6 6-6" />
        </svg>
      </button>

      <h1 class="ma-topbar-title">{{ screenTitle }}</h1>

      <button type="button" class="ma-lang-chip" @click="cycleLang">
        {{ lang === 'ar' ? 'عربي' : lang.toUpperCase() }}
      </button>
    </header>

    <!-- Active Dedicated Mobile Screen -->
    <main class="ma-viewport">
      <component :is="activeScreen" @open-menu="sheetOpen = true" />

      <!-- Ultra-Minimal App Legal Strip (No bloated website footer!) -->
      <div v-if="!isImmersiveDetail" class="ma-mini-legal">
        <span>© Wow Tour · We do with love</span>
        <span class="ma-mini-legal-links">
          <RouterLink to="/impressum">{{ lang === 'ar' ? 'قانوني' : 'Impressum' }}</RouterLink>
          <span>·</span>
          <RouterLink to="/datenschutz">{{ lang === 'ar' ? 'الخصوصية' : 'Datenschutz' }}</RouterLink>
        </span>
      </div>
    </main>

    <!-- Native Dark Floating Glass 5-Tab Dock (Hidden on Immersive Detail where Booking Bar lives) -->
    <nav v-if="!isImmersiveDetail" class="ma-dock" aria-label="App navigation">
      <RouterLink to="/" class="ma-dock-tab" exact-active-class="is-active">
        <span class="ma-dock-icon"><BrandIcon name="compass" :size="20" /></span>
        <span class="ma-dock-label">{{ lang === 'de' ? 'Start' : lang === 'ar' ? 'الرئيسية' : 'Home' }}</span>
      </RouterLink>

      <RouterLink to="/ausfluege" class="ma-dock-tab" active-class="is-active">
        <span class="ma-dock-icon"><BrandIcon name="destination" :size="20" /></span>
        <span class="ma-dock-label">{{ lang === 'de' ? 'Touren' : lang === 'ar' ? 'الرحلات' : 'Tours' }}</span>
      </RouterLink>

      <RouterLink to="/flughafentransfer" class="ma-dock-tab" active-class="is-active">
        <span class="ma-dock-icon"><BrandIcon name="pickup" :size="20" /></span>
        <span class="ma-dock-label">{{ lang === 'de' ? 'Transfer' : lang === 'ar' ? 'التوصيل' : 'Transfer' }}</span>
      </RouterLink>

      <a
        :href="`https://wa.me/${siteStore.contact.whatsappEgDigits}`"
        target="_blank"
        rel="noopener noreferrer"
        class="ma-dock-tab ma-dock-tab--wa"
        @click="trackEvent('contact_whatsapp', { placement: 'mobile_app_dock' })"
      >
        <span class="ma-dock-icon"><BrandIcon name="whatsapp" :size="20" /></span>
        <span class="ma-dock-label">WhatsApp</span>
      </a>

      <button
        type="button"
        class="ma-dock-tab"
        :class="{ 'is-active': sheetOpen }"
        @click="sheetOpen = !sheetOpen"
      >
        <span class="ma-dock-icon"><BrandIcon name="menu" :size="20" /></span>
        <span class="ma-dock-label">{{ lang === 'de' ? 'Mehr' : lang === 'ar' ? 'المزيد' : 'More' }}</span>
      </button>
    </nav>

    <MobileAppSheet :open="sheetOpen" @close="sheetOpen = false" />
    <ConsentBanner />
  </div>
</template>
