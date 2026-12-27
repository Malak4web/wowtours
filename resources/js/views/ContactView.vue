<script setup>
import { RouterLink } from 'vue-router';
import BrandIcon from '../components/BrandIcon.vue';
import InquiryForm from '../components/InquiryForm.vue';
import { lang, siteStore } from '../store/siteStore';
import { UI_COPY } from '../data/uiCopy';
</script>

<template>
  <div>
    <section class="page-hero">
      <div class="container">
        <div class="breadcrumbs">
          <RouterLink to="/">Home</RouterLink>
          <span>/</span>
          <span>{{ UI_COPY.nav.request[lang] }}</span>
        </div>
        <span class="horizon-rule horizon-rule--sun" style="margin-bottom: 16px" />
        <h1>{{ UI_COPY.inquiry.heading[lang] }}</h1>
        <p class="page-hero-sub">{{ UI_COPY.inquiry.sub[lang] }}</p>
      </div>
    </section>

    <section class="section section--nile">
      <div class="flow" aria-hidden="true" />
      <div class="container">
        <div class="inquiry-grid">
          <div>
            <h2 style="font-size: 1.65rem; margin-bottom: 12px">
              {{ lang === 'de' ? 'Direkter Kontakt — 24/7 erreichbar' : lang === 'fr' ? 'Contact direct — Disponible 24/7' : 'Direct Contact — Available 24/7' }}
            </h2>
            <p class="section-sub" style="margin-top: 0">
              {{ siteStore.contact.address }} · {{ siteStore.contact.register }}
            </p>

            <div class="contact-channels">
              <a
                :href="`https://wa.me/${siteStore.contact.whatsappEgDigits}`"
                target="_blank"
                rel="noopener noreferrer"
                class="contact-channel-card"
              >
                <BrandIcon name="whatsapp" :size="24" animate="sway" />
                <div>
                  <div class="contact-channel-label">{{ UI_COPY.inquiry.whatsappEgLabel[lang] }}</div>
                  <div class="contact-channel-val tabular">{{ siteStore.contact.whatsappEg }}</div>
                </div>
              </a>

              <a
                :href="`https://wa.me/${siteStore.contact.whatsappDeDigits}`"
                target="_blank"
                rel="noopener noreferrer"
                class="contact-channel-card"
              >
                <BrandIcon name="whatsapp" :size="24" animate="sway" />
                <div>
                  <div class="contact-channel-label">{{ UI_COPY.inquiry.whatsappDeLabel[lang] }}</div>
                  <div class="contact-channel-val tabular">{{ siteStore.contact.whatsappDe }}</div>
                </div>
              </a>

              <a :href="`mailto:${siteStore.contact.email}`" class="contact-channel-card">
                <BrandIcon name="mail" :size="22" />
                <div>
                  <div class="contact-channel-label">{{ UI_COPY.inquiry.emailLabel[lang] }}</div>
                  <div class="contact-channel-val">{{ siteStore.contact.email }}</div>
                </div>
              </a>
            </div>
          </div>

          <InquiryForm />
        </div>
      </div>
    </section>
  </div>
</template>
