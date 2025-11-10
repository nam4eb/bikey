<template>
  <section class="mt-16">
    <div class="container mx-auto px-4">
      <SectionHeader label="Sản phẩm bán chạy" title="Xe máy điện cho học sinh" center />

      <div class="relative mt-8">
        <button @click="scroll(-1)" class="hidden md:flex absolute -left-5 top-1/2 -translate-y-1/2 z-10 h-12 w-12 items-center justify-center rounded-full bg-white shadow-lg hover:bg-slate-50 transition-colors" aria-label="Prev">
          <svg class="w-6 h-6 text-slate-700" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" /></svg>
        </button>
        <button @click="scroll(1)" class="hidden md:flex absolute -right-5 top-1/2 -translate-y-1/2 z-10 h-12 w-12 items-center justify-center rounded-full bg-white shadow-lg hover:bg-slate-50 transition-colors" aria-label="Next">
          <svg class="w-6 h-6 text-slate-700" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" /></svg>
        </button>

        <div ref="scroller" class="flex gap-6 overflow-x-auto snap-x snap-mandatory scroll-smooth pb-6 -mx-4 px-4">
          <div v-for="p in products" :key="p.id" class="snap-start shrink-0 w-[85%] md:w-[31%]">
            <ProductCard :product="p" />
          </div>
        </div>
      </div>
    </div>
  </section>
</template>

<script setup>
import { ref, onMounted } from 'vue';
import { useProductStore } from '../stores/productStore';
import SectionHeader from './SectionHeader.vue';
import ProductCard from './ProductCard.vue';

const productStore = useProductStore();
const scroller = ref(null);

const products = ref([])

onMounted(async () => {
  await productStore.fetchFeaturedProducts()
  products.value = productStore.featuredProducts
})

function scroll(dir) {
  const el = scroller.value
  if (!el) return
  const amount = el.clientWidth * 0.9
  el.scrollBy({ left: amount * dir, behavior: 'smooth' })
}


</script>

