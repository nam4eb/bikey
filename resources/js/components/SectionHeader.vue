<template>
  <div :class="['w-full', center ? 'text-center' : 'text-left']">
    <div v-if="label" class="inline-flex items-center gap-2 mb-3">
      <span class="h-1 w-12 bg-sky-600 rounded" />
      <span class="bg-red-500 text-white text-sm font-semibold px-3 py-1 rounded-lg uppercase tracking-wide">{{ label }}</span>
    </div>
    <h2 :class="['font-extrabold', center ? 'text-3xl md:text-5xl' : 'text-2xl md:text-3xl']">{{ title }}</h2>
  </div>
</template>

<script setup>
const props = defineProps({
  label: { type: String, default: '' },
  title: { type: String, required: true },
  center: { type: Boolean, default: false },
})
</script>

