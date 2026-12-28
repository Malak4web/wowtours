<script setup>
import { watch, onUnmounted } from 'vue';
import { RouterLink, useRoute, useRouter } from 'vue-router';
import BrandIcon from './BrandIcon.vue';
import { buildWhatsAppUrl, lang, localizePath, siteStore } from '../store/siteStore';
import { UI_COPY } from '../data/uiCopy';
import { trackEvent } from '../utils/tracking';

const route = useRoute();
const router = useRouter();

const switchLang = (code) => {
  lang.value = code;
  const target = localizePath(route.path, code);
  if (target !== route.path) {
    router.push({ path: target, query: route.query, hash: route.hash });
  }
};

const props = defineProps({
  open: { type: Boolean, default: false },
});

const emit = defineEmits(['close']);

watch(
  () => props.open,
  (val) => {
    document.body.style.overflow = val ? 'hidden' : '';
  }
);

onUnmounted(() => {
  document.body.style.overflow = '';
});

const close = () => emit('close');

const menuRows = [
  {
    to: '/ausfluege',
    icon: 'compass',
    tone: 'teal',
    title: () => UI_COPY.nav.excursions[lang.value],
    sub: () =>
      lang.value === 'de'
        ? `${siteStore.tours.length} private Touren & Rundreisen`
        : lang.value === 'fr'
          ? `${siteStore.tours.length} excursions privées & circuits`
          : `${siteStore.tours.length} private tours & roundtrips`,
  },
  {
    to: '/regionen',
    icon: 'destination',
    tone: 'orange',
    title: () => (lang.value === 'de' ? '9 Abholregionen' : lang.value === 'fr' ? '9 zones de prise en charge' : '9 Pickup Regions'),
    sub: () => 'Hurghada · El Gouna · Makadi · Marsa Alam',
  },
  {
    to: '/flughafentransfer',
    icon: 'pickup',
    tone: 'teal',
    title: () => UI_COPY.nav.transfers[lang.value],
    sub: () => (lang.value === 'de' ? 'Direkt ab Flughafen HRG ab €15' : lang.value === 'fr' ? 'Direct depuis l’aéroport HRG dès 15 €' : 'Direct from HRG airport from €15'),
  },
  {
    to: '/preisliste',
    icon: 'all-inclusive',
    tone: 'orange',
    title: () => (lang.value === 'de' ? 'Offizielle Preisliste' : lang.value === 'fr' ? 'Tarifs officiels' : 'Official Price List'),
    sub: () => (lang.value === 'de' ? 'Transparente Preise + PDF' : lang.value === 'fr' ? 'Tarifs transparents + PDF' : 'Transparent rates + PDF'),
  },
  {
    to: '/tipps',
    icon: 'on-time',
    tone: 'teal',
    title: () => (lang.value === 'de' ? 'Ägypten-Tipps & Visum' : lang.value === 'fr' ? 'Conseils Égypte & Visa' : 'Egypt Tips & Visa'),
    sub: () => (lang.value === 'de' ? 'Flughafen-Visum, Wetter & FAQ' : lang.value === 'fr' ? 'Visa à l’aéroport, météo & FAQ' : 'Airport visa, weather & FAQ'),
  },
  {
    to: '/gaestebuch',
    icon: 'small-groups',
    tone: 'orange',
    title: () => UI_COPY.nav.reviews[lang.value],
    sub: () => '5,0 ★ Google (171) · 100 % Facebook (407)',
  },
  {
    to: '/ueber-uns',
    icon: 'compass',
    tone: 'teal',
    title: () => UI_COPY.nav.about[lang.value],
    sub: () => 'We do with love',
  },
];
</script>

<template>
  <Teleport to="body">
    <div
      class="app-sheet-backdrop"
      :class="{ 'is-open': open }"
      :aria-hidden="!open"
      @click.self="close"
    >
      <div
        class="app-sheet"
        role="dialog"
        aria-modal="true"
        :aria-label="lang === 'fr' ? 'Menu' : lang === 'en' ? 'Menu' : 'Menü'"
      >
        <div class="app-sheet-handle-wrap" @click="close">
          <span class="app-sheet-handle" />
        </div>

        <div class="app-sheet-header">
          <div>
            <div class="app-sheet-title">Wow Tour</div>
            <div class="app-sheet-sub">We do with love · Hurghada</div>
          </div>
          <button
            type="button"
            class="app-sheet-close"
            :aria-label="lang === 'fr' ? 'Fermer' : 'Close'"
            @click="close"
          >
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round">
              <path d="M18 6 6 18M6 6l12 12" />
            </svg>
          </button>
        </div>

        <!-- Segmented Language Switcher -->
        <div class="app-sheet-lang" role="group" aria-label="Language">
          <button
            v-for="code in ['de', 'en', 'fr']"
            :key="code"
            type="button"
            class="app-sheet-lang-btn"
            :aria-pressed="lang === code"
            @click="switchLang(code)"
          >
            {{ code === 'de' ? 'Deutsch' : code === 'en' ? 'English' : 'Français' }}
          </button>
        </div>

        <!-- Native List Rows -->
        <nav class="app-sheet-list" aria-label="App menu">
          <RouterLink
            v-for="row in menuRows"
            :key="row.to"
            :to="localizePath(row.to)"
            class="app-sheet-row"
            @click="close"
          >
            <span class="app-sheet-icon" :class="`app-sheet-icon--${row.tone}`">
              <BrandIcon :name="row.icon" :size="20" />
            </span>
            <span class="app-sheet-row-copy">
              <span class="app-sheet-row-title">{{ row.title() }}</span>
              <span class="app-sheet-row-sub">{{ row.sub() }}</span>
            </span>
            <span class="app-sheet-chevron" aria-hidden="true">
              <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                <path d="m9 18 6-6-6-6" />
              </svg>
            </span>
          </RouterLink>
        </nav>

        <!-- Bottom Primary Actions -->
        <div class="app-sheet-footer">
          <RouterLink :to="localizePath('/kontakt')" class="btn btn-primary app-sheet-cta" @click="close">
            {{ UI_COPY.nav.request[lang] }}
          </RouterLink>
          <a
            :href="buildWhatsAppUrl('', 'eg')"
            target="_blank"
            rel="noopener noreferrer"
            class="app-sheet-wa"
            @click="trackEvent('contact_whatsapp', { placement: 'mobile_sheet' }); close()"
          >
            <BrandIcon name="whatsapp" :size="20" />
            <span>WhatsApp 24/7</span>
          </a>
        </div>
      </div>
    </div>
  </Teleport>
</template>
