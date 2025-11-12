import './bootstrap';

import { createApp } from 'vue';
import { createRouter, createWebHistory } from 'vue-router';
import { createPinia } from 'pinia';
import axios from 'axios';

// Import components
import App from './App.vue';
import Home from './pages/Home.vue';
import ProductIndex from './pages/ProductIndex.vue';
import ProductShow from './pages/ProductShow.vue';
import NotFound from './pages/NotFound.vue';
import Login from './pages/Login.vue';
import Register from './pages/Register.vue';
import Checkout from './pages/Checkout.vue';
import OrderSuccess from './pages/OrderSuccess.vue';
import AfterSales from './pages/AfterSales.vue';
import News from './pages/News.vue';
import Profile from './pages/Profile.vue';
import Stores from './pages/Stores.vue';
import Policies from './pages/Policies.vue';
import Contact from './pages/Contact.vue';

// Define routes
const routes = [
    { path: '/', component: Home, name: 'home' },
    { path: '/products', component: ProductIndex, name: 'products.index' },
    { path: '/products/:slug', component: ProductShow, name: 'products.show', props: true },
    { path: '/brands/:slug', component: ProductIndex, name: 'brands.show', props: true },
    { path: '/categories/:slug', component: ProductIndex, name: 'categories.show', props: route => ({ category: route.params.slug }) },
    { path: '/services', component: AfterSales, name: 'services' },
    { path: '/stores', component: Stores, name: 'stores' },
    { path: '/policies', component: Policies, name: 'policies' },
    { path: '/contact', component: Contact, name: 'contact' },
    { path: '/news', component: News, name: 'news.index' },
    { path: '/news/:slug', component: () => import('./pages/NewsShow.vue'), name: 'news.show', props: true },
    { path: '/login', component: Login, name: 'login' },
    { path: '/checkout', component: Checkout, name: 'checkout', meta: { requiresAuth: true } },
    { path: '/order/success/:orderId', component: OrderSuccess, name: 'order.success', props: true },
    { path: '/orders', component: () => import('./pages/Orders.vue'), name: 'orders.index', meta: { requiresAuth: true } },
    { path: '/orders/:id', component: () => import('./pages/OrderShow.vue'), name: 'orders.show', meta: { requiresAuth: true }, props: true },
    { path: '/order/qr/:orderId', component: () => import('./pages/OrderQR.vue'), name: 'order.qr', props: true },
    { path: '/payment/redirect/:orderId', component: () => import('./pages/PaymentRedirect.vue'), name: 'payment.redirect', props: true, meta: { requiresAuth: true } },
    { path: '/manage/orders', component: () => import('./pages/admin/AdminOrders.vue'), name: 'admin.orders', meta: { requiresAuth: true } },
    { path: '/manage/orders/:id', component: () => import('./pages/admin/AdminOrderShow.vue'), name: 'admin.orders.show', meta: { requiresAuth: true }, props: true },
    { path: '/register', component: Register, name: 'register' },
    { path: '/profile', component: Profile, name: 'profile', meta: { requiresAuth: true } },
    { path: '/:pathMatch(.*)*', name: 'not-found', component: NotFound },
];

const router = createRouter({
    // Use Vite's BASE_URL so the router works when the app is served in a subfolder
    history: createWebHistory(import.meta.env.BASE_URL),
    routes,
    scrollBehavior() {
        return { top: 0 };
    },
});


import { useAuthStore } from './stores/authStore';
import { useCartStore } from './stores/cartStore';
import apiClient from './api';
import { useBrandStore } from './stores/brandStore';
import { useCategoryStore } from './stores/categoryStore';

const pinia = createPinia();
const app = createApp(App);

// Register plugins before other logic
app.use(router);
app.use(pinia);

// Global diagnostics to catch and log navigation/render errors with context
app.config.errorHandler = (err, instance, info) => {
  // Avoid breaking the app, just log with helpful context
  try {
    const route = router.currentRoute?.value;
    console.error('[GlobalError]', err, info, {
      route: route ? { path: route.fullPath, name: route.name, params: route.params } : null,
      instanceName: instance?.type?.name || instance?.$options?.name || 'anonymous',
    });
  } catch (_) {
    console.error('[GlobalError]', err, info);
  }
};

router.onError((err, to, from) => {
  console.error('[RouterError]', err, { to: to?.fullPath, from: from?.fullPath });
});

// Require auth for protected routes
router.beforeEach(async (to, from, next) => {
  const authStore = useAuthStore();
  if (to.meta?.requiresAuth && !authStore.isAuthenticated) {
    return next({ name: 'login', query: { redirect: to.fullPath } });
  }
  next();
});

// Asynchronously initialize the app
const init = async () => {
  // Initialize stores first
  const authStore = useAuthStore();
  const cartStore = useCartStore();

  // Set token if available
  if (authStore.token) {
    apiClient.defaults.headers.common['Authorization'] = `Bearer ${authStore.token}`;
  }

  // Fetch critical data in parallel before mounting
  try {
    await Promise.all([
      axios.get('/sanctum/csrf-cookie'),
      authStore.fetchUser(),
      useBrandStore().fetchAllBrands(),
      useCategoryStore().fetchAllCategories(),
      useBrandStore().fetchBrands(), // For homepage
      useCategoryStore().fetchHomepageCategories(), // For homepage
    ]);
  } catch (error) {
    console.warn('Initial data fetch failed. Some features might be unavailable.', error);
  }

  // Wait for the router to be ready before mounting the app
  await router.isReady();

  // Now mount the app
  app.mount('#app');

  // Fetch non-critical data after mounting
  cartStore.fetchCart();
};

init();



