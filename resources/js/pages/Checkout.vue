<template>
  <div class="bg-slate-50 min-h-screen py-12">
    <div class="container mx-auto px-4">
      <h1 class="text-4xl font-extrabold text-slate-800 text-center mb-8">Thanh toán</h1>
      <div v-if="cartStore.count > 0" class="grid grid-cols-1 lg:grid-cols-3 gap-8 items-start">
        <!-- Customer Info Form -->
        <div class="lg:col-span-2 bg-white p-8 rounded-lg shadow-sm">
          <h2 class="text-2xl font-bold text-slate-800 mb-6">Thông tin giao hàng</h2>
          <form @submit.prevent="handleCheckout" class="space-y-4">
            <div>
              <label for="name" class="block text-sm font-medium text-slate-700">Họ và tên</label>
              <input type="text" id="name" v-model="form.customer_name" required class="mt-1 block w-full rounded-md border-slate-300 shadow-sm focus:border-red-500 focus:ring-red-500 sm:text-sm">
            </div>
            <div>
              <label for="email" class="block text-sm font-medium text-slate-700">Email</label>
              <input type="email" id="email" v-model="form.customer_email" required class="mt-1 block w-full rounded-md border-slate-300 shadow-sm focus:border-red-500 focus:ring-red-500 sm:text-sm">
            </div>
            <div>
              <label for="phone" class="block text-sm font-medium text-slate-700">Số điện thoại</label>
              <input type="tel" id="phone" v-model="form.customer_phone" required class="mt-1 block w-full rounded-md border-slate-300 shadow-sm focus:border-red-500 focus:ring-red-500 sm:text-sm">
            </div>
            <div>
              <label for="address" class="block text-sm font-medium text-slate-700">Địa chỉ</label>
              <input type="text" id="address" v-model="form.shipping_address.line1" required placeholder="Số nhà, tên đường" class="mt-1 block w-full rounded-md border-slate-300 shadow-sm focus:border-red-500 focus:ring-red-500 sm:text-sm">
            </div>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
              <input type="text" v-model="form.shipping_address.ward" required placeholder="Phường/Xã" class="block w-full rounded-md border-slate-300 shadow-sm focus:border-red-500 focus:ring-red-500 sm:text-sm">
              <input type="text" v-model="form.shipping_address.district" required placeholder="Quận/Huyện" class="block w-full rounded-md border-slate-300 shadow-sm focus:border-red-500 focus:ring-red-500 sm:text-sm">
              <input type="text" v-model="form.shipping_address.province" required placeholder="Tỉnh/Thành phố" class="block w-full rounded-md border-slate-300 shadow-sm focus:border-red-500 focus:ring-red-500 sm:text-sm">
            </div>
            <div>
              <label for="notes" class="block text-sm font-medium text-slate-700">Ghi chú</label>
              <textarea id="notes" v-model="form.notes" rows="3" class="mt-1 block w-full rounded-md border-slate-300 shadow-sm focus:border-red-500 focus:ring-red-500 sm:text-sm"></textarea>
            </div>
          </form>
        </div>

        <!-- Order Summary -->
        <div class="bg-white p-8 rounded-lg shadow-sm sticky top-24">
          <h2 class="text-2xl font-bold text-slate-800 mb-6">Tóm tắt đơn hàng</h2>
          <div class="space-y-3">
            <div v-for="item in cartStore.items" :key="item.id" class="flex justify-between items-center text-sm">
              <span class="text-slate-600">{{ item.variant.product.name }} (x{{ item.quantity }})</span>
              <span class="font-medium text-slate-800">{{ formatCurrency((item.variant.price_override || item.variant.product.price) * item.quantity) }}</span>
            </div>
          </div>
          <div class="border-t border-slate-200 mt-4 pt-4 space-y-2">
            <div class="flex justify-between items-center">
              <span class="text-slate-600">Tạm tính</span>
              <span class="font-semibold text-slate-800">{{ formatCurrency(cartStore.subtotal) }}</span>
            </div>
            <div class="flex justify-between items-center">
              <span class="text-slate-600">Phí vận chuyển</span>
              <span class="font-semibold text-slate-800">Miễn phí</span>
            </div>
            <div class="flex justify-between items-center text-lg">
              <span class="font-bold text-slate-800">Tổng cộng</span>
              <span class="font-bold text-red-600">{{ formatCurrency(cartStore.subtotal) }}</span>
            </div>
          </div>
          <button @click="handleCheckout" :disabled="loading" class="mt-6 w-full bg-slate-800 text-white py-3 rounded-lg hover:bg-slate-700 transition-colors font-bold disabled:bg-slate-400">
            <span v-if="loading">Đang xử lý...</span>
            <span v-else>ĐẶT HÀNG</span>
          </button>
        </div>
      </div>
      <div v-else class="text-center py-20 bg-white rounded-lg shadow-sm">
        <h3 class="text-xl font-semibold text-slate-700">Giỏ hàng của bạn đang trống</h3>
        <router-link :to="{ name: 'home' }" class="inline-block mt-4 px-6 py-3 rounded-full bg-slate-800 text-white font-semibold hover:bg-slate-700">Tiếp tục mua sắm</router-link>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue';
import { useRouter } from 'vue-router';
import { useCartStore } from '../stores/cartStore';
import { useAuthStore } from '../stores/authStore';
import apiClient from '../api';

const cartStore = useCartStore();
const authStore = useAuthStore();
const router = useRouter();

const loading = ref(false);

const form = ref({
  customer_name: '',
  customer_email: '',
  customer_phone: '',
  shipping_address: {
    line1: '',
    ward: '',
    district: '',
    province: '',
  },
  notes: '',
});

onMounted(() => {
  if (authStore.isAuthenticated) {
    form.value.customer_name = authStore.user.name;
    form.value.customer_email = authStore.user.email;
  }
});

const handleCheckout = async () => {
  loading.value = true;
  try {
    const response = await apiClient.post('/checkout', form.value);
    cartStore.fetchCart(); // Clear cart on frontend
    // Redirect to a thank you page with order details
    router.push({ name: 'order.success', params: { orderId: response.data.order.id } });
  } catch (error) {
    console.error('Checkout failed:', error);
    alert('Đã có lỗi xảy ra. Vui lòng thử lại.');
  } finally {
    loading.value = false;
  }
};

const formatCurrency = (value) => {
  return new Intl.NumberFormat('vi-VN', { style: 'currency', currency: 'VND' }).format(value);
};
</script>

