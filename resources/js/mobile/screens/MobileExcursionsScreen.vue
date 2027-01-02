<script setup>
import { computed, ref } from 'vue';
import { RouterLink, useRoute } from 'vue-router';
import BrandIcon from '../../components/BrandIcon.vue';
import { CATEGORY_LABELS, lang, matchesTourCategory, siteStore } from '../../store/siteStore';

const route = useRoute();
const category = ref(typeof route.query.cat === 'string' ? route.query.cat : 'all');
const search = ref('');
const sortBy = ref('default');

const categories = ['all', 'culture', 'desert', 'sea', 'multiday'];

const filteredTours = computed(() => {
  let list = siteStore.tours;
  if (category.value !== 'all') {
    list = list.filter((t) => matchesTourCategory(t, category.value));
  }
  const q = search.value.trim().toLowerCase();
  if (q) {
    list = list.filter(
      (t) =>
        t.title[lang.value]?.toLowerCase().includes(q) ||
        t.summary[lang.value]?.toLowerCase().includes(q) ||
        t.badge[lang.value]?.toLowerCase().includes(q)
    );
  }
  if (sortBy.value === 'price-asc') return [...list].sort((a, b) => a.price_eur - b.price_eur);
  if (sortBy.value === 'price-desc') return [...list].sort((a, b) => b.price_eur - a.price_eur);
  return list;
});
</script>

<template>
  <div class="ma-page">
    <!-- Sticky Search + Sort + Category Chips -->
    <div class="ma-sticky-filter">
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
          :placeholder="lang === 'de' ? 'Ausflug suchen…' : lang === 'fr' ? 'Rechercher une excursion…' : 'Search tours…'"
        />
        <button v-if="search" type="button" class="ma-search-x" @click="search = ''">×</button>
      </div>

      <div class="ma-cat-scroll ma-cat-scroll--flush">
        <button
          v-for="cat in categories"
          :key="cat"
          type="button"
          class="ma-cat-pill"
          :class="{ 'is-active': category === cat }"
          @click="category = cat"
        >
          <span>{{ CATEGORY_LABELS[cat]?.[lang] }}</span>
        </button>
      </div>

      <div class="ma-sort-row">
        <span class="ma-count-label">
          {{ CATEGORY_LABELS[category]?.[lang] || (lang === 'de' ? 'Alle' : lang === 'fr' ? 'Toutes' : 'All') }}
        </span>
        <div class="ma-sort-pills">
          <button type="button" class="ma-sort-chip" :class="{ 'is-active': sortBy === 'default' }" @click="sortBy = 'default'">
            {{ lang === 'de' ? 'Top' : lang === 'fr' ? 'Top' : 'Top' }}
          </button>
          <button type="button" class="ma-sort-chip" :class="{ 'is-active': sortBy === 'price-asc' }" @click="sortBy = 'price-asc'">
            € ↑
          </button>
          <button type="button" class="ma-sort-chip" :class="{ 'is-active': sortBy === 'price-desc' }" @click="sortBy = 'price-desc'">
            € ↓
          </button>
        </div>
      </div>
    </div>

    <!-- Full-Width Native Tour Cards -->
    <div class="ma-pad ma-stack-md">
      <div v-if="filteredTours.length === 0" class="ma-empty-box">
        {{ lang === 'de' ? 'Keine passenden Ausflüge gefunden.' : lang === 'fr' ? 'Aucune excursion correspondante trouvée.' : 'No matching tours found.' }}
      </div>

      <RouterLink
        v-for="tour in filteredTours"
        :key="tour.slug"
        :to="`/ausfluege/${tour.slug}`"
        class="ma-tour-card"
      >
        <div class="ma-tour-card-media">
          <img :src="tour.image" :alt="tour.title[lang]" loading="lazy" decoding="async" />
          <span class="ma-story-badge ma-tour-badge-tl">{{ tour.badge[lang] }}</span>
          <span class="ma-story-price ma-tour-price-br tabular">{{ lang === 'de' ? 'ab' : lang === 'fr' ? 'dès' : 'from' }} €{{ tour.price_eur }}</span>
        </div>
        <div class="ma-tour-card-body">
          <div class="ma-tour-card-meta">
            <span><BrandIcon name="on-time" :size="14" /> {{ tour.duration[lang] }}</span>
            <span>·</span>
            <span>{{ tour.pickup[lang] }}</span>
          </div>
          <h2 class="ma-tour-card-title">{{ tour.title[lang] }}</h2>
          <p class="ma-tour-card-sub">{{ tour.summary[lang] }}</p>
        </div>
      </RouterLink>
    </div>
  </div>
</template>
