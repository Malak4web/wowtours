<script setup>
import { computed, ref } from 'vue';
import { RouterLink } from 'vue-router';
import InquiryForm from '../components/InquiryForm.vue';
import { lang, siteStore } from '../store/siteStore';
import { UI_COPY } from '../data/uiCopy';

const selectedSlug = ref('makadi');
const tripType = ref('round'); // oneway | round
const vehicleSize = ref('sedan'); // sedan (1-4) | minibus (5-8)

const selectedRoute = computed(
  () => siteStore.transfers.find((r) => r.slug === selectedSlug.value) || siteStore.transfers[0]
);

const calculatedPrice = computed(() => {
  if (!selectedRoute.value) return 0;
  const base = tripType.value === 'round' ? selectedRoute.value.round_trip_eur : selectedRoute.value.one_way_eur;
  return vehicleSize.value === 'minibus' ? Math.round(base * 1.4) : base;
});

const prefillLabel = computed(() => {
  if (!selectedRoute.value) return 'Flughafentransfer HRG';
  const dirLabel = tripType.value === 'round' ? 'Hin & Zurück' : 'Einfach';
  const vehLabel = vehicleSize.value === 'minibus' ? 'Minibus (5–8 Pers.)' : 'Privatwagen (1–4 Pers.)';
  return `Flughafentransfer HRG ↔ ${selectedRoute.value.region[lang.value]} (${dirLabel}, ${vehLabel} — ab €${calculatedPrice.value})`;
});
</script>

