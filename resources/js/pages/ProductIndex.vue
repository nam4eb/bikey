<template>
  <div class="bg-slate-50 min-h-screen">
    <div class="container mx-auto px-4 py-8">
      <div class="mb-8">
        <h1 class="text-4xl font-extrabold text-slate-800">{{ pageTitle }}</h1>
        <p class="text-slate-500 mt-1">Khám phá bộ sưu tập xe máy điện của chúng tôi.</p>
      </div>

      <div class="grid grid-cols-1 lg:grid-cols-4 gap-8 items-start">
        <aside class="lg:col-span-1 sticky top-24">
          <FilterSidebar @brand-selected="handleBrandChange" @category-selected="handleCategoryChange" @price-changed="handlePriceChange" />
        </aside>

        <main class="lg:col-span-3">
          <div class="flex items-center justify-end mb-4">
            <div class="flex items-center gap-2">
              <label class="text-sm text-slate-600">Sắp xếp:</label>
              <select v-model="selectedSort" @change="handleSortChange" class="rounded-md border-slate-300 text-sm">
                <option value="newest">Mới nhất</option>
                <option value="price_asc">Giá tăng dần</option>
                <option value="price_desc">Giá giảm dần</option>
              </select>
            </div>
          </div>

          <div v-if="productStore.loading" class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-6">
            <div v-for="i in 6" :key="i" class="bg-white rounded-lg shadow-md p-4 animate-pulse">
              <div class="bg-slate-200 h-40 rounded-md"></div>
              <div class="mt-4 h-6 bg-slate-200 rounded w-3/4"></div>
              <div class="mt-2 h-8 bg-slate-200 rounded w-1/2"></div>
              <div class="mt-4 h-10 bg-slate-200 rounded"></div>
            </div>
          </div>
          <div v-else-if="productStore.products.data && productStore.products.data.length > 0" class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-6">
            <ProductCard
              v-for="product in productStore.products.data"
              :key="product.id"
              :product="product"
            />
          </div>
          <div v-else class="text-center py-20 bg-white rounded-lg shadow-sm">
            <h3 class="text-xl font-semibold text-slate-700">Không tìm thấy sản phẩm</h3>
            <p class="text-slate-500 mt-2">Vui lòng thử lại với bộ lọc khác.</p>
          </div>

          <Pagination
            v-if="productStore.products.meta && productStore.products.meta.last_page > 1"
            class="mt-8"
            :meta="productStore.products.meta"
            @page-changed="handlePageChange"
          />
        </main>
      </div>
    </div>
  </div>
</template>

<script setup>
import { onMounted, watch, computed, ref } from 'vue';
import { useRoute } from 'vue-router';
import { useProductStore } from '../stores/productStore';
import { useBrandStore } from '../stores/brandStore';
import { useCategoryStore } from '../stores/categoryStore';
import ProductCard from '../components/ProductCard.vue';
import Pagination from '../components/Pagination.vue';
import FilterSidebar from '../components/FilterSidebar.vue';

const props = defineProps({
  slug: String,       // brand slug (for brands.show)
  category: String,   // category slug (for categories.show)
});

const productStore = useProductStore();
const brandStore = useBrandStore();
const categoryStore = useCategoryStore();
const route = useRoute();

const selectedBrand = ref(null);
const selectedCategory = ref(null);
const priceRange = ref({ min: null, max: null });
const selectedSort = ref('newest');

const pageTitle = computed(() => {
  const s = route.query?.search || route.query?.q;
  if (s) return `Kết quả cho: "${s}"`;
  if (selectedBrand.value) {
    const brand = brandStore.allBrands.find(b => b.slug === selectedBrand.value);
    return brand ? `Thương hiệu: ${brand.name}` : 'Sản phẩm';
  }
  if (selectedCategory.value) {
    const category = categoryStore.allCategories.find(c => c.slug === selectedCategory.value);
    return category ? `Danh mục: ${category.name}` : 'Sản phẩm';
  }
  return 'Tất cả sản phẩm';
});

const formatCurrency = (value) => {
  return new Intl.NumberFormat('vi-VN', { style: 'currency', currency: 'VND' }).format(value);
};

const loadProducts = (page = 1, params = {}) => {
  const filters = { page };

  // Brand filter priority: manually selected -> route param -> prop
  if (selectedBrand.value) {
    filters.brand = selectedBrand.value;
  } else if (params.slug) {
    filters.brand = params.slug;
  } else if (props.slug) {
    filters.brand = props.slug;
  }

  // Category filter: manually selected -> prop (from categories route)
  if (selectedCategory.value) {
    filters.category = selectedCategory.value;
  } else if (props.category) {
    filters.category = props.category;
  }

  const s = route.query?.search || route.query?.q;
  if (s) {
    filters.search = s; // backend expects 'search'
  }

  if (priceRange.value.min) {
    filters.min_price = priceRange.value.min;
  }
  if (priceRange.value.max) {
    filters.max_price = priceRange.value.max;
  }

  if (selectedSort.value && selectedSort.value !== 'newest') {
    filters.sort = selectedSort.value;
  }

  productStore.fetchProducts(filters);
};

const handlePageChange = (page) => {
  loadProducts(page);
};

const handleBrandChange = (brandSlug) => {
  selectedBrand.value = brandSlug;
  loadProducts(1);
};

const handleCategoryChange = (categorySlug) => {
  selectedCategory.value = categorySlug;
  loadProducts(1);
};

const handlePriceChange = (prices) => {
  priceRange.value = prices;
  loadProducts(1);
};

const handleSortChange = () => {
  loadProducts(1);
};

// Watch the route path to react to all param/query changes in a single, stable trigger
watch(
  () => route.fullPath,
  () => {
    const newParams = { ...route.params };
    // Sync filters from route/props
    selectedBrand.value = newParams.slug || (props.slug || null);
    selectedCategory.value = newParams.category || (props.category || null);
    // Reset sort when navigating via route
    selectedSort.value = 'newest';
    loadProducts(1, newParams);
  },
  { immediate: true }
);
</script>

