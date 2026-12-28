const DEFAULT_BASE_URL = 'https://wowtoureg.com';

const STATIC_SEO = {
  home: {
    de: {
      title: 'Private Ausflüge in Ägypten & Hurghada ab €25 | Wow Tour',
      description:
        'Private Ausflüge in Ägypten ab Hurghada, El Gouna, Makadi Bay, Soma Bay & Marsa Alam: Kairo, Luxor & Rotes Meer. 5,0 ★ Google (171 Bewertungen) · Ohne Verkaufsstopps.',
    },
    en: {
      title: 'Private Excursions in Egypt & Hurghada from €25 | Wow Tour',
      description:
        'Private excursions in Egypt from Hurghada, El Gouna, Makadi Bay, Soma Bay & Marsa Alam: Cairo, Luxor & Red Sea. 5.0 ★ Google (171 reviews), German & English guides, zero shopping stops.',
    },
    fr: {
      title: 'Excursions privées en Égypte & à Hurghada dès 25 € | Wow Tour',
      description:
        'Excursions privées en Égypte au départ d’Hurghada, El Gouna, Makadi Bay, Soma Bay & Marsa Alam : Le Caire, Louxor & mer Rouge. 5,0 ★ Google (171 avis), sans arrêts commerciaux.',
    },
  },
  excursions: {
    de: {
      title: 'Alle 38 Ausflüge & Ägypten-Rundreisen ab Hurghada | Wow Tour',
      description:
        'Alle 38 privaten & Kleingruppen-Ausflüge ab Hurghada: Kairo, Luxor, Abu Simbel, Schnorcheln, Quad-Safari & Ägypten-Rundreisen. Garantiert ohne Verkaufsstopps.',
    },
    en: {
      title: 'All 38 Excursions & Egypt Roundtrips from Hurghada | Wow Tour',
      description:
        'Explore 38 private & small-group excursions from Hurghada: Cairo Pyramids, Luxor, Abu Simbel, Red Sea snorkeling, desert quad safaris & multi-day roundtrips. Zero shopping stops.',
    },
    fr: {
      title: 'Toutes les 38 excursions & circuits en Égypte depuis Hurghada | Wow Tour',
      description:
        'Découvrez 38 excursions privées depuis Hurghada : Le Caire, Louxor, Abou Simbel, snorkeling en mer Rouge, safari quad & circuits. Sans arrêts commerciaux.',
    },
  },
  destinations: {
    de: {
      title: 'Alle 9 Abholregionen am Roten Meer & Kairo | Wow Tour',
      description:
        'Direkte Hotelabholung für private Ausflüge & Flughafentransfers in Hurghada, El Gouna, Sahl Hasheesh, Makadi Bay, Soma Bay, Safaga, El Quseir, Marsa Alam & Kairo.',
    },
    en: {
      title: '9 Red Sea & Egypt Departure Regions | Wow Tour',
      description:
        'Direct hotel pick-up for private excursions & airport transfers across Hurghada, El Gouna, Sahl Hasheesh, Makadi Bay, Soma Bay, Safaga, El Quseir, Marsa Alam & Cairo.',
    },
    fr: {
      title: '9 régions de prise en charge en mer Rouge & Égypte | Wow Tour',
      description:
        'Prise en charge directe à votre hôtel pour excursions privées & transferts à Hurghada, El Gouna, Sahl Hasheesh, Makadi Bay, Soma Bay, Safaga, El Quseir, Marsa Alam & Le Caire.',
    },
  },
  transfers: {
    de: {
      title: 'Privater Flughafentransfer Hurghada (HRG) ab €15 | Wow Tour',
      description:
        'Direkter privater Flughafentransfer ab Hurghada (HRG): Hurghada €15, El Gouna/Makadi/Sahl Hasheesh €20, Soma Bay/Safaga €25, El Quseir €50, Marsa Alam €60. Barzahlung bei Ankunft.',
    },
    en: {
      title: 'Private Hurghada Airport Transfer (HRG) from €15 | Wow Tour',
      description:
        'Direct private Hurghada Airport (HRG) transfers per vehicle (1–4 guests): Hurghada €15, El Gouna/Makadi/Sahl Hasheesh €20, Soma Bay/Safaga €25, El Quseir €50, Marsa Alam €60. Pay on arrival.',
    },
    fr: {
      title: 'Transfert privé aéroport Hurghada (HRG) dès 15 € | Wow Tour',
      description:
        'Transferts privés directs depuis l’aéroport d’Hurghada (HRG) par véhicule : Hurghada 15 €, El Gouna/Makadi/Sahl Hasheesh 20 €, Soma Bay/Safaga 25 €, El Quseir 50 €, Marsa Alam 60 €.',
    },
  },
  pricelist: {
    de: {
      title: 'Offizielle Preisliste 2026/2027 — Alle 38 Ausflüge & Transfers | Wow Tour',
      description:
        'Transparente Festpreise in Euro für alle 38 privaten Ägypten-Ausflüge & Flughafentransfers ab Hurghada. Keine versteckten Kosten, Barzahlung bei Abholung.',
    },
    en: {
      title: 'Official Price List 2026/2027 — All 38 Excursions & Transfers | Wow Tour',
      description:
        'Transparent fixed EUR prices for all 38 private Egypt excursions & Hurghada airport transfers. Zero hidden fees, free 24h cancellation, cash payment on pick-up.',
    },
    fr: {
      title: 'Tarifs officiels 2026/2027 — 38 excursions & transferts | Wow Tour',
      description:
        'Tarifs fixes et transparents en euros pour nos 38 excursions privées en Égypte et transferts aéroport Hurghada. Annulation gratuite 24h avant.',
    },
  },
  guides: {
    de: {
      title: 'Ägypten-Visum am Flughafen ($25), Hurghada Tipps & FAQ | Wow Tour',
      description:
        'Insider-Tipps für Ihren Ägypten-Urlaub: $25-Visum direkt am Bankschalter im Flughafen Hurghada, Senzo Mall, Trinkgeld, Kleidung & Antworten auf alle häufigen Fragen.',
    },
    en: {
      title: 'Egypt Airport Visa ($25 Guide), Hurghada Tips & FAQ | Wow Tour',
      description:
        'Practical Egypt travel guides from local experts: official $25 Hurghada airport bank visa, Senzo Mall, tipping etiquette, weather & frequently asked questions.',
    },
    fr: {
      title: 'Visa Égypte aéroport (25 $), conseils Hurghada & FAQ | Wow Tour',
      description:
        'Guides pratiques pour l’Égypte : visa officiel à 25 $ au guichet bancaire de l’aéroport d’Hurghada, conseils locaux, Senzo Mall & réponses aux questions fréquentes.',
    },
  },
  guestbook: {
    de: {
      title: 'Gästebuch & 646+ Bewertungen (5,0 ★ Google · 100 % Facebook) | Wow Tour',
      description:
        'Echte Gästebewertungen über Wow Tour Hurghada: 5,0 ★ auf Google (171 Bewertungen), 100 % Empfehlung auf Facebook (407) und 4,9 ★ auf TripAdvisor.',
    },
    en: {
      title: 'Guestbook & 646+ Verified Reviews (5.0 ★ Google) | Wow Tour',
      description:
        'Read real verified traveler reviews for Wow Tour Hurghada: 5.0 ★ on Google (171 reviews), 100% Recommended on Facebook (407), and 4.9 ★ on TripAdvisor (68).',
    },
    fr: {
      title: 'Livre d’or & 646+ avis vérifiés (5,0 ★ Google) | Wow Tour',
      description:
        'Découvrez les avis vérifiés des voyageurs Wow Tour Hurghada : 5,0 ★ sur Google (171 avis), 100 % recommandé sur Facebook (407) et 4,9 ★ sur TripAdvisor.',
    },
  },
  about: {
    de: {
      title: 'Über Wow Tour Hurghada — We do with love | Qualität durch Individualität',
      description:
        'Lernen Sie Ahmed und das Team von Wow Tour in Makadi Bay, Hurghada kennen. Offiziell lizenzierte Agentur (Registernr. 47425) für private Ausflüge ohne Verkaufsstopps.',
    },
    en: {
      title: 'About Wow Tour Hurghada — We do with love | Licensed Local Agency',
      description:
        'Meet Ahmed & the Wow Tour team in Makadi Bay, Hurghada. Officially licensed Egyptian excursion agency (Reg. 47425) offering private tours without shopping stops.',
    },
    fr: {
      title: 'À propos de Wow Tour Hurghada — We do with love | Agence locale',
      description:
        'Rencontrez Ahmed et l’équipe Wow Tour à Makadi Bay, Hurghada. Agence égyptienne agréée (Reg. 47425) spécialisée dans les excursions privées sans arrêts shopping.',
    },
  },
  contact: {
    de: {
      title: 'Ausflug oder Transfer unverbindlich anfragen (24/7 WhatsApp) | Wow Tour',
      description:
        'Kontaktieren Sie Wow Tour Hurghada 24/7 per WhatsApp (+20 102 238 8594 oder +49 176 87338564) oder Anfrageformular — schnelle, persönliche Antwort auf Deutsch.',
    },
    en: {
      title: 'Book or Inquire About Egypt Excursions (24/7 WhatsApp) | Wow Tour',
      description:
        'Contact Wow Tour Hurghada 24/7 via WhatsApp (+20 102 238 8594 or +49 176 87338564) or inquiry form for private Egypt excursions & airport transfers.',
    },
    fr: {
      title: 'Réserver ou demander un devis excursion Égypte (WhatsApp 24/7) | Wow Tour',
      description:
        'Contactez Wow Tour Hurghada 24/7 sur WhatsApp (+20 102 238 8594) ou par formulaire pour vos excursions privées en Égypte et transferts aéroport.',
    },
  },
  impressum: {
    de: {
      title: 'Impressum — Wow Tour Hurghada / Makadi Bay',
      description: 'Rechtliche Angaben und Kontaktinformationen von Wow Tour Hurghada / Makadi Bay (Registernr. 47425).',
    },
    en: {
      title: 'Legal Notice (Impressum) — Wow Tour Hurghada / Makadi Bay',
      description: 'Legal notice and official registration details for Wow Tour Hurghada / Makadi Bay (Reg. No. 47425).',
    },
    fr: {
      title: 'Mentions légales — Wow Tour Hurghada / Makadi Bay',
      description: 'Mentions légales et coordonnées officielles de Wow Tour Hurghada / Makadi Bay (Reg. 47425).',
    },
  },
  datenschutz: {
    de: {
      title: 'Datenschutz — Wow Tour Hurghada',
      description: 'Datenschutzerklärung von Wow Tour Hurghada gemäß DSGVO.',
    },
    en: {
      title: 'Privacy Policy — Wow Tour Hurghada',
      description: 'GDPR-compliant privacy policy for Wow Tour Hurghada.',
    },
    fr: {
      title: 'Politique de confidentialité — Wow Tour Hurghada',
      description: 'Politique de confidentialité conforme au RGPD de Wow Tour Hurghada.',
    },
  },
};

