<script setup>
import { computed } from 'vue';
import { RouterLink, useRoute } from 'vue-router';
import BrandIcon from '../components/BrandIcon.vue';
import { lang, siteStore } from '../store/siteStore';

const route = useRoute();

const guide = computed(() =>
  (siteStore.guides || []).find((g) => g.slug === route.params.slug && g.type === 'tip')
);

const otherGuides = computed(() =>
  (siteStore.guides || []).filter((g) => g.type === 'tip' && g.slug !== route.params.slug)
);
</script>

<template>
  <div v-if="guide">
    <section class="page-hero">
      <div class="container">
        <div class="breadcrumbs">
          <RouterLink to="/">Home</RouterLink>
          <span>/</span>
          <RouterLink to="/tipps">
            {{ lang === 'de' ? 'Tipps & FAQ' : lang === 'fr' ? 'Conseils & FAQ' : 'Guides & FAQ' }}
          </RouterLink>
          <span>/</span>
          <span>{{ guide.title[lang] || guide.title.de }}</span>
        </div>
        <span class="horizon-rule horizon-rule--sun" style="margin-bottom: 16px" />
        <h1>{{ guide.title[lang] || guide.title.de }}</h1>
        <p class="page-hero-sub">{{ guide.summary[lang] || guide.summary.de }}</p>
      </div>
    </section>

    <section class="section">
      <div class="container" style="max-width: 880px; display: grid; gap: 28px">
        <div
          v-if="guide.image"
          style="border-radius: var(--radius-lg); overflow: hidden; border: 1px solid var(--border-subtle)"
        >
          <img
            :src="guide.image"
            :alt="guide.title[lang] || guide.title.de"
            style="width: 100%; aspect-ratio: 16/9; object-fit: cover; display: block"
            fetchpriority="high"
            decoding="async"
          />
        </div>

        <!-- AEO Direct Answer / TL;DR Summary Box -->
        <aside
          class="drawer-inclusions"
          style="border-left: 4px solid var(--primary-600); background: var(--sand-50, #faf8f4)"
        >
          <p style="font-weight: 800; color: var(--nile-green); margin-bottom: 6px; font-size: 0.92rem; text-transform: uppercase; letter-spacing: 0.04em">
            {{ lang === 'de' ? 'Kurzantwort · Wichtigste Fakten' : lang === 'fr' ? 'Réponse rapide · L’essentiel' : 'Quick Answer · Key Facts' }}
          </p>
          <p style="color: var(--ink-secondary); line-height: 1.65; margin: 0">
            {{ guide.summary[lang] || guide.summary.de }}
          </p>
        </aside>

        <article style="display: grid; gap: 24px">
          <section
            v-for="(sec, idx) in guide.sections[lang] || guide.sections.de"
            :key="idx"
            style="display: grid; gap: 8px"
          >
            <h2 style="font-size: 1.4rem; color: var(--nile-green)">{{ sec.heading }}</h2>
            <p style="color: var(--ink-secondary); font-size: 1.02rem; line-height: 1.7">
              {{ sec.body }}
            </p>
          </section>
        </article>

        <div class="drawer-inclusions" style="display: flex; flex-wrap: wrap; gap: 14px; align-items: center; justify-content: space-between">
          <div>
            <strong style="display: block; font-size: 1.08rem; margin-bottom: 4px">
              {{ lang === 'de' ? 'Persönliche Beratung gewünscht?' : lang === 'fr' ? 'Besoin d’un conseil personnalisé ?' : 'Need personal advice for your Egypt trip?' }}
            </strong>
            <span style="color: var(--ink-muted); font-size: 0.94rem">
              {{ lang === 'de' ? '24/7 direkt über WhatsApp auf Deutsch — unverbindlich & ohne Verkaufsstopps.' : lang === 'fr' ? '24/7 sur WhatsApp — sans engagement et sans arrêts shopping.' : '24/7 direct WhatsApp support — zero obligation & zero shopping stops.' }}
            </span>
          </div>
          <div style="display: flex; gap: 10px; flex-wrap: wrap">
            <RouterLink to="/ausfluege" class="btn btn-primary">
              <BrandIcon name="destination" :size="18" />
              {{ lang === 'de' ? 'Alle 38 Ausflüge' : lang === 'fr' ? 'Voir les 38 excursions' : 'All 38 Excursions' }}
            </RouterLink>
            <RouterLink to="/flughafentransfer" class="btn btn-outline">
              {{ lang === 'de' ? 'Flughafentransfer ab €15' : lang === 'fr' ? 'Transfert aéroport dès 15 €' : 'Airport Transfer from €15' }}
            </RouterLink>
          </div>
        </div>

        <div v-if="otherGuides.length" style="display: grid; gap: 14px; margin-top: 8px">
          <h2 style="font-size: 1.35rem">
            {{ lang === 'de' ? 'Weitere Ägypten-Ratgeber' : lang === 'fr' ? 'Autres guides Égypte' : 'More Egypt Travel Guides' }}
          </h2>
          <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(240px, 1fr)); gap: 16px">
            <RouterLink
              v-for="item in otherGuides"
              :key="item.slug"
              :to="`/tipps/${item.slug}`"
              class="drawer-inclusions"
              style="text-decoration: none; color: inherit; display: grid; gap: 6px"
            >
              <strong style="color: var(--nile-green)">{{ item.title[lang] || item.title.de }}</strong>
              <span style="color: var(--ink-muted); font-size: 0.9rem; line-height: 1.5">
                {{ (item.summary[lang] || item.summary.de || '').slice(0, 115) }}…
              </span>
            </RouterLink>
          </div>
        </div>
      </div>
    </section>
  </div>
</template>
