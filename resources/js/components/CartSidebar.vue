<template>
  <div :class="['fixed top-0 right-0 h-full w-full max-w-md bg-white shadow-2xl z-50 transform transition-transform duration-300 ease-in-out', cartStore.isOpen ? 'translate-x-0' : 'translate-x-full']">
    <div class="flex flex-col h-full">
      <!-- Header -->
      <div class="flex items-center justify-between p-5 border-b border-slate-200">
        <h2 class="text-xl font-bold text-slate-800">Giỏ hàng ({{ cartStore.count }})</h2>
        <button @click="cartStore.toggleSidebar()" class="text-slate-500 hover:text-slate-800">
          <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
        </button>
      </div>

      <!-- Cart Items -->
      <div v-if="cartStore.items.length > 0" class="flex-grow overflow-y-auto p-5 space-y-4">
        <div v-for="item in cartStore.items" :key="item.id" class="flex items-start gap-4">
          <img :src="item.variant.product.images[0]?.path || 'https://via.placeholder.com/100'" :alt="item.variant.product.name" class="w-20 h-20 object-cover rounded-md border border-slate-200">
          <div class="flex-grow">
            <h3 class="font-semibold text-slate-800 line-clamp-1">{{ item.variant.product.name }}</h3>
            <p class="text-sm text-slate-500">{{ item.variant.name }}</p>
            <p class="text-sm font-bold text-red-600 mt-1">{{ formatCurrency(item.variant.price_override || item.variant.product.price) }}</p>
            <div class="flex items-center justify-between mt-2">
              <div class="flex items-center border border-slate-300 rounded-md">
                <button @click="cartStore.updateQuantity(item.id, item.quantity - 1)" class="px-2 py-1 text-slate-600 hover:bg-slate-100 rounded-l-md">-</button>
                <span class="px-3 text-sm font-medium">{{ item.quantity }}</span>
                <button @click="cartStore.updateQuantity(item.id, item.quantity + 1)" class="px-2 py-1 text-slate-600 hover:bg-slate-100 rounded-r-md">+</button>
              </div>
              <button @click="cartStore.removeFromCart(item.id)" class="text-xs text-slate-500 hover:text-red-600 hover:underline">Xóa</button>
            </div>
          </div>
        </div>
      </div>
      <div v-else class="flex-grow flex flex-col items-center justify-center text-center p-5">
        <svg class="w-16 h-16 text-slate-300" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" /></svg>
        <h3 class="mt-4 text-lg font-semibold text-slate-700">Giỏ hàng của bạn đang trống</h3>
        <p class="mt-1 text-sm text-slate-500">Hãy bắt đầu mua sắm nào!</p>
      </div>

      <!-- Footer -->
      <div class="p-5 border-t border-slate-200">
        <div class="flex justify-between items-center mb-4">
          <span class="text-lg font-semibold text-slate-800">Tổng cộng:</span>
          <span class="text-xl font-bold text-red-600">{{ formatCurrency(cartStore.subtotal) }}</span>
        </div>
        <router-link :to="{ name: 'checkout' }" class="block w-full text-center bg-slate-800 text-white py-3 rounded-lg hover:bg-slate-700 transition-colors font-bold">Thanh toán</router-link>
      </div>
    </div>
  </div>
</template>

<script setup>
import { useCartStore } from '../stores/cartStore';

const cartStore = useCartStore();

const formatCurrency = (value) => {
  return new Intl.NumberFormat('vi-VN', { style: 'currency', currency: 'VND' }).format(value);
};
</script>

