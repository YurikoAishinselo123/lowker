<script setup lang="ts">
import { ref } from 'vue';
import { useRouter } from 'vue-router';
import { useAuthStore } from '../../stores/auth';
import { useToastStore } from '../../stores/toast';
import AuthLayout from '../../layouts/AuthLayout.vue';
import { User, Mail, Lock, UserPlus, AlertCircle } from 'lucide-vue-next';

const router = useRouter();
const authStore = useAuthStore();
const toastStore = useToastStore();

const name = ref('');
const email = ref('');
const password = ref('');
const password_confirmation = ref('');
const errorMessage = ref('');
const validationErrors = ref<Record<string, string[]>>({});

const handleRegister = async () => {
  errorMessage.value = '';
  validationErrors.value = {};

  if (password.value !== password_confirmation.value) {
    errorMessage.value = 'Passwords do not match.';
    return;
  }

  try {
    const res = await authStore.register({
      name: name.value,
      email: email.value,
      password: password.value,
      password_confirmation: password_confirmation.value,
    });

    if (res.success) {
      toastStore.success('Account created successfully! Welcome to Lowker.');
      router.push('/dashboard');
    }
  } catch (err: any) {
    if (err.response?.data?.errors) {
      validationErrors.value = err.response.data.errors;
    } else if (err.response?.data?.message) {
      errorMessage.value = err.response.data.message;
    } else {
      errorMessage.value = 'Registration failed. Please try again.';
    }
  }
};
</script>

<template>
  <AuthLayout>
    <template #title>Create your employer account</template>
    <template #subtitle>Start generating and managing standardized vacancies</template>

    <!-- Error Alert -->
    <div
      v-if="errorMessage"
      class="mb-6 p-3.5 bg-rose-50 border border-rose-200 rounded-xl flex items-start gap-2.5 text-rose-700 text-xs"
    >
      <AlertCircle class="w-4 h-4 shrink-0 mt-0.5" />
      <span>{{ errorMessage }}</span>
    </div>

    <form @submit.prevent="handleRegister" class="space-y-4">
      <div>
        <label for="name" class="block text-xs font-semibold uppercase tracking-wider text-slate-700 mb-1.5">
          Full Name / PIC Name
        </label>
        <div class="relative">
          <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
            <User class="w-4 h-4" />
          </div>
          <input
            id="name"
            v-model="name"
            type="text"
            required
            autocomplete="name"
            placeholder="John Doe"
            class="block w-full pl-10 pr-3.5 py-2.5 text-sm bg-slate-50/50 border border-slate-300 rounded-xl shadow-2xs focus:bg-white focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-hidden transition-all"
          />
        </div>
        <p v-if="validationErrors.name" class="text-xs text-rose-600 mt-1">
          {{ validationErrors.name[0] }}
        </p>
      </div>

      <div>
        <label for="email" class="block text-xs font-semibold uppercase tracking-wider text-slate-700 mb-1.5">
          Work Email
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
            placeholder="recruitment@company.com"
            class="block w-full pl-10 pr-3.5 py-2.5 text-sm bg-slate-50/50 border border-slate-300 rounded-xl shadow-2xs focus:bg-white focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-hidden transition-all"
          />
        </div>
        <p v-if="validationErrors.email" class="text-xs text-rose-600 mt-1">
          {{ validationErrors.email[0] }}
        </p>
      </div>

      <div>
        <label for="password" class="block text-xs font-semibold uppercase tracking-wider text-slate-700 mb-1.5">
          Password (min 8 characters)
        </label>
        <div class="relative">
          <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
            <Lock class="w-4 h-4" />
          </div>
          <input
            id="password"
            v-model="password"
            type="password"
            required
            minlength="8"
            placeholder="••••••••"
            class="block w-full pl-10 pr-3.5 py-2.5 text-sm bg-slate-50/50 border border-slate-300 rounded-xl shadow-2xs focus:bg-white focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-hidden transition-all"
          />
        </div>
        <p v-if="validationErrors.password" class="text-xs text-rose-600 mt-1">
          {{ validationErrors.password[0] }}
        </p>
      </div>

      <div>
        <label for="password_confirmation" class="block text-xs font-semibold uppercase tracking-wider text-slate-700 mb-1.5">
          Confirm Password
        </label>
        <div class="relative">
          <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
            <Lock class="w-4 h-4" />
          </div>
          <input
            id="password_confirmation"
            v-model="password_confirmation"
            type="password"
            required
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
          <UserPlus v-else class="w-4 h-4" />
          Create Account
        </button>
      </div>
    </form>

    <div class="mt-6 text-center text-xs text-slate-500">
      Already registered?
      <RouterLink to="/login" class="font-semibold text-indigo-600 hover:text-indigo-500 ml-1">
        Sign in
      </RouterLink>
    </div>
  </AuthLayout>
</template>
