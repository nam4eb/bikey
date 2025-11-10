<template>
  <div class="bg-slate-50 min-h-screen">
    <div class="container mx-auto px-4 py-10">
      <div class="mb-8">
        <h1 class="text-4xl font-extrabold text-slate-800">Hệ thống cửa hàng</h1>
        <p class="text-slate-500 mt-1">Tìm cửa hàng gần bạn để trải nghiệm và bảo hành.</p>
      </div>

      <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        <button
          v-for="(s, i) in stores"
          :key="i"
          class="text-left bg-white rounded-xl shadow p-6 hover:shadow-md transition-shadow border"
          :class="{ 'ring-2 ring-blue-500': i === selectedIndex }"
          @click="selectStore(i)"
        >
          <h3 class="font-bold text-lg text-slate-800">{{ s.name }}</h3>
          <ul class="mt-3 text-slate-600 space-y-1">
            <li><span class="font-medium">Địa chỉ:</span> {{ s.address }}</li>
            <li>
              <span class="font-medium">Điện thoại:</span>
              <a :href="`tel:${s.phone}`" class="text-blue-600 hover:underline">{{ s.phone }}</a>
            </li>
            <li><span class="font-medium">Giờ mở cửa:</span> {{ s.hours }}</li>
          </ul>
        </button>
      </div>

      <div class="mt-10 bg-white rounded-xl shadow p-6">
        <div class="flex items-center justify-between">
          <h2 class="text-2xl font-bold text-slate-800">Bản đồ</h2>
          <p class="text-slate-500">Đang hiển thị: <span class="font-semibold">{{ stores[selectedIndex].name }}</span></p>
        </div>
        <div class="mt-4 h-[420px] rounded-lg overflow-hidden border">
          <iframe
            :src="stores[selectedIndex].mapUrl"
            width="100%"
            height="100%"
            style="border:0;"
            allowfullscreen=""
            loading="lazy"
            referrerpolicy="no-referrer-when-downgrade"
          ></iframe>
        </div>
      </div>

    </div>
  </div>
</template>

<script setup>
import { ref } from 'vue';

const stores = [
  { name: 'MotorShop Quận 1', address: '123 Trần Hưng Đạo, Quận 1, TP.HCM', phone: '0938336601', hours: '8:00 - 20:00', lat: 10.763133, lng: 106.682241 },
  { name: 'MotorShop Quận 7', address: '45 Nguyễn Thị Thập, Quận 7, TP.HCM', phone: '0938336602', hours: '8:00 - 20:00', lat: 10.738024, lng: 106.721847 },
  { name: 'MotorShop Thủ Đức', address: '90 Phạm Văn Đồng, TP.Thủ Đức', phone: '0938336603', hours: '8:00 - 20:00', lat: 10.851386, lng: 106.769663 },
].map(s => ({
  ...s,
  mapUrl: `https://www.google.com/maps?q=${s.lat},${s.lng}&z=16&output=embed`,
}));

const selectedIndex = ref(0);
const selectStore = (i) => { selectedIndex.value = i; };
</script>