function truncateMeta(text, max = 152) {
  if (!text) return '';
  const clean = String(text).replace(/\s+/g, ' ').trim();
  if (clean.length <= max) return clean;
  let slice = clean.slice(0, max);
  const lastSpace = slice.lastIndexOf(' ');
  if (lastSpace > 80) slice = slice.slice(0, lastSpace);
  return `${slice.replace(/[\s,;:\-–—]+$/, '')}…`;
}

function setMeta(selector, attr, value) {
  if (!value || typeof document === 'undefined') return;
  let el = document.head.querySelector(selector);
  if (!el) {
    el = document.createElement('meta');
    if (selector.includes('property=')) {
      const m = selector.match(/property="([^"]+)"/);
      if (m) el.setAttribute('property', m[1]);
    } else {
      const m = selector.match(/name="([^"]+)"/);
      if (m) el.setAttribute('name', m[1]);
    }
    document.head.appendChild(el);
  }
  el.setAttribute(attr, value);
}

function setLink(selector, href) {
  if (!href || typeof document === 'undefined') return;
  const el = document.head.querySelector(selector);
  if (el) el.setAttribute('href', href);
}

export function syncRouteSeo(route, langCode, siteStore) {
  if (typeof document === 'undefined') return;
  const code = ['de', 'en', 'fr'].includes(langCode) ? langCode : 'de';

  document.documentElement.lang = code;
  document.documentElement.dir = 'ltr';

  const origin =
    typeof window !== 'undefined' && window.location.origin && !window.location.origin.includes('localhost')
      ? window.location.origin
      : DEFAULT_BASE_URL;

  const rawPath = route.path === '/' ? '/' : route.path.replace(/\/+$/, '');
  const strippedPath = rawPath.replace(/^\/(en|fr)(?=\/|$)/, '') || '/';
  const deUrl = strippedPath === '/' ? `${origin}/` : `${origin}${strippedPath}`;
  const enUrl = strippedPath === '/' ? `${origin}/en` : `${origin}/en${strippedPath}`;
  const frUrl = strippedPath === '/' ? `${origin}/fr` : `${origin}/fr${strippedPath}`;
  const canonical = code === 'en' ? enUrl : code === 'fr' ? frUrl : deUrl;

  let title = '';
  let description = '';
  let image = `${origin}/assets/images/w/WowTour-01-hero-desert-sunrise.webp`;

  if (route.name === 'tour-detail' && route.params.slug) {
    const tour = (siteStore.tours || []).find((t) => t.slug === route.params.slug);
    if (!tour) {
      return;
    }
    const tourTitle = tour.title?.[code] || tour.title?.de || '';
    const tourSummary = tour.summary?.[code] || tour.summary?.de || '';
    title =
      code === 'en'
        ? `${tourTitle} (from €${tour.price_eur}) | Wow Tour Hurghada`
        : code === 'fr'
          ? `${tourTitle} (dès ${tour.price_eur} €) | Wow Tour Hurghada`
          : `${tourTitle} (ab €${tour.price_eur}) | Wow Tour Hurghada`;
    description = truncateMeta(tourSummary, 152);
    if (tour.image) {
      image = tour.image.startsWith('http') ? tour.image : `${origin}${tour.image}`;
    }
  } else if (route.name === 'local-tour' && route.params.regionSlug && route.params.tourSlug) {
    const region = (siteStore.destinations || []).find((d) => d.slug === route.params.regionSlug);
    const tour = (siteStore.tours || []).find((t) => t.slug === route.params.tourSlug);
    if (!region || !tour) {
      return;
    }
    const regionName = region.name?.[code] || region.name?.de || '';
    const tourTitle = tour.title?.[code] || tour.title?.de || '';
    title =
      code === 'en'
        ? `${tourTitle} from ${regionName} (from €${tour.price_eur}) | Wow Tour`
        : code === 'fr'
          ? `${tourTitle} depuis ${regionName} (dès ${tour.price_eur} €) | Wow Tour`
          : `${tourTitle} ab ${regionName} (ab €${tour.price_eur}) | Wow Tour`;
    description =
      code === 'en'
        ? `Direct hotel pick-up in ${regionName} for ${tourTitle} from €${tour.price_eur}. Private vehicle, licensed guide, zero shopping stops, cash on pick-up.`
        : code === 'fr'
          ? `Prise en charge directe à ${regionName} pour ${tourTitle} dès ${tour.price_eur} €. Véhicule privé, guide agréé, zéro arrêt shopping.`
          : `Direkte Hotelabholung in ${regionName}: ${tourTitle} ab €${tour.price_eur}. Privates Fahrzeug, deutschsprachiger Guide, garantiert ohne Verkaufsstopps.`;
    if (tour.image) {
      image = tour.image.startsWith('http') ? tour.image : `${origin}${tour.image}`;
    }
  } else if (route.name === 'guide-detail' && route.params.slug) {
    const guide = (siteStore.guides || []).find((g) => g.slug === route.params.slug);
    if (!guide) {
      return;
    }
    const guideTitle = guide.title?.[code] || guide.title?.de || '';
    const guideSummary = guide.summary?.[code] || guide.summary?.de || '';
    title = `${guideTitle} | Wow Tour`;
    description = truncateMeta(guideSummary, 152);
    if (guide.image) {
      image = guide.image.startsWith('http') ? guide.image : `${origin}${guide.image}`;
    }
  } else if (route.name === 'destination-detail' && route.params.slug) {
    const dest = (siteStore.destinations || []).find((d) => d.slug === route.params.slug);
    if (!dest) {
      return;
    }
    const destName = dest.name?.[code] || dest.name?.de || '';
    const destDesc = dest.description?.[code] || dest.description?.de || '';
    title =
      code === 'en'
        ? `Private Excursions & Airport Transfers from ${destName} | Wow Tour`
        : code === 'fr'
          ? `Excursions privées & transferts aéroport depuis ${destName} | Wow Tour`
          : `Private Ausflüge & Flughafentransfer ab ${destName} | Wow Tour`;
    description = truncateMeta(destDesc, 152);
    if (dest.image) {
      image = dest.image.startsWith('http') ? dest.image : `${origin}${dest.image}`;
    }
  } else {
    const key = STATIC_SEO[route.name] ? route.name : 'home';
    const entry = STATIC_SEO[key][code] || STATIC_SEO[key].de;
    title = entry.title;
    description = entry.description;
  }

  document.title = title;
  setMeta('meta[name="description"]', 'content', description);
  setMeta('meta[property="og:title"]', 'content', title);
  setMeta('meta[property="og:description"]', 'content', description);
  setMeta('meta[property="og:url"]', 'content', canonical);
  setMeta('meta[property="og:image"]', 'content', image);
  setMeta('meta[property="og:locale"]', 'content', code === 'en' ? 'en_US' : code === 'fr' ? 'fr_FR' : 'de_DE');
  setMeta('meta[name="twitter:title"]', 'content', title);
  setMeta('meta[name="twitter:description"]', 'content', description);
  setMeta('meta[name="twitter:image"]', 'content', image);

  setLink('link[rel="canonical"]', canonical);
  setLink('link[rel="alternate"][hreflang="de"]', deUrl);
  setLink('link[rel="alternate"][hreflang="en"]', enUrl);
  setLink('link[rel="alternate"][hreflang="fr"]', frUrl);
  setLink('link[rel="alternate"][hreflang="x-default"]', deUrl);
}
