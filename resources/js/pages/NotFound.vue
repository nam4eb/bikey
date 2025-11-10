<template>
  <div class="min-h-screen flex items-center justify-center px-4">
    <div class="text-center">
      <p class="text-sm uppercase tracking-widest text-gray-500">404</p>
      <h1 class="mt-2 text-3xl md:text-5xl font-extrabold">Không tìm thấy trang</h1>
      <p class="mt-3 text-gray-600">Trang bạn yêu cầu không tồn tại hoặc đã được di chuyển.</p>
      <router-link :to="{ name: 'home' }" class="inline-block mt-6 px-5 py-3 rounded-full bg-gray-900 text-white font-semibold hover:bg-gray-700">Về trang chủ</router-link>
    </div>
  </div>
</template>

