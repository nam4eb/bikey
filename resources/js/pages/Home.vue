<template>
  <div class="space-y-12 md:space-y-16">
    <HeroBanner />

    <!-- Featured Carousel like the sample -->
    <FeaturedCarousel />

    <div class="container mx-auto px-4">
      <!-- Category rows -->
      <section id="categories" class="mt-8 md:mt-12 space-y-8">
        <CategoryRow
          v-for="cat in categoryStore.homepage"
          :key="cat.id"
          :category="cat"
        />
      </section>

      <!-- Brand rows -->
      <section id="brands" class="mt-8 md:mt-12 space-y-8">
        <BrandRow
          v-for="brand in brandStore.brands"
          :key="brand.id"
          :brand="brand"
          :products="brand.products"
        />
      </section>

      <!-- Promotions Section -->
      <PromotionsSection id="featured-news" />
    </div>
  </div>
</template>

<script setup>
import { onMounted } from 'vue'
import { useBrandStore } from '../stores/brandStore'
import { useCategoryStore } from '../stores/categoryStore'
import FeaturedCarousel from '../components/FeaturedCarousel.vue'
import BrandRow from '../components/BrandRow.vue'
import CategoryRow from '../components/CategoryRow.vue'
import PromotionsSection from '../components/PromotionsSection.vue'
import HeroBanner from '../components/HeroBanner.vue'

const brandStore = useBrandStore()
const categoryStore = useCategoryStore()

onMounted(async () => {
  await brandStore.fetchBrands()
  await categoryStore.fetchHomepageCategories()
})
</script>
