<script setup lang="ts">
import { ref, reactive, watch, onMounted } from 'vue';
import { useRouter } from 'vue-router';
import { useCompanyStore } from '../../stores/company';
import { useVacancyStore } from '../../stores/vacancy';
import { useToastStore } from '../../stores/toast';
import { generateVacancyTemplate } from '../../utils/templateEngine';
import RepeatableList from '../../components/vacancy/RepeatableList.vue';
import TemplatePreview from '../../components/vacancy/TemplatePreview.vue';
import {
  Sparkles,
  Building2,
  Briefcase,
  Calendar,
  RotateCcw,
  FileCheck,
} from 'lucide-vue-next';

const router = useRouter();
const companyStore = useCompanyStore();
const vacancyStore = useVacancyStore();
const toastStore = useToastStore();

const form = reactive({
  company_name: '',
  position: '',
  qualifications: [
    'Pendidikan minimal S1 Teknik Informatika / Sistem Informasi',
    'Menguasai Vue.js dan TypeScript',
    'Memahami REST API dan state management',
    'Mampu berkolaborasi dalam tim',
  ],
  job_description: [
    'Mengembangkan dan memelihara aplikasi web modern',
    'Mengintegrasikan frontend dengan RESTful API backend',
    'Membuat antarmuka responsif dan ramah pengguna',
  ],
  application_method: 'email' as 'email' | 'website',
  application_destination: '',
  application_deadline: new Date(Date.now() + 30 * 24 * 60 * 60 * 1000)
    .toISOString()
    .split('T')[0],
  status: 'published' as 'draft' | 'published',
});

const generatedContent = ref('');
const isManualEdited = ref(false);
const saving = ref(false);
const validationErrors = ref<Record<string, string[]>>({});

// Initialize company data if available
onMounted(async () => {
  await companyStore.fetchProfile();
  if (companyStore.company) {
    form.company_name = companyStore.company.company_name || '';
    if (companyStore.company.application_method) {
      form.application_method = companyStore.company.application_method;
    }
    if (companyStore.company.application_destination) {
      form.application_destination = companyStore.company.application_destination;
    }
  } else {
    form.company_name = 'PT Example Indonesia';
    form.application_destination = 'recruitment@example.com';
  }

  // Initial content generation
  generateContent();
});

// Generator function strictly isolates template data
const generateContent = () => {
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
};

// When user edits form fields, update generated content if not in manual override mode
watch(
  () => [
    form.company_name,
    form.position,
    form.qualifications,
    form.job_description,
    form.application_method,
    form.application_destination,
    form.application_deadline,
  ],
  () => {
    if (!isManualEdited.value) {
      generateContent();
    }
  },
  { deep: true }
);

const handleContentManualEdit = (newContent: string) => {
  generatedContent.value = newContent;
  isManualEdited.value = true;
};

const handleRegenerate = () => {
  generateContent();
  toastStore.info('Template regenerated from form inputs.');
};

