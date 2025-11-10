<template>
  <section class="relative h-[60vh] min-h-[400px] bg-cover bg-center text-white flex items-center justify-center" style="background-image: url('https://images.unsplash.com/photo-1542362567-b07e54358753?q=80&w=1800&auto=format&fit=crop')">
    <div class="absolute inset-0 bg-black/50"></div>
    <div class="relative z-10 text-center px-4">
      <p class="uppercase tracking-widest text-white/80 text-sm md:text-base">Ra mắt mẫu mới 2025</p>
      <h1 class="text-4xl md:text-6xl font-extrabold leading-tight mt-2 text-shadow-lg">Xe máy điện thế hệ mới</h1>
      <p class="mt-4 text-white/90 max-w-2xl mx-auto">Giá ưu đãi trong tháng. Bảo hành chính hãng. Hỗ trợ trả góp linh hoạt.</p>
      <div class="mt-8 flex items-center justify-center gap-4">
        <router-link :to="{ name: 'products.index' }" class="bg-white text-slate-900 font-bold px-8 py-3 rounded-full hover:bg-slate-200 transition-colors shadow-lg">
          Khám phá ngay
        </router-link>
      </div>
    </div>
  </section>
</template>

<script setup>
// purely presentational component
</script>

