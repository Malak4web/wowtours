<script setup>
import { onMounted, onUnmounted } from 'vue';
import BrandIcon from './BrandIcon.vue';
import { UI_COPY } from '../data/uiCopy';

const props = defineProps({
  tour: { type: Object, default: null },
  lang: { type: String, required: true },
});

const emit = defineEmits(['close', 'request']);

const onKeydown = (e) => {
  if (e.key === 'Escape' && props.tour) {
    emit('close');
  }
};

onMounted(() => window.addEventListener('keydown', onKeydown));
onUnmounted(() => window.removeEventListener('keydown', onKeydown));
</script>

<template>
  <div
    v-if="tour"
    class="drawer-backdrop"
    role="dialog"
    aria-modal="true"
    aria-labelledby="drawer-tour-title"
    @click.self="emit('close')"
  >
    <div class="drawer-panel">
      <div class="drawer-hero">
        <img :src="tour.image" :alt="tour.image_alt[lang]" />
        <button
          type="button"
          class="drawer-close"
          :aria-label="UI_COPY.drawer.closeLabel[lang]"
          @click="emit('close')"
        >
          <BrandIcon name="close" :size="20" />
        </button>
      </div>

      <div class="drawer-body">
        <div>
          <h2 id="drawer-tour-title" style="font-size: 1.65rem">
            {{ tour.title[lang] }}
          </h2>
          <div class="tour-meta" style="margin-top: 12px">
            <span class="tour-meta-item">
              <BrandIcon name="on-time" :size="17" />
              {{ tour.duration[lang] }}
            </span>
            <span class="tour-meta-item">
              <BrandIcon name="small-groups" :size="17" />
              {{ tour.group_type[lang] }}
            </span>
          </div>
          <p style="margin-top: 14px; color: var(--ink-secondary)">
            {{ tour.summary[lang] }}
          </p>
        </div>

        <div class="drawer-price-bar">
          <div>
            <div class="tabular" style="font-size: 1.55rem; font-weight: 800">
              {{ UI_COPY.catalog.fromPrefix[lang] }} €{{ tour.price_eur }}
            </div>
            <div style="font-size: 0.86rem; color: rgba(244, 238, 227, 0.9)">
              {{ tour.price_note[lang] }}
            </div>
          </div>
          <button
            type="button"
            class="btn btn-sun"
            @click="
              emit('request', tour.title[lang]);
              emit('close');
            "
          >
            {{ UI_COPY.drawer.requestThis[lang] }}
          </button>
        </div>

        <div class="drawer-inclusions">
          <h3 style="font-size: 1.12rem; margin-bottom: 6px">
            {{ UI_COPY.drawer.includedTitle[lang] }}
          </h3>
          <div
            v-for="(item, idx) in tour.inclusions[lang]"
            :key="idx"
            class="drawer-check-row"
          >
            <span style="color: var(--nile-green); flex-shrink: 0; margin-top: 2px">
              <BrandIcon name="all-inclusive" :size="18" />
            </span>
            <span>{{ item }}</span>
          </div>
        </div>

        <div>
          <h3 style="font-size: 1.12rem; margin-bottom: 12px">
            {{ UI_COPY.drawer.itineraryTitle[lang] }}
          </h3>
          <ol
            style="
              margin: 0;
              padding-inline-start: 20px;
              display: grid;
              gap: 10px;
              color: var(--ink-secondary);
            "
          >
            <li v-for="(step, idx) in tour.itinerary[lang]" :key="idx">
              {{ step }}
            </li>
          </ol>
        </div>
      </div>
    </div>
  </div>
</template>
