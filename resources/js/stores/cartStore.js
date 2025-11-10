import { defineStore } from 'pinia';
import apiClient from '../api';

export const useCartStore = defineStore('cart', {
  state: () => ({
    items: [],
    count: 0,
    subtotal: 0,
    isOpen: false,
    loading: false,
  }),

  actions: {
    async fetchCart() {
      this.loading = true;
      try {
        const response = await apiClient.get('/cart');
        this.updateCartState(response.data);
      } catch (error) {
        console.error('Failed to fetch cart:', error);
      } finally {
        this.loading = false;
      }
    },

    async addToCart(variantId, quantity = 1) {
      this.loading = true;
      try {
        const response = await apiClient.post('/cart/add', { variant_id: variantId, quantity });
        this.updateCartState(response.data);
        this.isOpen = true; // Open cart sidebar on add
      } catch (error) {
        console.error('Failed to add to cart:', error);
        // Optionally, show an error message to the user
      } finally {
        this.loading = false;
      }
    },

    async updateQuantity(itemId, quantity) {
      if (quantity < 1) {
        return this.removeFromCart(itemId);
      }
      this.loading = true;
      try {
        const response = await apiClient.put(`/cart/items/${itemId}`, { quantity });
        this.updateCartState(response.data);
      } catch (error) {
        console.error('Failed to update quantity:', error);
      } finally {
        this.loading = false;
      }
    },

    async removeFromCart(itemId) {
      this.loading = true;
      try {
        const response = await apiClient.delete(`/cart/items/${itemId}`);
        this.updateCartState(response.data);
      } catch (error) {
        console.error('Failed to remove from cart:', error);
      } finally {
        this.loading = false;
      }
    },

    updateCartState(cartData) {
      this.items = cartData.items || [];
      this.count = this.items.reduce((total, item) => total + item.quantity, 0);
      this.subtotal = this.items.reduce((total, item) => {
        const price = item.variant.price_override || item.variant.product.price;
        return total + (price * item.quantity);
      }, 0);
    },

    // Reset cart state (used on logout)
    resetCart() {
      this.items = [];
      this.count = 0;
      this.subtotal = 0;
      this.isOpen = false;
    },

    toggleSidebar() {
      this.isOpen = !this.isOpen;
    },
  },
});
