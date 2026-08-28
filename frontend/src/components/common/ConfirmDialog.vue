<script setup lang="ts">
import Modal from './Modal.vue';
import { AlertTriangle, AlertCircle } from 'lucide-vue-next';

withDefaults(
  defineProps<{
    modelValue: boolean;
    title?: string;
    message: string;
    confirmText?: string;
    cancelText?: string;
    danger?: boolean;
    loading?: boolean;
  }>(),
  {
    title: 'Confirm Action',
    confirmText: 'Confirm',
    cancelText: 'Cancel',
    danger: false,
    loading: false,
  }
);

const emit = defineEmits<{
  (e: 'update:modelValue', value: boolean): void;
  (e: 'confirm'): void;
  (e: 'cancel'): void;
}>();

const handleConfirm = () => {
  emit('confirm');
};

const handleCancel = () => {
  emit('update:modelValue', false);
  emit('cancel');
};
</script>

<template>
  <Modal :model-value="modelValue" @update:model-value="$emit('update:modelValue', $event)" max-width="md">
    <div class="flex items-start gap-4">
      <div
        :class="[
          'p-3 rounded-full shrink-0',
          danger ? 'bg-rose-50 text-rose-600' : 'bg-amber-50 text-amber-600',
        ]"
      >
        <AlertCircle v-if="danger" class="w-6 h-6" />
        <AlertTriangle v-else class="w-6 h-6" />
      </div>
      <div>
        <h4 class="text-base font-semibold text-slate-900">{{ title }}</h4>
        <p class="text-sm text-slate-600 mt-1 leading-relaxed">{{ message }}</p>
      </div>
    </div>

    <template #footer>
      <button
        type="button"
        @click="handleCancel"
        class="px-4 py-2 text-sm font-medium text-slate-700 bg-white hover:bg-slate-50 border border-slate-300 rounded-lg shadow-2xs transition-colors"
      >
        {{ cancelText }}
      </button>
      <button
        type="button"
        :disabled="loading"
        @click="handleConfirm"
        :class="[
          'px-4 py-2 text-sm font-medium text-white rounded-lg shadow-2xs transition-colors flex items-center gap-2',
          danger
            ? 'bg-rose-600 hover:bg-rose-700 disabled:opacity-50'
            : 'bg-indigo-600 hover:bg-indigo-700 disabled:opacity-50',
        ]"
      >
        <span
          v-if="loading"
          class="inline-block w-4 h-4 border-2 border-white border-t-transparent rounded-full animate-spin"
        />
        {{ confirmText }}
      </button>
    </template>
  </Modal>
</template>
