<template>
  <div class="min-h-screen bg-slate-50 flex items-center justify-center py-12 px-4">
    <div class="max-w-lg w-full bg-white p-10 rounded-xl shadow-lg text-center">
      <svg class="w-16 h-16 text-green-500 mx-auto" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
      <h1 class="mt-4 text-3xl font-extrabold text-slate-900">Đặt hàng thành công!</h1>
      <p class="mt-2 text-slate-600">Cảm ơn bạn đã mua sắm. Đơn hàng của bạn đã được ghi nhận.</p>
      <div class="mt-6 bg-slate-100 p-4 rounded-md">
        <p class="text-sm text-slate-600">Mã đơn hàng của bạn là:</p>
        <p class="text-2xl font-mono font-bold text-slate-800">#{{ $route.params.orderId }}</p>
      </div>
      <router-link :to="{ name: 'home' }" class="inline-block mt-8 px-6 py-3 rounded-full bg-slate-800 text-white font-semibold hover:bg-slate-700">Tiếp tục mua sắm</router-link>
    </div>
  </div>
</template>

<script setup>
// This is a purely presentational component.
</script>

