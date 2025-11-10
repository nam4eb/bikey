<template>
  <form @submit.prevent="submit" class="relative">
    <input
      v-model.trim="query"
      type="search"
      class="w-full rounded-full border border-slate-300 bg-white/80 px-4 pl-10 pr-12 py-2.5 text-sm text-slate-800 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-blue-500/30 focus:border-blue-500 shadow-sm"
      placeholder="Tìm sản phẩm..."
    />
    <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-5 h-5 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-4.35-4.35M10 18a8 8 0 100-16 8 8 0 000 16z"/></svg>
    <button type="submit" class="absolute right-1.5 top-1/2 -translate-y-1/2 rounded-full bg-blue-600 text-white px-4 py-1.5 text-sm font-semibold hover:bg-blue-700">
      Tìm
    </button>
  </form>
</template>

<script setup>
import { ref, watch } from 'vue';
import { useRouter, useRoute } from 'vue-router';

const props = defineProps({
  paramName: { type: String, default: 'search' },
});

const router = useRouter();
const route = useRoute();

const getQuery = () => {
  // Read by configured param and fallback to legacy 'q'
  return (route.query?.[props.paramName] ?? route.query?.q ?? '').toString();
};

const query = ref(getQuery());

watch(
  () => route.query,
  () => {
    query.value = getQuery();
  }
);

function submit() {
  const q = query.value || '';
  router.push({ name: 'products.index', query: { [props.paramName]: q } });
}
</script>

