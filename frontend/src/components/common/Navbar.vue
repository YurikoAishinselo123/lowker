<script setup lang="ts">
import { ref } from 'vue';
import { useRouter } from 'vue-router';
import { useAuthStore } from '../../stores/auth';
import { useToastStore } from '../../stores/toast';
import {
  Menu,
  LogOut,
  Building2,
  Briefcase,
  ChevronDown,
  Sparkles,
} from 'lucide-vue-next';
import Badge from './Badge.vue';

defineProps<{
  isAdminSection?: boolean;
}>();

const emit = defineEmits<{
  (e: 'toggle-sidebar'): void;
}>();

const authStore = useAuthStore();
const toastStore = useToastStore();
const router = useRouter();
const dropdownOpen = ref(false);

const handleLogout = async () => {
  dropdownOpen.value = false;
  await authStore.logout();
  toastStore.success('Successfully logged out.');
  router.push('/login');
};
</script>

<template>
  <header class="h-16 bg-white border-b border-slate-200/80 sticky top-0 z-30 flex items-center justify-between px-4 sm:px-6">
    <div class="flex items-center gap-3">
      <button
        type="button"
        @click="$emit('toggle-sidebar')"
        class="lg:hidden p-2 text-slate-500 hover:text-slate-700 hover:bg-slate-100 rounded-xl transition-colors"
        aria-label="Toggle navigation"
      >
        <Menu class="w-5 h-5" />
      </button>

      <!-- Logo link -->
      <RouterLink to="/" class="flex items-center gap-2.5">
        <div class="w-9 h-9 rounded-xl bg-indigo-600 flex items-center justify-center text-white shadow-sm shadow-indigo-200">
          <Briefcase class="w-5 h-5" />
        </div>
        <div class="flex flex-col">
          <span class="text-base font-bold tracking-tight text-slate-900 leading-none">
            Lowker
          </span>
          <span class="text-[10px] font-medium text-slate-400 leading-none mt-1">
            Vacancy Hub
          </span>
        </div>
      </RouterLink>

      <span
        v-if="isAdminSection"
        class="hidden sm:inline-block ml-3 px-2.5 py-0.5 text-xs font-semibold bg-rose-50 text-rose-700 rounded-md ring-1 ring-rose-600/20"
      >
        Admin Workspace
      </span>
    </div>

    <!-- Right User Controls -->
    <div class="flex items-center gap-3">
      <RouterLink
        v-if="!isAdminSection && authStore.isUser"
        to="/dashboard/vacancies/create"
        class="hidden sm:inline-flex items-center gap-1.5 px-3.5 py-1.5 text-xs font-semibold text-white bg-indigo-600 hover:bg-indigo-700 rounded-xl shadow-xs transition-colors"
      >
        <Sparkles class="w-3.5 h-3.5" />
        Create Vacancy
      </RouterLink>

      <!-- User Menu Dropdown -->
      <div class="relative">
        <button
          type="button"
          @click="dropdownOpen = !dropdownOpen"
          class="flex items-center gap-2.5 p-1.5 pl-2 text-left rounded-xl hover:bg-slate-100/80 transition-colors"
        >
          <div class="w-8 h-8 rounded-full bg-slate-100 border border-slate-200 flex items-center justify-center text-slate-700 font-semibold text-xs">
            {{ authStore.user?.name ? authStore.user.name.charAt(0).toUpperCase() : 'U' }}
          </div>
          <div class="hidden md:block text-left">
            <p class="text-xs font-semibold text-slate-900 leading-tight">
              {{ authStore.user?.name || 'User' }}
            </p>
            <p class="text-[11px] text-slate-500 leading-tight">
              {{ authStore.user?.email || '' }}
            </p>
          </div>
          <ChevronDown class="w-4 h-4 text-slate-400" />
        </button>

        <!-- Dropdown Menu -->
        <Transition
          enter-active-class="transition ease-out duration-100"
          enter-from-class="transform opacity-0 scale-95"
          enter-to-class="transform opacity-100 scale-100"
          leave-active-class="transition ease-in duration-75"
          leave-from-class="transform opacity-100 scale-100"
          leave-to-class="transform opacity-0 scale-95"
        >
          <div
            v-if="dropdownOpen"
            class="absolute right-0 mt-2 w-56 bg-white rounded-2xl shadow-xl border border-slate-100 py-2 z-50 divide-y divide-slate-100"
            @click="dropdownOpen = false"
          >
            <div class="px-4 py-2">
              <p class="text-xs text-slate-400">Signed in as</p>
              <p class="text-xs font-semibold text-slate-900 truncate mt-0.5">
                {{ authStore.user?.email }}
              </p>
              <div class="mt-1.5">
                <Badge :status="authStore.user?.role" size="sm">
                  {{ authStore.user?.role }}
                </Badge>
              </div>
            </div>

            <div class="py-1">
              <template v-if="authStore.isAdmin">
                <RouterLink
                  to="/admin/dashboard"
                  class="flex items-center gap-2 px-4 py-2 text-xs font-medium text-slate-700 hover:bg-slate-50 hover:text-indigo-600"
                >
                  <Building2 class="w-4 h-4 text-slate-400" />
                  Admin Dashboard
                </RouterLink>
                <RouterLink
                  to="/dashboard"
                  class="flex items-center gap-2 px-4 py-2 text-xs font-medium text-slate-700 hover:bg-slate-50 hover:text-indigo-600"
                >
                  <Briefcase class="w-4 h-4 text-slate-400" />
                  User View
                </RouterLink>
              </template>

              <template v-else>
                <RouterLink
                  to="/dashboard"
                  class="flex items-center gap-2 px-4 py-2 text-xs font-medium text-slate-700 hover:bg-slate-50 hover:text-indigo-600"
                >
                  <Briefcase class="w-4 h-4 text-slate-400" />
                  Dashboard
                </RouterLink>
                <RouterLink
                  to="/dashboard/company"
                  class="flex items-center gap-2 px-4 py-2 text-xs font-medium text-slate-700 hover:bg-slate-50 hover:text-indigo-600"
                >
                  <Building2 class="w-4 h-4 text-slate-400" />
                  Company Profile
                </RouterLink>
              </template>
            </div>

            <div class="py-1">
              <button
                type="button"
                @click="handleLogout"
                class="flex w-full items-center gap-2 px-4 py-2 text-xs font-medium text-rose-600 hover:bg-rose-50 transition-colors"
              >
                <LogOut class="w-4 h-4" />
                Sign Out
              </button>
            </div>
          </div>
        </Transition>
      </div>
    </div>
  </header>
</template>
