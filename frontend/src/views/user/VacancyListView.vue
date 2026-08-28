<script setup lang="ts">
import { ref, onMounted, watch } from 'vue';
import { useVacancyStore } from '../../stores/vacancy';
import { useToastStore } from '../../stores/toast';
import Badge from '../../components/common/Badge.vue';
import SkeletonLoader from '../../components/common/SkeletonLoader.vue';
import EmptyState from '../../components/common/EmptyState.vue';
import Pagination from '../../components/common/Pagination.vue';
import ConfirmDialog from '../../components/common/ConfirmDialog.vue';
import { formatDate } from '../../utils/formatters';
import {
  Search,
  Plus,
  Eye,
  Edit2,
  Copy,
  Trash2,
  Calendar,
  Building2,
  FileText,
} from 'lucide-vue-next';

const vacancyStore = useVacancyStore();
const toastStore = useToastStore();

const search = ref('');
const statusFilter = ref('all');
const dateFrom = ref('');
const dateTo = ref('');
const page = ref(1);

const deleteModalOpen = ref(false);
const selectedVacancyId = ref<number | null>(null);
const deleting = ref(false);

const loadVacancies = async () => {
  await vacancyStore.fetchVacancies({
    search: search.value || undefined,
    status: statusFilter.value !== 'all' ? statusFilter.value : undefined,
    date_from: dateFrom.value || undefined,
    date_to: dateTo.value || undefined,
    page: page.value,
  });
};

onMounted(() => {
  loadVacancies();
});

let debounceTimer: any = null;
watch([search, statusFilter, dateFrom, dateTo], () => {
  clearTimeout(debounceTimer);
  debounceTimer = setTimeout(() => {
    page.value = 1;
    loadVacancies();
  }, 300);
});

const handlePageChange = (newPage: number) => {
  page.value = newPage;
  loadVacancies();
};

const handleDuplicate = async (id: number) => {
  try {
    const res = await vacancyStore.duplicateVacancy(id);
    if (res.success) {
      toastStore.success('Vacancy duplicated successfully as draft!');
      loadVacancies();
    }
  } catch (err) {
    toastStore.error('Failed to duplicate vacancy.');
  }
};

const promptDelete = (id: number) => {
  selectedVacancyId.value = id;
  deleteModalOpen.value = true;
};

