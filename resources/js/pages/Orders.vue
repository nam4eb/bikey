<template>
  <div class="bg-slate-50 min-h-screen">
    <div class="container mx-auto px-4 py-10">
      <h1 class="text-3xl font-extrabold text-slate-800 mb-6">Đơn hàng của tôi</h1>

      <div v-if="loading" class="text-slate-600">Đang tải...</div>
      <div v-else-if="orders.data && orders.data.length" class="space-y-4">
        <div v-for="o in orders.data" :key="o.id" class="bg-white rounded-lg shadow-sm p-5">
          <div class="flex items-center justify-between">
            <div>
              <div class="font-bold text-slate-800">#{{ o.order_number }}</div>
              <div class="text-sm text-slate-500">Tổng: {{ formatCurrency(o.grand_total) }} · Trạng thái: {{ o.status }} · Thanh toán: {{ o.payment_status }}</div>
            </div>
            <router-link :to="{ name: 'orders.show', params: { id: o.id } }" class="px-4 py-2 rounded-full bg-slate-800 text-white text-sm font-semibold">Xem chi tiết</router-link>
          </div>
        </div>
        <Pagination :meta="orders.meta" @page-changed="goPage" />
      </div>
      <div v-else class="text-slate-600">Bạn chưa có đơn hàng nào.</div>
    </div>
  </div>
</template>

<script setup>
import { onMounted, ref } from 'vue';
import apiClient from '../api';
import Pagination from '../components/Pagination.vue';

const orders = ref({ data: [], meta: {} });
const loading = ref(false);

onMounted(() => fetchOrders());

async function fetchOrders(page = 1) {
  loading.value = true;
  try {
    const res = await apiClient.get(`/orders?page=${page}`);
    orders.value = res.data;
  } finally {
    loading.value = false;
  }
}

function goPage(p) { fetchOrders(p); }

function formatCurrency(v) {
  return new Intl.NumberFormat('vi-VN', { style: 'currency', currency: 'VND' }).format(v || 0);
}
</script>

