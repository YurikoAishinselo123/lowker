import { defineStore } from 'pinia';
import { ref, computed } from 'vue';
import { authApi } from '../api/auth';
import type { User } from '../types';

export const useAuthStore = defineStore('auth', () => {
  const user = ref<User | null>(
    localStorage.getItem('auth_user')
      ? JSON.parse(localStorage.getItem('auth_user') as string)
      : null
  );
  const token = ref<string | null>(localStorage.getItem('auth_token'));
  const loading = ref(false);

  const isAuthenticated = computed(() => !!token.value && !!user.value);
  const isAdmin = computed(() => user.value?.role === 'admin');
  const isUser = computed(() => user.value?.role === 'user');

  const setAuth = (userData: User, tokenValue: string) => {
    user.value = userData;
    token.value = tokenValue;
    localStorage.setItem('auth_user', JSON.stringify(userData));
    localStorage.setItem('auth_token', tokenValue);
  };

  const clearAuth = () => {
    user.value = null;
    token.value = null;
    localStorage.removeItem('auth_user');
    localStorage.removeItem('auth_token');
  };

  const login = async (credentials: { email: string; password: string }) => {
    loading.value = true;
    try {
      const res = await authApi.login(credentials);
      if (res.success && res.data) {
        setAuth(res.data.user, res.data.token);
      }
      return res;
    } finally {
      loading.value = false;
    }
  };

  const register = async (data: { name: string; email: string; password: string; password_confirmation: string }) => {
    loading.value = true;
    try {
      const res = await authApi.register(data);
      if (res.success && res.data) {
        setAuth(res.data.user, res.data.token);
      }
      return res;
    } finally {
      loading.value = false;
    }
  };

  const fetchMe = async () => {
    if (!token.value) return null;
    try {
      const res = await authApi.me();
      if (res.success && res.data) {
        user.value = res.data;
        localStorage.setItem('auth_user', JSON.stringify(res.data));
      }
      return user.value;
    } catch {
      clearAuth();
      return null;
    }
  };

  const logout = async () => {
    try {
      await authApi.logout();
    } catch (e) {
      console.error('Logout error', e);
    } finally {
      clearAuth();
    }
  };

  return {
    user,
    token,
    loading,
    isAuthenticated,
    isAdmin,
    isUser,
    login,
    register,
    fetchMe,
    logout,
    clearAuth,
    setAuth,
  };
});
