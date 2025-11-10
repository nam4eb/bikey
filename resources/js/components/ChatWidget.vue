<template>
  <div class="flex flex-col items-center">
    <!-- Chat Toggle Button -->
    <button
      @click="toggle"
      class="relative w-14 h-14 bg-blue-600 text-white rounded-full flex items-center justify-center shadow-xl hover:bg-blue-700 transition-transform transform hover:scale-110"
      aria-label="Chat với quản trị viên"
      title="Chat với quản trị viên"
    >
      <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-blue-500 opacity-60"></span>
      <svg class="w-7 h-7 z-10" viewBox="0 0 24 24" fill="currentColor">
        <path d="M20 2H4a2 2 0 00-2 2v13.586A1.414 1.414 0 003.414 19H18l4 4V4a2 2 0 00-2-2zM6 9h12v2H6V9zm0-4h12v2H6V5zm0 8h8v2H6v-2z" />
      </svg>
    </button>

    <!-- Chat Window -->
    <transition name="fade">
      <div v-if="isOpen" class="fixed bottom-24 right-6 w-[340px] md:w-[380px] bg-white rounded-xl shadow-2xl border border-slate-200 z-50 overflow-hidden">
        <!-- Header -->
        <div class="flex items-center justify-between px-4 py-3 bg-slate-50 border-b">
          <div class="flex items-center gap-2">
            <img src="/favicon.ico" class="h-6 w-6" alt="logo" />
            <div>
              <div class="font-semibold text-slate-800">Hỗ trợ MotorShop</div>
              <div class="text-xs text-slate-500">Trực tuyến</div>
            </div>
          </div>
          <button @click="toggle" class="text-slate-500 hover:text-slate-700" aria-label="Đóng">
            <svg class="w-5 h-5" viewBox="0 0 24 24" fill="currentColor"><path d="M6 18L18 6M6 6l12 12" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg>
          </button>
        </div>

        <!-- Messages -->
        <div ref="listRef" class="p-4 h-72 overflow-y-auto bg-white">
          <div v-for="m in chatStore.messages" :key="m.id" class="mb-3 flex" :class="m.sender_type === 'admin' ? 'justify-start' : 'justify-end'">
            <div :class="m.sender_type === 'admin' ? 'bg-slate-100 text-slate-800' : 'bg-blue-600 text-white'" class="rounded-2xl px-3 py-2 max-w-[80%] whitespace-pre-wrap">
              {{ m.content }}
            </div>
          </div>
          <div v-if="chatStore.loading" class="text-center text-sm text-slate-400">Đang kết nối...</div>
        </div>

        <!-- Input -->
        <form @submit.prevent="send" class="border-t bg-white flex items-center gap-2 p-3">
          <input
            v-model="input"
            type="text"
            placeholder="Nhập tin nhắn..."
            class="flex-1 border rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500"
          />
          <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white rounded-lg px-3 py-2 text-sm font-medium">Gửi</button>
        </form>
      </div>
    </transition>
  </div>
</template>

<script setup>
import { ref, onMounted, onUnmounted, nextTick, watch } from 'vue';
import { useChatStore } from '../stores/chatStore';

const chatStore = useChatStore();
const isOpen = ref(false);
const input = ref('');
const listRef = ref(null);
let pollTimer = null;

const scrollToBottom = () => {
  nextTick(() => {
    const el = listRef.value;
    if (el) el.scrollTop = el.scrollHeight;
  });
};

const open = async () => {
  isOpen.value = true;
  if (!chatStore.hasConversation) {
    await chatStore.start();
  }
  scrollToBottom();
  startPolling();
};

const close = () => {
  isOpen.value = false;
  stopPolling();
};

const toggle = () => (isOpen.value ? close() : open());

const startPolling = () => {
  stopPolling();
  pollTimer = setInterval(async () => {
    await chatStore.fetchMessages();
    scrollToBottom();
  }, 4000);
};

const stopPolling = () => {
  if (pollTimer) {
    clearInterval(pollTimer);
    pollTimer = null;
  }
};

const send = async () => {
  const text = input.value.trim();
  if (!text) return;
  const msg = await chatStore.sendMessage(text);
  if (msg) {
    input.value = '';
    scrollToBottom();
  }
};

watch(() => chatStore.messages.length, () => scrollToBottom());

onMounted(() => {
  // Optionally auto-start in background to get token
  if (!chatStore.guestToken) chatStore.start();
});

onUnmounted(() => stopPolling());
</script>

<style>
.fade-enter-active, .fade-leave-active { transition: opacity .15s; }
.fade-enter-from, .fade-leave-to { opacity: 0; }
</style>

