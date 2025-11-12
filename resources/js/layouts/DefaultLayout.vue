<template>
  <div class="bg-gray-50 min-h-screen">
    <CartSidebar />
    <header class="bg-white/90 backdrop-blur shadow-sm sticky top-0 z-20 border-b border-slate-200">
      <nav class="container mx-auto px-4 py-3 flex justify-between items-center">
        <router-link :to="{ name: 'home' }" class="flex items-center gap-3">
          <img src="/favicon.ico" alt="Logo" class="h-8 w-8"/>
          <span class="text-xl font-extrabold tracking-tight text-slate-800">MotorShop</span>
        </router-link>
        <!-- Search -->
        <div class="hidden md:block flex-1 max-w-xl mx-6">
          <SearchBar />
        </div>
        <!-- Mobile search button -->
        <button @click="isMobileSearchOpen = !isMobileSearchOpen" class="md:hidden ml-2 text-slate-600 hover:text-blue-600" aria-label="Tìm kiếm">
          <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-4.35-4.35M10 18a8 8 0 100-16 8 8 0 000 16z"/></svg>
        </button>
        <ul class="hidden md:flex items-center gap-8">
          <li class="relative" @mouseenter="openProductMenu" @mouseleave="scheduleCloseProductMenu">
            <router-link :to="{ name: 'products.index' }" class="text-gray-700 font-semibold hover:text-blue-600 transition-colors flex items-center gap-1">
              Sản phẩm
              <svg class="w-4 h-4 fill-current opacity-60" :class="{ 'opacity-100': isProductMenuOpen }" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20"><path d="M9.293 12.95l.707.707L15.657 8l-1.414-1.414L10 10.828 5.757 6.586 4.343 8z"/></svg>
            </router-link>
            <!-- Mega Menu -->
            <div v-if="isProductMenuOpen" @mouseenter="openProductMenu" @mouseleave="scheduleCloseProductMenu" class="absolute top-full -left-8 w-screen max-w-4xl mt-2 origin-top-left rounded-md shadow-lg bg-white ring-1 ring-black ring-opacity-5 transition-all duration-300 z-30">
              <div class="grid grid-cols-2 gap-x-8 p-8">
                <div>
                  <h3 class="font-bold text-lg text-slate-800 mb-4 border-b pb-2">Thương hiệu</h3>
                  <ul class="space-y-3 mt-4">
                    <li v-for="brand in brandStore.allBrands" :key="brand.id">
                      <router-link :to="{ name: 'brands.show', params: { slug: brand.slug } }" class="text-gray-600 hover:text-blue-600 hover:font-semibold transition-colors block">{{ brand.name }}</router-link>
                    </li>
                  </ul>
                </div>
                <div>
                  <h3 class="font-bold text-lg text-slate-800 mb-4 border-b pb-2">Danh mục</h3>
                  <ul class="space-y-3 mt-4">
                    <li v-for="cat in categoryStore.allCategories" :key="cat.id">
                      <router-link :to="{ name: 'categories.show', params: { slug: cat.slug } }" class="text-gray-600 hover:text-blue-600 hover:font-semibold transition-colors block">{{ cat.name }}</router-link>
                    </li>
                  </ul>
                </div>
              </div>
            </div>
          </li>

          <li>
            <router-link :to="{ name: 'services' }" class="text-gray-700 font-semibold hover:text-blue-600 transition-colors">Dịch vụ hậu mãi</router-link>
          </li>
          <li>
            <router-link :to="{ name: 'stores' }" class="text-gray-700 font-semibold hover:text-blue-600 transition-colors">Cửa hàng</router-link>
          </li>
          <li>
            <router-link :to="{ name: 'policies' }" class="text-gray-700 font-semibold hover:text-blue-600 transition-colors">Chính sách</router-link>
          </li>
          <li>
            <router-link :to="{ name: 'contact' }" class="text-gray-700 font-semibold hover:text-blue-600 transition-colors">Liên hệ</router-link>
          </li>
          <li>
            <router-link :to="{ name: 'news' }" class="text-gray-700 font-semibold hover:text-blue-600 transition-colors">Tin tức</router-link>
          </li>
          <li v-if="authStore.isAuthenticated" class="relative" @mouseenter="openProfileMenu" @mouseleave="scheduleCloseProfileMenu">
            <a href="#" class="text-gray-700 font-semibold hover:text-blue-600 transition-colors flex items-center gap-1">
              Chào, {{ authStore.user.name }}
              <svg class="w-4 h-4 fill-current opacity-60" :class="{ 'opacity-100': isProfileMenuOpen }" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20"><path d="M9.293 12.95l.707.707L15.657 8l-1.414-1.414L10 10.828 5.757 6.586 4.343 8z"/></svg>
            </a>
            <div v-if="isProfileMenuOpen" @mouseenter="openProfileMenu" @mouseleave="scheduleCloseProfileMenu" class="absolute right-0 mt-2 w-56 bg-white rounded-md shadow-lg py-1 z-20">
              <router-link :to="{ name: 'profile' }" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">Hồ sơ của bạn</router-link>
              <router-link :to="{ name: 'orders.index' }" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">Đơn hàng của tôi</router-link>
              <a href="#" @click.prevent="handleLogout" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">Đăng xuất</a>
            </div>
          </li>
          <li v-else>
            <router-link :to="{ name: 'login' }" class="text-gray-700 font-semibold hover:text-blue-600 transition-colors">Đăng nhập</router-link>
          </li>
          <li>
            <button @click="cartStore.toggleSidebar()" class="relative text-gray-700 font-semibold hover:text-blue-600 transition-colors">
              <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
              <span v-if="cartStore.count > 0" class="absolute -top-2 -right-2 bg-red-600 text-white text-xs rounded-full h-5 w-5 flex items-center justify-center">{{ cartStore.count }}</span>
            </button>
          </li>
        </ul>
      </nav>

      <!-- Mobile search dropdown -->
      <div v-if="isMobileSearchOpen" class="md:hidden border-t border-slate-200 bg-white/95">
        <div class="container mx-auto px-4 py-3">
          <SearchBar />
        </div>
      </div>
    </header>

    <main>
      <RouterView v-slot="{ Component }">
        <Suspense>
          <component v-if="Component" :is="Component" :key="$route.fullPath" />
          <template #fallback>
            <div class="container mx-auto px-4 py-8">Đang tải...</div>
          </template>
        </Suspense>
      </RouterView>
    </main>

    <footer class="bg-slate-900 text-slate-300 mt-auto">
      <div class="container mx-auto px-4 pt-16 pb-8">
        <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
          <div class="md:col-span-2 pr-8">
            <h3 class="font-bold text-lg text-white">Liên hệ</h3>
            <ul class="mt-4 space-y-2 text-slate-400">
              <li>CÔNG TY TNHH Thương mại MotorShop</li>
              <li>Địa chỉ: 463 - 467 Nguyễn Trãi, Phường An Đông, TP. Hồ Chí Minh</li>
              <li>Điện thoại: 0938 33 66 01</li>
            </ul>
          </div>
          <div>
            <h3 class="font-bold text-lg text-white">Sản phẩm</h3>
            <ul class="mt-4 space-y-2 text-slate-400">
              <li v-for="brand in brandStore.brands.slice(0, 8)" :key="brand.id">
                <router-link :to="{ name: 'brands.show', params: { slug: brand.slug } }" class="hover:text-white hover:underline">{{ brand.name }}</router-link>
              </li>
            </ul>
          </div>
          <div>
            <h3 class="font-bold text-lg text-white">Fanpage</h3>
            <div class="mt-4 bg-slate-800 h-32 rounded-lg flex items-center justify-center text-slate-500">Facebook widget</div>
          </div>

        </div>
        <div class="mt-12 pt-8 border-t border-slate-800 text-center text-slate-500 text-sm">
          &copy; {{ new Date().getFullYear() }} MotorShop. All rights reserved.



        </div>
      </div>
    </footer>
    <FloatingButtons />
  </div>

