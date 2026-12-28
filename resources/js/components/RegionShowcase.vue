<script setup>
import { ref } from 'vue';
import { RouterLink } from 'vue-router';
import BrandIcon from './BrandIcon.vue';
import { lang, localizePath, siteStore } from '../store/siteStore';

const active = ref(0);
</script>

<template>
  <!-- Panels never change size: they only slide, so opening one costs no layout or repaint. -->
  <div class="region-strip">
    <RouterLink
      v-for="(dest, i) in siteStore.destinations.slice(0, 6)"
      :key="dest.slug"
      :to="localizePath(`/regionen/${dest.slug}`)"
      class="region-panel"
      :class="{ 'is-open': active === i }"
      :style="{ '--i': i, '--push': i > active ? 1 : 0 }"
      :aria-label="dest.name[lang]"
      @pointerenter="active = i"
      @focus="active = i"
    >
      <span class="region-frame">
        <img
          v-if="dest.image"
          :src="dest.image"
          :alt="`${dest.name[lang]} — ${dest.tagline?.[lang] || 'Wow Tour'}`"
          class="region-img"
          decoding="async"
        />
        <span class="region-scrim" />
        <span class="region-label region-label--closed" aria-hidden="true">{{ dest.name[lang] }}</span>
        <span class="region-label region-label--open">
          <span class="region-name">{{ dest.name[lang] }}</span>
          <span class="region-meta tabular">
            <BrandIcon name="destination" :size="15" />
            <span>{{ dest.transfer_time[lang] }}</span>
            <span v-if="dest.transfer_from_eur">
              · {{ lang === 'de' ? 'Transfer ab' : lang === 'fr' ? 'Transfert dès' : 'Transfer from' }}
              <span class="ltr-isolate">€{{ dest.transfer_from_eur }}</span>
            </span>
          </span>
        </span>
      </span>
    </RouterLink>
  </div>
</template>
