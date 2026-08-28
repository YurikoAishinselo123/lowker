<script setup lang="ts">
import { ref, reactive, onMounted } from 'vue';
import { useRoute, useRouter } from 'vue-router';
import { useVacancyStore } from '../../stores/vacancy';
import { useToastStore } from '../../stores/toast';
import { generateVacancyTemplate } from '../../utils/templateEngine';
import RepeatableList from '../../components/vacancy/RepeatableList.vue';
import TemplatePreview from '../../components/vacancy/TemplatePreview.vue';
import SkeletonLoader from '../../components/common/SkeletonLoader.vue';
import {
  Calendar,
  Save,
  RotateCcw,
  ArrowLeft,
} from 'lucide-vue-next';

const route = useRoute();
const router = useRouter();
const vacancyStore = useVacancyStore();
const toastStore = useToastStore();

const vacancyId = Number(route.params.id);
const loading = ref(true);
const saving = ref(false);
const isManualEdited = ref(false);
const validationErrors = ref<Record<string, string[]>>({});

const form = reactive({
  company_name: '',
  position: '',
  qualifications: [] as string[],
  job_description: [] as string[],
  application_method: 'email' as 'email' | 'website',
  application_destination: '',
  application_deadline: '',
  status: 'published' as 'draft' | 'published' | 'closed' | 'archived',
});

const generatedContent = ref('');

onMounted(async () => {
  loading.value = true;
  try {
    const vacancy = await vacancyStore.fetchVacancy(vacancyId);
    if (vacancy) {
      form.company_name = vacancy.company?.company_name || '';
      form.position = vacancy.position;
      form.qualifications = [...(vacancy.qualifications || [])];
      form.job_description = [...(vacancy.job_description || [])];
      form.application_method = vacancy.application_method;
      form.application_destination = vacancy.application_destination;
      form.application_deadline = vacancy.application_deadline;
      form.status = vacancy.status;
      generatedContent.value = vacancy.generated_content || '';
    }
  } catch (e) {
    toastStore.error('Failed to load vacancy details.');
    router.push('/dashboard/vacancies');
  } finally {
    loading.value = false;
  }
});

const handleRegenerate = () => {
  generatedContent.value = generateVacancyTemplate({
    companyName: form.company_name,
    position: form.position,
    qualifications: form.qualifications,
    jobDescription: form.job_description,
    applicationMethod: form.application_method,
    applicationDestination: form.application_destination,
    applicationDeadline: form.application_deadline,
  });
  isManualEdited.value = false;
  toastStore.info('Template regenerated from current form values.');
};

const handleContentManualEdit = (newContent: string) => {
  generatedContent.value = newContent;
  isManualEdited.value = true;
};

const handleSave = async (statusOverride?: 'draft' | 'published' | 'closed' | 'archived') => {
  validationErrors.value = {};
  saving.value = true;

  try {
    const payload = {
      company_name: form.company_name,
      position: form.position,
      qualifications: form.qualifications,
      job_description: form.job_description,
      application_method: form.application_method,
      application_destination: form.application_destination,
      application_deadline: form.application_deadline,
      generated_content: generatedContent.value,
      status: statusOverride || form.status,
    };

    const res = await vacancyStore.updateVacancy(vacancyId, payload);
    if (res.success) {
      toastStore.success('Vacancy updated successfully!');
      router.push('/dashboard/vacancies');
    }
  } catch (err: any) {
    if (err.response?.data?.errors) {
      validationErrors.value = err.response.data.errors;
    } else {
      toastStore.error('Failed to update vacancy.');
    }
  } finally {
    saving.value = false;
  }
};
</script>

