<script setup>
import { computed, onUnmounted, ref, watch } from 'vue';
import { RouterLink } from 'vue-router';
import InquiryForm from '../../components/InquiryForm.vue';
import { CATEGORY_LABELS, lang, siteStore } from '../../store/siteStore';

const search = ref('');
const bookingItem = ref('');
const bookingPrice = ref(0);
const categories = ['cairo', 'luxor', 'sea', 'desert', 'city', 'multiday'];

const groupedTours = computed(() => {
  const q = search.value.trim().toLowerCase();
  return categories
    .map((cat) => ({
      cat,
      items: siteStore.tours.filter((t) => {
        if (t.category !== cat) return false;
        if (!q) return true;
        return t.title[lang.value]?.toLowerCase().includes(q) || t.price_note[lang.value]?.toLowerCase().includes(q);
      }),
    }))
    .filter((g) => g.items.length > 0);
});

const openRequest = (tour) => {
  bookingItem.value = tour.title[lang.value];
  bookingPrice.value = tour.price_eur;
};

watch(bookingItem, (val) => {
  document.body.style.overflow = val ? 'hidden' : '';
});

onUnmounted(() => {
  document.body.style.overflow = '';
});
</script>

<template>
  <div class="ma-page ma-pad ma-stack-md">
    <div class="ma-search-card ma-search-card--flat">
      <svg class="ma-search-ico" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round">
        <circle cx="11" cy="11" r="7" />
        <path d="m20 20-3.5-3.5" />
      </svg>
      <input
        v-model="search"
        type="text"
        inputmode="search"
        class="ma-search-field"
        :placeholder="lang === 'de' ? 'Preisliste durchsuchen…' : lang === 'fr' ? 'Filtrer les tarifs…' : 'Filter price list…'"
      />
      <button v-if="search" type="button" class="ma-search-x" @click="search = ''">×</button>
    </div>

    <div class="ma-pdf-row">
      <a href="/downloads/preisliste-hurghada-wow-tour.pdf" target="_blank" rel="noopener noreferrer" class="ma-pdf-chip">
        PDF Hurghada
      </a>
      <a href="/downloads/preisliste-marsa-alam-wow-tour.pdf" target="_blank" rel="noopener noreferrer" class="ma-pdf-chip">
        PDF Marsa Alam
      </a>
    </div>

    <section v-for="group in groupedTours" :key="group.cat" class="ma-stack-sm">
      <h2 class="ma-sec-title">{{ CATEGORY_LABELS[group.cat][lang] }}</h2>
      <div v-for="t in group.items" :key="t.slug" class="ma-price-item tabular">
        <RouterLink :to="`/ausfluege/${t.slug}`" class="ma-price-left">
          <span class="ma-price-title">{{ t.title[lang] }}</span>
          <span class="ma-price-meta">{{ t.duration[lang] }} · {{ t.price_note[lang] }}</span>
        </RouterLink>
        <div class="ma-price-right">
          <span class="ma-price-eur">€{{ t.price_eur }}</span>
          <button type="button" class="ma-price-btn" @click="openRequest(t)">
            {{ lang === 'de' ? 'Verfügbarkeit' : lang === 'fr' ? 'Vérifier' : 'Availability' }}
          </button>
        </div>
      </div>
    </section>

    <Teleport to="body">
      <div class="app-sheet-backdrop" :class="{ 'is-open': !!bookingItem }" :aria-hidden="!bookingItem" @click.self="bookingItem = ''">
        <div class="app-sheet" role="dialog" aria-modal="true">
          <div class="app-sheet-handle-wrap" @click="bookingItem = ''"><span class="app-sheet-handle" /></div>
          <div class="app-sheet-header">
            <div>
              <div class="app-sheet-title">{{ bookingItem }}</div>
              <div class="app-sheet-sub tabular">{{ lang === 'de' ? 'ab' : lang === 'fr' ? 'dès' : 'from' }} €{{ bookingPrice }}</div>
            </div>
            <button type="button" class="app-sheet-close" aria-label="Close" @click="bookingItem = ''">×</button>
          </div>
          <InquiryForm v-if="bookingItem" :initial-item="bookingItem" :unit-price-eur="bookingPrice" compact />
        </div>
      </div>
    </Teleport>
  </div>
</template>
