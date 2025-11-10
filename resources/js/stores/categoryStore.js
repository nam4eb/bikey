import { defineStore } from 'pinia';
import apiClient from '../api';

export const useCategoryStore = defineStore('category', {
  state: () => ({
    allCategories: [], // For header navigation and filters
    homepage: [], // For homepage category rows
    loading: false,
  }),

  actions: {
    // Fetches all parent categories with children for nav/filters
    async fetchAllCategories() {
      if (this.allCategories.length > 0) return; // Fetch only once
      this.loading = true;
      try {
        const response = await apiClient.get('/categories');
        this.allCategories = response.data;
      } catch (error) {
        console.error('Failed to fetch all categories:', error);
      } finally {
        this.loading = false;
      }
    },

    async fetchHomepageCategories() {
      if (this.homepage.length > 0) return;
      this.loading = true;
      try {
        const response = await apiClient.get('/categories/homepage');
        this.homepage = response.data;
      } catch (error) {
        console.error('Failed to fetch homepage categories:', error);
      } finally {
        this.loading = false;
      }
    },
  },
});