const confirmDelete = async () => {
  if (!selectedVacancyId.value) return;
  deleting.value = true;
  try {
    const res = await vacancyStore.deleteVacancy(selectedVacancyId.value);
    if (res.success) {
      toastStore.success('Vacancy deleted successfully.');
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
        <h1 class="text-2xl font-bold tracking-tight text-slate-900">
          Job Vacancies
        </h1>
        <p class="text-xs text-slate-500 mt-1">
          Manage and track all generated recruitment announcements.
        </p>
      </div>

      <RouterLink
        to="/dashboard/vacancies/create"
        class="inline-flex items-center gap-2 px-4 py-2.5 text-xs font-bold text-white bg-indigo-600 hover:bg-indigo-700 rounded-xl shadow-xs transition-colors shrink-0"
      >
        <Plus class="w-4 h-4" />
        Create Vacancy
      </RouterLink>
    </div>

    <!-- Filter Bar -->
    <div class="bg-white p-4 rounded-2xl border border-slate-200/80 shadow-2xs grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3">
      <!-- Search Input -->
      <div class="relative">
        <Search class="w-4 h-4 text-slate-400 absolute left-3.5 top-3 pointer-events-none" />
        <input
          v-model="search"
          type="text"
          placeholder="Search by position or email..."
          class="w-full pl-10 pr-3.5 py-2 text-xs bg-slate-50/50 border border-slate-200 rounded-xl focus:bg-white focus:ring-2 focus:ring-indigo-500 outline-hidden"
        />
      </div>

      <!-- Status Filter -->
      <div class="relative">
        <select
          v-model="statusFilter"
          class="w-full px-3.5 py-2 text-xs bg-slate-50/50 border border-slate-200 rounded-xl focus:bg-white focus:ring-2 focus:ring-indigo-500 outline-hidden"
        >
          <option value="all">All Statuses</option>
          <option value="published">Published</option>
          <option value="draft">Draft</option>
          <option value="closed">Closed</option>
          <option value="archived">Archived</option>
        </select>
      </div>

      <!-- Date From -->
      <div>
        <input
          v-model="dateFrom"
          type="date"
          placeholder="Deadline from"
          class="w-full px-3.5 py-2 text-xs bg-slate-50/50 border border-slate-200 rounded-xl focus:bg-white outline-hidden"
        />
      </div>

      <!-- Date To -->
      <div>
        <input
          v-model="dateTo"
          type="date"
          placeholder="Deadline to"
          class="w-full px-3.5 py-2 text-xs bg-slate-50/50 border border-slate-200 rounded-xl focus:bg-white outline-hidden"
        />
      </div>
    </div>

    <!-- Loading Shimmer -->
    <div v-if="vacancyStore.loading" class="bg-white rounded-2xl border border-slate-200/80 p-6">
      <SkeletonLoader type="table" />
    </div>

    <!-- Empty State -->
    <EmptyState
      v-else-if="vacancyStore.vacancies.length === 0"
      title="No job vacancies found"
      description="You haven't created any job vacancies matching the filters."
      action-text="Create First Vacancy"
      action-route="/dashboard/vacancies/create"
    />

    <!-- Main Table (Desktop) / Cards (Mobile) -->
    <div v-else class="bg-white rounded-2xl border border-slate-200/80 shadow-2xs overflow-hidden">
      <!-- Desktop Table -->
      <div class="hidden md:block overflow-x-auto">
        <table class="w-full text-left border-collapse">
          <thead>
            <tr class="bg-slate-50/80 border-b border-slate-200/80 text-[11px] font-bold uppercase tracking-wider text-slate-500">
              <th class="px-6 py-3.5">Position</th>
              <th class="px-6 py-3.5">Company</th>
              <th class="px-6 py-3.5">Deadline</th>
              <th class="px-6 py-3.5">Status</th>
              <th class="px-6 py-3.5">Created Date</th>
              <th class="px-6 py-3.5 text-right">Actions</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-slate-100 text-xs">
            <tr
              v-for="v in vacancyStore.vacancies"
              :key="v.id"
              class="hover:bg-slate-50/80 transition-colors"
            >
              <td class="px-6 py-4 font-semibold text-slate-900">
                <RouterLink
                  :to="`/dashboard/vacancies/${v.id}`"
                  class="hover:text-indigo-600 flex items-center gap-2"
                >
                  <FileText class="w-4 h-4 text-indigo-500 shrink-0" />
                  {{ v.position }}
                </RouterLink>
              </td>

              <td class="px-6 py-4 text-slate-600">
                <div class="flex items-center gap-1.5">
                  <Building2 class="w-3.5 h-3.5 text-slate-400" />
                  <span>{{ v.company?.company_name || '-' }}</span>
                </div>
              </td>

              <td class="px-6 py-4 text-slate-600 font-medium">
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
                    :to="`/dashboard/vacancies/${v.id}`"
                    class="p-1.5 text-slate-500 hover:text-indigo-600 hover:bg-indigo-50 rounded-lg transition-colors"
                    title="View Announcement"
                  >
                    <Eye class="w-4 h-4" />
                  </RouterLink>

                  <RouterLink
                    :to="`/dashboard/vacancies/${v.id}/edit`"
                    class="p-1.5 text-slate-500 hover:text-indigo-600 hover:bg-indigo-50 rounded-lg transition-colors"
                    title="Edit Vacancy"
                  >
                    <Edit2 class="w-4 h-4" />
                  </RouterLink>

                  <button
                    type="button"
                    @click="handleDuplicate(v.id)"
                    class="p-1.5 text-slate-500 hover:text-indigo-600 hover:bg-indigo-50 rounded-lg transition-colors"
                    title="Duplicate"
                  >
                    <Copy class="w-4 h-4" />
                  </button>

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

      <!-- Mobile Cards -->
      <div class="md:hidden divide-y divide-slate-100">
        <div
          v-for="v in vacancyStore.vacancies"
          :key="v.id"
          class="p-4 space-y-3"
        >
          <div class="flex items-start justify-between gap-2">
            <RouterLink
              :to="`/dashboard/vacancies/${v.id}`"
              class="font-bold text-sm text-slate-900 hover:text-indigo-600"
            >
              {{ v.position }}
            </RouterLink>
            <Badge :status="v.status" size="sm" />
          </div>

          <div class="text-xs text-slate-500 space-y-1">
            <p class="flex items-center gap-1.5">
              <Building2 class="w-3.5 h-3.5 text-slate-400" />
              {{ v.company?.company_name || '-' }}
            </p>
            <p class="flex items-center gap-1.5">
              <Calendar class="w-3.5 h-3.5 text-slate-400" />
              Deadline: {{ formatDate(v.application_deadline) }}
            </p>
          </div>

          <div class="flex items-center justify-end gap-2 pt-2 border-t border-slate-100">
            <RouterLink
              :to="`/dashboard/vacancies/${v.id}`"
              class="p-2 text-xs font-semibold text-slate-700 bg-slate-100 hover:bg-slate-200 rounded-lg flex items-center gap-1"
            >
              <Eye class="w-3.5 h-3.5" /> View
            </RouterLink>
            <RouterLink
              :to="`/dashboard/vacancies/${v.id}/edit`"
              class="p-2 text-xs font-semibold text-indigo-700 bg-indigo-50 hover:bg-indigo-100 rounded-lg flex items-center gap-1"
            >
              <Edit2 class="w-3.5 h-3.5" /> Edit
            </RouterLink>
            <button
              type="button"
              @click="handleDuplicate(v.id)"
              class="p-2 text-xs font-semibold text-slate-700 bg-slate-100 rounded-lg"
            >
              <Copy class="w-3.5 h-3.5" />
            </button>
            <button
              type="button"
              @click="promptDelete(v.id)"
              class="p-2 text-xs font-semibold text-rose-700 bg-rose-50 rounded-lg"
            >
              <Trash2 class="w-3.5 h-3.5" />
            </button>
          </div>
        </div>
      </div>

      <!-- Pagination -->
      <Pagination
        :current-page="vacancyStore.meta.current_page"
        :last-page="vacancyStore.meta.last_page"
        :total="vacancyStore.meta.total"
        @page-change="handlePageChange"
      />
    </div>

    <!-- Confirm Delete Modal -->
    <ConfirmDialog
      :model-value="deleteModalOpen"
      title="Delete Job Vacancy"
      message="Are you sure you want to delete this job vacancy? This action cannot be undone."
      confirm-text="Delete Vacancy"
      :danger="true"
      :loading="deleting"
      @confirm="confirmDelete"
      @cancel="deleteModalOpen = false"
      @update:model-value="deleteModalOpen = $event"
    />
  </div>
</template>
