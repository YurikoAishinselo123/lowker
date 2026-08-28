import { defineStore } from 'pinia';
import { ref } from 'vue';

export type ToastType = 'success' | 'error' | 'info' | 'warning';

export interface ToastItem {
  id: string;
  type: ToastType;
  title?: string;
  message: string;
  duration?: number;
}

export const useToastStore = defineStore('toast', () => {
  const toasts = ref<ToastItem[]>([]);

  const addToast = (toast: Omit<ToastItem, 'id'>) => {
    const id = Math.random().toString(36).substring(2, 9);
    const item: ToastItem = {
      id,
      duration: 4000,
      ...toast,
    };

    toasts.value.push(item);

    if (item.duration && item.duration > 0) {
      setTimeout(() => {
        removeToast(id);
      }, item.duration);
    }
  };

  const success = (message: string, title: string = 'Success') => {
    addToast({ type: 'success', title, message });
  };

  const error = (message: string, title: string = 'Error') => {
    addToast({ type: 'error', title, message });
  };

  const info = (message: string, title: string = 'Info') => {
    addToast({ type: 'info', title, message });
  };

  const warning = (message: string, title: string = 'Warning') => {
    addToast({ type: 'warning', title, message });
  };

  const removeToast = (id: string) => {
    toasts.value = toasts.value.filter((t) => t.id !== id);
  };

  return {
    toasts,
    addToast,
    removeToast,
    success,
    error,
    info,
    warning,
  };
});
