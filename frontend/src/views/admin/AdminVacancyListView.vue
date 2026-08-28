<script setup lang="ts">
import { ref, onMounted, watch } from 'vue';
import { adminApi } from '../../api/admin';
import { useMasterDataStore } from '../../stores/masterData';
import { useToastStore } from '../../stores/toast';
import type { JobVacancy } from '../../types';
import Badge from '../../components/common/Badge.vue';
import SkeletonLoader from '../../components/common/SkeletonLoader.vue';
import EmptyState from '../../components/common/EmptyState.vue';
import Pagination from '../../components/common/Pagination.vue';
import ConfirmDialog from '../../components/common/ConfirmDialog.vue';
import { formatDate } from '../../utils/formatters';
import {
  FileText,
  Search,
  Building2,
  Calendar,
  Eye,
  Trash2,
} from 'lucide-vue-next';

const masterDataStore = useMasterDataStore();
const toastStore = useToastStore();

const vacancies = ref<JobVacancy[]>([]);
const loading = ref(true);
const search = ref('');
const status = ref('all');
const sectorId = ref<number | null>(null);
const provinceId = ref<number | null>(null);
const deadlineFrom = ref('');
const deadlineTo = ref('');
const page = ref(1);
const meta = ref({ current_page: 1, last_page: 1, total: 0 });

const deleteModalOpen = ref(false);
const selectedVacancyId = ref<number | null>(null);
const deleting = ref(false);

const loadVacancies = async () => {
  loading.value = true;
  try {
    const res = await adminApi.getVacancies({
      search: search.value || undefined,
      status: status.value !== 'all' ? status.value : undefined,
      company_sector_id: sectorId.value || undefined,
      province_id: provinceId.value || undefined,
      deadline_from: deadlineFrom.value || undefined,
      deadline_to: deadlineTo.value || undefined,
      page: page.value,
    });
    if (res.success && res.data) {
      vacancies.value = res.data;
      if (res.meta) {
        meta.value = res.meta;
      }
    }
  } finally {
    loading.value = false;
  }
};

onMounted(async () => {
  await masterDataStore.init();
  loadVacancies();
});

let debounceTimer: any = null;
watch([search, status, sectorId, provinceId, deadlineFrom, deadlineTo], () => {
  clearTimeout(debounceTimer);
  debounceTimer = setTimeout(() => {
    page.value = 1;
    loadVacancies();
  }, 300);
});

const handlePageChange = (p: number) => {
  page.value = p;
  loadVacancies();
};

const promptDelete = (id: number) => {
  selectedVacancyId.value = id;
  deleteModalOpen.value = true;
};

const confirmDelete = async () => {
  if (!selectedVacancyId.value) return;
  deleting.value = true;
  try {
    const res = await adminApi.deleteVacancy(selectedVacancyId.value);
    if (res.success) {
      toastStore.success('Vacancy deleted successfully by admin.');
      deleteModalOpen.value = false;
      loadVacancies();
    }
  } catch (err) {
    toastStore.error('Failed to delete vacancy.');
  } finally {
    deleting.value = false;
  }
};
</script>

