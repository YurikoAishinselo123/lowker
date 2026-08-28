<script setup lang="ts">
import { useRoute } from 'vue-router';
import { useAuthStore } from '../../stores/auth';
import {
  LayoutDashboard,
  Building2,
  FileText,
  PlusCircle,
  Users,
  Layers,
  ShieldAlert,
  X,
} from 'lucide-vue-next';

defineProps<{
  isAdminSection?: boolean;
  mobileOpen?: boolean;
}>();

defineEmits<{
  (e: 'close-mobile'): void;
}>();

const route = useRoute();
const authStore = useAuthStore();

const userNavItems = [
  { name: 'Dashboard', path: '/dashboard', icon: LayoutDashboard },
  { name: 'Company Profile', path: '/dashboard/company', icon: Building2 },
  { name: 'Job Vacancies', path: '/dashboard/vacancies', icon: FileText },
  { name: 'Create Vacancy', path: '/dashboard/vacancies/create', icon: PlusCircle },
];

const adminNavItems = [
  { name: 'Admin Dashboard', path: '/admin/dashboard', icon: LayoutDashboard },
  { name: 'Companies', path: '/admin/companies', icon: Building2 },
  { name: 'Job Vacancies', path: '/admin/vacancies', icon: FileText },
  { name: 'Users', path: '/admin/users', icon: Users },
  { name: 'Company Sectors', path: '/admin/sectors', icon: Layers },
];

const isActive = (path: string) => {
  if (path === '/dashboard' || path === '/admin/dashboard') {
    return route.path === path;
  }
  return route.path.startsWith(path);
};
</script>

<template>
  <!-- Desktop Sidebar -->
  <aside class="hidden lg:flex flex-col w-64 bg-white border-r border-slate-200/80 min-h-[calc(100vh-4rem)] p-4 shrink-0">
    <div class="space-y-1">
      <div class="px-3 py-2 text-[11px] font-bold uppercase tracking-wider text-slate-400">
        {{ isAdminSection ? 'Admin Console' : 'Employer Portal' }}
      </div>

      <template v-if="isAdminSection">
        <RouterLink
          v-for="item in adminNavItems"
          :key="item.path"
          :to="item.path"
          :class="[
            'flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-medium transition-all',
            isActive(item.path)
              ? 'bg-rose-50 text-rose-700 font-semibold shadow-2xs'
              : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900',
          ]"
        >
          <component :is="item.icon" class="w-4 h-4 shrink-0" />
          <span>{{ item.name }}</span>
        </RouterLink>
      </template>

      <template v-else>
        <RouterLink
          v-for="item in userNavItems"
          :key="item.path"
          :to="item.path"
          :class="[
            'flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-medium transition-all',
            isActive(item.path)
              ? 'bg-indigo-50 text-indigo-700 font-semibold shadow-2xs'
              : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900',
          ]"
        >
          <component :is="item.icon" class="w-4 h-4 shrink-0" />
          <span>{{ item.name }}</span>
        </RouterLink>
      </template>
    </div>

    <!-- Switch Switcher if Admin -->
    <div v-if="authStore.isAdmin" class="mt-auto pt-6 border-t border-slate-100">
      <div class="p-3 bg-slate-50 rounded-xl border border-slate-200/70">
        <div class="flex items-center gap-2 text-xs font-semibold text-slate-700">
          <ShieldAlert class="w-4 h-4 text-rose-500" />
          Role: System Admin
        </div>
        <p class="text-[11px] text-slate-500 mt-1">
          Switch views anytime:
        </p>
        <div class="mt-2 flex gap-1">
          <RouterLink
            to="/dashboard"
            :class="[
              'flex-1 text-center py-1 text-xs rounded-lg font-medium transition-colors',
              !isAdminSection ? 'bg-indigo-600 text-white shadow-2xs' : 'bg-white text-slate-700 hover:bg-slate-100',
            ]"
          >
            User
          </RouterLink>
          <RouterLink
            to="/admin/dashboard"
            :class="[
              'flex-1 text-center py-1 text-xs rounded-lg font-medium transition-colors',
              isAdminSection ? 'bg-rose-600 text-white shadow-2xs' : 'bg-white text-slate-700 hover:bg-slate-100',
            ]"
          >
            Admin
          </RouterLink>
        </div>
      </div>
    </div>
  </aside>

  <!-- Mobile Sidebar Drawer -->
  <Teleport to="body">
    <div
      v-if="mobileOpen"
      class="fixed inset-0 z-50 lg:hidden bg-slate-900/50 backdrop-blur-xs flex"
      @click.self="$emit('close-mobile')"
    >
      <div class="w-72 bg-white h-full p-4 flex flex-col shadow-2xl">
        <div class="flex items-center justify-between pb-4 border-b border-slate-100">
          <span class="text-sm font-bold text-slate-900">Navigation</span>
          <button
            type="button"
            @click="$emit('close-mobile')"
            class="p-1 text-slate-400 hover:text-slate-600 rounded-lg hover:bg-slate-100"
          >
            <X class="w-5 h-5" />
          </button>
        </div>

        <div class="py-4 space-y-1 overflow-y-auto flex-1">
          <template v-if="isAdminSection">
            <RouterLink
              v-for="item in adminNavItems"
              :key="item.path"
              :to="item.path"
              @click="$emit('close-mobile')"
              :class="[
                'flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-medium transition-all',
                isActive(item.path)
                  ? 'bg-rose-50 text-rose-700 font-semibold'
                  : 'text-slate-600 hover:bg-slate-50',
              ]"
            >
              <component :is="item.icon" class="w-4 h-4 shrink-0" />
              <span>{{ item.name }}</span>
            </RouterLink>
          </template>

          <template v-else>
            <RouterLink
              v-for="item in userNavItems"
              :key="item.path"
              :to="item.path"
              @click="$emit('close-mobile')"
              :class="[
                'flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-medium transition-all',
                isActive(item.path)
                  ? 'bg-indigo-50 text-indigo-700 font-semibold'
                  : 'text-slate-600 hover:bg-slate-50',
              ]"
            >
              <component :is="item.icon" class="w-4 h-4 shrink-0" />
              <span>{{ item.name }}</span>
            </RouterLink>
          </template>
        </div>

        <div v-if="authStore.isAdmin" class="pt-4 border-t border-slate-100">
          <RouterLink
            :to="isAdminSection ? '/dashboard' : '/admin/dashboard'"
            @click="$emit('close-mobile')"
            class="w-full block text-center py-2 text-xs font-semibold rounded-xl bg-slate-100 text-slate-700"
          >
            {{ isAdminSection ? 'Switch to Employer View' : 'Switch to Admin View' }}
          </RouterLink>
        </div>
      </div>
    </div>
  </Teleport>
</template>
