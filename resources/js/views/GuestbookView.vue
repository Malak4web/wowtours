<script setup>
import { RouterLink } from 'vue-router';
import BrandIcon from '../components/BrandIcon.vue';
import { lang, siteStore } from '../store/siteStore';
import { UI_COPY } from '../data/uiCopy';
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
        <div class="ratings-summary tabular" style="margin-bottom: 36px">
          <div class="rating-pill">
            <span class="rating-score">5,0 / 5</span>
            <span class="rating-source">Google (171 Bewertungen)</span>
          </div>
          <div class="rating-pill">
            <span class="rating-score">100 %</span>
            <span class="rating-source">Facebook (407 Empfehlungen)</span>
          </div>
          <div class="rating-pill">
            <span class="rating-score">4,9 / 5</span>
            <span class="rating-source">TripAdvisor</span>
          </div>
        </div>

        <div class="reviews-grid reviews-grid--feed">
          <article v-for="rev in siteStore.reviews" :key="rev.id" class="review-card">
            <div class="review-card-top">
              <div class="review-stars">
                <BrandIcon v-for="n in 5" :key="n" name="sparkle" :size="15" animate="sparkle" />
              </div>
              <span style="font-size: 0.8rem; font-weight: 700; color: var(--nile-green)">{{ rev.platform }}</span>
            </div>
            <p class="review-quote">„{{ rev.quote[lang] }}“</p>
            <div>
              <div class="review-author">{{ rev.author }}</div>
              <div class="review-meta">{{ rev.origin[lang] }} · {{ rev.tour_name[lang] }}</div>
            </div>
          </article>
        </div>

        <div style="margin-top: 44px; text-align: center">
          <RouterLink to="/kontakt" class="btn btn-primary">
            {{ UI_COPY.nav.request[lang] }}
          </RouterLink>
        </div>
      </div>
    </section>
  </div>
</template>
