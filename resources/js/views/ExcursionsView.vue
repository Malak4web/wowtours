<script setup>
import { computed, onMounted, ref } from 'vue';
import { RouterLink, useRoute, useRouter } from 'vue-router';
import BrandIcon from '../components/BrandIcon.vue';
import { CATEGORY_LABELS, lang, localizePath, matchesTourCategory, siteStore } from '../store/siteStore';
import { UI_COPY } from '../data/uiCopy';

const route = useRoute();
const router = useRouter();
const category = ref(typeof route.query.cat === 'string' ? route.query.cat : 'all');
const search = ref(typeof route.query.q === 'string' ? route.query.q : '');
const sortBy = ref('default');

const categories = ['all', 'culture', 'desert', 'sea', 'multiday'];

// First paint shows the visible rows; the rest follow once the page has settled.
const visibleCount = ref(6);
onMounted(() => {
  setTimeout(() => {
    visibleCount.value = Infinity;
  }, 600);
});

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
  if (sortBy.value === 'price-asc') {
    return [...list].sort((a, b) => a.price_eur - b.price_eur);
  }
  if (sortBy.value === 'price-desc') {
    return [...list].sort((a, b) => b.price_eur - a.price_eur);
  }
  return list;
});
</script>

<template>
  <div>
    <section class="page-hero">
      <div class="container">
        <div class="breadcrumbs">
          <RouterLink to="/">Home</RouterLink>
          <span>/</span>
          <span>{{ UI_COPY.nav.excursions[lang] }}</span>
        </div>
        <span class="horizon-rule horizon-rule--sun" style="margin-bottom: 16px" />
        <h1>{{ UI_COPY.catalog.heading[lang] }}</h1>
        <p class="page-hero-sub">{{ UI_COPY.catalog.sub[lang] }}</p>
      </div>
    </section>

    <section class="section">
      <div class="container">
        <div class="catalog-controls">
          <input
            v-model="search"
            type="search"
            class="search-input"
            :placeholder="
              lang === 'de'
                ? 'Ausflug suchen (z. B. Kairo, Luxor, Ballon, Schildkröten, Quad)…'
                : lang === 'fr'
                  ? 'Rechercher une excursion (ex. Le Caire, Louxor, Montgolfière, Tortues, Quad)…'
                  : 'Search excursions (e.g. Cairo, Luxor, Balloon, Turtles, Quad)…'
            "
          />

          <select v-model="sortBy" class="sort-select">
            <option value="default">
              {{ lang === 'de' ? 'Sortierung: Empfohlen' : lang === 'fr' ? 'Tri : Recommandé' : 'Sort: Recommended' }}
            </option>
            <option value="price-asc">
              {{ lang === 'de' ? 'Preis: günstig zuerst' : lang === 'fr' ? 'Prix : croissant' : 'Price: Low to High' }}
            </option>
            <option value="price-desc">
              {{ lang === 'de' ? 'Preis: hoch zuerst' : lang === 'fr' ? 'Prix : décroissant' : 'Price: High to Low' }}
            </option>
          </select>
        </div>

        <div class="filter-bar" role="group" aria-label="Tour categories">
          <button
            v-for="cat in categories"
            :key="cat"
            type="button"
            class="filter-pill"
            :aria-pressed="category === cat"
            @click="category = cat"
          >
            {{ CATEGORY_LABELS[cat][lang] }}
          </button>
        </div>

        <div v-if="siteStore.loading" class="loading-banner">
          {{ UI_COPY.catalog.loading[lang] }}
        </div>

        <div v-else-if="filteredTours.length === 0" class="loading-banner">
          {{ lang === 'de' ? 'Keine passenden Ausflüge gefunden.' : lang === 'fr' ? 'Aucune excursion correspondante trouvée.' : 'No matching excursions found.' }}
        </div>

        <div v-else class="tours-grid tours-grid--catalog">
          <article
            v-for="tour in filteredTours.slice(0, visibleCount)"
            :key="tour.slug"
            class="tour-card"
            style="cursor: pointer"
            @click="router.push(localizePath(`/ausfluege/${tour.slug}`))"
          >
            <div class="tour-media">
              <img :src="tour.image" :alt="tour.image_alt[lang]" loading="lazy" decoding="async" />
              <span class="tour-badge">{{ tour.badge[lang] }}</span>
            </div>

            <div class="tour-body">
              <div class="tour-meta">
                <span class="tour-meta-item">
                  <BrandIcon name="on-time" :size="16" animate="breathe" />
                  {{ tour.duration[lang] }}
                </span>
                <span class="tour-meta-item">
                  <BrandIcon name="destination" :size="16" animate="pin" />
                  {{ tour.pickup[lang] }}
                </span>
              </div>

              <h3 class="tour-title">{{ tour.title[lang] }}</h3>
              <p class="tour-summary">{{ tour.summary[lang] }}</p>

              <div class="tour-footer">
                <div>
                  <div class="tour-price-value tabular">
                    {{ UI_COPY.catalog.fromPrefix[lang] }} €{{ tour.price_eur }}
                  </div>
                  <div class="tour-price-incl">{{ tour.price_note[lang] }}</div>
                </div>

                <RouterLink :to="localizePath(`/ausfluege/${tour.slug}`)" class="btn btn-nile" @click.stop>
                  {{ UI_COPY.catalog.detailsBtn[lang] }}
                </RouterLink>
              </div>
            </div>
          </article>
        </div>
      </div>
    </section>
  </div>
</template>
