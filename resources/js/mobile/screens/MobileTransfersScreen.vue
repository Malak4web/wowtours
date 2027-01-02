<script setup>
import { computed, onUnmounted, ref, watch } from 'vue';
import BrandIcon from '../../components/BrandIcon.vue';
import InquiryForm from '../../components/InquiryForm.vue';
import { lang, siteStore } from '../../store/siteStore';
import { UI_COPY } from '../../data/uiCopy';

const selectedSlug = ref('');
const tripType = ref('round');
const vehicleSize = ref('sedan');
const bookingOpen = ref(false);

watch(
  () => siteStore.transfers,
  (list) => {
    if (list?.length && !list.some((r) => r.slug === selectedSlug.value)) {
      selectedSlug.value = list[0].slug;
    }
  },
  { immediate: true }
);

const selectedRoute = computed(
  () => siteStore.transfers.find((r) => r.slug === selectedSlug.value) || siteStore.transfers[0]
);

const calculatedPrice = computed(() => {
  if (!selectedRoute.value) return tripType.value === 'round' ? 30 : 15;
  const base = tripType.value === 'round' ? selectedRoute.value.round_trip_eur : selectedRoute.value.one_way_eur;
  return vehicleSize.value === 'minibus' ? Math.round(base * 1.4) : base;
});

const prefillLabel = computed(() => {
  if (!selectedRoute.value) return 'Flughafentransfer HRG';
  const dirLabel = tripType.value === 'round' ? 'Hin & Zurück' : 'Einfach';
  const vehLabel = vehicleSize.value === 'minibus' ? 'Minibus (5–8 Pers.)' : 'Privatwagen (1–4 Pers.)';
  return `Flughafentransfer HRG ↔ ${selectedRoute.value.region[lang.value]} (${dirLabel}, ${vehLabel} — ab €${calculatedPrice.value})`;
});

watch(bookingOpen, (val) => {
  document.body.style.overflow = val ? 'hidden' : '';
});

onUnmounted(() => {
  document.body.style.overflow = '';
});
</script>

<template>
  <div class="ma-page ma-pad ma-stack-md">
    <!-- Live Interactive Dark Calculator Card -->
    <section class="ma-calc-hero">
      <div class="ma-calc-top">
        <span class="ma-calc-badge">HRG Airport ↔ {{ selectedRoute?.region[lang] }}</span>
        <span class="ma-calc-time">{{ selectedRoute?.drive_time[lang] }}</span>
      </div>

      <div class="ma-calc-price tabular">
        <small>{{ lang === 'de' ? 'ab' : lang === 'fr' ? 'dès' : 'from' }}</small>
        <strong>€{{ calculatedPrice }}</strong>
        <small style="margin-inline-start: 4px">{{ lang === 'de' ? 'pro Fahrzeug' : lang === 'fr' ? 'par véhicule' : 'per car' }}</small>
      </div>

      <div class="ma-calc-note">
        {{ lang === 'de' ? 'Festpreis pro Privatfahrzeug · Barzahlung vor Ort' : lang === 'fr' ? 'Prix fixe par véhicule privé · Paiement en espèces à l’arrivée' : 'Fixed price per private vehicle · Pay cash on arrival' }}
      </div>

      <div class="ma-calc-controls">
        <div class="ma-seg-2 ma-seg-2--dark">
          <button type="button" :aria-pressed="tripType === 'oneway'" @click="tripType = 'oneway'">
            {{ lang === 'de' ? 'Einfach' : lang === 'fr' ? 'Aller simple' : 'One-way' }}
          </button>
          <button type="button" :aria-pressed="tripType === 'round'" @click="tripType = 'round'">
            {{ lang === 'de' ? 'Hin & Zurück' : lang === 'fr' ? 'Aller-retour' : 'Round-trip' }}
          </button>
        </div>

        <div class="ma-seg-2 ma-seg-2--dark">
          <button type="button" :aria-pressed="vehicleSize === 'sedan'" @click="vehicleSize = 'sedan'">
            {{ lang === 'de' ? 'PKW (1–4)' : lang === 'fr' ? 'Berline (1–4)' : 'Sedan (1–4)' }}
          </button>
          <button type="button" :aria-pressed="vehicleSize === 'minibus'" @click="vehicleSize = 'minibus'">
            {{ lang === 'de' ? 'Minibus (5–8)' : lang === 'fr' ? 'Minibus (5–8)' : 'Minibus (5–8)' }}
          </button>
        </div>
      </div>

      <button type="button" class="ma-calc-cta" @click="bookingOpen = true">
        {{ lang === 'de' ? 'Diesen Transfer anfragen' : lang === 'fr' ? 'Demander ce transfert' : 'Request this transfer' }}
      </button>
    </section>

    <!-- Tappable Route Cards -->
    <section class="ma-stack-sm">
      <h2 class="ma-sec-title">{{ lang === 'de' ? 'Zielregion wählen' : lang === 'fr' ? 'Choisissez votre région d’hôtel' : 'Select your hotel region' }}</h2>
      <button
        v-for="r in siteStore.transfers"
        :key="r.slug"
        type="button"
        class="ma-route-row tabular"
        :class="{ 'is-selected': selectedSlug === r.slug }"
        @click="selectedSlug = r.slug"
      >
        <div class="ma-route-left">
          <span class="ma-route-name">{{ r.region[lang] }}</span>
          <span class="ma-route-time">{{ r.drive_time[lang] }}</span>
        </div>
        <div class="ma-route-right">
          <span class="ma-route-p1">€{{ r.one_way_eur }}</span>
          <span class="ma-route-p2">↔ €{{ r.round_trip_eur }}</span>
        </div>
      </button>
    </section>

    <!-- 4-Step Arrival Flow -->
    <section class="ma-card">
      <h3 class="ma-card-title">{{ UI_COPY.transfers.stepsTitle[lang] }}</h3>
      <ol class="ma-timeline">
        <li v-for="(s, idx) in UI_COPY.transfers.steps" :key="idx" class="ma-timeline-row">
          <span class="ma-timeline-dot tabular">{{ idx + 1 }}</span>
          <span>{{ s[lang] }}</span>
        </li>
      </ol>
    </section>

    <!-- Transfer Booking Sheet -->
    <Teleport to="body">
      <div class="app-sheet-backdrop" :class="{ 'is-open': bookingOpen }" :aria-hidden="!bookingOpen" @click.self="bookingOpen = false">
        <div class="app-sheet" role="dialog" aria-modal="true">
          <div class="app-sheet-handle-wrap" @click="bookingOpen = false"><span class="app-sheet-handle" /></div>
          <div class="app-sheet-header">
            <div>
              <div class="app-sheet-title">{{ selectedRoute?.region[lang] }} Transfer</div>
              <div class="app-sheet-sub tabular">ab €{{ calculatedPrice }}</div>
            </div>
            <button type="button" class="app-sheet-close" aria-label="Close" @click="bookingOpen = false">×</button>
          </div>
          <InquiryForm :initial-item="prefillLabel" :initial-region="selectedRoute?.region[lang] || 'Hurghada'" compact />
        </div>
      </div>
    </Teleport>
  </div>
</template>
