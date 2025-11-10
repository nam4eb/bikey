<template>
  <section class="mt-16">
    <div class="container mx-auto px-4">
      <SectionHeader label="Cập nhật" title="Tin tức &amp; Khuyến mại" />
      <div v-if="promotionStore.loading" class="text-center py-10">Đang tải tin tức...</div>
      <div v-else class="grid grid-cols-1 md:grid-cols-3 gap-6 mt-8">
        <a href="#" v-for="promo in promotionStore.promotions" :key="promo.id" class="block bg-white rounded-lg shadow-md overflow-hidden group transition-all duration-300 hover:shadow-xl hover:-translate-y-1">
          <div class="aspect-[16/9]">
            <img :src="promo.meta?.image || 'https://via.placeholder.com/400x250'" :alt="promo.name" class="w-full h-full object-cover">
          </div>
          <div class="p-5">
            <h3 class="font-bold text-slate-800 text-lg line-clamp-2 h-[3.25rem]">{{ promo.name }}</h3>
            <p class="text-slate-600 text-sm mt-2 line-clamp-3">{{ promo.description }}</p>
            <div class="mt-4 font-semibold text-red-600 text-sm">Xem chi tiết &rarr;</div>
          </div>
        </a>
      </div>
    </div>
  </section>
</template>

<script setup>
import { onMounted } from 'vue';
import { usePromotionStore } from '../stores/promotionStore';

const promotionStore = usePromotionStore();

onMounted(() => {
  promotionStore.fetchPromotions();
});
</script>
