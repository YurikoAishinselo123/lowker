<script setup lang="ts">
withDefaults(
  defineProps<{
    lines?: number;
    type?: 'text' | 'card' | 'table' | 'avatar';
  }>(),
  {
    lines: 3,
    type: 'text',
  }
);
</script>

<template>
  <div v-if="type === 'text'" class="space-y-2.5 animate-pulse">
    <div
      v-for="i in lines"
      :key="i"
      class="h-4 bg-slate-200 rounded-md"
      :style="{ width: i === lines ? '60%' : '100%' }"
    />
  </div>

  <div v-else-if="type === 'card'" class="p-6 bg-white rounded-2xl border border-slate-200/80 shadow-2xs animate-pulse space-y-4">
    <div class="flex items-center justify-between">
      <div class="h-5 bg-slate-200 rounded-md w-1/3" />
      <div class="h-6 w-16 bg-slate-200 rounded-full" />
    </div>
    <div class="space-y-2">
      <div class="h-4 bg-slate-200 rounded-md w-full" />
      <div class="h-4 bg-slate-200 rounded-md w-4/5" />
    </div>
    <div class="pt-2 flex justify-between">
      <div class="h-4 bg-slate-200 rounded-md w-24" />
      <div class="h-4 bg-slate-200 rounded-md w-16" />
    </div>
  </div>

  <div v-else-if="type === 'table'" class="bg-white rounded-2xl border border-slate-200/80 overflow-hidden animate-pulse">
    <div class="h-12 bg-slate-100/80 border-b border-slate-200/80" />
    <div v-for="i in 5" :key="i" class="p-4 border-b border-slate-100 flex items-center justify-between gap-4">
      <div class="h-4 bg-slate-200 rounded-md w-1/4" />
      <div class="h-4 bg-slate-200 rounded-md w-1/6" />
      <div class="h-4 bg-slate-200 rounded-md w-1/6" />
      <div class="h-6 bg-slate-200 rounded-full w-20" />
      <div class="h-4 bg-slate-200 rounded-md w-16" />
    </div>
  </div>
</template>
