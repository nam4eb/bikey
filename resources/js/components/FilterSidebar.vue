<template>
  <div class="bg-white p-5 rounded-lg shadow-sm">
    <h3 class="font-bold text-xl text-slate-800 mb-4 border-b border-slate-200 pb-3">Lọc sản phẩm</h3>

    <!-- Brand Filter -->
    <div class="mb-6">
      <h4 class="font-semibold text-slate-700 mb-2">Thương hiệu</h4>
      <ul class="space-y-1 max-h-64 overflow-auto pr-1">
        <li>
          <a href="#" @click.prevent="selectBrand(null)" :class="['block py-1.5 px-3 rounded-md text-slate-600 hover:bg-slate-100', !selectedBrand ? 'font-bold bg-slate-100' : '']">Tất cả thương hiệu</a>
        </li>
        <li v-for="brand in brandStore.allBrands" :key="brand.id">
          <a href="#" @click.prevent="selectBrand(brand.slug)" :class="['block py-1.5 px-3 rounded-md text-slate-600 hover:bg-slate-100', selectedBrand === brand.slug ? 'font-bold bg-slate-100' : '']">
            {{ brand.name }}
          </a>
        </li>
      </ul>
    </div>

    <!-- Category Filter -->
    <div>
      <h4 class="font-semibold text-slate-700 mb-2">Danh mục</h4>
      <ul class="space-y-1">
        <li>
          <a href="#" @click.prevent="selectCategory(null)" :class="['block py-1.5 px-3 rounded-md text-slate-600 hover:bg-slate-100', !selectedCategory ? 'font-bold bg-slate-100' : '']">Tất cả danh mục</a>
        </li>
        <li v-for="category in categoryStore.allCategories" :key="category.id">
          <a href="#" @click.prevent="selectCategory(category.slug)" :class="['block py-1.5 px-3 rounded-md text-slate-600 hover:bg-slate-100', selectedCategory === category.slug ? 'font-bold bg-slate-100' : '']">
            {{ category.name }}
          </a>
        </li>
      </ul>
    </div>

    <!-- Price Filter -->
    <div class="mt-6 pt-4 border-t border-slate-200">
        <h4 class="font-semibold text-slate-700 mb-3">Khoảng giá</h4>
        <div class="flex items-center space-x-2">
            <input type="number" v-model="priceFilter.min" placeholder="Từ" class="w-full border-slate-300 rounded-md shadow-sm text-sm focus:ring-red-500 focus:border-red-500">
            <span class="text-slate-400">-</span>
            <input type="number" v-model="priceFilter.max" placeholder="Đến" class="w-full border-slate-300 rounded-md shadow-sm text-sm focus:ring-red-500 focus:border-red-500">
        </div>
        <button @click="applyPriceFilter" class="mt-3 w-full bg-slate-800 text-white py-2.5 rounded-lg hover:bg-slate-700 transition-colors text-sm font-semibold">Áp dụng</button>
    </div>
  </div>
</template>

<script setup>
import { onMounted, ref } from 'vue';
import { useCategoryStore } from '../stores/categoryStore';
import { useBrandStore } from '../stores/brandStore';

const emit = defineEmits(['brand-selected', 'category-selected', 'price-changed']);
const categoryStore = useCategoryStore();
const brandStore = useBrandStore();

const selectedBrand = ref(null);
const selectedCategory = ref(null);

const priceFilter = ref({
    min: null,
    max: null,
});

const selectBrand = (slug) => {
    selectedBrand.value = slug;
    emit('brand-selected', slug);
};

const selectCategory = (slug) => {
    selectedCategory.value = slug;
    emit('category-selected', slug);
};

const applyPriceFilter = () => {
    emit('price-changed', { ...priceFilter.value });
};

onMounted(() => {
  categoryStore.fetchAllCategories();
  brandStore.fetchAllBrands();
});
</script>

