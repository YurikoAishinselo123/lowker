<script setup lang="ts">
import { computed } from 'vue';

const props = withDefaults(
  defineProps<{
    title: string;
    value: string | number;
    subtitle?: string;
    trend?: string;
    trendType?: 'up' | 'down' | 'neutral';
    color?: 'indigo' | 'emerald' | 'amber' | 'rose' | 'sky';
  }>(),
  {
    color: 'indigo',
  }
);

const iconBg = computed(() => {
  switch (props.color) {
    case 'emerald':
      return 'bg-emerald-50 text-emerald-600';
    case 'amber':
      return 'bg-amber-50 text-amber-600';
    case 'rose':
      return 'bg-rose-50 text-rose-600';
    case 'sky':
      return 'bg-sky-50 text-sky-600';
    case 'indigo':
    default:
      return 'bg-indigo-50 text-indigo-600';
  }
});
</script>

<template>
  <div class="bg-white rounded-2xl border border-slate-200/80 p-6 shadow-2xs hover:shadow-xs transition-shadow">
    <div class="flex items-center justify-between">
      <p class="text-sm font-medium text-slate-500">{{ title }}</p>
      <div v-if="$slots.icon" :class="['p-2.5 rounded-xl', iconBg]">
        <slot name="icon" />
      </div>
    </div>

    <div class="mt-4 flex items-baseline gap-2">
      <h3 class="text-3xl font-bold tracking-tight text-slate-900">{{ value }}</h3>
      <span
        v-if="trend"
        class="text-xs font-semibold px-1.5 py-0.5 rounded-md"
        :class="{
          'bg-emerald-50 text-emerald-700': trendType === 'up',
          'bg-rose-50 text-rose-700': trendType === 'down',
          'bg-slate-100 text-slate-600': trendType === 'neutral',
        }"
      >
        {{ trend }}
      </span>
    </div>

    <p v-if="subtitle" class="text-xs text-slate-400 mt-1.5">
      {{ subtitle }}
    </p>
  </div>
</template>