<template>
  <div>
    <section class="page-hero">
      <div class="container">
        <div class="breadcrumbs">
          <RouterLink to="/">Home</RouterLink>
          <span>/</span>
          <span>{{ UI_COPY.nav.transfers[lang] }}</span>
        </div>
        <span class="horizon-rule horizon-rule--sun" style="margin-bottom: 16px" />
        <h1>{{ UI_COPY.transfers.heading[lang] }}</h1>
        <p class="page-hero-sub">{{ UI_COPY.transfers.sub[lang] }}</p>
      </div>
    </section>

    <section class="section">
      <div class="container">
        <div class="tour-detail-layout">
          <div style="display: grid; gap: 30px">
            <!-- Interactive Calculator -->
            <div class="calc-card">
              <h2 style="font-size: 1.5rem; margin-bottom: 16px">
                {{ lang === 'de' ? 'Transfer-Preisrechner (Flughafen HRG)' : lang === 'fr' ? 'Calculateur de transfert aéroport (HRG)' : 'Airport Transfer Price Calculator (HRG)' }}
              </h2>

              <div class="form-grid">
                <div class="form-field form-field--full">
                  <label>{{ UI_COPY.transfers.colRegion[lang] }}</label>
                  <select v-model="selectedSlug">
                    <option v-for="r in siteStore.transfers" :key="r.slug" :value="r.slug">
                      {{ r.region[lang] }} ({{ r.drive_time[lang] }})
                    </option>
                  </select>
                </div>

                <div class="form-field">
                  <label>{{ lang === 'de' ? 'Strecke' : lang === 'fr' ? 'Trajet' : 'Trip type' }}</label>
                  <div class="app-segment" role="group" aria-label="Trip type">
                    <button
                      type="button"
                      class="app-segment-btn"
                      :aria-pressed="tripType === 'oneway'"
                      @click="tripType = 'oneway'"
                    >
                      {{ lang === 'de' ? 'Einfach' : lang === 'fr' ? 'Aller simple' : 'One-way' }}
                    </button>
                    <button
                      type="button"
                      class="app-segment-btn"
                      :aria-pressed="tripType === 'round'"
                      @click="tripType = 'round'"
                    >
                      {{ lang === 'de' ? 'Hin & Zurück' : lang === 'fr' ? 'Aller-retour' : 'Round-trip' }}
                    </button>
                  </div>
                </div>

                <div class="form-field">
                  <label>{{ lang === 'de' ? 'Fahrzeuggröße' : lang === 'fr' ? 'Véhicule' : 'Vehicle size' }}</label>
                  <div class="app-segment" role="group" aria-label="Vehicle size">
                    <button
                      type="button"
                      class="app-segment-btn"
                      :aria-pressed="vehicleSize === 'sedan'"
                      @click="vehicleSize = 'sedan'"
                    >
                      {{ lang === 'de' ? 'PKW (1–4)' : lang === 'fr' ? 'Berline (1–4)' : 'Sedan (1–4)' }}
                    </button>
                    <button
                      type="button"
                      class="app-segment-btn"
                      :aria-pressed="vehicleSize === 'minibus'"
                      @click="vehicleSize = 'minibus'"
                    >
                      {{ lang === 'de' ? 'Minibus (5–8)' : lang === 'fr' ? 'Minibus (5–8)' : 'Minibus (5–8)' }}
                    </button>
                  </div>
                </div>
              </div>

              <div class="calc-price-box">
                <div>
                  <div style="font-size: 0.88rem; color: var(--morning-sun); font-weight: 700">
                    {{ selectedRoute?.region[lang] }} · {{ selectedRoute?.drive_time[lang] }}
                  </div>
                  <div class="tabular" style="font-size: 2rem; font-weight: 800; line-height: 1.1">
                    {{ lang === 'de' ? 'ab' : lang === 'fr' ? 'dès' : 'from' }} €{{ calculatedPrice }}
                    <span style="font-size: 0.9rem; font-weight: 600; opacity: 0.9">
                      {{ lang === 'de' ? 'pro Fahrzeug' : lang === 'fr' ? 'par véhicule' : 'per car' }}
                    </span>
                  </div>
                </div>
                <div style="font-size: 0.88rem; color: rgba(244, 238, 227, 0.9); max-width: 24ch">
                  {{ lang === 'de' ? 'Barzahlung erst bei Abholung (EUR, USD oder EGP)' : lang === 'fr' ? 'Paiement en espèces à la prise en charge (EUR, USD ou EGP)' : 'Pay cash upon pick-up (EUR, USD, or EGP)' }}
                </div>
              </div>
            </div>

            <!-- Mobile Tappable Route Cards (< 768px) -->
            <div class="mobile-route-cards tabular">
              <button
                v-for="route in siteStore.transfers"
                :key="`m-${route.slug}`"
                type="button"
                class="mobile-route-card"
                :class="{ 'is-selected': selectedSlug === route.slug }"
                @click="selectedSlug = route.slug"
              >
                <div class="mobile-route-main">
                  <span class="mobile-route-name">{{ route.region[lang] }}</span>
                  <span class="mobile-route-time">{{ route.drive_time[lang] }}</span>
                </div>
                <div class="mobile-route-prices">
                  <span class="mobile-route-oneway">€{{ route.one_way_eur }}</span>
                  <span class="mobile-route-round">
                    {{ lang === 'de' ? 'Hin & Zurück' : lang === 'fr' ? 'Aller-retour' : 'Round' }} €{{ route.round_trip_eur }}
                  </span>
                </div>
              </button>
            </div>

            <!-- Full Official Transfer Table (Desktop) -->
            <div class="transfer-table-wrap hide-table-mobile">
              <table class="transfer-table tabular">
                <thead>
                  <tr>
                    <th>{{ UI_COPY.transfers.colRegion[lang] }}</th>
                    <th>{{ UI_COPY.transfers.colTime[lang] }}</th>
                    <th>{{ UI_COPY.transfers.colOneWay[lang] }}</th>
                    <th>{{ UI_COPY.transfers.colRound[lang] }}</th>
                  </tr>
                </thead>
                <tbody>
                  <tr
                    v-for="route in siteStore.transfers"
                    :key="route.slug"
                    style="cursor: pointer"
                    @click="selectedSlug = route.slug"
                  >
                    <td style="font-weight: 700">{{ route.region[lang] }}</td>
                    <td style="color: var(--ink-muted)">{{ route.drive_time[lang] }}</td>
                    <td>€{{ route.one_way_eur }}</td>
                    <td style="font-weight: 700; color: var(--nile-green)">€{{ route.round_trip_eur }}</td>
                  </tr>
                </tbody>
              </table>
            </div>

            <!-- 4-Step Guide -->
            <div class="drawer-inclusions">
              <h3 style="margin-bottom: 6px">{{ UI_COPY.transfers.stepsTitle[lang] }}</h3>
              <div v-for="(s, idx) in UI_COPY.transfers.steps" :key="idx" style="color: var(--ink-secondary)">
                {{ s[lang] }}
              </div>
            </div>
          </div>

          <aside class="tour-detail-sticky">
            <InquiryForm
              :initial-item="prefillLabel"
              :initial-region="selectedRoute?.region[lang] || 'Hurghada'"
              compact
            />
          </aside>
        </div>
      </div>
    </section>
  </div>
</template>
