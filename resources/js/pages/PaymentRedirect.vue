<template>
  <div class="bg-slate-50 min-h-screen">
    <div class="container mx-auto px-4 py-20 text-center">
      <div v-if="loading" class="text-slate-600">
        <h1 class="text-2xl font-bold">Đang chuẩn bị thanh toán...</h1>
        <p class="mt-2">Vui lòng đợi trong giây lát.</p>
      </div>
      <div v-if="error" class="text-red-600">
        <h1 class="text-2xl font-bold">Lỗi</h1>
        <p class="mt-2">{{ error }}</p>
        <router-link :to="{ name: 'home' }" class="mt-4 inline-block text-blue-600 hover:underline">Về trang chủ</router-link>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue';
import { useRoute } from 'vue-router';
import apiClient from '../api';

const route = useRoute();
const loading = ref(true);
const error = ref('');

onMounted(async () => {
  const orderId = route.params.orderId;
  const gateway = route.query.gateway;

  if (!orderId || !gateway) {
    error.value = 'Thông tin thanh toán không hợp lệ.';
    loading.value = false;
    return;
  }

  try {
    const response = await apiClient.post('/payments/create', {
      order_id: orderId,
      gateway: gateway,
    });

    const paymentUrl = response.data.payment_url;
    if (paymentUrl) {
      window.location.href = paymentUrl;
    } else {
      error.value = 'Không thể tạo yêu cầu thanh toán. Vui lòng thử lại.';
      loading.value = false;
    }
  } catch (e) {
    error.value = e.response?.data?.message || 'Đã có lỗi xảy ra. Vui lòng liên hệ hỗ trợ.';
    loading.value = false;
  }
});
</script>

