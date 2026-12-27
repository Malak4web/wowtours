<script setup>
import { computed, ref } from 'vue';
import { RouterLink, useRoute } from 'vue-router';
import BrandIcon from '../../components/BrandIcon.vue';
import InquiryForm from '../../components/InquiryForm.vue';
import { getReviewTourLink, lang, siteStore } from '../../store/siteStore';
import { UI_COPY } from '../../data/uiCopy';
import { trackEvent } from '../../utils/tracking';

const route = useRoute();
const tipsTab = ref('guides'); // guides | faq
const reviewPlatform = ref('all');
const openFaq = ref('faq-shopping');

const reviewPlatforms = computed(() => {
  const all = siteStore.reviews || [];
  return [
    { key: 'all', label: lang.value === 'de' ? 'Alle' : lang.value === 'fr' ? 'Tous' : 'All', count: all.length },
    { key: 'Facebook', label: 'Facebook', count: all.filter((r) => r.platform === 'Facebook').length },
    { key: 'Google', label: 'Google', count: all.filter((r) => r.platform === 'Google').length },
    { key: 'TripAdvisor', label: 'TripAdvisor', count: all.filter((r) => r.platform === 'TripAdvisor').length },
  ].filter((p) => p.key === 'all' || p.count > 0);
});

const filteredReviews = computed(() => {
  const all = siteStore.reviews || [];
  if (reviewPlatform.value === 'all') return all;
  return all.filter((r) => r.platform === reviewPlatform.value);
});

const tipGuides = computed(() => siteStore.guides.filter((g) => g.type === 'tip'));
const legalDoc = computed(() => {
  const slug = route.name === 'datenschutz' ? 'datenschutz' : 'impressum';
  return siteStore.guides.find((g) => g.slug === slug);
});
</script>

