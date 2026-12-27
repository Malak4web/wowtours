import { createRouter, createWebHistory } from 'vue-router';
import HomeView from '../views/HomeView.vue';
import ExcursionsView from '../views/ExcursionsView.vue';
import TourDetailView from '../views/TourDetailView.vue';
import DestinationsView from '../views/DestinationsView.vue';
import LocalTourView from '../views/LocalTourView.vue';
import TransfersView from '../views/TransfersView.vue';
import PriceListView from '../views/PriceListView.vue';
import GuidesView from '../views/GuidesView.vue';
import GuideDetailView from '../views/GuideDetailView.vue';
import GuestbookView from '../views/GuestbookView.vue';
import AboutView from '../views/AboutView.vue';
import ContactView from '../views/ContactView.vue';
import LegalView from '../views/LegalView.vue';
import { lang } from '../store/siteStore';

const withLangAliases = (path) => {
  const clean = path === '/' ? '' : path;
  return [`/en${clean || ''}`, `/fr${clean || ''}`];
};

const router = createRouter({
  history: createWebHistory(),
  scrollBehavior(to, _from, savedPosition) {
    if (savedPosition) return savedPosition;
    if (to.hash) return { el: to.hash, behavior: 'smooth' };
    return { top: 0, behavior: 'instant' };
  },
  routes: [
    { path: '/', alias: ['/en', '/fr', '/en/', '/fr/'], name: 'home', component: HomeView },
    { path: '/ausfluege', alias: withLangAliases('/ausfluege'), name: 'excursions', component: ExcursionsView },
    { path: '/ausfluege/:slug', alias: withLangAliases('/ausfluege/:slug'), name: 'tour-detail', component: TourDetailView },
    { path: '/regionen', alias: withLangAliases('/regionen'), name: 'destinations', component: DestinationsView },
    { path: '/regionen/:slug', alias: withLangAliases('/regionen/:slug'), name: 'destination-detail', component: DestinationsView },
    {
      path: '/regionen/:regionSlug/:tourSlug',
      alias: withLangAliases('/regionen/:regionSlug/:tourSlug'),
      name: 'local-tour',
      component: LocalTourView,
    },
    { path: '/flughafentransfer', alias: withLangAliases('/flughafentransfer'), name: 'transfers', component: TransfersView },
    { path: '/preisliste', alias: withLangAliases('/preisliste'), name: 'pricelist', component: PriceListView },
    { path: '/tipps', alias: withLangAliases('/tipps'), name: 'guides', component: GuidesView },
    { path: '/tipps/:slug', alias: withLangAliases('/tipps/:slug'), name: 'guide-detail', component: GuideDetailView },
    { path: '/gaestebuch', alias: withLangAliases('/gaestebuch'), name: 'guestbook', component: GuestbookView },
    { path: '/ueber-uns', alias: withLangAliases('/ueber-uns'), name: 'about', component: AboutView },
    { path: '/kontakt', alias: withLangAliases('/kontakt'), name: 'contact', component: ContactView },
    { path: '/impressum', alias: withLangAliases('/impressum'), name: 'impressum', component: LegalView, props: { slug: 'impressum' } },
    { path: '/datenschutz', alias: withLangAliases('/datenschutz'), name: 'datenschutz', component: LegalView, props: { slug: 'datenschutz' } },
    { path: '/:pathMatch(.*)*', redirect: '/' },
  ],
});

router.beforeEach((to) => {
  if (to.path === '/en' || to.path.startsWith('/en/')) {
    lang.value = 'en';
  } else if (to.path === '/fr' || to.path.startsWith('/fr/')) {
    lang.value = 'fr';
  } else if (typeof to.query.lang === 'string' && ['de', 'en', 'fr'].includes(to.query.lang)) {
    lang.value = to.query.lang;
  }
});

export default router;
