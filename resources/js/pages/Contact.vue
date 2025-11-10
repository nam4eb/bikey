<template>
  <div class="bg-slate-50 min-h-screen">
    <div class="container mx-auto px-4 py-10">
      <div class="mb-8">
        <h1 class="text-4xl font-extrabold text-slate-800">Liên hệ</h1>
        <p class="text-slate-500 mt-1">Hãy để lại thông tin, chúng tôi sẽ liên hệ lại trong thời gian sớm nhất.</p>
      </div>

      <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
        <div class="bg-white rounded-xl shadow p-6">
          <form class="space-y-5" @submit.prevent="submit">
            <div>
              <label class="block text-sm font-medium text-slate-700">Họ và tên</label>
              <input v-model="form.name" type="text" class="mt-1 input" required />
            </div>
            <div>
              <label class="block text-sm font-medium text-slate-700">Email</label>
              <input v-model="form.email" type="email" class="mt-1 input" required />
            </div>
            <div>
              <label class="block text-sm font-medium text-slate-700">Số điện thoại</label>
              <input v-model="form.phone" type="tel" class="mt-1 input" />
            </div>
            <div>
              <label class="block text-sm font-medium text-slate-700">Nội dung</label>
              <textarea v-model="form.message" rows="5" class="mt-1 input"></textarea>
            </div>

            <button type="submit" class="btn-primary">Gửi liên hệ</button>
            <p v-if="status" class="text-green-600 mt-2">{{ status }}</p>
          </form>
        </div>

        <div class="bg-white rounded-xl shadow p-6">
          <h2 class="text-xl font-bold text-slate-800">MotorShop</h2>
          <ul class="mt-4 text-slate-600 space-y-2">
            <li>Địa chỉ: 463 - 467 Nguyễn Trãi, Phường An Đông, TP. Hồ Chí Minh</li>
            <li>Hotline: <a href="tel:0938336601" class="text-blue-600 hover:underline">0938 33 66 01</a></li>
            <li>Email: support@motorshop.vn</li>
          </ul>
          <div class="mt-6 h-64 bg-slate-200 rounded-lg flex items-center justify-center text-slate-500">Google Maps placeholder</div>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { reactive, ref } from 'vue';

const form = reactive({ name: '', email: '', phone: '', message: '' });
const status = ref('');

async function submit() {
  // TODO: POST to backend if available
  status.value = 'Đã gửi thông tin. Cảm ơn bạn!';
  form.name = form.email = form.phone = form.message = '';
}
</script>

<style scoped>
.input {
  @apply block w-full rounded-lg border border-slate-200 px-3 py-2.5 text-slate-800 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-blue-500/30 focus:border-blue-500;
}
.btn-primary {
  @apply inline-flex items-center justify-center rounded-lg bg-blue-600 px-5 py-2.5 font-semibold text-white shadow hover:bg-blue-700 transition-colors disabled:opacity-50 disabled:cursor-not-allowed;
}
</style>

