<script setup>
import { computed, ref } from 'vue';
import { RouterLink } from 'vue-router';
import BrandIcon from '../components/BrandIcon.vue';
import { lang, siteStore } from '../store/siteStore';
import { UI_COPY } from '../data/uiCopy';

const tipGuides = computed(() => siteStore.guides.filter((g) => g.type === 'tip'));
const openFaq = ref('faq-shopping');
</script>

<template>
  <div>
    <section class="page-hero">
      <div class="container">
        <div class="breadcrumbs">
          <RouterLink to="/">Home</RouterLink>
          <span>/</span>
          <span>{{ lang === 'de' ? 'Ägypten-Tipps & FAQ' : lang === 'fr' ? 'Conseils Égypte & FAQ' : 'Egypt Guides & FAQ' }}</span>
        </div>
        <span class="horizon-rule horizon-rule--sun" style="margin-bottom: 16px" />
        <h1>
          {{ lang === 'de' ? 'Ägypten-Ratgeber, Visum-Tipps & Häufige Fragen' : lang === 'fr' ? 'Guides de voyage en Égypte, visa & FAQ' : 'Egypt Travel Guides, Airport Visa & FAQ' }}
        </h1>
        <p class="page-hero-sub">
          {{ lang === 'de' ? 'Praktische Hinweise direkt aus Hurghada & Makadi Bay — damit Ihr Urlaub vom ersten Moment am Flughafen entspannt beginnt.' : lang === 'fr' ? 'Conseils pratiques directement depuis Hurghada et Makadi Bay pour commencer vos vacances en toute sérénité dès votre arrivée à l’aéroport.' : 'Practical tips straight from Hurghada & Makadi Bay so your holiday starts smoothly from the moment you land.' }}
        </p>
      </div>
    </section>

    <section class="section">
      <div class="container" style="display: grid; gap: 36px">
        <article
          v-for="guide in tipGuides"
          :key="guide.slug"
          :id="guide.slug"
          class="guide-article-card"
          style="scroll-margin-top: 108px"
        >
          <img
            v-if="guide.image"
            :src="guide.image"
            :alt="guide.title[lang]"
            class="guide-article-img"
            loading="lazy" decoding="async"
          />
          <div class="guide-article-body">
            <h2 style="font-size: 1.6rem">
              <RouterLink :to="`/tipps/${guide.slug}`" style="color: inherit; text-decoration: none">
                {{ guide.title[lang] }}
              </RouterLink>
            </h2>
            <p style="color: var(--ink-muted)">{{ guide.summary[lang] }}</p>
            <div v-for="(sec, i) in guide.sections[lang]" :key="i" style="display: grid; gap: 4px">
              <h3 style="font-size: 1.1rem; color: var(--nile-green)">{{ sec.heading }}</h3>
              <p style="color: var(--ink-secondary); font-size: 0.96rem; line-height: 1.6">
                {{ sec.body }}
              </p>
            </div>
            <div style="margin-top: 8px">
              <RouterLink :to="`/tipps/${guide.slug}`" class="btn btn-outline" style="font-size: 0.9rem">
                {{ lang === 'de' ? 'Vollständigen Ratgeber öffnen →' : lang === 'fr' ? 'Lire le guide complet →' : 'Read full guide →' }}
              </RouterLink>
            </div>
          </div>
        </article>
      </div>
    </section>

    <section class="section section--sand-light">
      <div class="container">
        <div class="section-head">
          <div class="section-head-copy">
            <span class="horizon-rule" />
            <h2>{{ UI_COPY.faq.heading[lang] }}</h2>
          </div>
        </div>

        <div class="faq-list">
          <div v-for="faq in siteStore.faqs" :key="faq.slug" class="faq-item">
            <button
              type="button"
              class="faq-trigger"
              :aria-expanded="openFaq === faq.slug"
              @click="openFaq = openFaq === faq.slug ? '' : faq.slug"
            >
              <span>{{ faq.question[lang] }}</span>
              <BrandIcon name="chevron" :size="20" :open="openFaq === faq.slug" />
            </button>
            <div v-if="openFaq === faq.slug" class="faq-answer">
              {{ faq.answer[lang] }}
            </div>
          </div>
        </div>
      </div>
    </section>
  </div>
</template>
