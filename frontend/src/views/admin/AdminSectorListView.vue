<script setup lang="ts">
import { ref, onMounted } from 'vue';
import { adminApi } from '../../api/admin';
import { useToastStore } from '../../stores/toast';
import type { CompanySector } from '../../types';
import Modal from '../../components/common/Modal.vue';
import ConfirmDialog from '../../components/common/ConfirmDialog.vue';
import SkeletonLoader from '../../components/common/SkeletonLoader.vue';
import {
  Layers,
  Plus,
  Edit2,
  Trash2,
  Building2,
} from 'lucide-vue-next';

const toastStore = useToastStore();

const sectors = ref<CompanySector[]>([]);
const loading = ref(true);

const formModalOpen = ref(false);
const editingSector = ref<CompanySector | null>(null);
const sectorName = ref('');
const sectorStatus = ref<'active' | 'inactive'>('active');
const saving = ref(false);

const deleteModalOpen = ref(false);
const selectedSectorId = ref<number | null>(null);
const deleting = ref(false);

const loadSectors = async () => {
  loading.value = true;
  try {
    const res = await adminApi.getSectors();
    if (res.success && res.data) {
      sectors.value = res.data;
    }
  } finally {
    loading.value = false;
  }
};

onMounted(() => {
  loadSectors();
});

const openCreateModal = () => {
  editingSector.value = null;
  sectorName.value = '';
  sectorStatus.value = 'active';
  formModalOpen.value = true;
};

const openEditModal = (sector: CompanySector) => {
  editingSector.value = sector;
  sectorName.value = sector.name;
  sectorStatus.value = sector.status;
  formModalOpen.value = true;
};

const handleSaveSector = async () => {
  if (!sectorName.value.trim()) {
    toastStore.warning('Sector name is required.');
    return;
  }

  saving.value = true;
  try {
    if (editingSector.value) {
      const res = await adminApi.updateSector(editingSector.value.id, {
        name: sectorName.value,
        status: sectorStatus.value,
      });
      if (res.success) {
        toastStore.success('Business sector updated successfully.');
      }
    } else {
      const res = await adminApi.createSector({
        name: sectorName.value,
        status: sectorStatus.value,
      });
      if (res.success) {
        toastStore.success('Business sector added successfully.');
      }
    }
    formModalOpen.value = false;
    loadSectors();
  } catch (err: any) {
    toastStore.error(err.response?.data?.message || 'Failed to save business sector.');
  } finally {
    saving.value = false;
  }
};

const promptDelete = (id: number) => {
  selectedSectorId.value = id;
  deleteModalOpen.value = true;
};

const confirmDelete = async () => {
  if (!selectedSectorId.value) return;
  deleting.value = true;
  try {
    const res = await adminApi.deleteSector(selectedSectorId.value);
    if (res.success) {
      toastStore.success('Sector removed successfully.');
      deleteModalOpen.value = false;
      loadSectors();
    }
  } catch (err: any) {
    toastStore.error(err.response?.data?.message || 'Failed to delete sector.');
  } finally {
    deleting.value = false;
  }
};
</script>

