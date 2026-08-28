<script setup lang="ts">
import { ref, onMounted } from 'vue';
import { useRoute, useRouter } from 'vue-router';
import { authApi } from '../../api/auth';
import { useToastStore } from '../../stores/toast';
import AuthLayout from '../../layouts/AuthLayout.vue';
import { Lock, KeyRound, AlertCircle, ArrowLeft } from 'lucide-vue-next';

const route = useRoute();
const router = useRouter();
const toastStore = useToastStore();

const email = ref('');
const token = ref('');
const password = ref('');
const password_confirmation = ref('');
const loading = ref(false);
const errorMessage = ref('');

onMounted(() => {
  if (route.query.email) {
    email.value = route.query.email as string;
  }
  if (route.query.token) {
    token.value = route.query.token as string;
  }
});

const handleReset = async () => {
  errorMessage.value = '';
  if (password.value !== password_confirmation.value) {
    errorMessage.value = 'Passwords do not match.';
    return;
  }

  loading.value = true;
  try {
    const res = await authApi.resetPassword({
      email: email.value,
      token: token.value,
      password: password.value,
      password_confirmation: password_confirmation.value,
    });

    if (res.success) {
      toastStore.success('Password updated successfully! Please sign in with your new password.');
      router.push('/login');
    }
  } catch (err: any) {
    if (err.response?.data?.message) {
      errorMessage.value = err.response.data.message;
    } else {
      errorMessage.value = 'Failed to reset password. Token may be invalid or expired.';
    }
  } finally {
    loading.value = false;
  }
};
</script>

<template>
  <AuthLayout>
    <template #title>Set New Password</template>
    <template #subtitle>Enter your new password to restore account access</template>

    <div
      v-if="errorMessage"
      class="mb-6 p-3.5 bg-rose-50 border border-rose-200 rounded-xl flex items-start gap-2.5 text-rose-700 text-xs"
    >
      <AlertCircle class="w-4 h-4 shrink-0 mt-0.5" />
      <span>{{ errorMessage }}</span>
    </div>

    <form @submit.prevent="handleReset" class="space-y-4">
      <div>
        <label for="email" class="block text-xs font-semibold uppercase tracking-wider text-slate-700 mb-1.5">
          Email Address
        </label>
        <input
          id="email"
          v-model="email"
          type="email"
          required
          class="block w-full px-3.5 py-2.5 text-sm bg-slate-50/50 border border-slate-300 rounded-xl shadow-2xs focus:bg-white focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-hidden transition-all"
        />
      </div>

      <div>
        <label for="token" class="block text-xs font-semibold uppercase tracking-wider text-slate-700 mb-1.5">
          Reset Token
        </label>
        <input
          id="token"
          v-model="token"
          type="text"
          required
          placeholder="Paste reset token here..."
          class="block w-full px-3.5 py-2.5 font-mono text-xs bg-slate-50/50 border border-slate-300 rounded-xl shadow-2xs focus:bg-white focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-hidden transition-all"
        />
      </div>

      <div>
        <label for="password" class="block text-xs font-semibold uppercase tracking-wider text-slate-700 mb-1.5">
          New Password (min 8 characters)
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
      </div>

      <div>
        <label for="password_confirmation" class="block text-xs font-semibold uppercase tracking-wider text-slate-700 mb-1.5">
          Confirm New Password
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
          :disabled="loading"
          class="w-full flex items-center justify-center gap-2 py-3 px-4 rounded-xl text-sm font-semibold text-white bg-indigo-600 hover:bg-indigo-700 disabled:opacity-60 shadow-md shadow-indigo-200 transition-all"
        >
          <span
            v-if="loading"
            class="w-4 h-4 border-2 border-white border-t-transparent rounded-full animate-spin"
          />
          <KeyRound v-else class="w-4 h-4" />
          Update Password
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
