<script setup>
import { computed } from 'vue';
import { RouterLink, useRoute } from 'vue-router';
import BrandIcon from '../components/BrandIcon.vue';
import InquiryForm from '../components/InquiryForm.vue';
import { getReviewsForCategory, lang, localizePath, siteStore } from '../store/siteStore';
import { UI_COPY } from '../data/uiCopy';

const route = useRoute();

const region = computed(() =>
  (siteStore.destinations || []).find((d) => d.slug === route.params.regionSlug)
);

const tour = computed(() =>
  (siteStore.tours || []).find((t) => t.slug === route.params.tourSlug)
);

const regionName = computed(() => region.value?.name?.[lang.value] || region.value?.name?.de || '');
const tourTitle = computed(() => tour.value?.title?.[lang.value] || tour.value?.title?.de || '');

const pageHeading = computed(() => {
  if (!tour.value || !region.value) return '';
  if (lang.value === 'en') return `${tourTitle.value} from ${regionName.value}`;
  if (lang.value === 'fr') return `${tourTitle.value} depuis ${regionName.value}`;
  return `${tourTitle.value} ab ${regionName.value}`;
});

const prefilledSubject = computed(() => `${pageHeading.value} (€${tour.value?.price_eur || ''})`);

const tourReviews = computed(() => {
  if (!tour.value) return [];
  return getReviewsForCategory(tour.value.category, 3);
});

const otherRegions = computed(() =>
  (siteStore.destinations || []).filter((d) => d.slug !== route.params.regionSlug && d.slug !== 'kairo').slice(0, 6)
);
</script>

