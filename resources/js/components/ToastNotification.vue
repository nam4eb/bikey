<template>
  <div v-if="visible" class="fixed bottom-5 right-5 bg-slate-800 text-white py-3 px-6 rounded-lg shadow-lg transform transition-all duration-300 ease-in-out" :class="visible ? 'translate-y-0 opacity-100' : 'translate-y-10 opacity-0'">
    {{ message }}
  </div>
</template>

<script setup>
import { ref, watch, onBeforeUnmount } from 'vue';

const props = defineProps({
  message: String,
  show: Boolean,
});

const emit = defineEmits(['close']);

const visible = ref(props.show);
let timeoutId = null;

const clearTimer = () => {
  if (timeoutId) {
    clearTimeout(timeoutId);
    timeoutId = null;
  }
};

watch(
  () => props.show,
  (newValue) => {
    clearTimer();
    visible.value = newValue;
    if (newValue) {
      timeoutId = setTimeout(() => {
        visible.value = false;
        emit('close');
        timeoutId = null;
      }, 3000);
    }
  }
);

onBeforeUnmount(() => {
  clearTimer();
});
</script>

