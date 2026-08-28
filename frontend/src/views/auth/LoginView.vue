<script setup lang="ts">
import { ref } from 'vue';
import { useRouter } from 'vue-router';
import { useAuthStore } from '../../stores/auth';
import { useToastStore } from '../../stores/toast';
import AuthLayout from '../../layouts/AuthLayout.vue';
import { Mail, Lock, LogIn, AlertCircle } from 'lucide-vue-next';

const router = useRouter();
const authStore = useAuthStore();
const toastStore = useToastStore();

const email = ref('');
const password = ref('');
const errorMessage = ref('');

const autofill = (type: 'user' | 'admin') => {
  if (type === 'user') {
    email.value = 'user@lowker.test';
    password.value = 'password';
  } else {
    email.value = 'admin@lowker.test';
    password.value = 'password';
  }
};

const handleLogin = async () => {
  errorMessage.value = '';
  if (!email.value || !password.value) {
    errorMessage.value = 'Please enter both email and password.';
    return;
  }

  try {
    const res = await authStore.login({
      email: email.value,
      password: password.value,
    });

    if (res.success) {
      toastStore.success(`Welcome back, ${res.data.user.name}!`);
      if (res.data.user.role === 'admin') {
        router.push('/admin/dashboard');
      } else {
        router.push('/dashboard');
      }
    }
  } catch (err: any) {
    if (err.response?.data?.errors?.email) {
      errorMessage.value = err.response.data.errors.email[0];
    } else if (err.response?.data?.message) {
      errorMessage.value = err.response.data.message;
    } else {
      errorMessage.value = 'Failed to sign in. Please check your credentials.';
    }
  }
};
</script>

<template>
  <AuthLayout>
    <template #title>Sign in to your account</template>
    <template #subtitle>Manage your vacancies and company profile</template>

    <!-- Quick fill buttons for testing -->
    <div class="mb-6 p-3 bg-slate-50 rounded-2xl border border-slate-200/80">
      <p class="text-xs font-semibold text-slate-500 mb-2 text-center">Quick Demo Autofill:</p>
      <div class="flex gap-2">
        <button
          type="button"
          @click="autofill('user')"
          class="flex-1 py-1.5 px-3 bg-indigo-50 hover:bg-indigo-100 text-indigo-700 text-xs font-semibold rounded-xl transition-colors border border-indigo-100"
        >
          Employer Demo
        </button>
        <button
          type="button"
          @click="autofill('admin')"
          class="flex-1 py-1.5 px-3 bg-rose-50 hover:bg-rose-100 text-rose-700 text-xs font-semibold rounded-xl transition-colors border border-rose-100"
        >
          Admin Demo
        </button>
      </div>
    </div>

    <!-- Error Alert -->
    <div
      v-if="errorMessage"
      class="mb-6 p-3.5 bg-rose-50 border border-rose-200 rounded-xl flex items-start gap-2.5 text-rose-700 text-xs"
    >
      <AlertCircle class="w-4 h-4 shrink-0 mt-0.5" />
      <span>{{ errorMessage }}</span>
    </div>

    <form @submit.prevent="handleLogin" class="space-y-4">
      <div>
        <label for="email" class="block text-xs font-semibold uppercase tracking-wider text-slate-700 mb-1.5">
          Email Address
        </label>
        <div class="relative">
          <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
            <Mail class="w-4 h-4" />
          </div>
          <input
            id="email"
            v-model="email"
            type="email"
            required
            autocomplete="email"
            placeholder="you@company.com"
            class="block w-full pl-10 pr-3.5 py-2.5 text-sm bg-slate-50/50 border border-slate-300 rounded-xl shadow-2xs focus:bg-white focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-hidden transition-all"
          />
        </div>
      </div>

      <div>
        <div class="flex items-center justify-between mb-1.5">
          <label for="password" class="block text-xs font-semibold uppercase tracking-wider text-slate-700">
            Password
          </label>
          <RouterLink
            to="/forgot-password"
            class="text-xs font-semibold text-indigo-600 hover:text-indigo-500"
          >
            Forgot password?
          </RouterLink>
        </div>
        <div class="relative">
          <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
            <Lock class="w-4 h-4" />
          </div>
          <input
            id="password"
            v-model="password"
            type="password"
            required
            autocomplete="current-password"
            placeholder="••••••••"
            class="block w-full pl-10 pr-3.5 py-2.5 text-sm bg-slate-50/50 border border-slate-300 rounded-xl shadow-2xs focus:bg-white focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-hidden transition-all"
          />
        </div>
      </div>

      <div class="pt-2">
        <button
          type="submit"
          :disabled="authStore.loading"
          class="w-full flex items-center justify-center gap-2 py-3 px-4 rounded-xl text-sm font-semibold text-white bg-indigo-600 hover:bg-indigo-700 disabled:opacity-60 shadow-md shadow-indigo-200 transition-all"
        >
          <span
            v-if="authStore.loading"
            class="w-4 h-4 border-2 border-white border-t-transparent rounded-full animate-spin"
          />
          <LogIn v-else class="w-4 h-4" />
          Sign In
        </button>
      </div>
    </form>

    <div class="mt-6 text-center text-xs text-slate-500">
      Don't have an account?
      <RouterLink to="/register" class="font-semibold text-indigo-600 hover:text-indigo-500 ml-1">
        Register here
      </RouterLink>
    </div>
  </AuthLayout>
</template>
