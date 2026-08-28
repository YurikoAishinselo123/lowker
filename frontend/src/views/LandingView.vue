<script setup lang="ts">
import { useAuthStore } from '../stores/auth';
import {
  Briefcase,
  FileCheck,
  Building2,
  Sparkles,
  ShieldCheck,
  ArrowRight,
  Lock,
} from 'lucide-vue-next';

const authStore = useAuthStore();
</script>

<template>
  <div class="min-h-screen bg-slate-50 flex flex-col selection:bg-indigo-500 selection:text-white">
    <!-- Navigation Header -->
    <header class="bg-white/80 backdrop-blur-md border-b border-slate-200/80 sticky top-0 z-40">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between">
        <div class="flex items-center gap-3">
          <div class="w-10 h-10 rounded-2xl bg-indigo-600 flex items-center justify-center text-white shadow-md shadow-indigo-200">
            <Briefcase class="w-6 h-6" />
          </div>
          <div class="flex flex-col">
            <span class="text-lg font-bold tracking-tight text-slate-900 leading-none">
              Lowker
            </span>
            <span class="text-[10px] font-medium text-slate-400 leading-none mt-1">
              Job Vacancy Hub
            </span>
          </div>
        </div>

        <div class="flex items-center gap-3">
          <template v-if="authStore.isAuthenticated">
            <RouterLink
              :to="authStore.isAdmin ? '/admin/dashboard' : '/dashboard'"
              class="inline-flex items-center gap-2 px-4 py-2 text-sm font-semibold text-white bg-indigo-600 hover:bg-indigo-700 rounded-xl shadow-xs transition-colors"
            >
              Go to {{ authStore.isAdmin ? 'Admin Console' : 'Dashboard' }}
              <ArrowRight class="w-4 h-4" />
            </RouterLink>
          </template>
          <template v-else>
            <RouterLink
              to="/login"
              class="px-4 py-2 text-sm font-semibold text-slate-700 hover:text-slate-900 transition-colors"
            >
              Sign In
            </RouterLink>
            <RouterLink
              to="/register"
              class="inline-flex items-center gap-1.5 px-4 py-2 text-sm font-semibold text-white bg-indigo-600 hover:bg-indigo-700 rounded-xl shadow-xs transition-colors"
            >
              Get Started
            </RouterLink>
          </template>
        </div>
      </div>
    </header>

    <!-- Hero Section -->
    <main class="flex-1">
      <section class="relative pt-20 pb-16 px-4 sm:px-6 lg:px-8 max-w-7xl mx-auto text-center">
        <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-indigo-50 border border-indigo-100 text-indigo-700 text-xs font-semibold mb-6">
          <Sparkles class="w-3.5 h-3.5" />
          Standardized Job Vacancy Generator & Management
        </div>

        <h1 class="text-4xl sm:text-6xl font-extrabold text-slate-900 tracking-tight max-w-4xl mx-auto leading-tight">
          Create, Standardize & Manage
          <span class="text-indigo-600 underline decoration-indigo-200 decoration-wavy underline-offset-8">Job Vacancies</span>
          Effortlessly
        </h1>

        <p class="mt-6 text-lg text-slate-600 max-w-2xl mx-auto leading-relaxed">
          Generate clean, formatted recruitment announcements with predefined templates while keeping internal company and PIC information strictly secured.
        </p>

        <!-- Quick Demo Credentials Box -->
        <div class="mt-10 max-w-xl mx-auto bg-white p-6 rounded-3xl border border-slate-200/90 shadow-xl shadow-slate-200/40 text-left">
          <h3 class="text-sm font-bold text-slate-900 flex items-center gap-2 mb-3">
            <Lock class="w-4 h-4 text-indigo-600" />
            Quick Demo Accounts (Ready to Test):
          </h3>
          <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 text-xs">
            <div class="p-3 bg-slate-50 rounded-xl border border-slate-200/70">
              <span class="font-bold text-indigo-700 block mb-1">Employer Account</span>
              <p class="text-slate-600"><strong class="text-slate-800">Email:</strong> user@lowker.test</p>
              <p class="text-slate-600"><strong class="text-slate-800">Pass:</strong> password</p>
            </div>
            <div class="p-3 bg-slate-50 rounded-xl border border-slate-200/70">
              <span class="font-bold text-rose-700 block mb-1">Admin Account</span>
              <p class="text-slate-600"><strong class="text-slate-800">Email:</strong> admin@lowker.test</p>
              <p class="text-slate-600"><strong class="text-slate-800">Pass:</strong> password</p>
            </div>
          </div>
          <div class="mt-4 flex gap-3">
            <RouterLink
              to="/login"
              class="flex-1 py-2.5 px-4 bg-indigo-600 hover:bg-indigo-700 text-white font-semibold text-center rounded-xl shadow-xs transition-colors text-sm"
            >
              Sign In to Demo
            </RouterLink>
            <RouterLink
              to="/register"
              class="flex-1 py-2.5 px-4 bg-white hover:bg-slate-50 text-slate-700 border border-slate-300 font-semibold text-center rounded-xl transition-colors text-sm"
            >
              Create New Account
            </RouterLink>
          </div>
        </div>
      </section>

      <!-- Feature Grid -->
      <section class="py-16 bg-white border-y border-slate-200/70 px-4 sm:px-6 lg:px-8">
        <div class="max-w-7xl mx-auto">
          <div class="text-center max-w-2xl mx-auto mb-12">
            <h2 class="text-2xl sm:text-3xl font-bold text-slate-900 tracking-tight">
              Designed for Speed, Security & Standardized Quality
            </h2>
            <p class="mt-2 text-slate-500 text-sm">
              Everything you need to produce standardized job vacancy postings in seconds.
            </p>
          </div>

          <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <div class="p-6 rounded-2xl bg-slate-50/70 border border-slate-200/70 hover:bg-white hover:shadow-md transition-all">
              <div class="w-12 h-12 rounded-xl bg-indigo-100 text-indigo-600 flex items-center justify-center mb-4">
                <FileCheck class="w-6 h-6" />
              </div>
              <h3 class="text-base font-bold text-slate-900">Standardized Vacancy Engine</h3>
              <p class="text-sm text-slate-600 mt-2 leading-relaxed">
                Predefined template engine transforms qualification bullets and job requirements into standardized, clean announcement markdown.
              </p>
            </div>

            <div class="p-6 rounded-2xl bg-slate-50/70 border border-slate-200/70 hover:bg-white hover:shadow-md transition-all">
              <div class="w-12 h-12 rounded-xl bg-emerald-100 text-emerald-600 flex items-center justify-center mb-4">
                <Building2 class="w-6 h-6" />
              </div>
              <h3 class="text-base font-bold text-slate-900">Reusable Company Profile</h3>
              <p class="text-sm text-slate-600 mt-2 leading-relaxed">
                Save company data once with complete Indonesian provinces and business sectors, automatically autofilling future vacancies.
              </p>
            </div>

            <div class="p-6 rounded-2xl bg-slate-50/70 border border-slate-200/70 hover:bg-white hover:shadow-md transition-all">
              <div class="w-12 h-12 rounded-xl bg-rose-100 text-rose-600 flex items-center justify-center mb-4">
                <ShieldCheck class="w-6 h-6" />
              </div>
              <h3 class="text-base font-bold text-slate-900">Private Data Isolation</h3>
              <p class="text-sm text-slate-600 mt-2 leading-relaxed">
                Internal PIC contacts, emails, and internal company metrics are strictly hidden from public announcements, accessible only to admins.
              </p>
            </div>
          </div>
        </div>
      </section>
    </main>

    <!-- Footer -->
    <footer class="bg-slate-900 text-slate-400 py-8 px-4 text-center text-xs">
      <div class="max-w-7xl mx-auto flex flex-col sm:flex-row items-center justify-between gap-4">
        <div class="flex items-center gap-2 text-white font-bold">
          <Briefcase class="w-4 h-4 text-indigo-400" />
          Lowker Recruitment System
        </div>
        <p>&copy; 2026 Lowker Platform. Vue 3 TypeScript + Laravel Sanctum.</p>
      </div>
    </footer>
  </div>
</template>