<template>
  <div class="space-y-6 max-w-7xl mx-auto">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
      <div>
        <h1 class="text-2xl font-bold tracking-tight text-slate-900 flex items-center gap-2">
          <FileText class="w-6 h-6 text-rose-600" />
          Cross-Company Vacancy Moderation
        </h1>
        <p class="text-xs text-slate-500 mt-1">
          Review, inspect, filter, and moderate all generated job vacancies across companies.
        </p>
      </div>
    </div>

    <!-- Filter Bar -->
    <div class="bg-white p-4 rounded-2xl border border-slate-200/80 shadow-2xs grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-6 gap-3">
      <!-- Search Input -->
      <div class="relative lg:col-span-2">
        <Search class="w-4 h-4 text-slate-400 absolute left-3.5 top-3 pointer-events-none" />
        <input
          v-model="search"
          type="text"
          placeholder="Search position or company..."
          class="w-full pl-10 pr-3.5 py-2 text-xs bg-slate-50/50 border border-slate-200 rounded-xl focus:bg-white focus:ring-2 focus:ring-rose-500 outline-hidden"
        />
      </div>

      <!-- Status Filter -->
      <div>
        <select
          v-model="status"
          class="w-full px-3 py-2 text-xs bg-slate-50/50 border border-slate-200 rounded-xl focus:bg-white outline-hidden"
        >
          <option value="all">All Statuses</option>
          <option value="published">Published</option>
          <option value="draft">Draft</option>
          <option value="closed">Closed</option>
          <option value="archived">Archived</option>
        </select>
      </div>

      <!-- Sector Filter -->
      <div>
        <select
          v-model="sectorId"
          class="w-full px-3 py-2 text-xs bg-slate-50/50 border border-slate-200 rounded-xl focus:bg-white outline-hidden"
        >
          <option :value="null">All Sectors</option>
          <option v-for="s in masterDataStore.sectors" :key="s.id" :value="s.id">
            {{ s.name }}
          </option>
        </select>
      </div>

      <!-- Province Filter -->
      <div>
        <select
          v-model="provinceId"
          class="w-full px-3 py-2 text-xs bg-slate-50/50 border border-slate-200 rounded-xl focus:bg-white outline-hidden"
        >
          <option :value="null">All Provinces</option>
          <option v-for="p in masterDataStore.provinces" :key="p.id" :value="p.id">
            {{ p.name }}
          </option>
        </select>
      </div>

      <!-- Deadline Range -->
      <div>
        <input
          v-model="deadlineFrom"
          type="date"
          placeholder="Deadline from"
          class="w-full px-3 py-2 text-xs bg-slate-50/50 border border-slate-200 rounded-xl focus:bg-white outline-hidden"
        />
      </div>
    </div>

    <!-- Loading -->
    <div v-if="loading" class="bg-white rounded-2xl border border-slate-200/80 p-6">
      <SkeletonLoader type="table" />
    </div>

    <!-- Empty State -->
    <EmptyState
      v-else-if="vacancies.length === 0"
      title="No vacancies found"
      description="No job vacancies matching your selected filters."
    />

    <!-- Main Table -->
    <div v-else class="bg-white rounded-2xl border border-slate-200/80 shadow-2xs overflow-hidden">
      <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
          <thead>
            <tr class="bg-slate-50/80 border-b border-slate-200/80 text-[11px] font-bold uppercase tracking-wider text-slate-500">
              <th class="px-6 py-3.5">Company</th>
              <th class="px-6 py-3.5">Position</th>
              <th class="px-6 py-3.5">Sector</th>
              <th class="px-6 py-3.5">Deadline</th>
              <th class="px-6 py-3.5">Status</th>
              <th class="px-6 py-3.5">Created Date</th>
              <th class="px-6 py-3.5 text-right">Actions</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-slate-100 text-xs">
            <tr
              v-for="v in vacancies"
              :key="v.id"
              class="hover:bg-slate-50/80 transition-colors"
            >
              <td class="px-6 py-4">
                <RouterLink
                  :to="`/admin/companies/${v.company_id}`"
                  class="font-bold text-slate-900 hover:text-rose-600 flex items-center gap-1.5"
                >
                  <Building2 class="w-3.5 h-3.5 text-slate-400" />
                  {{ v.company?.company_name || '-' }}
                </RouterLink>
                <span class="text-slate-400 text-[11px]">{{ v.company?.province?.name || '-' }}</span>
              </td>

              <td class="px-6 py-4 font-semibold text-slate-900">
                <RouterLink
                  :to="`/admin/vacancies/${v.id}`"
                  class="hover:text-rose-600"
                >
                  {{ v.position }}
                </RouterLink>
              </td>

              <td class="px-6 py-4 text-slate-600">
                <span class="px-2 py-0.5 rounded-md bg-slate-100 font-medium">
                  {{ v.company?.company_sector?.name || '-' }}
                </span>
              </td>

              <td class="px-6 py-4 font-medium text-slate-700">
                <div class="flex items-center gap-1.5">
                  <Calendar class="w-3.5 h-3.5 text-slate-400" />
                  <span>{{ formatDate(v.application_deadline) }}</span>
                </div>
              </td>

              <td class="px-6 py-4">
                <Badge :status="v.status" size="sm" />
              </td>

              <td class="px-6 py-4 text-slate-400">
                {{ formatDate(v.created_at) }}
              </td>

              <td class="px-6 py-4 text-right">
                <div class="inline-flex items-center gap-1">
                  <RouterLink
                    :to="`/admin/vacancies/${v.id}`"
                    class="p-1.5 text-slate-500 hover:text-rose-600 hover:bg-rose-50 rounded-lg transition-colors"
                    title="Inspect Vacancy"
                  >
                    <Eye class="w-4 h-4" />
                  </RouterLink>

                  <button
                    type="button"
                    @click="promptDelete(v.id)"
                    class="p-1.5 text-slate-500 hover:text-rose-600 hover:bg-rose-50 rounded-lg transition-colors"
                    title="Delete"
                  >
                    <Trash2 class="w-4 h-4" />
                  </button>
                </div>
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

    <!-- Confirm Delete Modal -->
    <ConfirmDialog
      :model-value="deleteModalOpen"
      title="Delete Vacancy Record"
      message="Are you sure you want to remove this job vacancy from the system?"
      confirm-text="Delete Record"
      :danger="true"
      :loading="deleting"
      @confirm="confirmDelete"
      @cancel="deleteModalOpen = false"
      @update:model-value="deleteModalOpen = $event"
    />
  </div>
</template>
