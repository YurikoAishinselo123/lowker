<script setup lang="ts">
import { ref, onMounted, watch } from 'vue';
import { adminApi } from '../../api/admin';
import { useMasterDataStore } from '../../stores/masterData';
import { useToastStore } from '../../stores/toast';
import type { Company } from '../../types';
import SkeletonLoader from '../../components/common/SkeletonLoader.vue';
import EmptyState from '../../components/common/EmptyState.vue';
import Pagination from '../../components/common/Pagination.vue';
import ConfirmDialog from '../../components/common/ConfirmDialog.vue';
import { formatDate } from '../../utils/formatters';
import {
  Building2,
  Search,
  Eye,
  Trash2,
  Phone,
  User,
  MapPin,
  FileText,
} from 'lucide-vue-next';

const masterDataStore = useMasterDataStore();
const toastStore = useToastStore();

const companies = ref<Company[]>([]);
const loading = ref(true);
const search = ref('');
const provinceId = ref<number | null>(null);
const sectorId = ref<number | null>(null);
const page = ref(1);
const meta = ref({ current_page: 1, last_page: 1, total: 0 });

const deleteModalOpen = ref(false);
const selectedCompanyId = ref<number | null>(null);
const deleting = ref(false);

const loadCompanies = async () => {
  loading.value = true;
  try {
    const res = await adminApi.getCompanies({
      search: search.value || undefined,
      province_id: provinceId.value || undefined,
      company_sector_id: sectorId.value || undefined,
      page: page.value,
    });
    if (res.success && res.data) {
      companies.value = res.data;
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
  loadCompanies();
});

let debounceTimer: any = null;
watch([search, provinceId, sectorId], () => {
  clearTimeout(debounceTimer);
  debounceTimer = setTimeout(() => {
    page.value = 1;
    loadCompanies();
  }, 300);
});

const handlePageChange = (p: number) => {
  page.value = p;
  loadCompanies();
};

const promptDelete = (id: number) => {
  selectedCompanyId.value = id;
  deleteModalOpen.value = true;
};

const confirmDelete = async () => {
  if (!selectedCompanyId.value) return;
  deleting.value = true;
  try {
    const res = await adminApi.deleteCompany(selectedCompanyId.value);
    if (res.success) {
      toastStore.success('Company deleted successfully.');
      deleteModalOpen.value = false;
      loadCompanies();
    }
  } catch (err) {
    toastStore.error('Failed to delete company.');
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
          <Building2 class="w-6 h-6 text-rose-600" />
          Company Directory & PIC Oversight
        </h1>
        <p class="text-xs text-slate-500 mt-1">
          Review all registered corporate entities, internal contacts, and vacancy metrics.
        </p>
      </div>
    </div>

    <!-- Filters -->
    <div class="bg-white p-4 rounded-2xl border border-slate-200/80 shadow-2xs grid grid-cols-1 sm:grid-cols-3 gap-3">
      <div class="relative">
        <Search class="w-4 h-4 text-slate-400 absolute left-3.5 top-3 pointer-events-none" />
        <input
          v-model="search"
          type="text"
          placeholder="Search by company, PIC name, contact..."
          class="w-full pl-10 pr-3.5 py-2 text-xs bg-slate-50/50 border border-slate-200 rounded-xl focus:bg-white focus:ring-2 focus:ring-rose-500 outline-hidden"
        />
      </div>

      <div>
        <select
          v-model="sectorId"
          class="w-full px-3.5 py-2 text-xs bg-slate-50/50 border border-slate-200 rounded-xl focus:bg-white focus:ring-2 focus:ring-rose-500 outline-hidden"
        >
          <option :value="null">All Sectors</option>
          <option v-for="s in masterDataStore.sectors" :key="s.id" :value="s.id">
            {{ s.name }}
          </option>
        </select>
      </div>

      <div>
        <select
          v-model="provinceId"
          class="w-full px-3.5 py-2 text-xs bg-slate-50/50 border border-slate-200 rounded-xl focus:bg-white focus:ring-2 focus:ring-rose-500 outline-hidden"
        >
          <option :value="null">All Provinces</option>
          <option v-for="p in masterDataStore.provinces" :key="p.id" :value="p.id">
            {{ p.name }}
          </option>
        </select>
      </div>
    </div>

    <!-- Loading -->
    <div v-if="loading" class="bg-white rounded-2xl border border-slate-200/80 p-6">
      <SkeletonLoader type="table" />
    </div>

    <!-- Empty State -->
    <EmptyState
      v-else-if="companies.length === 0"
      title="No companies found"
      description="No companies matched your search and filter criteria."
    />

    <!-- Main Companies Table -->
    <div v-else class="bg-white rounded-2xl border border-slate-200/80 shadow-2xs overflow-hidden">
      <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
          <thead>
            <tr class="bg-slate-50/80 border-b border-slate-200/80 text-[11px] font-bold uppercase tracking-wider text-slate-500">
              <th class="px-6 py-3.5">Company Name</th>
              <th class="px-6 py-3.5">Sector</th>
              <th class="px-6 py-3.5">Province</th>
              <th class="px-6 py-3.5">Internal PIC Info</th>
              <th class="px-6 py-3.5 text-center">Vacancies</th>
              <th class="px-6 py-3.5">Created Date</th>
              <th class="px-6 py-3.5 text-right">Actions</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-slate-100 text-xs">
            <tr
              v-for="c in companies"
              :key="c.id"
              class="hover:bg-slate-50/80 transition-colors"
            >
              <td class="px-6 py-4">
                <RouterLink
                  :to="`/admin/companies/${c.id}`"
                  class="font-bold text-slate-900 hover:text-rose-600 block"
                >
                  {{ c.company_name }}
                </RouterLink>
                <span class="text-slate-400 text-[11px]">{{ c.company_email }}</span>
              </td>

              <td class="px-6 py-4 text-slate-700">
                <span class="px-2 py-0.5 rounded-md bg-slate-100 font-medium">
                  {{ c.company_sector?.name || '-' }}
                </span>
              </td>

              <td class="px-6 py-4 text-slate-600">
                <div class="flex items-center gap-1.5">
                  <MapPin class="w-3.5 h-3.5 text-slate-400" />
                  {{ c.province?.name || '-' }}
                </div>
              </td>

              <td class="px-6 py-4">
                <div class="font-medium text-slate-900 flex items-center gap-1.5">
                  <User class="w-3.5 h-3.5 text-rose-500" />
                  {{ c.pic_name }} ({{ c.pic_position }})
                </div>
                <div class="text-slate-500 text-[11px] flex items-center gap-1.5 mt-0.5 font-mono">
                  <Phone class="w-3 h-3 text-slate-400" />
                  {{ c.pic_contact }}
                </div>
              </td>

              <td class="px-6 py-4 text-center">
                <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full bg-indigo-50 text-indigo-700 font-bold">
                  <FileText class="w-3 h-3" />
                  {{ c.job_vacancies_count ?? 0 }}
                </span>
              </td>

              <td class="px-6 py-4 text-slate-400">
                {{ formatDate(c.created_at) }}
              </td>

              <td class="px-6 py-4 text-right">
                <div class="inline-flex items-center gap-1">
                  <RouterLink
                    :to="`/admin/companies/${c.id}`"
                    class="p-1.5 text-slate-500 hover:text-rose-600 hover:bg-rose-50 rounded-lg transition-colors"
                    title="View Detail & Internal Info"
                  >
                    <Eye class="w-4 h-4" />
                  </RouterLink>

                  <button
                    type="button"
                    @click="promptDelete(c.id)"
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
      title="Delete Company"
      message="Are you sure you want to delete this company and all its associated vacancies? This action is irreversible."
      confirm-text="Delete Company"
      :danger="true"
      :loading="deleting"
      @confirm="confirmDelete"
      @cancel="deleteModalOpen = false"
      @update:model-value="deleteModalOpen = $event"
    />
  </div>
</template>
