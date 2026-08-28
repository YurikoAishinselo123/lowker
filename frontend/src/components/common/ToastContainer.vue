<script setup lang="ts">
import { useToastStore } from '../../stores/toast';
import { CheckCircle2, AlertCircle, AlertTriangle, Info, X } from 'lucide-vue-next';

const toastStore = useToastStore();
</script>

<template>
  <div
    class="fixed bottom-4 right-4 z-50 flex flex-col gap-2 max-w-md w-full pointer-events-none px-4"
    aria-live="polite"
  >
    <TransitionGroup
      enter-active-class="transform ease-out duration-300 transition"
      enter-from-class="translate-y-2 opacity-0 sm:translate-y-0 sm:translate-x-2"
      enter-to-class="translate-y-0 opacity-100 sm:translate-x-0"
      leave-active-class="transition ease-in duration-100"
      leave-from-class="opacity-100"
      leave-to-class="opacity-0"
    >
      <div
        v-for="toast in toastStore.toasts"
        :key="toast.id"
        class="pointer-events-auto flex items-start gap-3 w-full rounded-xl p-4 shadow-lg ring-1 transition-all"
        :class="{
          'bg-white text-slate-900 ring-slate-200 border-l-4 border-emerald-500': toast.type === 'success',
          'bg-white text-slate-900 ring-slate-200 border-l-4 border-rose-500': toast.type === 'error',
          'bg-white text-slate-900 ring-slate-200 border-l-4 border-amber-500': toast.type === 'warning',
          'bg-white text-slate-900 ring-slate-200 border-l-4 border-indigo-500': toast.type === 'info',
        }"
      >
        <div class="shrink-0 mt-0.5">
          <CheckCircle2 v-if="toast.type === 'success'" class="w-5 h-5 text-emerald-600" />
          <AlertCircle v-else-if="toast.type === 'error'" class="w-5 h-5 text-rose-600" />
          <AlertTriangle v-else-if="toast.type === 'warning'" class="w-5 h-5 text-amber-600" />
          <Info v-else class="w-5 h-5 text-indigo-600" />
        </div>

        <div class="flex-1 min-w-0">
          <h4 v-if="toast.title" class="text-sm font-semibold text-slate-900">
            {{ toast.title }}
          </h4>
          <p class="text-sm text-slate-600 mt-0.5 leading-relaxed break-words">
            {{ toast.message }}
          </p>
        </div>

        <button
          @click="toastStore.removeToast(toast.id)"
          class="shrink-0 p-1 text-slate-400 hover:text-slate-600 rounded-lg hover:bg-slate-100 transition-colors"
          type="button"
          aria-label="Close"
        >
          <X class="w-4 h-4" />
        </button>
      </div>
    </TransitionGroup>
  </div>
</template>
