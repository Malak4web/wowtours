<script setup>
import { computed } from 'vue';
import { RouterLink, useRoute } from 'vue-router';
import BrandIcon from '../components/BrandIcon.vue';
import InquiryForm from '../components/InquiryForm.vue';
import { lang, localizePath, siteStore } from '../store/siteStore';

const route = useRoute();

const activeDest = computed(() =>
  route.params.slug
    ? siteStore.destinations.find((d) => d.slug === route.params.slug)
    : null
);
</script>

<template>
  <div>
    <section class="page-hero">
      <div class="container">
        <div class="breadcrumbs">
          <RouterLink to="/">Home</RouterLink>
          <span>/</span>
          <RouterLink to="/regionen">
            {{ lang === 'de' ? 'Regionen' : lang === 'fr' ? 'Régions' : 'Regions' }}
          </RouterLink>
          <template v-if="activeDest">
            <span>/</span>
            <span>{{ activeDest.name[lang] }}</span>
          </template>
        </div>
        <span class="horizon-rule horizon-rule--sun" style="margin-bottom: 16px" />
        <h1>
          {{
            activeDest
              ? (lang === 'de'
                  ? `Ausflüge & Transfers ab ${activeDest.name.de}`
                  : lang === 'fr'
                    ? `Excursions & transferts depuis ${activeDest.name.fr}`
                    : `Excursions & Transfers from ${activeDest.name.en}`)
              : (lang === 'de'
                  ? 'Unsere 9 Abholregionen in Ägypten'
                  : lang === 'fr'
                    ? 'Nos 9 zones de départ en Égypte'
                    : 'Our 9 Departure Regions in Egypt')
          }}
        </h1>
        <p class="page-hero-sub">
          {{
            activeDest
              ? activeDest.tagline[lang]
              : (lang === 'de'
                  ? 'Pünktliche Abholung direkt an Ihrer Hotellobby — von El Gouna über Hurghada, Makadi Bay, Soma Bay und Safaga bis Marsa Alam und Kairo.'
                  : lang === 'fr'
                    ? 'Prise en charge ponctuelle directement à la réception de votre hôtel — d’El Gouna, Hurghada, Makadi Bay, Soma Bay et Safaga jusqu’à Marsa Alam et Le Caire.'
                    : 'Punctual pick-up directly at your hotel lobby — from El Gouna, Hurghada, Makadi Bay, Soma Bay, and Safaga to Marsa Alam and Cairo.')
          }}
        </p>
      </div>
    </section>

    <!-- Single Region Detail -->
    <section v-if="activeDest" class="section">
      <div class="container">
        <div class="tour-detail-layout">
          <div style="display: grid; gap: 26px">
            <div style="border-radius: var(--radius-lg); overflow: hidden; border: 1px solid var(--border-subtle)">
              <img :src="activeDest.image" :alt="activeDest.name[lang]" style="width: 100%; aspect-ratio: 16/9; object-fit: cover" />
            </div>

            <p style="font-size: 1.08rem; color: var(--ink-secondary); line-height: 1.65">
              {{ activeDest.description[lang] }}
            </p>

            <div class="drawer-inclusions">
              <h3 style="margin-bottom: 8px">
                {{ lang === 'de' ? `Highlights ab ${activeDest.name.de}` : lang === 'fr' ? `Points forts depuis ${activeDest.name.fr}` : `Highlights from ${activeDest.name.en}` }}
              </h3>
              <div v-for="(h, i) in activeDest.highlights[lang]" :key="i" class="drawer-check-row">
                <span style="color: var(--nile-green); flex-shrink: 0; margin-top: 2px">
                  <BrandIcon name="all-inclusive" :size="18" />
                </span>
                <span>{{ h }}</span>
              </div>
            </div>

            <div style="display: flex; gap: 12px; flex-wrap: wrap">
              <RouterLink to="/ausfluege" class="btn btn-nile">
                {{ lang === 'de' ? `Alle ${siteStore.tours.length} Ausflüge ansehen` : lang === 'fr' ? `Voir toutes les ${siteStore.tours.length} excursions` : `Browse all ${siteStore.tours.length} excursions` }}
              </RouterLink>
              <RouterLink to="/regionen" class="btn btn-outline">
                {{ lang === 'de' ? 'Andere Region wählen' : lang === 'fr' ? 'Choisir une autre région' : 'Choose another region' }}
              </RouterLink>
            </div>
          </div>

          <aside class="tour-detail-sticky">
            <div v-if="activeDest.transfer_from_eur" class="drawer-price-bar" style="margin-bottom: 18px">
              <div>
                <div class="tabular" style="font-size: 1.6rem; font-weight: 800">
                  {{ lang === 'de' ? 'Transfer ab' : lang === 'fr' ? 'Transfert dès' : 'Transfer from' }} €{{ activeDest.transfer_from_eur }}
                </div>
                <div style="font-size: 0.88rem; color: rgba(244, 238, 227, 0.9)">
                  {{ activeDest.transfer_time[lang] }}
                </div>
              </div>
              <RouterLink to="/flughafentransfer" class="btn btn-sun">
                {{ lang === 'de' ? 'Rechner' : lang === 'fr' ? 'Calculateur' : 'Calculator' }}
              </RouterLink>
            </div>

            <InquiryForm
              :initial-region="activeDest.name[lang]"
              :initial-item="`Ausflug / Transfer ab ${activeDest.name[lang]}`"
              compact
            />
          </aside>
        </div>
      </div>
    </section>

    <!-- All 9 Regions Overview -->
    <section v-else class="section">
      <div class="container">
        <div class="destinations-grid">
          <RouterLink
            v-for="dest in siteStore.destinations"
            :key="dest.slug"
            :to="`/regionen/${dest.slug}`"
            class="dest-card"
          >
            <img :src="dest.image" :alt="dest.name[lang]" loading="lazy" decoding="async" />
            <div class="dest-card-scrim" />
            <div class="dest-card-body">
              <div class="dest-card-title">{{ dest.name[lang] }}</div>
              <p style="margin-top: 6px; font-size: 0.9rem; color: rgba(244, 238, 227, 0.9)">
                {{ dest.tagline[lang] }}
              </p>
              <div class="dest-card-meta tabular" style="margin-top: 10px">
                {{ dest.transfer_time[lang] }}
                <span v-if="dest.transfer_from_eur">
                  · {{ lang === 'de' ? 'ab' : lang === 'fr' ? 'dès' : 'from' }}
                  <span class="ltr-isolate">€{{ dest.transfer_from_eur }}</span>
                </span>
              </div>
            </div>
          </RouterLink>
        </div>
      </div>
    </section>
  </div>
</template>
