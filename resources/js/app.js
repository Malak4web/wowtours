import { createApp } from 'vue';
import '../css/mobile-app.css';
import App from './App.vue';
import router from './router';

const app = createApp(App).use(router);

router.isReady().then(() => {
  app.mount('#app');
  if (window.__wowRevealTimer) {
    clearTimeout(window.__wowRevealTimer);
    delete window.__wowRevealTimer;
  }
  requestAnimationFrame(() => {
    document.documentElement.classList.remove('js-loading');
  });
});
