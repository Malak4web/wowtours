import { reactive, ref, watch } from 'vue';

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
  loadedLang: null,
  contact: {
    whatsappDe: '+49 176 87338564',
    whatsappDeDigits: '4917687338564',
    whatsappEg: '+20 102 238 8594',
    whatsappEgDigits: '201022388594',
    phoneOffice: '+20 109 921 1918',
    email: 'kontakt@wow-tour.de',
    emailAlt: 'kontakt@wow-ausfluege.de',
    domain: 'wowtoureg.com',
    social: {
      facebook: 'https://www.facebook.com/WowTourAegypten/',
      instagram: 'https://www.instagram.com/wow_tour_aegypten/',
      tiktok: 'https://www.tiktok.com/@wowtoureg',
    },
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

// The twelve brand photos also exist as light WebP copies; bust 1-year .webp cache on updated live photos.
const IMG_CACHE_V = '20270102b';
const withLightImage = (item) => {
  let img = item.image?.replace(/^\/assets\/images\/(WowTour-(?:0\d|1[0-2])-[\w-]+)\.jpg$/, '/assets/images/w/$1.webp');
  if (img && img.includes('/assets/images/w/WowTour-live-') && !img.includes('?v=')) {
    img = `${img}?v=${IMG_CACHE_V}`;
  }
  return { ...item, image: img };
};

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
  siteStore.loadedLang = data.payloadLang || 'all';
  siteStore.loaded = true;
  return true;
}

// Instant LCP hydration from inline server payload (0ms API wait)
if (typeof window !== 'undefined' && window.__INITIAL_SITE_DATA__) {
  hydrateFromPayload(window.__INITIAL_SITE_DATA__);
}

export async function loadSiteData(forceLang = null) {
  if (siteStore.loading) return;
  if (siteStore.loaded && !forceLang) return;
  siteStore.loading = true;
  try {
    const query = forceLang ? `?lang=${encodeURIComponent(forceLang)}` : '';
    const res = await fetch(`/api/site-data${query}`);
    if (res.ok) {
      const data = await res.json();
      hydrateFromPayload(data);
    }
  } finally {
    siteStore.loading = false;
  }
}

watch(lang, (newLang) => {
  if (siteStore.loaded && siteStore.loadedLang && siteStore.loadedLang !== 'all' && siteStore.loadedLang !== newLang) {
    loadSiteData(newLang);
  }
});

export const CATEGORY_LABELS = {
  all: { de: 'Alle', en: 'All', fr: 'Toutes' },
  culture: { de: 'Kulturausflüge', en: 'Cultural Tours', fr: 'Excursions culturelles' },
  desert: { de: 'Safari & Wüste', en: 'Safari & Desert', fr: 'Safari & Désert' },
  sea: { de: 'Meeresausflüge', en: 'Sea & Snorkeling', fr: 'Mer & Snorkeling' },
  multiday: { de: 'Rundreisen', en: 'Multi-Day Roundtrips', fr: 'Circuits (mehrtägig)' },
  // Legacy category aliases kept for deep-links & badges
  cairo: { de: 'Kairo & Pyramiden', en: 'Cairo & Pyramids', fr: 'Le Caire & Pyramides' },
  luxor: { de: 'Luxor, Dendera & Assuan', en: 'Luxor, Dendera & Aswan', fr: 'Louxor, Dendérah & Assouan' },
  city: { de: 'Hurghada & El Gouna', en: 'Hurghada & El Gouna', fr: 'Hurghada & El Gouna' },
};

export function matchesTourCategory(tour, filterCat) {
  if (!filterCat || filterCat === 'all') return true;
  if (filterCat === 'culture') {
    return ['cairo', 'luxor', 'city'].includes(tour.category);
  }
  if (filterCat === 'multiday') {
    if (tour.category === 'multiday') return true;
    const dur = `${tour.slug || ''} ${tour.duration?.de || ''} ${tour.duration?.en || ''}`.toLowerCase();
    return /\b([2-9]|1\d)\s*(tage|days|tagestour)/.test(dur);
  }
  return tour.category === filterCat;
}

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

