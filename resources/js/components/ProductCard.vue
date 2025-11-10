<template>
  <router-link :to="{ name: 'products.show', params: { slug: product.slug } }" class="block bg-white rounded-lg shadow-md overflow-hidden group transition-all duration-300 hover:shadow-xl hover:-translate-y-1">
    <div class="relative aspect-[4/3]">
      <img :src="product.images[0]?.image_path || 'https://via.placeholder.com/300x200'" :alt="product.name" class="w-full h-full object-cover">
      <div v-if="product.brand" class="absolute top-2 left-2 bg-black/50 text-white text-xs font-bold px-2 py-1 rounded">{{ product.brand.name }}</div>
    </div>
    <div class="p-4">
      <h3 class="font-bold text-slate-800 text-lg line-clamp-2 h-[3.25rem]">{{ product.name }}</h3>
      <p class="text-red-600 font-semibold text-xl mt-2">{{ formatCurrency(product.price) }}</p>
      <div class="mt-4">
        <button class="w-full bg-slate-800 text-white py-2.5 rounded-lg hover:bg-slate-700 transition-colors font-bold text-sm">
          Xem chi tiết
        </button>
      </div>
    </div>
  </router-link>
</template>

<script setup>
const props = defineProps({
  product: {
    type: Object,
    required: true,
  },
  buttonText: {
    type: String,
    default: 'Xem chi tiết',
  },
});

const formatCurrency = (value) => {
  return new Intl.NumberFormat('vi-VN', { style: 'currency', currency: 'VND' }).format(value);
};
</script>

