<template>
  <div v-if="meta && meta.links && meta.links.length > 3" class="flex items-center justify-between">
    <div class="text-sm text-slate-600">
      Hiển thị từ <span class="font-semibold text-slate-800">{{ meta.from }}</span>
      đến <span class="font-semibold text-slate-800">{{ meta.to }}</span>
      trong tổng số <span class="font-semibold text-slate-800">{{ meta.total }}</span> kết quả
    </div>
    <nav>
      <ul class="inline-flex items-center -space-x-px">
        <li v-for="(link, index) in meta.links" :key="index">
          <a
            href="#"
            @click.prevent="changePage(link)"
            :class="[
              'px-3 py-2 leading-tight transition-colors',
              link.active ? 'bg-slate-800 text-white' : 'bg-white text-slate-600 hover:bg-slate-100 hover:text-slate-800',
              { 'rounded-l-lg': index === 0 },
              { 'rounded-r-lg': index === meta.links.length - 1 },
              { 'border border-slate-300': !link.active },
              { 'opacity-50 cursor-not-allowed': !link.url }
            ]"
            v-html="link.label"
          >
          </a>
        </li>
      </ul>
    </nav>
  </div>
</template>

<script setup>
const props = defineProps({
  meta: Object,
});

const emit = defineEmits(['page-changed']);

const changePage = (link) => {
  if (link.url) {
    const url = new URL(link.url);
    const page = url.searchParams.get('page');
    emit('page-changed', page);
  }
};
</script>

