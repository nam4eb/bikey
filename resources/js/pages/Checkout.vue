<template>
  <div class="bg-slate-50 min-h-screen py-12">
    <div class="container mx-auto px-4">
      <h1 class="text-4xl font-extrabold text-slate-800 text-center mb-8">Thanh toán</h1>
      <div v-if="cartStore.count > 0" class="grid grid-cols-1 lg:grid-cols-3 gap-8 items-start">
        <!-- Customer Info Form -->
        <div class="lg:col-span-2 bg-white p-8 rounded-lg shadow-sm">
          <h2 class="text-2xl font-bold text-slate-800 mb-6">Thông tin giao hàng</h2>
          <form @submit.prevent="handleCheckout" class="space-y-4">
            <div class="bg-slate-100 p-4 rounded-md">
              <p class="text-sm text-slate-600">Bạn đang đặt hàng với tài khoản:</p>
              <p class="font-semibold text-slate-800">{{ authStore.user.name }} ({{ authStore.user.email }})</p>
            </div>
            <div>
              <label for="address" class="block text-sm font-medium text-slate-700">Địa chỉ</label>
              <input type="text" id="address" v-model="form.shipping_address.line1" required placeholder="Số nhà, tên đường" class="mt-1 block w-full rounded-md border-slate-300 shadow-sm focus:border-red-500 focus:ring-red-500 sm:text-sm">
              <p v-if="validationErrors['shipping_address.line1']" class="text-xs text-red-600 mt-1">{{ validationErrors['shipping_address.line1'][0] }}</p>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
              <div>
                <input type="text" v-model="form.shipping_address.ward" required placeholder="Phường/Xã" class="block w-full rounded-md border-slate-300 shadow-sm focus:border-red-500 focus:ring-red-500 sm:text-sm">
                <p v-if="validationErrors['shipping_address.ward']" class="text-xs text-red-600 mt-1">{{ validationErrors['shipping_address.ward'][0] }}</p>
              </div>
              <div>
                <input type="text" v-model="form.shipping_address.district" required placeholder="Quận/Huyện" class="block w-full rounded-md border-slate-300 shadow-sm focus:border-red-500 focus:ring-red-500 sm:text-sm">
                <p v-if="validationErrors['shipping_address.district']" class="text-xs text-red-600 mt-1">{{ validationErrors['shipping_address.district'][0] }}</p>
              </div>
              <div>
                <input type="text" v-model="form.shipping_address.province" required placeholder="Tỉnh/Thành phố" class="block w-full rounded-md border-slate-300 shadow-sm focus:border-red-500 focus:ring-red-500 sm:text-sm">
                <p v-if="validationErrors['shipping_address.province']" class="text-xs text-red-600 mt-1">{{ validationErrors['shipping_address.province'][0] }}</p>
              </div>
            </div>

            <div>
              <label class="block text-sm font-medium text-slate-700">Phương thức thanh toán</label>
              <div class="mt-1 grid grid-cols-2 gap-x-6 gap-y-3 text-sm text-slate-700">
                <label class="inline-flex items-center gap-2">
                  <input type="radio" value="cod" v-model="form.payment_method" class="text-red-600 focus:ring-red-500">
                  <span>Thanh toán khi nhận hàng (COD)</span>
                </label>
                <label class="inline-flex items-center gap-2">
                  <input type="radio" value="vnpay" v-model="form.payment_method" class="text-red-600 focus:ring-red-500">
                  <span>Thanh toán online (VNPay)</span>
                </label>
                <label class="inline-flex items-center gap-2">
                  <input type="radio" value="momo" v-model="form.payment_method" class="text-red-600 focus:ring-red-500">
                  <span>Ví điện tử Momo</span>
                </label>
                <label class="inline-flex items-center gap-2">
                  <input type="radio" value="zalopay" v-model="form.payment_method" class="text-red-600 focus:ring-red-500">
                  <span>Ví ZaloPay</span>
                </label>
              </div>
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
            <span v-else>{{ form.payment_method === 'online' ? 'TẠO ĐƠN & HIỂN THỊ QR' : 'ĐẶT HÀNG' }}</span>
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
const validationErrors = ref({});

const form = ref({
  shipping_address: {
    line1: '',
    ward: '',
    district: '',
    province: '',
  },
  payment_method: 'cod',
  notes: '',
});

onMounted(() => {
  // Pre-fill fields if user has them, but they are not submitted directly.
  // The backend will use the authenticated user's details.
});

const handleCheckout = async () => {
  loading.value = true;
  validationErrors.value = {};
  try {
    const response = await apiClient.post('/checkout', form.value);
    cartStore.fetchCart(); // Clear cart on frontend

    const orderId = response.data?.order?.id;
    if (form.value.payment_method === 'cod') {
      router.push({ name: 'order.success', params: { orderId } });
    } else {
      // Redirect to payment page to handle gateway redirection
      router.push({
        name: 'payment.redirect',
        params: { orderId },
        query: { gateway: form.value.payment_method }
      });
    }
  } catch (error) {
    if (error.response && error.response.status === 422) {
      validationErrors.value = error.response.data.errors;
    } else {
      console.error('Checkout failed:', error);
      alert('Đã có lỗi xảy ra. Vui lòng thử lại.');
    }
  } finally {
    loading.value = false;
  }
};

const formatCurrency = (value) => {
  return new Intl.NumberFormat('vi-VN', { style: 'currency', currency: 'VND' }).format(value);
};
</script>

