import { createRouter, createWebHistory } from 'vue-router';
import HomeView from '../views/HomeView.vue';
import ExcursionsView from '../views/ExcursionsView.vue';
import TourDetailView from '../views/TourDetailView.vue';
import DestinationsView from '../views/DestinationsView.vue';
import TransfersView from '../views/TransfersView.vue';
import PriceListView from '../views/PriceListView.vue';
import GuidesView from '../views/GuidesView.vue';
import GuestbookView from '../views/GuestbookView.vue';
import AboutView from '../views/AboutView.vue';
import ContactView from '../views/ContactView.vue';
import LegalView from '../views/LegalView.vue';

const router = createRouter({
  history: createWebHistory(),
  scrollBehavior(to, _from, savedPosition) {
    if (savedPosition) return savedPosition;
    if (to.hash) return { el: to.hash, behavior: 'smooth' };
    return { top: 0, behavior: 'instant' };
  },
  routes: [
    { path: '/', name: 'home', component: HomeView },
    { path: '/ausfluege', name: 'excursions', component: ExcursionsView },
    { path: '/ausfluege/:slug', name: 'tour-detail', component: TourDetailView },
    { path: '/regionen', name: 'destinations', component: DestinationsView },
    { path: '/regionen/:slug', name: 'destination-detail', component: DestinationsView },
    { path: '/flughafentransfer', name: 'transfers', component: TransfersView },
    { path: '/preisliste', name: 'pricelist', component: PriceListView },
    { path: '/tipps', name: 'guides', component: GuidesView },
    { path: '/gaestebuch', name: 'guestbook', component: GuestbookView },
    { path: '/ueber-uns', name: 'about', component: AboutView },
    { path: '/kontakt', name: 'contact', component: ContactView },
    { path: '/impressum', name: 'impressum', component: LegalView, props: { slug: 'impressum' } },
    { path: '/datenschutz', name: 'datenschutz', component: LegalView, props: { slug: 'datenschutz' } },
    { path: '/:pathMatch(.*)*', redirect: '/' },
  ],
});

export default router;
