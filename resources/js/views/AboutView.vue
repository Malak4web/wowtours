<script setup>
import { RouterLink } from 'vue-router';
import BrandIcon from '../components/BrandIcon.vue';
import { lang } from '../store/siteStore';
import { UI_COPY } from '../data/uiCopy';
</script>

<template>
  <div>
    <section class="page-hero">
      <div class="container">
        <div class="breadcrumbs">
          <RouterLink to="/">Home</RouterLink>
          <span>/</span>
          <span>{{ UI_COPY.nav.about[lang] }}</span>
        </div>
        <span class="horizon-rule horizon-rule--sun" style="margin-bottom: 16px" />
        <h1>{{ UI_COPY.about.heading[lang] }}</h1>
        <p class="page-hero-sub">
          {{ lang === 'de' ? 'Massentourismus? Nein danke! — Qualität durch Individualität · We do with love.' : lang === 'fr' ? 'Tourisme de masse ? Non merci ! — La qualité par l’individualité · We do with love.' : 'Quality through individuality — We do with love.' }}
        </p>
      </div>
    </section>

    <section class="section section--sand">
      <div class="container">
        <div class="about-grid">
          <div>
            <span class="horizon-rule" style="margin-bottom: 16px" />
            <h2>{{ lang === 'de' ? 'Unser Konzept am Roten Meer' : lang === 'fr' ? 'Notre concept sur la mer Rouge' : 'Our Concept on the Red Sea' }}</h2>
            <div class="about-story">
              <p>{{ UI_COPY.about.p1[lang] }}</p>
              <p>{{ UI_COPY.about.p2[lang] }}</p>
            </div>

            <div class="about-facts tabular">
              <div v-for="(fact, idx) in UI_COPY.about.facts" :key="idx">
                <div class="about-fact-value">{{ fact.value }}</div>
                <div class="about-fact-label">{{ fact.label[lang] }}</div>
              </div>
            </div>
          </div>

          <div class="about-portraits">
            <div class="sun-arch">
              <img
                src="/assets/images/w/WowTour-live-giza-group.webp"
                alt="Echte Wow Tour Gäste an den Pyramiden von Gizeh — We do with love"
                class="about-portrait-main"
              />
            </div>
            <img
              src="/assets/images/w/WowTour-ahmed-pro.webp"
              alt="Wow Tour Team am Roten Meer"
              class="about-portrait-secondary"
            />
          </div>
        </div>
      </div>
    </section>

    <section class="section section--nile">
      <div class="flow" aria-hidden="true" />
      <div class="container">
        <div class="section-head">
          <div class="section-head-copy">
            <span class="horizon-rule horizon-rule--sun" />
            <h2>{{ UI_COPY.promise.heading[lang] }}</h2>
            <p class="section-sub">{{ UI_COPY.promise.sub[lang] }}</p>
          </div>
          <RouterLink to="/ausfluege" class="btn btn-sun">
            {{ lang === 'de' ? 'Ausflüge entdecken' : lang === 'fr' ? 'Découvrir les excursions' : 'Explore excursions' }}
          </RouterLink>
        </div>

        <div class="promise-list">
          <div v-for="item in UI_COPY.promise.items" :key="item.icon" class="promise-row">
            <div class="promise-row-icon">
              <BrandIcon :name="item.icon" :size="24" />
            </div>
            <div>
              <h3>{{ item.title[lang] }}</h3>
              <p>{{ item.text[lang] }}</p>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- Official German Travel Agency Partner (migrated from wow-tour.de/ueber-uns/) -->
    <section class="section">
      <div class="container" style="max-width: 860px">
        <div class="drawer-inclusions">
          <h3 style="margin-bottom: 6px; color: var(--nile-green)">
            {{ lang === 'de' ? 'Unser Partner-Reisebüro in Deutschland' : lang === 'fr' ? 'Notre agence partenaire officielle en Allemagne' : 'Our Official Travel Partner in Germany' }}
          </h3>
          <p style="color: var(--ink-secondary); line-height: 1.65">
            <strong>reiseBörse nord</strong> — Manon Hessmann · Am Markt 10, 25474 Bönningstedt ·
            <span class="ltr-isolate">Tel: 040-55900430</span> ·
            <a href="mailto:hessmann@reiseboerse-nord.de" style="color: var(--primary-600); font-weight: 700">
              hessmann@reiseboerse-nord.de
            </a>
          </p>
        </div>
      </div>
    </section>
  </div>
</template>
