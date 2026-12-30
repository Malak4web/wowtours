<script setup>
import { computed, ref } from 'vue';
import { RouterLink, useRouter } from 'vue-router';
import { CATEGORY_LABELS, lang, siteStore } from '../store/siteStore';

const router = useRouter();
const search = ref('');
const categories = ['cairo', 'luxor', 'sea', 'desert', 'city', 'multiday'];

const groupedTours = computed(() => {
  const q = search.value.trim().toLowerCase();
  return categories
    .map((cat) => ({
      cat,
      items: siteStore.tours.filter((t) => {
        if (t.category !== cat) return false;
        if (!q) return true;
        return (
          t.title[lang.value]?.toLowerCase().includes(q) ||
          t.price_note[lang.value]?.toLowerCase().includes(q)
        );
      }),
    }))
    .filter((g) => g.items.length > 0);
});

const requestItem = (label) => {
  siteStore.preselectedItem = label;
  router.push('/kontakt');
};
</script>

<template>
  <div>
    <section class="page-hero">
      <div class="container">
        <div class="breadcrumbs">
          <RouterLink to="/">Home</RouterLink>
          <span>/</span>
          <span>{{ lang === 'de' ? 'Preisliste' : lang === 'fr' ? 'Liste des tarifs' : 'Price List' }}</span>
        </div>
        <span class="horizon-rule horizon-rule--sun" style="margin-bottom: 16px" />
        <h1>
          {{ lang === 'de' ? 'Offizielle Preisliste — Alle Ausflüge & Transfers' : lang === 'fr' ? 'Tarifs officiels — Toutes les excursions & transferts' : 'Official Price List — All Excursions & Transfers' }}
        </h1>
        <p class="page-hero-sub">
          {{ lang === 'de' ? 'Transparente Festpreise ohne versteckte Nebenkosten und ohne Verkaufsstopps. Alle Preise verstehen sich pro Person (Transfers pro Privatfahrzeug).' : lang === 'fr' ? 'Tarifs fixes et transparents, sans frais cachés ni arrêt shopping. Les excursions sont indiquées par personne et les transferts aéroport par véhicule privé.' : 'Transparent fixed prices with zero hidden fees and zero shopping stops. Excursions are per person; airport transfers are per private vehicle.' }}
        </p>
      </div>
    </section>

    <section class="section">
      <div class="container" style="display: grid; gap: 38px">
        <div class="catalog-controls" style="margin-bottom: 0">
          <input
            v-model="search"
            type="search"
            class="search-input"
            :placeholder="lang === 'de' ? 'In der Preisliste filtern…' : lang === 'fr' ? 'Filtrer la liste des tarifs…' : 'Filter price list…'"
          />
          <div style="display: flex; gap: 10px; flex-wrap: wrap">
            <a
              href="/downloads/preisliste-hurghada-wow-tour.pdf"
              target="_blank"
              rel="noopener noreferrer"
              class="btn btn-outline"
            >
              {{ lang === 'de' ? 'PDF Preisliste Hurghada' : lang === 'fr' ? 'Tarifs Hurghada (PDF)' : 'PDF Price List Hurghada' }}
            </a>
            <a
              href="/downloads/preisliste-marsa-alam-wow-tour.pdf"
              target="_blank"
              rel="noopener noreferrer"
              class="btn btn-outline"
            >
              {{ lang === 'de' ? 'PDF Preisliste Marsa Alam' : lang === 'fr' ? 'Tarifs Marsa Alam (PDF)' : 'PDF Price List Marsa Alam' }}
            </a>
            <RouterLink to="/flughafentransfer" class="btn btn-nile">
              {{ lang === 'de' ? 'Transfer-Rechner öffnen' : lang === 'fr' ? 'Calculateur de transfert' : 'Open Transfer Calculator' }}
            </RouterLink>
          </div>
        </div>

        <div v-for="group in groupedTours" :key="group.cat">
          <h2 style="font-size: 1.55rem; margin-bottom: 14px">
            {{ CATEGORY_LABELS[group.cat][lang] }}
          </h2>

          <!-- Native Mobile App Price List Cards (< 768px) -->
          <div class="mobile-price-list tabular">
            <div v-for="t in group.items" :key="`mp-${t.slug}`" class="mobile-price-row">
              <RouterLink :to="`/ausfluege/${t.slug}`" class="mobile-price-info">
                <span class="mobile-price-title">{{ t.title[lang] }}</span>
                <span class="mobile-price-meta">{{ t.duration[lang] }} · {{ t.price_note[lang] }}</span>
              </RouterLink>
              <div class="mobile-price-action">
                <span class="mobile-price-val">{{ lang === 'de' ? 'ab' : lang === 'fr' ? 'dès' : 'from' }} €{{ t.price_eur }}</span>
                <button type="button" class="transfer-select-btn" @click="requestItem(t.title[lang])">
                  {{ lang === 'de' ? 'Verfügbarkeit prüfen' : lang === 'fr' ? 'Vérifier & réserver' : 'Check availability' }}
                </button>
              </div>
            </div>
          </div>

          <div class="transfer-table-wrap hide-table-mobile">
            <table class="transfer-table tabular">
              <thead>
                <tr>
                  <th>{{ lang === 'de' ? 'Ausflug / Rundreise' : lang === 'fr' ? 'Excursion / Circuit' : 'Excursion / Roundtrip' }}</th>
                  <th>{{ lang === 'de' ? 'Dauer' : lang === 'fr' ? 'Durée' : 'Duration' }}</th>
                  <th>{{ lang === 'de' ? 'Preis' : lang === 'fr' ? 'Tarif' : 'Price' }}</th>
                  <th>{{ lang === 'de' ? 'Aktion' : lang === 'fr' ? 'Action' : 'Action' }}</th>
                </tr>
              </thead>
              <tbody>
                <tr v-for="t in group.items" :key="t.slug">
                  <td>
                    <RouterLink :to="`/ausfluege/${t.slug}`" style="font-weight: 700; color: var(--night-ink); text-decoration: none">
                      {{ t.title[lang] }}
                    </RouterLink>
                    <div style="font-size: 0.84rem; color: var(--ink-muted)">{{ t.price_note[lang] }}</div>
                  </td>
                  <td style="color: var(--ink-muted)">{{ t.duration[lang] }}</td>
                  <td style="font-weight: 800; color: var(--nile-green); white-space: nowrap">
                    {{ lang === 'de' ? 'ab' : lang === 'fr' ? 'dès' : 'from' }} €{{ t.price_eur }}
                  </td>
                  <td>
                    <button type="button" class="transfer-select-btn" @click="requestItem(t.title[lang])">
                      {{ lang === 'de' ? 'Verfügbarkeit prüfen' : lang === 'fr' ? 'Vérifier & réserver' : 'Check availability' }}
                    </button>
                  </td>
                </tr>
              </tbody>
            </table>
          </div>
        </div>
      </div>
    </section>
  </div>
</template>
