<script setup lang="ts">
import { Briefcase } from 'lucide-vue-next';
import ToastContainer from '../components/common/ToastContainer.vue';
</script>

<template>
  <div class="min-h-screen bg-slate-50 flex flex-col justify-center py-12 sm:px-6 lg:px-8 relative overflow-hidden">
    <!-- Subtle Background Accents -->
    <div class="absolute -top-40 -right-40 w-96 h-96 bg-indigo-100/60 rounded-full blur-3xl pointer-events-none" />
    <div class="absolute -bottom-40 -left-40 w-96 h-96 bg-sky-100/60 rounded-full blur-3xl pointer-events-none" />

    <div class="sm:mx-auto sm:w-full sm:max-w-md relative z-10">
      <div class="flex justify-center">
        <RouterLink to="/" class="flex items-center gap-3">
          <div class="w-12 h-12 rounded-2xl bg-indigo-600 flex items-center justify-center text-white shadow-lg shadow-indigo-200">
            <Briefcase class="w-7 h-7" />
          </div>
        </RouterLink>
      </div>
      <h2 class="mt-4 text-center text-2xl font-bold tracking-tight text-slate-900">
        <slot name="title">Lowker Management System</slot>
      </h2>
      <p class="mt-1 text-center text-sm text-slate-500">
        <slot name="subtitle">Standardized Vacancy Generation & Recruitment Platform</slot>
      </p>
    </div>

    <div class="mt-8 sm:mx-auto sm:w-full sm:max-w-md relative z-10 px-4 sm:px-0">
      <div class="bg-white py-8 px-6 sm:px-10 shadow-xl shadow-slate-200/50 rounded-3xl border border-slate-100">
        <slot />
      </div>

      <div class="mt-6 text-center text-xs text-slate-400">
        &copy; 2026 Lowker Platform. All rights reserved.
      </div>
    </div>

    <ToastContainer />
  </div>
</template>
