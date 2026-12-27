<script setup>
import { computed, ref } from 'vue';
import { RouterLink } from 'vue-router';
import BrandIcon from '../components/BrandIcon.vue';
import { getReviewTourLink, lang, siteStore } from '../store/siteStore';
import { UI_COPY } from '../data/uiCopy';

const activePlatform = ref('all');

const platforms = computed(() => {
  const all = siteStore.reviews || [];
  return [
    { key: 'all', label: lang.value === 'de' ? 'Alle Bewertungen' : lang.value === 'fr' ? 'Tous les avis' : 'All Reviews', count: all.length },
    { key: 'Facebook', label: 'Facebook', count: all.filter((r) => r.platform === 'Facebook').length },
    { key: 'Google', label: 'Google', count: all.filter((r) => r.platform === 'Google').length },
    { key: 'TripAdvisor', label: 'TripAdvisor', count: all.filter((r) => r.platform === 'TripAdvisor').length },
  ].filter((p) => p.key === 'all' || p.count > 0);
});

const filteredReviews = computed(() => {
  const all = siteStore.reviews || [];
  if (activePlatform.value === 'all') return all;
  return all.filter((r) => r.platform === activePlatform.value);
});

const platformClass = (platform) => `platform-badge--${(platform || 'google').toLowerCase()}`;
</script>