</template>

<script setup>
import { computed, ref } from 'vue';
import { useBrandStore } from '../stores/brandStore';
import { useAuthStore } from '../stores/authStore';
import { useCartStore } from '../stores/cartStore';
import { useCategoryStore } from '../stores/categoryStore';
import { useRouter } from 'vue-router';
import CartSidebar from '../components/CartSidebar.vue';
import FloatingButtons from '../components/FloatingButtons.vue';
import SearchBar from '../components/SearchBar.vue';

const brandStore = useBrandStore();
const authStore = useAuthStore();
const cartStore = useCartStore();
const categoryStore = useCategoryStore();
const router = useRouter();

// Mobile search visibility
const isMobileSearchOpen = ref(false);

const isProductMenuOpen = ref(false);
let productMenuTimeout = null;

const openProductMenu = () => {
  if (productMenuTimeout) {
    clearTimeout(productMenuTimeout);
    productMenuTimeout = null;
  }
  isProductMenuOpen.value = true;
};

const scheduleCloseProductMenu = () => {
  if (productMenuTimeout) clearTimeout(productMenuTimeout);
  productMenuTimeout = setTimeout(() => {
    isProductMenuOpen.value = false;
    productMenuTimeout = null;
  }, 500); // keep menu for 0.5s after mouse leaves
};

const isProfileMenuOpen = ref(false);
let profileMenuTimeout = null;
const openProfileMenu = () => {
  if (profileMenuTimeout) {
    clearTimeout(profileMenuTimeout);
    profileMenuTimeout = null;
  }
  isProfileMenuOpen.value = true;
};
const scheduleCloseProfileMenu = () => {
  if (profileMenuTimeout) clearTimeout(profileMenuTimeout);
  profileMenuTimeout = setTimeout(() => {
    isProfileMenuOpen.value = false;
    profileMenuTimeout = null;
  }, 500); // keep profile menu for 0.5s
};

const handleLogout = async () => {
  await authStore.logout();
  router.push({ name: 'home' });
};
</script>