<template>
  <div class="ma-page ma-pad ma-stack-md">
    <!-- GUESTBOOK (/gaestebuch) -->
    <template v-if="route.name === 'guestbook' || route.name === 'reviews'">
      <div class="ma-score-hero tabular">
        <a :href="siteStore.reviewProfiles.facebook.url" target="_blank" rel="noopener noreferrer" class="ma-score-link">
          <div class="ma-score-big">100 %</div>
          <div class="ma-score-sub">Facebook (407) ↗</div>
        </a>
        <div class="ma-score-div" />
        <a :href="siteStore.reviewProfiles.google.url" target="_blank" rel="noopener noreferrer" class="ma-score-link">
          <div class="ma-score-big">5,0 ★</div>
          <div class="ma-score-sub">Google (171) ↗</div>
        </a>
        <div class="ma-score-div" />
        <a :href="siteStore.reviewProfiles.tripadvisor.url" target="_blank" rel="noopener noreferrer" class="ma-score-link">
          <div class="ma-score-big">4,9 ★</div>
          <div class="ma-score-sub">TripAdvisor ↗</div>
        </a>
      </div>

      <div class="ma-cat-scroll ma-cat-scroll--flush">
        <button
          v-for="p in reviewPlatforms"
          :key="p.key"
          type="button"
          class="ma-cat-pill"
          :class="{ 'is-active': reviewPlatform === p.key }"
          @click="reviewPlatform = p.key"
        >
          <span>{{ p.label }} ({{ p.count }})</span>
        </button>
      </div>

      <article v-for="rev in filteredReviews" :key="rev.id" class="ma-card ma-stack-xs">
        <div class="ma-rev-head">
          <span class="ma-rev-stars">★★★★★</span>
          <span class="platform-badge" :class="`platform-badge--${(rev.platform || 'google').toLowerCase()}`">
            {{ rev.platform }} ✓
          </span>
        </div>
        <div class="review-tour-chip">{{ rev.tour_name[lang] }}</div>
        <p class="ma-detail-prose" style="margin: 0">„{{ rev.quote[lang] }}“</p>
        <div class="ma-rev-foot" style="margin-top: 6px">
          <span class="ma-rev-av">{{ rev.author.charAt(0) }}</span>
          <div style="flex: 1; min-width: 0">
            <div class="ma-rev-name">{{ rev.author }}</div>
            <div class="ma-rev-loc">{{ rev.origin[lang] }}</div>
          </div>
          <RouterLink :to="getReviewTourLink(rev)" class="review-card-cta">
            {{ lang === 'de' ? 'Tour →' : lang === 'fr' ? 'Voir →' : 'View →' }}
          </RouterLink>
        </div>
      </article>

      <div class="ma-pdf-row">
        <a :href="siteStore.reviewProfiles.tripadvisor.writeUrl" target="_blank" rel="noopener noreferrer" class="ma-pdf-chip">
          TripAdvisor ↗
        </a>
        <a :href="siteStore.reviewProfiles.facebook.writeUrl" target="_blank" rel="noopener noreferrer" class="ma-pdf-chip">
          Facebook ↗
        </a>
        <a :href="siteStore.reviewProfiles.google.writeUrl" target="_blank" rel="noopener noreferrer" class="ma-pdf-chip">
          Google ↗
        </a>
      </div>
    </template>

    <!-- GUIDES & FAQ (/tipps) -->
    <template v-else-if="route.name === 'guides'">
      <div class="ma-seg-2">
        <button type="button" :aria-pressed="tipsTab === 'guides'" @click="tipsTab = 'guides'">
          {{ lang === 'de' ? 'Reisetipps & Visum' : lang === 'fr' ? 'Conseils & Visa' : 'Travel Guides' }}
        </button>
        <button type="button" :aria-pressed="tipsTab === 'faq'" @click="tipsTab = 'faq'">
          {{ lang === 'de' ? 'Häufige Fragen' : lang === 'fr' ? 'Questions fréquentes' : 'FAQ' }}
        </button>
      </div>

      <template v-if="tipsTab === 'guides'">
        <article v-for="guide in tipGuides" :key="guide.slug" :id="guide.slug" class="ma-card ma-stack-sm">
          <img v-if="guide.image" :src="guide.image" :alt="guide.title[lang]" class="ma-guide-banner" loading="lazy" />
          <h2 class="ma-card-title">{{ guide.title[lang] }}</h2>
          <p class="ma-detail-prose" style="margin: 0">{{ guide.summary[lang] }}</p>
          <div v-for="(sec, i) in guide.sections[lang]" :key="i" class="ma-guide-sec">
            <h3>{{ sec.heading }}</h3>
            <p>{{ sec.body }}</p>
          </div>
        </article>
      </template>

      <template v-else>
        <div v-for="faq in siteStore.faqs" :key="faq.slug" class="ma-faq-card">
          <button type="button" class="ma-faq-btn" :aria-expanded="openFaq === faq.slug" @click="openFaq = openFaq === faq.slug ? '' : faq.slug">
            <span>{{ faq.question[lang] }}</span>
            <BrandIcon name="chevron" :size="18" :open="openFaq === faq.slug" />
          </button>
          <div v-if="openFaq === faq.slug" class="ma-faq-ans">{{ faq.answer[lang] }}</div>
        </div>
      </template>
    </template>

    <!-- ABOUT (/ueber-uns) -->
    <template v-else-if="route.name === 'about'">
      <div class="ma-card ma-stack-sm">
        <img src="/assets/images/w/WowTour-08-hospitality-karkadeh.webp" alt="We do with love" class="ma-guide-banner" />
        <span class="ma-slogan-chip">We do with love</span>
        <h2 class="ma-card-title">{{ UI_COPY.about.heading[lang] }}</h2>
        <p class="ma-detail-prose" style="margin: 0">{{ UI_COPY.about.p1[lang] }}</p>
        <p class="ma-detail-prose" style="margin: 0">{{ UI_COPY.about.p2[lang] }}</p>
      </div>

      <div class="ma-bento tabular">
        <div v-for="(fact, idx) in UI_COPY.about.facts" :key="idx" class="ma-bento-card">
          <div class="ma-score-big" style="color: var(--primary-700)">{{ fact.value }}</div>
          <div class="ma-bento-sub">{{ fact.label[lang] }}</div>
        </div>
      </div>

      <div class="ma-card ma-stack-xs">
        <h3 class="ma-card-title">{{ lang === 'de' ? 'Partner-Reisebüro in Deutschland' : lang === 'fr' ? 'Agence partenaire en Allemagne' : 'German Travel Partner' }}</h3>
        <p class="ma-detail-prose" style="margin: 0">
          <strong>reiseBörse nord</strong> — Manon Hessmann · Am Markt 10, 25474 Bönningstedt · Tel: 040-55900430 · hessmann@reiseboerse-nord.de
        </p>
      </div>
    </template>

    <!-- CONTACT (/kontakt) -->
    <template v-else-if="route.name === 'contact'">
      <div class="ma-stack-sm">
        <a
          :href="`https://wa.me/${siteStore.contact.whatsappEgDigits}`"
          target="_blank"
          rel="noopener noreferrer"
          class="ma-contact-pill ma-contact-pill--wa"
          @click="trackEvent('contact_whatsapp', { placement: 'mobile_contact_eg' })"
        >
          <BrandIcon name="whatsapp" :size="20" />
          <span>{{ UI_COPY.inquiry.whatsappEgLabel[lang] }} · {{ siteStore.contact.whatsappEg }}</span>
        </a>
        <a
          :href="`https://wa.me/${siteStore.contact.whatsappDeDigits}`"
          target="_blank"
          rel="noopener noreferrer"
          class="ma-contact-pill"
          @click="trackEvent('contact_whatsapp', { placement: 'mobile_contact_de' })"
        >
          <BrandIcon name="whatsapp" :size="20" />
          <span>{{ UI_COPY.inquiry.whatsappDeLabel[lang] }} · {{ siteStore.contact.whatsappDe }}</span>
        </a>
        <a :href="`mailto:${siteStore.contact.email}`" class="ma-contact-pill">
          <BrandIcon name="mail" :size="20" />
          <span>{{ siteStore.contact.email }}</span>
        </a>
      </div>

      <div class="ma-card">
        <InquiryForm compact />
      </div>
    </template>

    <!-- LEGAL (/impressum, /datenschutz) -->
    <template v-else>
      <div v-if="legalDoc" class="ma-card ma-stack-sm">
        <h2 class="ma-card-title">{{ legalDoc.title[lang] }}</h2>
        <div v-for="(sec, i) in legalDoc.sections[lang]" :key="i" class="ma-guide-sec">
          <h3>{{ sec.heading }}</h3>
          <p>{{ sec.body }}</p>
        </div>
      </div>
    </template>
  </div>
</template>
