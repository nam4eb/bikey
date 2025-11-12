<template>
  <div class="bg-slate-50 min-h-screen">
    <div class="container mx-auto px-4 py-10">
      <div class="mb-8">
        <h1 class="text-4xl font-extrabold text-slate-800">Tin tức & Khuyến mại</h1>
        <p class="text-slate-500 mt-1">Cập nhật những thông tin mới nhất từ cửa hàng.</p>
      </div>

      <div v-if="loading" class="text-center py-10">Đang tải tin tức...</div>
      <div v-else-if="news.length > 0" class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <router-link :to="{ name: 'news.show', params: { slug: article.slug } }" v-for="article in news" :key="article.id" class="block bg-white rounded-lg shadow-md overflow-hidden group transition-all duration-300 hover:shadow-xl hover:-translate-y-1">
          <div class="aspect-[16/9]">
            <img :src="article.image_url || 'https://via.placeholder.com/600x350'" :alt="article.title" class="w-full h-full object-cover">
          </div>
          <div class="p-5">
            <h3 class="font-bold text-slate-800 text-lg line-clamp-2 h-[3.25rem]">{{ article.title }}</h3>
            <p class="text-slate-600 text-sm mt-2 line-clamp-3">{{ article.excerpt }}</p>
            <div class="mt-4 font-semibold text-red-600 text-sm">Xem chi tiết &rarr;</div>
          </div>
        </router-link>
      </div>
      <div v-else class="text-center py-20 bg-white rounded-lg shadow-sm">
        <h3 class="text-xl font-semibold text-slate-700">Chưa có tin tức nào</h3>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue';
import apiClient from '../api';

const news = ref([]);
const loading = ref(true);

onMounted(async () => {
  try {
    const response = await apiClient.get('/news');
    news.value = response.data.data;
  } catch (error) {
    console.error('Failed to fetch news:', error);
  } finally {
    loading.value = false;
  }
});
</script>

