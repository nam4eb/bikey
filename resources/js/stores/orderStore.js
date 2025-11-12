import { defineStore } from 'pinia';
import apiClient from '../api';

export const useOrderStore = defineStore('order', {
  state: () => ({
    orders: { data: [], links: {}, meta: {} },
    order: null,
    loading: false,
  }),

  actions: {
    async fetchOrders(page = 1) {
      this.loading = true;
      try {
        const response = await apiClient.get(`/orders?page=${page}`);
        this.orders = response.data;
      } catch (error) {
        console.error('Failed to fetch orders:', error);
      } finally {
        this.loading = false;
      }
    },

    async fetchOrder(orderId) {
      this.loading = true;
      this.order = null;
      try {
        const response = await apiClient.get(`/orders/${orderId}`);
        this.order = response.data;
      } catch (error) {
        console.error(`Failed to fetch order ${orderId}:`, error);
      } finally {
        this.loading = false;
      }
    },
  },
});

