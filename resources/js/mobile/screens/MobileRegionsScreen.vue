<script setup>
import { computed, onUnmounted, ref, watch } from 'vue';
import { RouterLink, useRoute, useRouter } from 'vue-router';
import BrandIcon from '../../components/BrandIcon.vue';
import InquiryForm from '../../components/InquiryForm.vue';
import { lang, siteStore } from '../../store/siteStore';

const route = useRoute();
const router = useRouter();
const bookingOpen = ref(false);

const activeDest = computed(() =>
  route.params.slug ? siteStore.destinations.find((d) => d.slug === route.params.slug) : null
);

watch(bookingOpen, (val) => {
  document.body.style.overflow = val ? 'hidden' : '';
});

onUnmounted(() => {
  document.body.style.overflow = '';
});

const goBack = () => {
  if (window.history.length > 1) router.back();
  else router.push('/regionen');
};
</script>

<template>
  <!-- Immersive Single Region Detail -->
  <div v-if="activeDest" class="ma-detail">
    <div class="ma-detail-hero">
      <img :src="activeDest.image" :alt="activeDest.name[lang]" class="ma-detail-hero-img" />
      <div class="ma-detail-hero-scrim" />
      <div class="ma-detail-float-bar">
        <button type="button" class="ma-float-circle" aria-label="Back" @click="goBack">
          <svg class="ma-rtl-flip" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round">
            <path d="m15 18-6-6 6-6" />
          </svg>
        </button>
      </div>
      <span v-if="activeDest.transfer_from_eur" class="ma-detail-hero-badge tabular">
        Transfer ab €{{ activeDest.transfer_from_eur }} · {{ activeDest.transfer_time[lang] }}
      </span>
    </div>

    <div class="ma-detail-sheet">
      <h1 class="ma-detail-title">{{ activeDest.name[lang] }}</h1>
      <p class="ma-detail-prose">{{ activeDest.description[lang] }}</p>

      <div class="ma-stack-sm" style="margin-top: 16px">
        <div v-for="(h, i) in activeDest.highlights[lang]" :key="i" class="ma-check-item">
          <span class="ma-check-ico"><BrandIcon name="all-inclusive" :size="17" /></span>
          <span>{{ h }}</span>
        </div>
      </div>

      <div class="ma-detail-related">
        <div class="ma-sec-head" style="padding-inline: 0; margin-bottom: 10px">
          <h2 class="ma-sec-title">{{ lang === 'de' ? 'Beliebte Touren' : lang === 'fr' ? 'Excursions populaires' : 'Popular Tours' }}</h2>
          <RouterLink to="/ausfluege" class="ma-sec-link">{{ lang === 'fr' ? 'Toutes' : 'All' }}</RouterLink>
        </div>
        <div class="ma-deck ma-deck--flush">
          <RouterLink v-for="t in siteStore.tours.slice(0, 5)" :key="t.slug" :to="`/ausfluege/${t.slug}`" class="ma-mini-tour">
            <img :src="t.image" :alt="t.title[lang]" loading="lazy" />
            <span class="ma-mini-tour-price tabular">€{{ t.price_eur }}</span>
            <span class="ma-mini-tour-name">{{ t.title[lang] }}</span>
          </RouterLink>
        </div>
      </div>
    </div>

    <div class="ma-book-dock">
      <div class="ma-book-dock-price">
        <span class="ma-book-dock-lbl">{{ activeDest.name[lang] }}</span>
        <strong v-if="activeDest.transfer_from_eur" class="tabular">ab €{{ activeDest.transfer_from_eur }}</strong>
        <strong v-else>Wow Tour</strong>
      </div>
      <button type="button" class="ma-book-dock-cta" @click="bookingOpen = true">
        {{ lang === 'de' ? 'Anfragen' : lang === 'fr' ? 'Demander' : 'Inquire' }}
      </button>
    </div>

    <Teleport to="body">
      <div class="app-sheet-backdrop" :class="{ 'is-open': bookingOpen }" :aria-hidden="!bookingOpen" @click.self="bookingOpen = false">
        <div class="app-sheet" role="dialog" aria-modal="true">
          <div class="app-sheet-handle-wrap" @click="bookingOpen = false"><span class="app-sheet-handle" /></div>
          <div class="app-sheet-header">
            <div class="app-sheet-title">{{ activeDest.name[lang] }}</div>
            <button type="button" class="app-sheet-close" aria-label="Close" @click="bookingOpen = false">×</button>
          </div>
          <InquiryForm :initial-region="activeDest.name[lang]" :initial-item="`Ausflug / Transfer ab ${activeDest.name[lang]}`" compact />
        </div>
      </div>
    </Teleport>
  </div>

  <!-- 2-Column Visual Destinations Grid -->
  <div v-else class="ma-page ma-pad">
    <div class="ma-reg-grid">
      <RouterLink
        v-for="dest in siteStore.destinations"
        :key="dest.slug"
        :to="`/regionen/${dest.slug}`"
        class="ma-reg-card"
      >
        <img :src="dest.image" :alt="dest.name[lang]" loading="lazy" decoding="async" />
        <div class="ma-story-scrim" />
        <span v-if="dest.transfer_from_eur" class="ma-reg-pill tabular">€{{ dest.transfer_from_eur }}</span>
        <div class="ma-reg-copy">
          <div class="ma-reg-name">{{ dest.name[lang] }}</div>
          <div class="ma-reg-time">{{ dest.transfer_time[lang] }}</div>
        </div>
      </RouterLink>
    </div>
  </div>
</template>
