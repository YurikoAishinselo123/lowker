<script setup lang="ts">
import { ref, onMounted } from 'vue';
import { useRoute, useRouter } from 'vue-router';
import { adminApi } from '../../api/admin';
import { useToastStore } from '../../stores/toast';
import type { JobVacancy } from '../../types';
import TemplatePreview from '../../components/vacancy/TemplatePreview.vue';
import Badge from '../../components/common/Badge.vue';
import SkeletonLoader from '../../components/common/SkeletonLoader.vue';
import { formatDate } from '../../utils/formatters';
import {
  ArrowLeft,
  Building2,
  User,
  Phone,
} from 'lucide-vue-next';

const route = useRoute();
const router = useRouter();
const toastStore = useToastStore();

const vacancyId = Number(route.params.id);
const vacancy = ref<JobVacancy | null>(null);
const loading = ref(true);
const updatingStatus = ref(false);
const selectedStatus = ref<any>('published');

onMounted(async () => {
  loading.value = true;
  try {
    const res = await adminApi.getVacancy(vacancyId);
    if (res.success && res.data) {
      vacancy.value = res.data;
      selectedStatus.value = res.data.status;
    }
  } catch (err) {
    toastStore.error('Failed to load vacancy.');
    router.push('/admin/vacancies');
  } finally {
    loading.value = false;
  }
});

const handleStatusUpdate = async () => {
  if (!vacancy.value) return;
  updatingStatus.value = true;
  try {
    const res = await adminApi.updateVacancy(vacancyId, {
      position: vacancy.value.position,
      qualifications: vacancy.value.qualifications,
      job_description: vacancy.value.job_description,
      application_method: vacancy.value.application_method,
      application_destination: vacancy.value.application_destination,
      application_deadline: vacancy.value.application_deadline,
      status: selectedStatus.value,
    });
    if (res.success && res.data) {
      vacancy.value = res.data;
      toastStore.success('Vacancy status updated by admin.');
    }
  } catch (err) {
    toastStore.error('Failed to update status.');
  } finally {
    updatingStatus.value = false;
  }
};
</script>

<template>
  <div class="space-y-6 max-w-6xl mx-auto">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
      <div class="flex items-center gap-3">
        <RouterLink
          to="/admin/vacancies"
          class="p-2 text-slate-400 hover:text-slate-700 bg-white hover:bg-slate-50 border border-slate-200 rounded-xl transition-colors"
        >
          <ArrowLeft class="w-4 h-4" />
        </RouterLink>
        <div>
          <div class="flex items-center gap-2">
            <h1 class="text-2xl font-bold tracking-tight text-slate-900">
              {{ vacancy?.position || 'Vacancy Detail' }}
            </h1>
            <Badge v-if="vacancy" :status="vacancy.status" />
          </div>
          <p class="text-xs text-slate-500 mt-0.5">
            Admin inspection mode &bull; Created {{ formatDate(vacancy?.created_at) }}
          </p>
        </div>
      </div>

      <!-- Quick Status Moderator -->
      <div class="flex items-center gap-2 bg-white p-1.5 rounded-2xl border border-slate-200/80 shadow-2xs">
        <select
          v-model="selectedStatus"
          class="px-3 py-1.5 text-xs bg-slate-50 border border-slate-200 rounded-xl focus:bg-white outline-hidden font-medium"
        >
          <option value="published">Published</option>
          <option value="draft">Draft</option>
          <option value="closed">Closed</option>
          <option value="archived">Archived</option>
        </select>
        <button
          type="button"
          :disabled="updatingStatus || selectedStatus === vacancy?.status"
          @click="handleStatusUpdate"
          class="px-3 py-1.5 text-xs font-bold text-white bg-rose-600 hover:bg-rose-700 disabled:opacity-50 rounded-xl transition-colors"
        >
          Update Status
        </button>
      </div>
    </div>

    <div v-if="loading" class="p-12">
      <SkeletonLoader :lines="8" />
    </div>

    <div v-else-if="vacancy" class="grid grid-cols-1 lg:grid-cols-3 gap-6 items-start">
      <!-- Admin Inspection Details (1 col) -->
      <div class="space-y-4">
        <!-- Company & PIC internal details -->
        <div class="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-2xs space-y-3 text-xs">
          <h3 class="font-bold uppercase tracking-wider text-slate-400 border-b border-slate-100 pb-2">
            Company & Internal PIC Info
          </h3>

          <div>
            <span class="text-slate-400 block mb-0.5">Company Name</span>
            <RouterLink
              :to="`/admin/companies/${vacancy.company_id}`"
              class="font-bold text-slate-900 hover:text-rose-600 flex items-center gap-1.5 text-sm"
            >
              <Building2 class="w-4 h-4 text-indigo-500" />
              {{ vacancy.company?.company_name }}
            </RouterLink>
          </div>

          <div>
            <span class="text-slate-400 block mb-0.5">Sector & Province</span>
            <p class="font-medium text-slate-700">
              {{ vacancy.company?.company_sector?.name || '-' }} &bull; {{ vacancy.company?.province?.name || '-' }}
            </p>
          </div>

          <div class="p-3 bg-rose-50/50 rounded-xl border border-rose-100 space-y-1">
            <span class="text-rose-700 font-bold block text-[11px]">Internal PIC Details:</span>
            <p class="text-slate-800 font-medium flex items-center gap-1.5">
              <User class="w-3.5 h-3.5 text-slate-400" />
              {{ vacancy.company?.pic_name }} ({{ vacancy.company?.pic_position }})
            </p>
            <p class="font-mono text-slate-600 flex items-center gap-1.5">
              <Phone class="w-3.5 h-3.5 text-slate-400" />
              {{ vacancy.company?.pic_contact }}
            </p>
          </div>

          <div>
            <span class="text-slate-400 block mb-0.5">Application Route</span>
            <p class="font-medium text-slate-800 capitalize">
              Via {{ vacancy.application_method }}: <span class="font-mono text-indigo-600">{{ vacancy.application_destination }}</span>
            </p>
          </div>

          <div>
            <span class="text-slate-400 block mb-0.5">Deadline Date</span>
            <p class="font-bold text-rose-600">
              {{ formatDate(vacancy.application_deadline) }}
            </p>
          </div>
        </div>
      </div>

      <!-- Live Generated Announcement (2 cols) -->
      <div class="lg:col-span-2">
        <TemplatePreview
          :content="vacancy.generated_content || ''"
          :is-editable="false"
          :position-title="vacancy.position"
          :company-name="vacancy.company?.company_name"
        />
      </div>
    </div>
  </div>
</template>
