<script setup lang="ts">
import { computed } from 'vue';

const props = defineProps<{
  data: Array<{ label: string; value: number }>;
  title?: string;
  barColor?: string;
}>();

const maxValue = computed(() => {
  if (!props.data || props.data.length === 0) return 1;
  const max = Math.max(...props.data.map((d) => d.value));
  return max > 0 ? max : 1;
});
</script>

<template>
  <div class="bg-white rounded-2xl border border-slate-200/80 p-6 shadow-2xs">
    <h4 v-if="title" class="text-sm font-semibold text-slate-800 mb-4">
      {{ title }}
    </h4>

    <div v-if="data.length === 0" class="py-8 text-center text-xs text-slate-400">
      No data available
    </div>

    <div v-else class="space-y-3">
      <div v-for="(item, idx) in data" :key="idx" class="space-y-1">
        <div class="flex items-center justify-between text-xs">
          <span class="font-medium text-slate-700 truncate max-w-[200px]" :title="item.label">
            {{ item.label }}
          </span>
          <span class="font-semibold text-slate-900">{{ item.value }}</span>
        </div>
        <div class="h-2 w-full bg-slate-100 rounded-full overflow-hidden">
          <div
            class="h-full rounded-full transition-all duration-500"
            :class="barColor || 'bg-indigo-600'"
            :style="{ width: `${(item.value / maxValue) * 100}%` }"
          />
        </div>
      </div>
    </div>
  </div>
</template>
