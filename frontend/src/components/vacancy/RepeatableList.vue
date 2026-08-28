<script setup lang="ts">
import { ref } from 'vue';
import { Plus, Trash2, GripVertical, AlertCircle } from 'lucide-vue-next';

const props = withDefaults(
  defineProps<{
    modelValue: string[];
    label: string;
    placeholder?: string;
    addButtonText?: string;
    required?: boolean;
    error?: string;
  }>(),
  {
    placeholder: 'Add item...',
    addButtonText: 'Add item',
    required: false,
  }
);

const emit = defineEmits<{
  (e: 'update:modelValue', value: string[]): void;
}>();

const newItemText = ref('');

const addItem = () => {
  const text = newItemText.value.trim();
  if (text) {
    const updated = [...props.modelValue, text];
    emit('update:modelValue', updated);
    newItemText.value = '';
  }
};

const handleKeyDown = (e: KeyboardEvent) => {
  if (e.key === 'Enter') {
    e.preventDefault();
    addItem();
  }
};

const updateItem = (index: number, val: string) => {
  const updated = [...props.modelValue];
  updated[index] = val;
  emit('update:modelValue', updated);
};

const removeItem = (index: number) => {
  const updated = props.modelValue.filter((_, i) => i !== index);
  emit('update:modelValue', updated);
};
</script>

<template>
  <div class="space-y-2">
    <div class="flex items-center justify-between">
      <label class="block text-sm font-semibold text-slate-800">
        {{ label }}
        <span v-if="required" class="text-rose-500">*</span>
      </label>
      <span class="text-xs text-slate-500 font-normal">
        {{ modelValue.length }} item(s)
      </span>
    </div>

    <!-- Items List -->
    <div class="space-y-2">
      <div
        v-for="(item, index) in modelValue"
        :key="index"
        class="flex items-center gap-2 group bg-slate-50 hover:bg-slate-100/80 p-1.5 rounded-xl border border-slate-200/80 transition-colors"
      >
        <div class="text-slate-400 pl-2 cursor-grab">
          <GripVertical class="w-4 h-4" />
        </div>
        <span class="text-xs font-semibold text-indigo-600 bg-indigo-50 px-2 py-1 rounded-md">
          #{{ index + 1 }}
        </span>
        <input
          type="text"
          :value="item"
          @input="updateItem(index, ($event.target as HTMLInputElement).value)"
          class="flex-1 bg-transparent text-sm text-slate-800 border-0 focus:ring-0 px-2 py-1 outline-hidden"
          placeholder="Edit item content..."
        />
        <button
          type="button"
          @click="removeItem(index)"
          class="p-1.5 text-slate-400 hover:text-rose-600 hover:bg-rose-50 rounded-lg transition-colors"
          title="Remove item"
        >
          <Trash2 class="w-4 h-4" />
        </button>
      </div>

      <!-- Add New Item Row -->
      <div class="flex items-center gap-2 mt-2">
        <input
          type="text"
          v-model="newItemText"
          @keydown="handleKeyDown"
          :placeholder="placeholder"
          class="flex-1 px-3.5 py-2 text-sm bg-white border border-slate-300 rounded-xl shadow-2xs focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-hidden transition-all"
        />
        <button
          type="button"
          @click="addItem"
          :disabled="!newItemText.trim()"
          class="inline-flex items-center gap-1.5 px-3.5 py-2 text-sm font-medium text-white bg-indigo-600 hover:bg-indigo-700 disabled:opacity-50 disabled:cursor-not-allowed rounded-xl shadow-2xs transition-colors shrink-0"
        >
          <Plus class="w-4 h-4" />
          {{ addButtonText }}
        </button>
      </div>
    </div>

    <!-- Error message -->
    <div v-if="error" class="flex items-center gap-1.5 text-xs text-rose-600 mt-1">
      <AlertCircle class="w-3.5 h-3.5 shrink-0" />
      <span>{{ error }}</span>
    </div>
  </div>
</template>
