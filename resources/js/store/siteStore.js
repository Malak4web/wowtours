import { reactive, ref } from 'vue';

function detectInitialLang() {
  if (typeof window === 'undefined') return 'de';
  const path = window.location.pathname || '';
  if (path === '/en' || path.startsWith('/en/')) return 'en';
  if (path === '/fr' || path.startsWith('/fr/')) return 'fr';
  const urlLang = new URLSearchParams(window.location.search).get('lang');
  return ['de', 'en', 'fr'].includes(urlLang) ? urlLang : 'de';
}

export const lang = ref(detectInitialLang());

export const siteStore = reactive({
  loaded: false,
  loading: false,
  contact: {
    whatsappDe: '+49 176 87338564',
    whatsappDeDigits: '4917687338564',
    whatsappEg: '+20 102 238 8594',
    whatsappEgDigits: '201022388594',
    phoneOffice: '+20 109 921 1918',
    email: 'kontakt@wow-tour.de',
    emailAlt: 'kontakt@wow-ausfluege.de',
    domain: 'wow-tour.de',
    address: '16 Makadi Resort, Makadi Bay, Red Sea, Ägypten',
    register: 'Registernr. 47425 · Steuernr. 5/11039/555/3/2',
    slogan: 'We do with love',
  },
  reviewProfiles: {
    totalCount: 646,
    averageRating: '5,0',
    facebook: {
      name: 'Facebook',
      score: '100 %',
      count: 407,
      url: 'https://www.facebook.com/WowTourAegypten/reviews/',
      writeUrl: 'https://www.facebook.com/WowTourAegypten/reviews/#write-review',
    },
    google: {
      name: 'Google',
      score: '5,0 ★',
      count: 171,
      url: 'https://g.co/kgs/gTukmx',
      writeUrl: 'https://g.co/kgs/gTukmx',
    },
    tripadvisor: {
      name: 'TripAdvisor',
      score: '4,9 ★',
      count: 68,
      url: 'https://www.tripadvisor.de/Attraction_Review-g297549-d25043977-Reviews-Wow_Tour-Hurghada_Red_Sea_and_Sinai.html',
      writeUrl: 'https://www.tripadvisor.de/UserReviewEdit-g297549-d25043977-Wow_Tour-Hurghada_Red_Sea_and_Sinai.html',
    },
  },
  pickupRegions: [],
  tours: [],
  destinations: [],
  transfers: [],
  reviews: [],
  faqs: [],
  guides: [],
  preselectedItem: '',
});

// The twelve brand photos also exist as light WebP copies; anything else is served as is.
const withLightImage = (item) => ({
  ...item,
  image: item.image?.replace(/^\/assets\/images\/(WowTour-(?:0\d|1[0-2])-[\w-]+)\.jpg$/, '/assets/images/w/$1.webp'),
});

function hydrateFromPayload(data) {
  if (!data) return false;
  if (data.contact) siteStore.contact = data.contact;
  if (data.reviewProfiles) siteStore.reviewProfiles = data.reviewProfiles;
  siteStore.pickupRegions = data.pickupRegions || [];
  siteStore.tours = (data.tours || []).map(withLightImage);
  siteStore.destinations = (data.destinations || []).map(withLightImage);
  siteStore.transfers = data.transfers || [];
  siteStore.reviews = data.reviews || [];
  siteStore.faqs = data.faqs || [];
  siteStore.guides = (data.guides || []).map(withLightImage);
  siteStore.loaded = true;
  return true;
}

// Instant LCP hydration from inline server payload (0ms API wait)
if (typeof window !== 'undefined' && window.__INITIAL_SITE_DATA__) {
  hydrateFromPayload(window.__INITIAL_SITE_DATA__);
}

export async function loadSiteData() {
  if (siteStore.loaded || siteStore.loading) return;
  siteStore.loading = true;
  try {
    const res = await fetch('/api/site-data');
    if (res.ok) {
      const data = await res.json();
      hydrateFromPayload(data);
    }
  } finally {
    siteStore.loading = false;
  }
}

export const CATEGORY_LABELS = {
  all: { de: 'Alle Ausflüge', en: 'All Excursions', fr: 'Toutes les excursions' },
  cairo: { de: 'Kairo & Pyramiden', en: 'Cairo & Pyramids', fr: 'Le Caire & Pyramides' },
  luxor: { de: 'Luxor, Dendera & Assuan', en: 'Luxor, Dendera & Aswan', fr: 'Louxor, Dendérah & Assouan' },
  sea: { de: 'Rotes Meer & Schnorcheln', en: 'Red Sea & Snorkeling', fr: 'Mer Rouge & Snorkeling' },
  desert: { de: 'Wüste & Quad', en: 'Desert & Quad', fr: 'Désert & Quad' },
  city: { de: 'Hurghada & El Gouna', en: 'Hurghada & El Gouna', fr: 'Hurghada & El Gouna' },
  multiday: { de: 'Rundreisen (3–11 Tage)', en: 'Roundtrips (3–11 Days)', fr: 'Circuits (3–11 jours)' },
};

export function classifyReviewCategory(review) {
  const hay = `${review.tour_name?.de || ''} ${review.tour_name?.en || ''} ${review.quote?.de || ''}`.toLowerCase();
  if (hay.includes('weiße wüste') || hay.includes('white desert') || hay.includes('3 tage') || hay.includes('2 tage') || hay.includes('rundreise')) {
    return 'multiday';
  }
  if (hay.includes('luxor') || hay.includes('assuan') || hay.includes('dendera')) return 'luxor';
  if (hay.includes('kairo') || hay.includes('cairo') || hay.includes('pyramiden')) return 'cairo';
  if (hay.includes('quad') || hay.includes('jeep') || hay.includes('wüste') || hay.includes('desert')) return 'desert';
  if (hay.includes('schnorchel') || hay.includes('insel') || hay.includes('delfin') || hay.includes('boot') || hay.includes('meer')) return 'sea';
  if (hay.includes('transfer')) return 'transfers';
  return 'city';
}

export function getReviewsForCategory(category, limit = 3) {
  const all = siteStore.reviews || [];
  if (!all.length) return [];
  const exact = all.filter((r) => classifyReviewCategory(r) === category);
  if (exact.length >= limit) return exact.slice(0, limit);
  const rest = all.filter((r) => !exact.includes(r));
  return [...exact, ...rest].slice(0, limit);
}

export function getReviewTourLink(review) {
  const hay = `${review.tour_name?.de || ''} ${review.tour_name?.en || ''} ${review.quote?.de || ''}`.toLowerCase();
  if (hay.includes('weiße wüste') || hay.includes('white desert') || hay.includes('3 tage')) {
    return '/ausfluege/3-tage-kairo-weisse-wueste';
  }
  if (hay.includes('flug') || hay.includes('flight')) return '/ausfluege/kairo-mit-dem-flugzeug';
  if (hay.includes('luxor')) return '/ausfluege/privater-ausflug-luxor';
  if (hay.includes('kairo') || hay.includes('cairo') || hay.includes('pyramiden')) return '/ausfluege/privater-ausflug-kairo';
  if (hay.includes('paradise') || hay.includes('schnorchel') || hay.includes('insel')) return '/ausfluege/paradise-insel-schnorchel-tour';
  if (hay.includes('quad') || hay.includes('jeep')) return '/ausfluege/quad-tour-vormittag-nachmittag';
  if (hay.includes('transfer')) return '/flughafentransfer';
  return '/ausfluege';
}