const handleSave = async (status: 'draft' | 'published') => {
  validationErrors.value = {};

  if (!form.position.trim()) {
    validationErrors.value = { position: ['Position / Jabatan is required.'] };
    toastStore.warning('Please enter the position title.');
    return;
  }

  if (form.qualifications.length === 0) {
    validationErrors.value = { qualifications: ['Please provide at least one qualification.'] };
    toastStore.warning('Qualifications list cannot be empty.');
    return;
  }

  if (form.job_description.length === 0) {
    validationErrors.value = { job_description: ['Please provide at least one job description.'] };
    toastStore.warning('Job description list cannot be empty.');
    return;
  }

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
      status: status,
    };

    const res = await vacancyStore.createVacancy(payload);
    if (res.success) {
      toastStore.success(
        status === 'published'
          ? 'Job vacancy created and published successfully!'
          : 'Job vacancy saved as draft!'
      );
      router.push('/dashboard/vacancies');
    }
  } catch (err: any) {
    if (err.response?.data?.errors) {
      validationErrors.value = err.response.data.errors;
    } else {
      toastStore.error('Failed to save vacancy.');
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
      <div>
        <h1 class="text-2xl font-bold tracking-tight text-slate-900 flex items-center gap-2.5">
          <Sparkles class="w-6 h-6 text-indigo-600" />
          Create Standardized Vacancy
        </h1>
        <p class="text-xs text-slate-500 mt-1">
          Fill in position details, preview the standardized layout, edit if needed, and publish.
        </p>
      </div>

      <!-- Action Buttons Bar -->
      <div class="flex items-center gap-2 shrink-0">
        <button
          type="button"
          @click="handleRegenerate"
          class="inline-flex items-center gap-1.5 px-3.5 py-2 text-xs font-semibold text-slate-700 bg-white hover:bg-slate-50 border border-slate-300 rounded-xl shadow-2xs transition-colors"
          title="Regenerate template from current inputs"
        >
          <RotateCcw class="w-3.5 h-3.5 text-slate-500" />
          Generate Again
        </button>

        <button
          type="button"
          :disabled="saving"
          @click="handleSave('draft')"
          class="inline-flex items-center gap-1.5 px-4 py-2 text-xs font-semibold text-slate-700 bg-white hover:bg-slate-50 border border-slate-300 rounded-xl shadow-2xs transition-colors"
        >
          Save as Draft
        </button>

        <button
          type="button"
          :disabled="saving"
          @click="handleSave('published')"
          class="inline-flex items-center gap-2 px-5 py-2 text-xs font-bold text-white bg-indigo-600 hover:bg-indigo-700 disabled:opacity-60 rounded-xl shadow-md shadow-indigo-200 transition-all"
        >
          <span
            v-if="saving"
            class="w-3.5 h-3.5 border-2 border-white border-t-transparent rounded-full animate-spin"
          />
          <FileCheck v-else class="w-3.5 h-3.5" />
          Publish Vacancy
        </button>
      </div>
    </div>

    <!-- Main Split Layout (40% form / 60% live preview on desktop) -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
      <!-- LEFT SIDE: 40% (5 cols out of 12) -->
      <div class="lg:col-span-5 space-y-6">
        <!-- Section A: Job Vacancy Information -->
        <div class="bg-white rounded-3xl border border-slate-200/90 shadow-2xs p-6 space-y-5">
          <div class="flex items-center justify-between border-b border-slate-100 pb-3">
            <h2 class="text-sm font-bold text-slate-900 uppercase tracking-wider flex items-center gap-2">
              <Briefcase class="w-4 h-4 text-indigo-600" />
              Section A: Vacancy Details
            </h2>
          </div>

          <!-- Company Name (Auto-populated from profile, editable) -->
          <div>
            <label class="block text-xs font-semibold text-slate-700 mb-1.5">
              Nama Perusahaan (Company Name) <span class="text-rose-500">*</span>
            </label>
            <input
              v-model="form.company_name"
              type="text"
              required
              placeholder="PT Example Indonesia"
              class="w-full px-3.5 py-2.5 text-sm bg-slate-50/50 border border-slate-300 rounded-xl focus:bg-white focus:ring-2 focus:ring-indigo-500 outline-hidden transition-all"
            />
          </div>

          <!-- Position -->
          <div>
            <label class="block text-xs font-semibold text-slate-700 mb-1.5">
              Posisi / Jabatan <span class="text-rose-500">*</span>
            </label>
            <input
              v-model="form.position"
              type="text"
              required
              placeholder="e.g. Frontend Developer"
              class="w-full px-3.5 py-2.5 text-sm bg-slate-50/50 border border-slate-300 rounded-xl focus:bg-white focus:ring-2 focus:ring-indigo-500 outline-hidden transition-all font-semibold text-slate-900"
            />
            <p v-if="validationErrors.position" class="text-xs text-rose-600 mt-1">
              {{ validationErrors.position[0] }}
            </p>
          </div>

          <!-- Qualifications Repeatable List -->
          <RepeatableList
            v-model="form.qualifications"
            label="Kualifikasi (Qualifications)"
            placeholder="Tambah butir kualifikasi..."
            add-button-text="Add"
            :required="true"
            :error="validationErrors.qualifications?.[0]"
          />

          <!-- Job Description Repeatable List -->
          <RepeatableList
            v-model="form.job_description"
            label="Job Description"
            placeholder="Tambah butir tanggung jawab / jobdesc..."
            add-button-text="Add"
            :required="true"
            :error="validationErrors.job_description?.[0]"
          />

          <!-- Application Method & Destination -->
          <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 pt-2 border-t border-slate-100">
            <div>
              <label class="block text-xs font-semibold text-slate-700 mb-1.5">
                Cara Melamar <span class="text-rose-500">*</span>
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
                <span class="text-rose-500">*</span>
              </label>
              <input
                v-model="form.application_destination"
                :type="form.application_method === 'email' ? 'email' : 'text'"
                required
                :placeholder="form.application_method === 'email' ? 'career@company.com' : 'https://company.com'"
                class="w-full px-3 py-2 text-sm bg-slate-50/50 border border-slate-300 rounded-xl focus:bg-white outline-hidden"
              />
            </div>
          </div>

          <!-- Application Deadline -->
          <div>
            <label class="block text-xs font-semibold text-slate-700 mb-1.5 flex items-center gap-1.5">
              <Calendar class="w-3.5 h-3.5 text-slate-500" />
              Batas Akhir Pengiriman (Application Deadline) <span class="text-rose-500">*</span>
            </label>
            <input
              v-model="form.application_deadline"
              type="date"
              required
              class="w-full px-3.5 py-2 text-sm bg-slate-50/50 border border-slate-300 rounded-xl focus:bg-white outline-hidden"
            />
          </div>
        </div>

        <!-- Section B: Reusable Company Info Helper -->
        <div class="bg-indigo-50/60 border border-indigo-100 rounded-2xl p-4 text-xs text-indigo-900 flex items-start gap-3">
          <Building2 class="w-5 h-5 text-indigo-600 shrink-0 mt-0.5" />
          <div class="space-y-1">
            <p class="font-bold">Standardized Template Isolation</p>
            <p class="text-indigo-700 leading-relaxed">
              Internal PIC names, private numbers, and backend sector statistics are strictly excluded from the announcement preview.
            </p>
          </div>
        </div>
      </div>

      <!-- RIGHT SIDE: 60% (7 cols out of 12) Live Template Preview -->
      <div class="lg:col-span-7 sticky top-20 space-y-3">
        <div class="flex items-center justify-between">
          <span class="text-xs font-bold uppercase tracking-wider text-slate-500">
            Standardized Announcement Preview
          </span>
          <span
            v-if="isManualEdited"
            class="text-[11px] font-semibold text-amber-700 bg-amber-50 px-2 py-0.5 rounded-md"
          >
            Manually modified
          </span>
        </div>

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