<template>
  <div>
    <section class="page-hero">
      <div class="container">
        <div class="breadcrumbs">
          <RouterLink to="/">Home</RouterLink>
          <span>/</span>
          <span>{{ UI_COPY.nav.reviews[lang] }}</span>
        </div>
        <span class="horizon-rule horizon-rule--sun" style="margin-bottom: 16px" />
        <h1>{{ UI_COPY.reviews.heading[lang] }}</h1>
        <p class="page-hero-sub">{{ UI_COPY.reviews.sub[lang] }}</p>
      </div>
    </section>

    <section class="section">
      <div class="container">
        <!-- Verified Live Platform Proof Cards -->
        <div class="proof-cards-grid tabular">
          <a
            :href="siteStore.reviewProfiles.facebook.url"
            target="_blank"
            rel="noopener noreferrer"
            class="proof-card proof-card--facebook"
          >
            <div class="proof-card-top">
              <span class="platform-badge platform-badge--facebook">Facebook</span>
              <span class="proof-card-ext">↗</span>
            </div>
            <div class="proof-card-score">{{ siteStore.reviewProfiles.facebook.score }}</div>
            <div class="proof-card-meta">
              {{ siteStore.reviewProfiles.facebook.count }}
              {{ lang === 'de' ? 'Empfehlungen · Verifiziert' : lang === 'fr' ? 'recommandations · Vérifié' : 'Recommendations · Verified' }}
            </div>
            <span class="proof-card-link">
              {{ lang === 'de' ? 'Originalbewertungen auf Facebook ansehen' : lang === 'fr' ? 'Voir les avis originaux sur Facebook' : 'Verify live on Facebook' }}
            </span>
          </a>

          <a
            :href="siteStore.reviewProfiles.google.url"
            target="_blank"
            rel="noopener noreferrer"
            class="proof-card proof-card--google"
          >
            <div class="proof-card-top">
              <span class="platform-badge platform-badge--google">Google</span>
              <span class="proof-card-ext">↗</span>
            </div>
            <div class="proof-card-score">{{ siteStore.reviewProfiles.google.score }}</div>
            <div class="proof-card-meta">
              {{ siteStore.reviewProfiles.google.count }}
              {{ lang === 'de' ? 'Google-Bewertungen · 5,0 / 5' : lang === 'fr' ? 'avis Google · 5,0 / 5' : 'Google Reviews · 5.0 / 5' }}
            </div>
            <span class="proof-card-link">
              {{ lang === 'de' ? 'Originalbewertungen auf Google ansehen' : lang === 'fr' ? 'Voir les avis originaux sur Google' : 'Verify live on Google' }}
            </span>
          </a>

          <a
            :href="siteStore.reviewProfiles.tripadvisor.url"
            target="_blank"
            rel="noopener noreferrer"
            class="proof-card proof-card--tripadvisor"
          >
            <div class="proof-card-top">
              <span class="platform-badge platform-badge--tripadvisor">TripAdvisor</span>
              <span class="proof-card-ext">↗</span>
            </div>
            <div class="proof-card-score">{{ siteStore.reviewProfiles.tripadvisor.score }}</div>
            <div class="proof-card-meta">
              {{ lang === 'de' ? 'Top-Empfehlung am Roten Meer' : lang === 'fr' ? 'Top recommandation en mer Rouge' : 'Top Rated on the Red Sea' }}
            </div>
            <span class="proof-card-link">
              {{ lang === 'de' ? 'Auf TripAdvisor prüfen' : lang === 'fr' ? 'Vérifier sur TripAdvisor' : 'Verify on TripAdvisor' }}
            </span>
          </a>
        </div>

        <!-- Interactive Platform Filter Bar -->
        <div class="filter-bar" role="group" aria-label="Filter reviews by platform" style="margin-top: 32px">
          <button
            v-for="p in platforms"
            :key="p.key"
            type="button"
            class="filter-pill"
            :aria-pressed="activePlatform === p.key"
            @click="activePlatform = p.key"
          >
            {{ p.label }} ({{ p.count }})
          </button>
        </div>

        <!-- Wall of Love Reviews Grid -->
        <div class="reviews-grid reviews-grid--feed">
          <article v-for="rev in filteredReviews" :key="rev.id" class="review-card">
            <div>
              <div class="review-card-top" style="margin-bottom: 12px">
                <span class="platform-badge" :class="platformClass(rev.platform)">
                  {{ rev.platform }} ✓
                </span>
                <div class="review-stars" aria-label="5 out of 5 stars">
                  <span v-for="n in 5" :key="n" class="star-glyph">★</span>
                </div>
              </div>
              <div class="review-tour-chip">{{ rev.tour_name[lang] }}</div>
              <p class="review-quote">„{{ rev.quote[lang] }}“</p>
            </div>

            <div class="review-footer">
              <span class="review-avatar-badge">{{ rev.author.charAt(0) }}</span>
              <div style="flex: 1; min-width: 0">
                <div class="review-author">{{ rev.author }}</div>
                <div class="review-meta">{{ rev.origin[lang] }}</div>
              </div>
              <RouterLink :to="getReviewTourLink(rev)" class="review-card-cta">
                {{ lang === 'de' ? 'Diese Tour →' : lang === 'fr' ? 'Voir →' : 'Book tour →' }}
              </RouterLink>
            </div>
          </article>
        </div>

        <!-- Write a Review + Book CTA Strip -->
        <div class="guestbook-cta-bar">
          <div>
            <h3>
              {{
                lang === 'de'
                  ? 'Schon mit Wow Tour gereist? Teilen Sie Ihre Erfahrung!'
                  : lang === 'fr'
                    ? 'Déjà parti avec Wow Tour ? Partagez votre expérience !'
                    : 'Already traveled with Wow Tour? Share your experience!'
              }}
            </h3>
            <p class="section-sub" style="margin-top: 6px">
              {{
                lang === 'de'
                  ? 'Jede echte Bewertung hilft anderen Familien & Urlaubern, Ägypten ohne Massentourismus zu entdecken.'
                  : lang === 'fr'
                    ? 'Chaque avis authentique aide d’autres voyageurs à découvrir l’Égypte loin du tourisme de masse.'
                    : 'Every real review helps future travelers experience Egypt calmly without mass tourism.'
              }}
            </p>
          </div>
          <div style="display: flex; gap: 12px; flex-wrap: wrap">
            <a
              :href="siteStore.reviewProfiles.tripadvisor.writeUrl"
              target="_blank"
              rel="noopener noreferrer"
              class="btn btn-outline"
            >
              {{ lang === 'de' ? 'Auf TripAdvisor bewerten ↗' : lang === 'fr' ? 'Noter sur TripAdvisor ↗' : 'Review on TripAdvisor ↗' }}
            </a>
            <a
              :href="siteStore.reviewProfiles.facebook.writeUrl"
              target="_blank"
              rel="noopener noreferrer"
              class="btn btn-outline"
            >
              {{ lang === 'de' ? 'Auf Facebook bewerten ↗' : lang === 'fr' ? 'Noter sur Facebook ↗' : 'Review on Facebook ↗' }}
            </a>
            <a
              :href="siteStore.reviewProfiles.google.writeUrl"
              target="_blank"
              rel="noopener noreferrer"
              class="btn btn-outline"
            >
              {{ lang === 'de' ? 'Auf Google bewerten ↗' : lang === 'fr' ? 'Noter sur Google ↗' : 'Review on Google ↗' }}
            </a>
            <RouterLink to="/kontakt" class="btn btn-primary">
              {{ UI_COPY.nav.request[lang] }}
            </RouterLink>
          </div>
        </div>
      </div>
    </section>
  </div>
</template>
