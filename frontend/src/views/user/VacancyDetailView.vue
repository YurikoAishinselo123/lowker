<script setup lang="ts">
import { ref, onMounted } from 'vue';
import { useRoute, useRouter } from 'vue-router';
import { useVacancyStore } from '../../stores/vacancy';
import { useToastStore } from '../../stores/toast';
import TemplatePreview from '../../components/vacancy/TemplatePreview.vue';
import Badge from '../../components/common/Badge.vue';
import SkeletonLoader from '../../components/common/SkeletonLoader.vue';
import { formatDate } from '../../utils/formatters';
import {
  ArrowLeft,
  Edit2,
  Calendar,
  Building2,
  Send,
} from 'lucide-vue-next';

const route = useRoute();
const router = useRouter();
const vacancyStore = useVacancyStore();
const toastStore = useToastStore();

const vacancyId = Number(route.params.id);
const loading = ref(true);

onMounted(async () => {
  loading.value = true;
  try {
    await vacancyStore.fetchVacancy(vacancyId);
  } catch (e) {
    toastStore.error('Failed to load vacancy.');
    router.push('/dashboard/vacancies');
  } finally {
    loading.value = false;
  }
});
</script>

<template>
  <div class="space-y-6 max-w-5xl mx-auto">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
      <div class="flex items-center gap-3">
        <RouterLink
          to="/dashboard/vacancies"
          class="p-2 text-slate-400 hover:text-slate-700 bg-white hover:bg-slate-50 border border-slate-200 rounded-xl transition-colors"
        >
          <ArrowLeft class="w-4 h-4" />
        </RouterLink>
        <div>
          <div class="flex items-center gap-2">
            <h1 class="text-2xl font-bold tracking-tight text-slate-900">
              {{ vacancyStore.currentVacancy?.position || 'Job Vacancy' }}
            </h1>
            <Badge
              v-if="vacancyStore.currentVacancy"
              :status="vacancyStore.currentVacancy.status"
            />
          </div>
          <p class="text-xs text-slate-500 mt-0.5">
            {{ vacancyStore.currentVacancy?.company?.company_name }} &bull; Created {{ formatDate(vacancyStore.currentVacancy?.created_at) }}
          </p>
        </div>
      </div>

      <div class="flex items-center gap-2">
        <RouterLink
          v-if="vacancyStore.currentVacancy"
          :to="`/dashboard/vacancies/${vacancyStore.currentVacancy.id}/edit`"
          class="inline-flex items-center gap-1.5 px-4 py-2 text-xs font-semibold text-white bg-indigo-600 hover:bg-indigo-700 rounded-xl shadow-xs transition-colors"
        >
          <Edit2 class="w-3.5 h-3.5" />
          Edit Vacancy
        </RouterLink>
      </div>
    </div>

    <div v-if="loading" class="p-12">
      <SkeletonLoader :lines="8" />
    </div>

    <div v-else-if="vacancyStore.currentVacancy" class="grid grid-cols-1 lg:grid-cols-3 gap-6 items-start">
      <!-- Quick Info Side Card (1 col) -->
      <div class="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-2xs space-y-4">
        <h3 class="text-xs font-bold uppercase tracking-wider text-slate-400 border-b border-slate-100 pb-2">
          Vacancy Metadata
        </h3>

        <div class="space-y-3 text-xs">
          <div>
            <span class="text-slate-400 block mb-0.5">Application Method</span>
            <div class="flex items-center gap-1.5 font-semibold text-slate-800 capitalize">
              <Send class="w-3.5 h-3.5 text-indigo-500" />
              {{ vacancyStore.currentVacancy.application_method }}
            </div>
          </div>

          <div>
            <span class="text-slate-400 block mb-0.5">Destination</span>
            <span class="font-mono text-slate-700 break-all">
              {{ vacancyStore.currentVacancy.application_destination }}
            </span>
          </div>

          <div>
            <span class="text-slate-400 block mb-0.5">Application Deadline</span>
            <div class="flex items-center gap-1.5 font-semibold text-rose-600">
              <Calendar class="w-3.5 h-3.5" />
              {{ formatDate(vacancyStore.currentVacancy.application_deadline) }}
            </div>
          </div>

          <div class="pt-3 border-t border-slate-100">
            <span class="text-slate-400 block mb-0.5">Associated Company</span>
            <div class="font-semibold text-slate-800 flex items-center gap-1.5">
              <Building2 class="w-3.5 h-3.5 text-slate-400" />
              {{ vacancyStore.currentVacancy.company?.company_name }}
            </div>
          </div>
        </div>
      </div>

      <!-- Formatted Announcement (2 cols) -->
      <div class="lg:col-span-2">
        <TemplatePreview
          :content="vacancyStore.currentVacancy.generated_content || ''"
          :is-editable="false"
          :position-title="vacancyStore.currentVacancy.position"
          :company-name="vacancyStore.currentVacancy.company?.company_name"
        />
      </div>
    </div>
  </div>
</template>
