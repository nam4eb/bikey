<template>
  <div class="relative" @keydown.esc="hide()">
    <form @submit.prevent="submit" class="relative">
      <input
        v-model.trim="query"
        type="search"
        @input="onInput"
        @focus="onFocus"
        class="w-full rounded-full border border-slate-300 bg-white/80 px-4 pl-10 pr-12 py-2.5 text-sm text-slate-800 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-blue-500/30 focus:border-blue-500 shadow-sm"
        placeholder="Tìm sản phẩm..."
        autocomplete="off"
      />
      <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-5 h-5 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-4.35-4.35M10 18a8 8 0 100-16 8 8 0 000 16z"/></svg>
      <button type="submit" class="absolute right-1.5 top-1/2 -translate-y-1/2 rounded-full bg-blue-600 text-white px-4 py-1.5 text-sm font-semibold hover:bg-blue-700">
        Tìm
      </button>
    </form>

    <div v-if="showSuggestions && suggestions.length" class="absolute mt-1 w-full bg-white border border-slate-200 rounded-lg shadow-lg z-40 overflow-hidden">
      <button v-for="s in suggestions" :key="`${s.type}-${s.id}`" @click="goTo(s)" class="w-full text-left px-4 py-2 text-sm hover:bg-slate-50">
        <div class="flex items-center justify-between">
          <span class="font-medium text-slate-800">{{ s.name }}</span>
          <span class="text-[10px] uppercase tracking-wider text-slate-400">{{ s.type }}</span>
        </div>
        <span class="block text-xs text-slate-400">/{{ s.slug }}</span>
      </button>
      <button v-if="query" @click="submit" class="w-full text-left px-4 py-2 text-sm text-blue-600 hover:bg-slate-50">Tìm "{{ query }}"</button>
    </div>
  </div>
</template>

<script setup>
import { ref, watch } from 'vue';
import { useRouter, useRoute } from 'vue-router';
import apiClient from '../api';

const props = defineProps({
  paramName: { type: String, default: 'search' },
});

const router = useRouter();
const route = useRoute();

const getQuery = () => (route.query?.[props.paramName] ?? route.query?.q ?? '').toString();

const query = ref(getQuery());
const suggestions = ref([]);
const showSuggestions = ref(false);
let debounceTimer = null;

watch(() => route.query, () => { query.value = getQuery(); });

function submit() {
  const q = query.value || '';
  hide();
  router.push({ name: 'products.index', query: { [props.paramName]: q } });
}

function onInput() {
  clearTimeout(debounceTimer);
  if (!query.value) { suggestions.value = []; return; }
  debounceTimer = setTimeout(async () => {
    try {
      const res = await apiClient.get('/products/autocomplete', { params: { search: query.value } });
      suggestions.value = Array.isArray(res.data) ? res.data : [];
      showSuggestions.value = true;
    } catch (e) {
      suggestions.value = [];
    }
  }, 250);
}
function onFocus(){ if (suggestions.value.length) showSuggestions.value = true; }
function hide(){ showSuggestions.value = false; }
function goTo(item){
  hide();
  if (item.type === 'brand') return router.push({ name: 'brands.show', params: { slug: item.slug } });
  if (item.type === 'category') return router.push({ name: 'categories.show', params: { slug: item.slug } });
  return router.push({ name: 'products.show', params: { slug: item.slug } });
}
</script>

