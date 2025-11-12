<template>
  <div class="bg-slate-50 min-h-screen">
    <div class="container mx-auto px-4 py-12 max-w-2xl">
      <div class="bg-white rounded-xl shadow p-8 text-center">
        <h1 class="text-2xl font-extrabold text-slate-800">Quét QR để thanh toán</h1>
        <p class="text-slate-600 mt-2">Mã đơn: <span class="font-mono">{{ orderNo }}</span></p>
        <div class="mt-6">
          <img :src="qrUrl" alt="VietQR" class="mx-auto max-w-full rounded-lg border" />
        </div>
        <p class="text-slate-500 mt-6 text-sm">Sau khi chuyển khoản xong, bấm nút bên dưới để xác nhận. Ở môi trường thật, hệ thống sẽ tự động cập nhật khi nhận webhook từ ngân hàng/cổng thanh toán.</p>
        <div class="mt-6 flex gap-3 justify-center">
          <button @click="markPaid" :disabled="saving" class="px-5 py-2 rounded-lg bg-green-600 text-white font-semibold hover:bg-green-700 disabled:opacity-60">Tôi đã thanh toán</button>
          <router-link :to="{ name: 'home' }" class="px-5 py-2 rounded-lg bg-slate-200 text-slate-800 font-semibold hover:bg-slate-300">Về trang chủ</router-link>
        </div>
        <p v-if="message" class="mt-4 text-sm" :class="{ 'text-green-600': ok, 'text-red-600': !ok }">{{ message }}</p>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref } from 'vue'
import { useRoute, useRouter } from 'vue-router'
import apiClient from '../api'

const route = useRoute();
const router = useRouter();

const qrUrl = decodeURIComponent(route.query.url || '')
const orderId = route.params.orderId
const orderNo = route.query.orderNo || ''
const saving = ref(false)
const message = ref('')
const ok = ref(false)

async function markPaid(){
  try {
    saving.value = true
    await apiClient.post('/payments/webhook/vietqr', { order_number: orderNo, status: 'paid' })
    ok.value = true
    message.value = 'Đã ghi nhận thanh toán. Cảm ơn bạn!'
    setTimeout(()=> router.push({ name: 'order.success', params: { orderId } }), 800)
  } catch (e) {
    ok.value = false
    message.value = 'Không thể xác nhận thanh toán. Vui lòng đợi hệ thống cập nhật.'
  } finally {
    saving.value = false
  }
}
</script>

