import { defineStore } from 'pinia';
import apiClient from '../api';

export const useBrandStore = defineStore('brand', {
  state: () => ({
    brands: [], // For homepage brand rows
    allBrands: [], // For header navigation
    loading: false,
  }),

  actions: {
    // Fetches brands with products for the homepage
    async fetchBrands() {
      if (this.brands.length > 0) return; // Avoid re-fetching
      this.loading = true;
      try {
        const response = await apiClient.get('/brands/homepage');
        this.brands = response.data;
      } catch (error) {
        console.error('Failed to fetch homepage brands:', error);
      } finally {
        this.loading = false;
      }
    },

    // Fetches all active brands for navigation menus
    async fetchAllBrands() {
      if (this.allBrands.length > 0) return; // Avoid re-fetching
      try {
        const response = await apiClient.get('/brands');
        this.allBrands = response.data;
      } catch (error) {
        console.error('Failed to fetch all brands:', error);
      }
    },
  },
});

