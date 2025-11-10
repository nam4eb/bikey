<template>
  <section v-if="category.products && category.products.length > 0" class="mt-16">
    <div class="container mx-auto px-4">
      <div class="flex justify-between items-center mb-6">
        <h2 class="text-3xl font-bold text-slate-800">{{ category.name }}</h2>
        <router-link 
          :to="{ name: 'categories.show', params: { slug: category.slug } }" 
          class="text-sky-600 font-semibold hover:underline whitespace-nowrap"
        >
          Xem tất cả &rarr;
        </router-link>
      </div>
      <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
        <ProductCard
          v-for="p in category.products"
          :key="p.id"
          :product="p"
        />
      </div>
    </div>
  </section>
</template>

<script setup>
import ProductCard from './ProductCard.vue'

const props = defineProps({
  category: { type: Object, required: true },
})
</script>
