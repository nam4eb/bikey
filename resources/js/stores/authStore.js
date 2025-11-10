import { defineStore } from 'pinia';
import apiClient from '../api';
import { useCartStore } from './cartStore';

export const useAuthStore = defineStore('auth', {
  state: () => ({
    user: JSON.parse(localStorage.getItem('user')) || null,
    token: localStorage.getItem('token') || null,
  }),

  getters: {
    isAuthenticated: (state) => !!state.user,
  },

  actions: {
    async register(credentials) {
      const response = await apiClient.post('/register', credentials);
      this.setAuth(response.data);
    },

    async login(credentials) {
      const response = await apiClient.post('/login', credentials);
      this.setAuth(response.data);

      // Fetch the user's cart to replace the guest cart
      const cartStore = useCartStore();
      await cartStore.fetchCart();
    },

    async logout() {
      try {
        await apiClient.post('/logout');
      } catch (e) {
        // ignore in case token already invalid
      }
      this.clearAuth();

      // Clear cart UI state so items from previous session/user disappear immediately
      const cartStore = useCartStore();
      cartStore.resetCart();
    },

    async fetchUser() {
      if (this.token) {
        try {
          const response = await apiClient.get('/user');
          this.user = response.data;
          localStorage.setItem('user', JSON.stringify(this.user));
        } catch (error) {
          // Only clear auth on explicit 401 Unauthorized.
          if (error?.response?.status === 401) {
            this.clearAuth();
          } else {
            console.warn('fetchUser failed (non-401). Keeping token and user cache.', error);
          }
        }
      }
    },

    setAuth(data) {
      this.user = data.user;
      this.token = data.access_token;
      localStorage.setItem('user', JSON.stringify(data.user));
      localStorage.setItem('token', data.access_token);
      apiClient.defaults.headers.common['Authorization'] = `Bearer ${data.access_token}`;
    },

    clearAuth() {
      this.user = null;
      this.token = null;
      localStorage.removeItem('user');
      localStorage.removeItem('token');
      delete apiClient.defaults.headers.common['Authorization'];
    },

    // Update profile information
    async updateProfile(payload) {
      // Accept only known fields
      const data = {
        name: payload.name,
        email: payload.email,
        phone: payload.phone,
        address: payload.address,
      };
      const res = await apiClient.put('/user', data);
      // Update local user cache
      this.user = { ...this.user, ...res.data };
      localStorage.setItem('user', JSON.stringify(this.user));
      return res.data;
    },

    // Change password
    async changePassword(payload) {
      await apiClient.post('/user/password', {
        current_password: payload.current_password,
        password: payload.password,
        password_confirmation: payload.password_confirmation,
      });
    },
  },
});
