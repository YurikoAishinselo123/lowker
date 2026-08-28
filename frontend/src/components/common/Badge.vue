<script setup lang="ts">
import { computed } from 'vue';

const props = withDefaults(
  defineProps<{
    variant?: 'primary' | 'success' | 'warning' | 'danger' | 'info' | 'gray';
    size?: 'sm' | 'md';
    status?: string;
  }>(),
  {
    variant: 'primary',
    size: 'sm',
  }
);

const computedVariant = computed(() => {
  if (props.status) {
    switch (props.status.toLowerCase()) {
      case 'published':
      case 'active':
        return 'success';
      case 'draft':
        return 'warning';
      case 'closed':
      case 'inactive':
        return 'danger';
      case 'archived':
        return 'gray';
      case 'admin':
        return 'primary';
      case 'user':
        return 'info';
      default:
        return 'gray';
    }
  }
  return props.variant;
});

const variantClasses = computed(() => {
  switch (computedVariant.value) {
    case 'success':
      return 'bg-emerald-50 text-emerald-700 ring-1 ring-emerald-600/20';
    case 'warning':
      return 'bg-amber-50 text-amber-700 ring-1 ring-amber-600/20';
    case 'danger':
      return 'bg-rose-50 text-rose-700 ring-1 ring-rose-600/20';
    case 'info':
      return 'bg-sky-50 text-sky-700 ring-1 ring-sky-600/20';
    case 'gray':
      return 'bg-slate-100 text-slate-700 ring-1 ring-slate-600/10';
    case 'primary':
    default:
      return 'bg-indigo-50 text-indigo-700 ring-1 ring-indigo-600/20';
  }
});

const sizeClasses = computed(() => {
  return props.size === 'sm'
    ? 'px-2 py-0.5 text-xs font-medium'
    : 'px-2.5 py-1 text-sm font-medium';
});
</script>

<template>
  <span
    :class="[
      'inline-flex items-center gap-1 rounded-md capitalize font-medium tracking-wide',
      variantClasses,
      sizeClasses,
    ]"
  >
    <span
      class="h-1.5 w-1.5 rounded-full"
      :class="{
        'bg-emerald-500': computedVariant === 'success',
        'bg-amber-500': computedVariant === 'warning',
        'bg-rose-500': computedVariant === 'danger',
        'bg-sky-500': computedVariant === 'info',
        'bg-slate-400': computedVariant === 'gray',
        'bg-indigo-500': computedVariant === 'primary',
      }"
    />
    <slot>{{ status }}</slot>
  </span>
</template>
