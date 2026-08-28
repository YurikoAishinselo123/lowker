<script setup lang="ts">
import { ref } from 'vue';
import { useRouter } from 'vue-router';
import { authApi } from '../../api/auth';
import { useToastStore } from '../../stores/toast';
import AuthLayout from '../../layouts/AuthLayout.vue';
import { Mail, KeyRound, AlertCircle, ArrowLeft } from 'lucide-vue-next';

const router = useRouter();
const toastStore = useToastStore();

const email = ref('');
const loading = ref(false);
const errorMessage = ref('');
const resetToken = ref<string | null>(null);

const handleForgotPassword = async () => {
  errorMessage.value = '';
  if (!email.value) return;

  loading.value = true;
  try {
    const res = await authApi.forgotPassword(email.value);
    if (res.success && res.data) {
      resetToken.value = res.data.token;
      toastStore.success('Password reset token generated.');
    }
  } catch (err: any) {
    if (err.response?.data?.message) {
      errorMessage.value = err.response.data.message;
    } else {
      errorMessage.value = 'Failed to generate reset request.';
    }
  } finally {
    loading.value = false;
  }
};

const goToReset = () => {
  router.push({
    path: '/reset-password',
    query: {
      email: email.value,
      token: resetToken.value || '',
    },
  });
};
</script>

<template>
  <AuthLayout>
    <template #title>Reset Password</template>
    <template #subtitle>Enter your email address to receive reset instructions</template>

    <div
      v-if="errorMessage"
      class="mb-6 p-3.5 bg-rose-50 border border-rose-200 rounded-xl flex items-start gap-2.5 text-rose-700 text-xs"
    >
      <AlertCircle class="w-4 h-4 shrink-0 mt-0.5" />
      <span>{{ errorMessage }}</span>
    </div>

    <div v-if="resetToken" class="space-y-4">
      <div class="p-4 bg-emerald-50 border border-emerald-200 rounded-2xl text-emerald-800 text-xs space-y-2">
        <p class="font-bold">Reset Token Generated:</p>
        <div class="p-2 bg-white rounded-lg border border-emerald-200 font-mono text-[11px] break-all select-all">
          {{ resetToken }}
        </div>
        <p class="text-emerald-700">Click below to proceed to the password reset form.</p>
      </div>

      <button
        type="button"
        @click="goToReset"
        class="w-full flex items-center justify-center gap-2 py-3 px-4 rounded-xl text-sm font-semibold text-white bg-indigo-600 hover:bg-indigo-700 shadow-md shadow-indigo-200 transition-all"
      >
        <KeyRound class="w-4 h-4" />
        Set New Password
      </button>
    </div>

    <form v-else @submit.prevent="handleForgotPassword" class="space-y-4">
      <div>
        <label for="email" class="block text-xs font-semibold uppercase tracking-wider text-slate-700 mb-1.5">
          Registered Email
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
            placeholder="you@company.com"
            class="block w-full pl-10 pr-3.5 py-2.5 text-sm bg-slate-50/50 border border-slate-300 rounded-xl shadow-2xs focus:bg-white focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-hidden transition-all"
          />
        </div>
      </div>

      <div class="pt-2">
        <button
          type="submit"
          :disabled="loading"
          class="w-full flex items-center justify-center gap-2 py-3 px-4 rounded-xl text-sm font-semibold text-white bg-indigo-600 hover:bg-indigo-700 disabled:opacity-60 shadow-md shadow-indigo-200 transition-all"
        >
          <span
            v-if="loading"
            class="w-4 h-4 border-2 border-white border-t-transparent rounded-full animate-spin"
          />
          <KeyRound v-else class="w-4 h-4" />
          Request Reset Token
        </button>
      </div>
    </form>

    <div class="mt-6 text-center text-xs">
      <RouterLink
        to="/login"
        class="inline-flex items-center gap-1 font-semibold text-indigo-600 hover:text-indigo-500"
      >
        <ArrowLeft class="w-3.5 h-3.5" />
        Back to Sign In
      </RouterLink>
    </div>
  </AuthLayout>
</template>
