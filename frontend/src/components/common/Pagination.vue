<script setup lang="ts">
import { ChevronLeft, ChevronRight } from 'lucide-vue-next';

defineProps<{
  currentPage: number;
  lastPage: number;
  total: number;
  perPage?: number;
}>();

defineEmits<{
  (e: 'page-change', page: number): void;
}>();
</script>

<template>
  <div v-if="lastPage > 1" class="flex flex-col sm:flex-row items-center justify-between gap-4 px-6 py-4 bg-white border-t border-slate-200/80">
    <div class="text-sm text-slate-500">
      Showing page <span class="font-semibold text-slate-900">{{ currentPage }}</span> of
      <span class="font-semibold text-slate-900">{{ lastPage }}</span> (Total {{ total }} items)
    </div>

    <div class="flex items-center gap-1">
      <button
        type="button"
        :disabled="currentPage <= 1"
        @click="$emit('page-change', currentPage - 1)"
        class="inline-flex items-center gap-1 px-3 py-1.5 text-sm font-medium text-slate-700 bg-white border border-slate-300 rounded-lg hover:bg-slate-50 disabled:opacity-40 disabled:cursor-not-allowed transition-colors"
      >
        <ChevronLeft class="w-4 h-4" />
        Previous
      </button>

      <!-- Page Numbers -->
      <div class="hidden sm:flex items-center gap-1">
        <button
          v-for="p in lastPage"
          :key="p"
          type="button"
          @click="$emit('page-change', p)"
          :class="[
            'w-8 h-8 text-sm font-medium rounded-lg transition-colors flex items-center justify-center',
            p === currentPage
              ? 'bg-indigo-600 text-white font-semibold shadow-xs'
              : 'text-slate-700 hover:bg-slate-100',
          ]"
        >
          {{ p }}
        </button>
      </div>

      <button
        type="button"
        :disabled="currentPage >= lastPage"
        @click="$emit('page-change', currentPage + 1)"
        class="inline-flex items-center gap-1 px-3 py-1.5 text-sm font-medium text-slate-700 bg-white border border-slate-300 rounded-lg hover:bg-slate-50 disabled:opacity-40 disabled:cursor-not-allowed transition-colors"
      >
        Next
        <ChevronRight class="w-4 h-4" />
      </button>
    </div>
  </div>
</template>
