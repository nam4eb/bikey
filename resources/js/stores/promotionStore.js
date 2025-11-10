import { defineStore } from 'pinia';
import apiClient from '../api';

export const usePromotionStore = defineStore('promotion', {
  state: () => ({
    promotions: [],
    loading: false,
  }),

  actions: {
    async fetchPromotions() {
      if (this.promotions.length > 0) return; // Fetch only once
      this.loading = true;
      try {
        const response = await apiClient.get('/promotions');
        this.promotions = response.data;
      } catch (error) {
        console.error('Failed to fetch promotions:', error);
      } finally {
        this.loading = false;
      }
    },
  },
});