<template>
  <div class="space-y-6 max-w-5xl mx-auto">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
      <div>
        <h1 class="text-2xl font-bold tracking-tight text-slate-900 flex items-center gap-2">
          <Layers class="w-6 h-6 text-rose-600" />
          Company Business Sectors
        </h1>
        <p class="text-xs text-slate-500 mt-1">
          Manage corporate industry categories used across company profiles and filtering.
        </p>
      </div>

      <button
        type="button"
        @click="openCreateModal"
        class="inline-flex items-center gap-2 px-4 py-2.5 text-xs font-bold text-white bg-rose-600 hover:bg-rose-700 rounded-xl shadow-xs transition-colors shrink-0"
      >
        <Plus class="w-4 h-4" />
        Add Business Sector
      </button>
    </div>

    <div v-if="loading" class="p-6 bg-white rounded-2xl border border-slate-200/80">
      <SkeletonLoader type="table" />
    </div>

    <!-- Table -->
    <div v-else class="bg-white rounded-2xl border border-slate-200/80 shadow-2xs overflow-hidden">
      <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
          <thead>
            <tr class="bg-slate-50/80 border-b border-slate-200/80 text-[11px] font-bold uppercase tracking-wider text-slate-500">
              <th class="px-6 py-3.5">#</th>
              <th class="px-6 py-3.5">Sector Name</th>
              <th class="px-6 py-3.5">Associated Companies</th>
              <th class="px-6 py-3.5">Status</th>
              <th class="px-6 py-3.5 text-right">Actions</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-slate-100 text-xs">
            <tr
              v-for="(s, index) in sectors"
              :key="s.id"
              class="hover:bg-slate-50/80 transition-colors"
            >
              <td class="px-6 py-4 font-mono text-slate-400">
                {{ index + 1 }}
              </td>

              <td class="px-6 py-4 font-semibold text-slate-900">
                {{ s.name }}
              </td>

              <td class="px-6 py-4">
                <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full bg-slate-100 font-semibold text-slate-700">
                  <Building2 class="w-3 h-3 text-slate-400" />
                  {{ s.companies_count ?? 0 }}
                </span>
              </td>

              <td class="px-6 py-4">
                <span
                  class="inline-flex items-center gap-1 text-[11px] font-semibold px-2 py-0.5 rounded-md"
                  :class="s.status === 'active' ? 'bg-emerald-50 text-emerald-700' : 'bg-rose-50 text-rose-700'"
                >
                  <span class="w-1.5 h-1.5 rounded-full" :class="s.status === 'active' ? 'bg-emerald-500' : 'bg-rose-500'" />
                  {{ s.status }}
                </span>
              </td>

              <td class="px-6 py-4 text-right">
                <div class="inline-flex items-center gap-1">
                  <button
                    type="button"
                    @click="openEditModal(s)"
                    class="p-1.5 text-slate-500 hover:text-indigo-600 hover:bg-indigo-50 rounded-lg transition-colors"
                    title="Edit Sector"
                  >
                    <Edit2 class="w-4 h-4" />
                  </button>

                  <button
                    type="button"
                    @click="promptDelete(s.id)"
                    class="p-1.5 text-slate-500 hover:text-rose-600 hover:bg-rose-50 rounded-lg transition-colors"
                    title="Delete Sector"
                  >
                    <Trash2 class="w-4 h-4" />
                  </button>
                </div>
              </td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>

    <!-- Create/Edit Modal -->
    <Modal
      :model-value="formModalOpen"
      :title="editingSector ? 'Edit Business Sector' : 'Add Business Sector'"
      @update:model-value="formModalOpen = $event"
      max-width="md"
    >
      <form @submit.prevent="handleSaveSector" class="space-y-4">
        <div>
          <label class="block text-xs font-semibold text-slate-700 mb-1.5">
            Sector Name <span class="text-rose-500">*</span>
          </label>
          <input
            v-model="sectorName"
            type="text"
            required
            placeholder="e.g. Information Technology"
            class="w-full px-3.5 py-2.5 text-sm bg-slate-50/50 border border-slate-300 rounded-xl focus:bg-white focus:ring-2 focus:ring-rose-500 outline-hidden"
          />
        </div>

        <div>
          <label class="block text-xs font-semibold text-slate-700 mb-1.5">
            Status
          </label>
          <select
            v-model="sectorStatus"
            class="w-full px-3.5 py-2.5 text-sm bg-slate-50/50 border border-slate-300 rounded-xl focus:bg-white outline-hidden"
          >
            <option value="active">Active</option>
            <option value="inactive">Inactive</option>
          </select>
        </div>

        <div class="pt-4 flex items-center justify-end gap-2">
          <button
            type="button"
            @click="formModalOpen = false"
            class="px-4 py-2 text-xs font-semibold text-slate-700 bg-white hover:bg-slate-50 border border-slate-300 rounded-xl"
          >
            Cancel
          </button>
          <button
            type="submit"
            :disabled="saving"
            class="px-5 py-2 text-xs font-bold text-white bg-rose-600 hover:bg-rose-700 disabled:opacity-50 rounded-xl shadow-xs"
          >
            {{ editingSector ? 'Save Changes' : 'Create Sector' }}
          </button>
        </div>
      </form>
    </Modal>

    <!-- Delete Confirm Modal -->
    <ConfirmDialog
      :model-value="deleteModalOpen"
      title="Delete Business Sector"
      message="Are you sure you want to delete this business sector? If companies are assigned to it, set it to inactive instead."
      confirm-text="Delete Sector"
      :danger="true"
      :loading="deleting"
      @confirm="confirmDelete"
      @cancel="deleteModalOpen = false"
      @update:model-value="deleteModalOpen = $event"
    />
  </div>
</template>