<template>
  <div v-if="region && tour">
    <section class="page-hero">
      <div class="container">
        <div class="breadcrumbs">
          <RouterLink :to="localizePath('/')">Home</RouterLink>
          <span>/</span>
          <RouterLink :to="localizePath('/regionen')">{{ lang === 'de' ? 'Regionen' : lang === 'fr' ? 'Régions' : 'Regions' }}</RouterLink>
          <span>/</span>
          <RouterLink :to="localizePath(`/regionen/${region.slug}`)">{{ regionName }}</RouterLink>
          <span>/</span>
          <span>{{ tourTitle }}</span>
        </div>
        <span class="horizon-rule horizon-rule--sun" style="margin-bottom: 16px" />
        <h1>{{ pageHeading }}</h1>
        <div class="hero-trust-strip tabular" style="margin-top: 18px">
          <span class="hero-trust-item">
            <BrandIcon name="on-time" :size="18" />
            {{ tour.duration[lang] || tour.duration.de }}
          </span>
          <span class="hero-trust-item">
            <BrandIcon name="small-groups" :size="18" />
            {{ tour.group_type[lang] || tour.group_type.de }}
          </span>
          <span class="hero-trust-item">
            <BrandIcon name="destination" :size="18" />
            {{ lang === 'de' ? `Direkte Hotelabholung in ${regionName}` : lang === 'fr' ? `Prise en charge directe à ${regionName}` : `Direct hotel pick-up in ${regionName}` }}
          </span>
        </div>
      </div>
    </section>

    <section class="section">
      <div class="container">
        <div class="tour-detail-layout">
          <div style="display: grid; gap: 32px">
            <div style="border-radius: var(--radius-lg); overflow: hidden; border: 1px solid var(--border-subtle)">
              <img
                :src="tour.image"
                :alt="`${pageHeading} — Wow Tour`"
                style="width: 100%; aspect-ratio: 16/9; object-fit: cover; display: block"
                fetchpriority="high"
                decoding="async"
              />
            </div>

            <!-- AEO / GEO Quick Facts Summary Box -->
            <aside class="drawer-inclusions" style="border-left: 4px solid var(--primary-600)">
              <h2 style="font-size: 1.2rem; color: var(--nile-green); margin-bottom: 10px">
                {{ lang === 'de' ? `Kurzüberblick: ${pageHeading}` : lang === 'fr' ? `L’essentiel : ${pageHeading}` : `Quick Facts: ${pageHeading}` }}
              </h2>
              <p style="color: var(--ink-secondary); line-height: 1.65; margin-bottom: 12px">
                {{ tour.summary[lang] || tour.summary.de }}
              </p>
              <dl style="display: grid; grid-template-columns: repeat(auto-fit, minmax(170px, 1fr)); gap: 10px; margin: 0; font-size: 0.94rem">
                <div>
                  <dt style="color: var(--ink-muted); font-size: 0.82rem">{{ lang === 'de' ? 'Festpreis' : lang === 'fr' ? 'Tarif fixe' : 'Fixed Price' }}</dt>
                  <dd style="margin: 2px 0 0; font-weight: 800; color: var(--nile-green)">{{ UI_COPY.catalog.fromPrefix[lang] }} €{{ tour.price_eur }}</dd>
                </div>
                <div>
                  <dt style="color: var(--ink-muted); font-size: 0.82rem">{{ lang === 'de' ? 'Abholung' : lang === 'fr' ? 'Départ' : 'Hotel Pick-up' }}</dt>
                  <dd style="margin: 2px 0 0; font-weight: 700">{{ regionName }} (Lobby)</dd>
                </div>
                <div>
                  <dt style="color: var(--ink-muted); font-size: 0.82rem">{{ lang === 'de' ? 'Verkaufsstopps' : lang === 'fr' ? 'Arrêts shopping' : 'Shopping Stops' }}</dt>
                  <dd style="margin: 2px 0 0; font-weight: 700">{{ lang === 'de' ? '0 % (Garantiert keine)' : lang === 'fr' ? '0 % (Garanti sans)' : '0% (Guaranteed none)' }}</dd>
                </div>
                <div>
                  <dt style="color: var(--ink-muted); font-size: 0.82rem">{{ lang === 'de' ? 'Bezahlung' : lang === 'fr' ? 'Paiement' : 'Payment' }}</dt>
                  <dd style="margin: 2px 0 0; font-weight: 700">{{ lang === 'de' ? 'Bar bei Abholung' : lang === 'fr' ? 'Espèces sur place' : 'Cash on pick-up' }}</dd>
                </div>
              </dl>
            </aside>

            <!-- Tiered Pricing Table on Local Region Pages -->
            <div v-if="(tour.price_tiers || []).length" class="tour-pricing-card">
              <div class="tour-pricing-head">
                <div>
                  <h2 class="tour-pricing-title">
                    {{ lang === 'de' ? 'Preise pro Person' : lang === 'fr' ? 'Tarifs par personne' : 'Price per person' }}
                  </h2>
                  <p class="tour-pricing-sub">{{ tour.price_note[lang] || tour.price_note.de }}</p>
                </div>
                <span class="tour-best-price-seal">
                  {{ lang === 'de' ? 'BESTPREIS' : lang === 'fr' ? 'MEILLEUR PRIX' : 'BEST PRICE' }}
                </span>
              </div>
              <div class="tour-tiers-wrap">
                <table class="tour-tiers-table tabular">
                  <thead>
                    <tr>
                      <th>{{ lang === 'de' ? 'Gruppengröße / Option' : lang === 'fr' ? 'Groupe / Option' : 'Group size / Option' }}</th>
                      <th style="text-align: right">{{ lang === 'de' ? 'Preis pro Person' : lang === 'fr' ? 'Prix / pers.' : 'Price per person' }}</th>
                    </tr>
                  </thead>
                  <tbody>
                    <tr v-for="(tier, idx) in tour.price_tiers" :key="idx" :class="{ 'is-best': tier.highlight }">
                      <td>{{ tier.label?.[lang] || tier.label?.de }}</td>
                      <td class="tour-tier-price">
                        <template v-if="tier.price_eur">€{{ tier.price_eur }}<span v-if="tier.highlight" class="tour-tier-star">★</span></template>
                        <template v-else>{{ tier.price_text?.[lang] || tier.price_text?.de || 'WhatsApp' }}</template>
                      </td>
                    </tr>
                  </tbody>
                </table>
              </div>
              <p v-if="tour.pickup_note?.[lang] || tour.pickup_note?.de" class="tour-pickup-note">
                {{ tour.pickup_note[lang] || tour.pickup_note.de }}
              </p>
            </div>

            <div class="drawer-inclusions">
              <h3 style="margin-bottom: 10px">{{ UI_COPY.drawer.includedTitle[lang] }}</h3>
              <div v-for="(inc, idx) in tour.inclusions[lang] || tour.inclusions.de" :key="idx" class="drawer-check-row">
                <span style="color: var(--nile-green); flex-shrink: 0; margin-top: 2px">
                  <BrandIcon name="all-inclusive" :size="18" />
                </span>
                <span>{{ inc }}</span>
              </div>
            </div>

            <div v-if="(tour.itinerary[lang] || tour.itinerary.de || []).length">
              <h2 style="font-size: 1.4rem; margin-bottom: 12px">
                {{ lang === 'de' ? `Ablauf ab ${regionName}` : lang === 'fr' ? `Programme depuis ${regionName}` : `Itinerary from ${regionName}` }}
              </h2>
              <ol style="display: grid; gap: 10px; padding-left: 20px; color: var(--ink-secondary); line-height: 1.6">
                <li v-for="(step, idx) in tour.itinerary[lang] || tour.itinerary.de" :key="idx">{{ step }}</li>
              </ol>
            </div>

            <div v-if="tourReviews.length" style="display: grid; gap: 14px">
              <h2 style="font-size: 1.35rem">
                {{ lang === 'de' ? 'Verifizierte Gästebewertungen (5,0 ★)' : lang === 'fr' ? 'Avis voyageurs vérifiés (5,0 ★)' : 'Verified Traveler Reviews (5.0 ★)' }}
              </h2>
              <div style="display: grid; gap: 12px">
                <blockquote
                  v-for="rev in tourReviews"
                  :key="rev.id || rev.author"
                  class="drawer-inclusions"
                  style="margin: 0"
                >
                  <p style="margin: 0 0 6px; color: var(--ink-secondary)">“{{ rev.quote[lang] || rev.quote.de }}”</p>
                  <footer style="font-size: 0.88rem; font-weight: 700; color: var(--nile-green)">
                    — {{ rev.author }} · 5,0 ★
                  </footer>
                </blockquote>
              </div>
            </div>

            <div style="display: grid; gap: 10px">
              <h3 style="font-size: 1.15rem">
                {{ lang === 'de' ? `${tourTitle} ab weiteren Regionen` : lang === 'fr' ? `${tourTitle} depuis d’autres régions` : `${tourTitle} from Other Red Sea Regions` }}
              </h3>
              <div style="display: flex; flex-wrap: wrap; gap: 8px">
                <RouterLink
                  v-for="r in otherRegions"
                  :key="r.slug"
                  :to="localizePath(`/regionen/${r.slug}/${tour.slug}`)"
                  class="btn btn-outline"
                  style="font-size: 0.88rem; padding: 6px 12px"
                >
                  {{ r.name[lang] || r.name.de }}
                </RouterLink>
                <RouterLink :to="localizePath(`/ausfluege/${tour.slug}`)" class="btn btn-outline" style="font-size: 0.88rem; padding: 6px 12px">
                  {{ lang === 'de' ? 'Zur Hauptseite dieses Ausflugs' : lang === 'fr' ? 'Page principale de l’excursion' : 'Main Excursion Page' }}
                </RouterLink>
              </div>
            </div>
          </div>

          <aside class="tour-detail-sidebar">
            <div class="drawer-inclusions" style="position: sticky; top: 96px">
              <div style="display: flex; justify-content: space-between; align-items: baseline; margin-bottom: 14px">
                <span style="color: var(--ink-muted); font-size: 0.9rem">
                  {{ lang === 'de' ? 'Abholregion:' : lang === 'fr' ? 'Région :' : 'Pickup:' }} <strong>{{ regionName }}</strong>
                </span>
                <strong style="font-size: 1.5rem; color: var(--nile-green)">{{ UI_COPY.catalog.fromPrefix[lang] }} €{{ tour.price_eur }}</strong>
              </div>
              <InquiryForm :tour="tour" :initial-item="prefilledSubject" :initial-region="regionName" :unit-price-eur="tour.price_eur" compact />
            </div>
          </aside>
        </div>
      </div>
    </section>
  </div>
</template>
