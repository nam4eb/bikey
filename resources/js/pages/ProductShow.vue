<template>
  <div class="bg-slate-50 min-h-screen">
    <div class="container mx-auto px-4 py-12">
      <div v-if="productStore.loading" class="text-center py-20">
        <div class="text-xl">Đang tải chi tiết sản phẩm...</div>
      </div>
      <div v-else-if="productStore.product" class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-start">
        <!-- Product Gallery -->
        <div class="sticky top-24">
          <div class="bg-white rounded-lg shadow-sm p-2 mb-3">
            <img :src="selectedImage || (productStore.product.images[0]?.image_path || 'https://via.placeholder.com/600x400')" :alt="productStore.product.name" class="w-full rounded-md aspect-[4/3] object-cover">
          </div>
          <div v-if="productStore.product.images.length > 1" class="grid grid-cols-5 gap-3">
            <img
              v-for="image in productStore.product.images"
              :key="image.id"
              :src="image.image_path"
              @click="selectedImage = image.image_path"
              :class="['w-full rounded-md cursor-pointer aspect-square object-cover ring-2 ring-offset-2 transition-all', selectedImage === image.image_path ? 'ring-red-600' : 'ring-transparent hover:ring-red-300']"
            >
          </div>
        </div>

        <!-- Product Details -->
        <div>
          <span class="bg-slate-200 text-slate-700 text-sm font-medium me-2 px-3 py-1 rounded-full">{{ productStore.product.brand.name }}</span>
          <h1 class="text-4xl font-extrabold text-slate-800 mt-3">{{ productStore.product.name }}</h1>
          <p class="text-slate-600 mt-4 leading-relaxed">{{ productStore.product.short_desc }}</p>
          <p class="text-5xl font-extrabold text-red-600 my-6">{{ formatCurrency(selectedVariant && selectedVariant.price_override ? selectedVariant.price_override : productStore.product.price) }}</p>

          <!-- Variants Selection -->
          <div v-if="productStore.product.variants && productStore.product.variants.length > 0" class="mb-6">
            <h3 class="font-semibold text-slate-700 text-lg mb-3">Lựa chọn phiên bản:</h3>
            <div class="flex flex-wrap gap-3">
              <button
                v-for="variant in productStore.product.variants"
                :key="variant.id"
                @click="selectedVariant = variant"
                :class="['px-5 py-2 rounded-lg border-2 font-semibold transition-colors', selectedVariant && selectedVariant.id === variant.id ? 'border-slate-800 bg-slate-800 text-white' : 'border-slate-300 bg-white hover:border-slate-400']"
              >
                {{ variant.name }}
              </button>
            </div>
          </div>

          <button @click="handleAddToCart" :disabled="cartStore.loading" class="w-full bg-slate-800 text-white py-3.5 rounded-lg hover:bg-slate-700 transition-colors font-bold text-lg shadow-md disabled:bg-slate-400">
            <span v-if="cartStore.loading">Đang xử lý...</span>
            <span v-else>Thêm vào giỏ hàng</span>
          </button>

          <div class="mt-10">
            <h3 class="font-bold text-xl text-slate-800 mb-4">Thông số kỹ thuật</h3>
            <ul class="bg-white rounded-lg shadow-sm border border-slate-200 p-2">
              <li v-for="(value, key) in productStore.product.specs" :key="key" class="flex justify-between py-3 px-4 rounded-md odd:bg-slate-50">
                <span class="font-semibold text-slate-600">{{ key }}</span>
                <span class="text-slate-800 font-medium">{{ value }}</span>
              </li>
            </ul>
          </div>
        </div>
      </div>
      <div v-else class="text-center py-20 bg-white rounded-lg shadow-sm">
        <h2 class="text-2xl font-bold text-slate-800">Không tìm thấy sản phẩm</h2>
        <p class="text-slate-500 mt-2">Sản phẩm bạn tìm kiếm không tồn tại hoặc đã bị xóa.</p>
        <router-link :to="{ name: 'home' }" class="inline-block mt-6 px-6 py-3 rounded-full bg-slate-800 text-white font-semibold hover:bg-slate-700">Về trang chủ</router-link>

      </div>
    </div>
  </div>
  <ToastNotification :message="toastMessage" :show="showToast" @close="showToast = false" />
</template>

<script setup>
import { onMounted, ref, watchEffect } from 'vue';
import { useProductStore } from '../stores/productStore';
import { useCartStore } from '../stores/cartStore';
import ToastNotification from '../components/ToastNotification.vue';

const props = defineProps({
  slug: String,
});

const productStore = useProductStore();
const cartStore = useCartStore();

const toastMessage = ref('');
const showToast = ref(false);

const formatCurrency = (value) => {
  return new Intl.NumberFormat('vi-VN', { style: 'currency', currency: 'VND' }).format(value);
};

const handleAddToCart = async () => {
  if (selectedVariant.value) {
    await cartStore.addToCart(selectedVariant.value.id, 1);
    toastMessage.value = 'Đã thêm sản phẩm vào giỏ hàng!';
    showToast.value = true;
  } else {
    toastMessage.value = 'Vui lòng chọn một phiên bản sản phẩm.';
    showToast.value = true;
  }
};

const selectedImage = ref(null);
const selectedVariant = ref(null);

onMounted(() => {
  productStore.fetchProduct(props.slug);
});

watchEffect(() => {
  if (productStore.product) {
    // Set initial selected image
    if (productStore.product.images && productStore.product.images.length > 0) {
      selectedImage.value = productStore.product.images[0].image_path;
    }

    // Set initial selected variant
    if (productStore.product.variants && productStore.product.variants.length > 0) {
      selectedVariant.value = productStore.product.variants[0];
    }

    // Update SEO Meta
    document.title = productStore.product.meta_title || productStore.product.name;
    let metaDescription = document.querySelector('meta[name="description"]');
    if (!metaDescription) {
        metaDescription = document.createElement('meta');
        metaDescription.setAttribute('name', 'description');
        document.head.appendChild(metaDescription);
    }
    metaDescription.setAttribute('content', productStore.product.meta_description || '');
  }
});
</script>

