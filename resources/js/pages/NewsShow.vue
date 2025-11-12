<template>
  <div class="bg-slate-50 min-h-screen py-12">
    <div class="container mx-auto px-4 max-w-4xl">
      <div v-if="loading" class="text-center text-slate-600">Đang tải...</div>
      <div v-else-if="error" class="text-center text-red-600">{{ error }}</div>
      <div v-else-if="news" class="bg-white rounded-lg shadow-sm p-8">
        <h1 class="text-4xl font-extrabold text-slate-800">{{ news.title }}</h1>
        <div class="text-sm text-slate-500 mt-2">Đăng ngày {{ formatDate(news.created_at) }} · {{ news.view_count }} lượt xem</div>
        <div class="prose max-w-none mt-6" v-html="news.content"></div>

        <!-- Comments Section -->
        <div class="mt-12 pt-8 border-t">
          <h2 class="text-2xl font-bold text-slate-800 mb-6">Bình luận</h2>
          <div v-if="authStore.isAuthenticated">
            <textarea v-model="newComment" class="w-full rounded-md border-slate-300" rows="3" placeholder="Viết bình luận của bạn..."></textarea>
            <button @click="postComment" :disabled="posting" class="mt-2 px-4 py-2 rounded-md bg-slate-800 text-white font-semibold disabled:bg-slate-400">Gửi bình luận</button>
          </div>
          <div v-else class="text-slate-600">
            Vui lòng <router-link :to="{ name: 'login' }" class="text-blue-600 hover:underline">đăng nhập</router-link> để bình luận.
          </div>

          <div class="mt-8 space-y-6">
            <div v-for="comment in news.comments" :key="comment.id" class="flex gap-4">
              <div class="font-semibold text-slate-700">{{ comment.user.name }}</div>
              <div class="flex-1">
                <p class="text-slate-800">{{ comment.content }}</p>
                <div class="text-xs text-slate-400 mt-1">{{ formatDate(comment.created_at) }}</div>
              </div>
            </div>
            <div v-if="!news.comments.length" class="text-slate-500">Chưa có bình luận nào.</div>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue';
import { useRoute } from 'vue-router';
import { useAuthStore } from '../stores/authStore';
import apiClient from '../api';

const route = useRoute();
const authStore = useAuthStore();

const news = ref(null);
const loading = ref(true);
const error = ref('');
const newComment = ref('');
const posting = ref(false);

onMounted(fetchNews);

async function fetchNews() {
  loading.value = true;
  error.value = '';
  try {
    const response = await apiClient.get(`/news/${route.params.slug}`);
    news.value = response.data;
  } catch (e) {
    error.value = 'Không tìm thấy bài viết.';
  } finally {
    loading.value = false;
  }
}

async function postComment() {
  if (!newComment.value.trim()) return;
  posting.value = true;
  try {
    const response = await apiClient.post(`/news/${news.value.id}/comments`, {
      content: newComment.value,
    });
    news.value.comments.unshift(response.data);
    newComment.value = '';
  } catch (e) {
    alert('Không thể gửi bình luận. Vui lòng thử lại.');
  } finally {
    posting.value = false;
  }
}

const formatDate = (dateString) => {
  const options = { year: 'numeric', month: 'long', day: 'numeric', hour: '2-digit', minute: '2-digit' };
  return new Date(dateString).toLocaleDateString('vi-VN', options);
};
</script>