<template>
  <div class="space-y-6 max-w-7xl mx-auto">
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
          <h1 class="text-2xl font-bold tracking-tight text-slate-900">
            Edit Vacancy: {{ form.position || '...' }}
          </h1>
          <p class="text-xs text-slate-500 mt-0.5">
            Modify requirements and update generated announcement.
          </p>
        </div>
      </div>

      <div class="flex items-center gap-2">
        <button
          type="button"
          @click="handleRegenerate"
          class="inline-flex items-center gap-1.5 px-3.5 py-2 text-xs font-semibold text-slate-700 bg-white hover:bg-slate-50 border border-slate-300 rounded-xl shadow-2xs transition-colors"
        >
          <RotateCcw class="w-3.5 h-3.5" />
          Regenerate Text
        </button>

        <button
          type="button"
          :disabled="saving"
          @click="handleSave()"
          class="inline-flex items-center gap-2 px-5 py-2 text-xs font-bold text-white bg-indigo-600 hover:bg-indigo-700 disabled:opacity-60 rounded-xl shadow-md shadow-indigo-200 transition-all"
        >
          <span
            v-if="saving"
            class="w-3.5 h-3.5 border-2 border-white border-t-transparent rounded-full animate-spin"
          />
          <Save v-else class="w-3.5 h-3.5" />
          Save Changes
        </button>
      </div>
    </div>

    <div v-if="loading" class="p-12">
      <SkeletonLoader :lines="8" />
    </div>

    <!-- Main Split Layout -->
    <div v-else class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
      <!-- LEFT SIDE (5 cols) -->
      <div class="lg:col-span-5 space-y-6">
        <div class="bg-white rounded-3xl border border-slate-200/90 shadow-2xs p-6 space-y-5">
          <div>
            <label class="block text-xs font-semibold text-slate-700 mb-1.5">
              Posisi / Jabatan <span class="text-rose-500">*</span>
            </label>
            <input
              v-model="form.position"
              type="text"
              required
              class="w-full px-3.5 py-2.5 text-sm bg-slate-50/50 border border-slate-300 rounded-xl focus:bg-white focus:ring-2 focus:ring-indigo-500 outline-hidden font-semibold"
            />
          </div>

          <div>
            <label class="block text-xs font-semibold text-slate-700 mb-1.5">
              Status Publikasi
            </label>
            <select
              v-model="form.status"
              class="w-full px-3.5 py-2.5 text-sm bg-slate-50/50 border border-slate-300 rounded-xl focus:bg-white outline-hidden"
            >
              <option value="published">Published</option>
              <option value="draft">Draft</option>
              <option value="closed">Closed</option>
              <option value="archived">Archived</option>
            </select>
          </div>

          <RepeatableList
            v-model="form.qualifications"
            label="Kualifikasi"
            add-button-text="Add"
            :required="true"
          />

          <RepeatableList
            v-model="form.job_description"
            label="Job Description"
            add-button-text="Add"
            :required="true"
          />

          <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 pt-2 border-t border-slate-100">
            <div>
              <label class="block text-xs font-semibold text-slate-700 mb-1.5">
                Cara Melamar
              </label>
              <select
                v-model="form.application_method"
                class="w-full px-3 py-2 text-sm bg-slate-50/50 border border-slate-300 rounded-xl focus:bg-white outline-hidden"
              >
                <option value="email">Email</option>
                <option value="website">Website</option>
              </select>
            </div>

            <div>
              <label class="block text-xs font-semibold text-slate-700 mb-1.5">
                {{ form.application_method === 'email' ? 'Email Tujuan' : 'Website URL' }}
              </label>
              <input
                v-model="form.application_destination"
                :type="form.application_method === 'email' ? 'email' : 'text'"
                class="w-full px-3 py-2 text-sm bg-slate-50/50 border border-slate-300 rounded-xl focus:bg-white outline-hidden"
              />
            </div>
          </div>

          <div>
            <label class="block text-xs font-semibold text-slate-700 mb-1.5 flex items-center gap-1.5">
              <Calendar class="w-3.5 h-3.5 text-slate-500" />
              Batas Akhir Pengiriman
            </label>
            <input
              v-model="form.application_deadline"
              type="date"
              class="w-full px-3.5 py-2 text-sm bg-slate-50/50 border border-slate-300 rounded-xl focus:bg-white outline-hidden"
            />
          </div>
        </div>
      </div>

      <!-- RIGHT SIDE (7 cols) -->
      <div class="lg:col-span-7 sticky top-20">
        <TemplatePreview
          :content="generatedContent"
          :is-editable="true"
          :position-title="form.position"
          :company-name="form.company_name"
          @update:content="handleContentManualEdit"
        />
      </div>
    </div>
  </div>
</template>
