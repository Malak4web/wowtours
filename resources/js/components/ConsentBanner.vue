<script setup>
import { onMounted, ref } from 'vue';
import { RouterLink } from 'vue-router';
import { lang, localizePath } from '../store/siteStore';
import { applyConsent, getSavedConsent } from '../utils/tracking';

const visible = ref(false);

onMounted(() => {
  const saved = getSavedConsent();
  if (!saved) {
    visible.value = true;
  } else if (saved === 'accepted') {
    applyConsent(true);
  }
});

const acceptAll = () => {
  applyConsent(true);
  visible.value = false;
};

const essentialOnly = () => {
  applyConsent(false);
  visible.value = false;
};
</script>

<template>
  <aside
    v-if="visible"
    class="consent-bar"
    role="dialog"
    aria-label="Cookie & Privacy Settings"
  >
    <div class="consent-bar-inner">
      <p class="consent-bar-text">
        <template v-if="lang === 'de'">
          Wir verwenden Cookies für eine sichere Anfrage-Abwicklung und anonyme Auswertung unserer Angebote.
          <RouterLink :to="localizePath('/datenschutz')">Datenschutz</RouterLink>
        </template>
        <template v-else-if="lang === 'fr'">
          Nous utilisons des cookies pour traiter vos demandes en toute sécurité et améliorer nos offres de manière anonyme.
          <RouterLink :to="localizePath('/datenschutz')">Politique de confidentialité</RouterLink>
        </template>
        <template v-else>
          We use cookies for reliable inquiry handling and anonymous analytics to improve our tours.
          <RouterLink :to="localizePath('/datenschutz')">Privacy Policy</RouterLink>
        </template>
      </p>
      <div class="consent-bar-actions">
        <button type="button" class="consent-btn-ghost" @click="essentialOnly">
          {{ lang === 'de' ? 'Nur notwendige' : lang === 'fr' ? 'Essentiels uniquement' : 'Essential only' }}
        </button>
        <button type="button" class="btn btn-primary consent-btn-accept" @click="acceptAll">
          {{ lang === 'de' ? 'Alle akzeptieren' : lang === 'fr' ? 'Tout accepter' : 'Accept all' }}
        </button>
      </div>
    </div>
  </aside>
</template>
