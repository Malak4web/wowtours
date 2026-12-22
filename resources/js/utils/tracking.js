const ATTR_KEY = 'wow_tour_attribution_v1';
const CONSENT_KEY = 'wow_tour_consent_v1';

export function captureAttribution() {
  try {
    const params = new URLSearchParams(window.location.search);
    const existing = JSON.parse(sessionStorage.getItem(ATTR_KEY) || '{}');
    const keys = ['gclid', 'utm_source', 'utm_medium', 'utm_campaign', 'utm_term'];
    let updated = false;

    for (const k of keys) {
      const v = params.get(k);
      if (v) {
        existing[k] = v.slice(0, 140);
        updated = true;
      }
    }

    if (!existing.landing_page) {
      existing.landing_page = (window.location.pathname + window.location.search).slice(0, 250);
      updated = true;
    }

    if (updated) {
      sessionStorage.setItem(ATTR_KEY, JSON.stringify(existing));
    }
    return existing;
  } catch {
    return {};
  }
}

export function getAttribution() {
  try {
    return JSON.parse(sessionStorage.getItem(ATTR_KEY) || '{}');
  } catch {
    return {};
  }
}

export function trackEvent(eventName, payload = {}) {
  try {
    window.dataLayer = window.dataLayer || [];
    window.dataLayer.push({ event: eventName, ...payload });
    if (typeof window.gtag === 'function') {
      window.gtag('event', eventName, payload);
    }
  } catch {
    // Ignore tracking failures silently
  }
}

export function getSavedConsent() {
  try {
    return localStorage.getItem(CONSENT_KEY);
  } catch {
    return null;
  }
}

export function applyConsent(accepted) {
  try {
    const state = accepted ? 'granted' : 'denied';
    localStorage.setItem(CONSENT_KEY, accepted ? 'accepted' : 'essential');
    if (typeof window.gtag === 'function') {
      window.gtag('consent', 'update', {
        ad_storage: state,
        ad_user_data: state,
        ad_personalization: state,
        analytics_storage: state,
      });
    }
    trackEvent('consent_updated', { consent_state: state });
  } catch {
    // Ignore storage failures
  }
}
