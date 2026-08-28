<script setup lang="ts">
import { ref, onMounted, watch } from 'vue';
import { adminApi } from '../../api/admin';
import { useToastStore } from '../../stores/toast';
import type { User } from '../../types';
import Badge from '../../components/common/Badge.vue';
import SkeletonLoader from '../../components/common/SkeletonLoader.vue';
import EmptyState from '../../components/common/EmptyState.vue';
import Pagination from '../../components/common/Pagination.vue';
import { formatDate } from '../../utils/formatters';
import {
  Users,
  Search,
  Building2,
  CheckCircle,
  XCircle,
} from 'lucide-vue-next';

const toastStore = useToastStore();

const users = ref<User[]>([]);
const loading = ref(true);
const search = ref('');
const roleFilter = ref('all');
const statusFilter = ref('all');
const page = ref(1);
const meta = ref({ current_page: 1, last_page: 1, total: 0 });

const loadUsers = async () => {
  loading.value = true;
  try {
    const res = await adminApi.getUsers({
      search: search.value || undefined,
      role: roleFilter.value !== 'all' ? roleFilter.value : undefined,
      status: statusFilter.value !== 'all' ? statusFilter.value : undefined,
      page: page.value,
    });
    if (res.success && res.data) {
      users.value = res.data;
      if (res.meta) {
        meta.value = res.meta;
      }
    }
  } finally {
    loading.value = false;
  }
};

onMounted(() => {
  loadUsers();
});

let debounceTimer: any = null;
watch([search, roleFilter, statusFilter], () => {
  clearTimeout(debounceTimer);
  debounceTimer = setTimeout(() => {
    page.value = 1;
    loadUsers();
  }, 300);
});

const handlePageChange = (p: number) => {
  page.value = p;
  loadUsers();
};

const toggleStatus = async (user: User) => {
  const newStatus = user.status === 'active' ? 'inactive' : 'active';
  try {
    const res = await adminApi.updateUserStatus(user.id, newStatus);
    if (res.success && res.data) {
      user.status = res.data.status;
      toastStore.success(`User ${user.name} is now ${newStatus}.`);
    }
  } catch (err) {
    toastStore.error('Failed to update user status.');
  }
};
</script>

<template>
  <div class="space-y-6 max-w-7xl mx-auto">
    <!-- Header -->
    <div>
      <h1 class="text-2xl font-bold tracking-tight text-slate-900 flex items-center gap-2">
        <Users class="w-6 h-6 text-rose-600" />
        User Accounts Management
      </h1>
      <p class="text-xs text-slate-500 mt-1">
        Manage registered system users, review roles, and toggle account activation.
      </p>
    </div>

    <!-- Filters -->
    <div class="bg-white p-4 rounded-2xl border border-slate-200/80 shadow-2xs grid grid-cols-1 sm:grid-cols-3 gap-3">
      <div class="relative">
        <Search class="w-4 h-4 text-slate-400 absolute left-3.5 top-3 pointer-events-none" />
        <input
          v-model="search"
          type="text"
          placeholder="Search by name or email..."
          class="w-full pl-10 pr-3.5 py-2 text-xs bg-slate-50/50 border border-slate-200 rounded-xl focus:bg-white focus:ring-2 focus:ring-rose-500 outline-hidden"
        />
      </div>

      <div>
        <select
          v-model="roleFilter"
          class="w-full px-3.5 py-2 text-xs bg-slate-50/50 border border-slate-200 rounded-xl focus:bg-white outline-hidden"
        >
          <option value="all">All Roles</option>
          <option value="user">User (Employer)</option>
          <option value="admin">Administrator</option>
        </select>
      </div>

      <div>
        <select
          v-model="statusFilter"
          class="w-full px-3.5 py-2 text-xs bg-slate-50/50 border border-slate-200 rounded-xl focus:bg-white outline-hidden"
        >
          <option value="all">All Statuses</option>
          <option value="active">Active</option>
          <option value="inactive">Inactive</option>
        </select>
      </div>
    </div>

    <!-- Loading -->
    <div v-if="loading" class="bg-white rounded-2xl border border-slate-200/80 p-6">
      <SkeletonLoader type="table" />
    </div>

    <!-- Empty State -->
    <EmptyState
      v-else-if="users.length === 0"
      title="No users found"
      description="No user accounts matched your search criteria."
    />

    <!-- Table -->
    <div v-else class="bg-white rounded-2xl border border-slate-200/80 shadow-2xs overflow-hidden">
      <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
          <thead>
            <tr class="bg-slate-50/80 border-b border-slate-200/80 text-[11px] font-bold uppercase tracking-wider text-slate-500">
              <th class="px-6 py-3.5">User</th>
              <th class="px-6 py-3.5">Role</th>
              <th class="px-6 py-3.5">Company Affiliation</th>
              <th class="px-6 py-3.5 text-center">Vacancies</th>
              <th class="px-6 py-3.5">Status</th>
              <th class="px-6 py-3.5">Joined Date</th>
              <th class="px-6 py-3.5 text-right">Toggle Status</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-slate-100 text-xs">
            <tr
              v-for="u in users"
              :key="u.id"
              class="hover:bg-slate-50/80 transition-colors"
            >
              <td class="px-6 py-4">
                <div class="font-bold text-slate-900">{{ u.name }}</div>
                <div class="text-slate-400 text-[11px] font-mono">{{ u.email }}</div>
              </td>

              <td class="px-6 py-4">
                <Badge :status="u.role" size="sm" />
              </td>

              <td class="px-6 py-4 text-slate-600">
                <div v-if="u.company" class="flex items-center gap-1.5 font-medium text-slate-800">
                  <Building2 class="w-3.5 h-3.5 text-slate-400" />
                  {{ u.company.company_name }}
                </div>
                <span v-else class="text-slate-400 italic">No company yet</span>
              </td>

              <td class="px-6 py-4 text-center">
                <span class="font-bold text-indigo-700 bg-indigo-50 px-2 py-0.5 rounded-full">
                  {{ u.job_vacancies_count ?? 0 }}
                </span>
              </td>

              <td class="px-6 py-4">
                <Badge :status="u.status" size="sm" />
              </td>

              <td class="px-6 py-4 text-slate-400">
                {{ formatDate(u.created_at) }}
              </td>

              <td class="px-6 py-4 text-right">
                <button
                  type="button"
                  @click="toggleStatus(u)"
                  :class="[
                    'px-3 py-1 text-xs font-semibold rounded-lg transition-colors inline-flex items-center gap-1',
                    u.status === 'active'
                      ? 'bg-rose-50 text-rose-700 hover:bg-rose-100'
                      : 'bg-emerald-50 text-emerald-700 hover:bg-emerald-100',
                  ]"
                >
                  <XCircle v-if="u.status === 'active'" class="w-3.5 h-3.5" />
                  <CheckCircle v-else class="w-3.5 h-3.5" />
                  {{ u.status === 'active' ? 'Deactivate' : 'Activate' }}
                </button>
              </td>
            </tr>
          </tbody>
        </table>
      </div>

      <Pagination
        :current-page="meta.current_page"
        :last-page="meta.last_page"
        :total="meta.total"
        @page-change="handlePageChange"
      />
    </div>
  </div>
</template>
