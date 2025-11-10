<template>
  <section class="mt-16">
    <div class="container mx-auto px-4">
      <div class="flex justify-between items-center mb-4">
        <h2 class="text-3xl font-bold">{{ brand?.name }}</h2>
        <router-link :to="{ name: 'brands.show', params: { slug: brand.slug } }" class="text-red-600 font-semibold hover:underline">Xem tất cả &rarr;</router-link>
      </div>
      <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
        <ProductCard
          v-for="p in products.slice(0, 4)"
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
  brand: { type: Object, required: true },
  products: { type: Array, default: () => [] }
})
</script>

