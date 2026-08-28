<script setup lang="ts">
import { FileQuestion } from 'lucide-vue-next';

withDefaults(
  defineProps<{
    title: string;
    description?: string;
    actionText?: string;
    actionRoute?: string;
  }>(),
  {}
);

defineEmits<{
  (e: 'action'): void;
}>();
</script>

<template>
  <div class="flex flex-col items-center justify-center p-8 sm:p-12 text-center bg-white rounded-2xl border border-dashed border-slate-300">
    <div class="p-3 bg-indigo-50 text-indigo-600 rounded-2xl mb-4">
      <slot name="icon">
        <FileQuestion class="w-8 h-8" />
      </slot>
    </div>
    <h3 class="text-base font-semibold text-slate-900">{{ title }}</h3>
    <p v-if="description" class="text-sm text-slate-500 mt-1 max-w-sm">
      {{ description }}
    </p>

    <div v-if="actionText || $slots.action" class="mt-6">
      <slot name="action">
        <RouterLink
          v-if="actionRoute"
          :to="actionRoute"
          class="inline-flex items-center gap-2 px-4 py-2 text-sm font-medium text-white bg-indigo-600 hover:bg-indigo-700 rounded-xl shadow-xs transition-colors"
        >
          {{ actionText }}
        </RouterLink>
        <button
          v-else
          type="button"
          @click="$emit('action')"
          class="inline-flex items-center gap-2 px-4 py-2 text-sm font-medium text-white bg-indigo-600 hover:bg-indigo-700 rounded-xl shadow-xs transition-colors"
        >
          {{ actionText }}
        </button>
      </slot>
    </div>
  </div>
</template>
