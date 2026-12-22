<script setup>
import { computed } from 'vue';
import { RouterLink } from 'vue-router';
import { lang, siteStore } from '../store/siteStore';

const props = defineProps({
  slug: { type: String, required: true },
});

const guide = computed(() => siteStore.guides.find((g) => g.slug === props.slug));
</script>

<template>
  <div v-if="guide">
    <section class="page-hero">
      <div class="container">
        <div class="breadcrumbs">
          <RouterLink to="/">Home</RouterLink>
          <span>/</span>
          <span>{{ guide.title[lang] }}</span>
        </div>
        <span class="horizon-rule horizon-rule--sun" style="margin-bottom: 16px" />
        <h1>{{ guide.title[lang] }}</h1>
        <p class="page-hero-sub">{{ guide.summary[lang] }}</p>
      </div>
    </section>

    <section class="section">
      <div class="container" style="max-width: 820px; display: grid; gap: 26px">
        <div v-for="(sec, i) in guide.sections[lang]" :key="i" style="display: grid; gap: 8px">
          <h2 style="font-size: 1.45rem; color: var(--nile-green)">{{ sec.heading }}</h2>
          <p style="color: var(--ink-secondary); white-space: pre-line; line-height: 1.7">
            {{ sec.body }}
          </p>
        </div>
      </div>
    </section>
  </div>
</template>
