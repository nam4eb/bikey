import { defineStore } from 'pinia';
import apiClient from '../api';

export const useProductStore = defineStore('product', {
  state: () => ({
    featuredProducts: [],
    products: { data: [], links: {}, meta: {} },
    product: null,
    loading: false,
  }),

  actions: {
    async fetchFeaturedProducts() {
      this.loading = true;
      try {
        const response = await apiClient.get('/products/featured');
        // Ensure the response is an array. Handle wrapped data (e.g. { data: [...] }) or default to empty array.
        if (Array.isArray(response.data)) {
          this.featuredProducts = response.data;
        } else if (response.data && Array.isArray(response.data.data)) {
          this.featuredProducts = response.data.data;
        } else {
          console.warn('Featured products response was not an array. Defaulting to [].', response.data);
          this.featuredProducts = [];
        }
      } catch (error) {
        console.error('Failed to fetch featured products:', error);
      } finally {
        this.loading = false;
      }
    },

    async fetchProducts(filters = {}) {
      this.loading = true;
      try {
        const params = new URLSearchParams(filters).toString();
        const response = await apiClient.get(`/products?${params}`);
        this.products = response.data;
      } catch (error) {
        console.error('Failed to fetch products:', error);
      } finally {
        this.loading = false;
      }
    },

    async fetchProduct(slug) {
        this.loading = true;
        this.product = null;
        try {
          const response = await apiClient.get(`/products/${slug}`);
          this.product = response.data;
        } catch (error) {
          console.error(`Failed to fetch product ${slug}:`, error);
        } finally {
          this.loading = false;
        }
    },
  },
});