export function localizePath(path, targetLang = lang.value) {
  if (!path || typeof path !== 'string') return '/';
  if (path.startsWith('http://') || path.startsWith('https://') || path.startsWith('mailto:') || path.startsWith('tel:')) {
    return path;
  }
  const clean = path.startsWith('/') ? path : `/${path}`;
  const stripped = clean.replace(/^\/(en|fr)(?=\/|$|\?|#)/, '') || '/';
  if (targetLang === 'en' || targetLang === 'fr') {
    return stripped === '/' ? `/${targetLang}` : `/${targetLang}${stripped}`;
  }
  return stripped;
}

export function buildWhatsAppUrl(contextText = '', number = 'eg', targetLang = lang.value) {
  const digits =
    number === 'de' ? siteStore.contact.whatsappDeDigits : siteStore.contact.whatsappEgDigits;
  let message = contextText;
  if (!message) {
    message =
      targetLang === 'en'
        ? 'Hello Wow Tour team, I would like to inquire about a private excursion / transfer in Egypt.'
        : targetLang === 'fr'
          ? 'Bonjour l’équipe Wow Tour, je souhaite me renseigner sur une excursion privée ou un transfert en Égypte.'
          : 'Hallo liebes Wow Tour Team, ich möchte mich unverbindlich nach einem Ausflug oder Transfer in Ägypten erkundigen.';
  }
  return `https://wa.me/${digits}?text=${encodeURIComponent(message)}`;
}

export function getReviewTourLink(review) {
  const titleHay = `${review.tour_name?.de || ''} ${review.tour_name?.en || ''} ${review.tour_name?.fr || ''}`.toLowerCase();
  const fullHay = `${titleHay} ${review.quote?.de || ''} ${review.quote?.en || ''}`.toLowerCase();

  if (titleHay.includes('weiße wüste') || titleHay.includes('white desert') || titleHay.includes('3 tage')) {
    return localizePath('/ausfluege/3-tage-kairo-weisse-wueste');
  }
  if (titleHay.includes('flugzeug') || titleHay.includes('by flight') || titleHay.includes('en avion')) {
    return localizePath('/ausfluege/tagesausflug-kairo-flugzeug');
  }
  if (titleHay.includes('2-tages') || titleHay.includes('2-day') || titleHay.includes('2 jours')) {
    return localizePath('/ausfluege/kairo-2-tage-privat');
  }
  if (titleHay.includes('luxor')) {
    return localizePath('/ausfluege/privater-ausflug-luxor');
  }
  if (titleHay.includes('jeep')) {
    return localizePath('/ausfluege/private-jeep-safari-reiten');
  }
  if (titleHay.includes('quad') && !titleHay.includes('kairo') && !titleHay.includes('cairo')) {
    return localizePath('/ausfluege/quad-tour-vormittag-nachmittag');
  }
  if (titleHay.includes('paradise') || titleHay.includes('schnorchel') || titleHay.includes('snorkeling') || titleHay.includes('insel')) {
    return localizePath('/ausfluege/paradise-insel-schnorchel-tour');
  }
  if (titleHay.includes('stadtrundfahrt') || titleHay.includes('city tour')) {
    return localizePath('/ausfluege/hurghada-stadtrundfahrt-privat');
  }
  if (titleHay.includes('transfer') && !titleHay.includes('kairo') && !titleHay.includes('luxor')) {
    return localizePath('/flughafentransfer');
  }
  if (titleHay.includes('kairo') || titleHay.includes('cairo') || titleHay.includes('pyramiden') || fullHay.includes('kairo')) {
    return localizePath('/ausfluege/privater-ausflug-kairo');
  }
  if (fullHay.includes('luxor')) {
    return localizePath('/ausfluege/privater-ausflug-luxor');
  }
  if (fullHay.includes('quad')) {
    return localizePath('/ausfluege/quad-tour-vormittag-nachmittag');
  }
  return localizePath('/ausfluege');
}
