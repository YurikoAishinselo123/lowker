<script setup lang="ts">
import { ref, onMounted, computed } from 'vue';
import { useCompanyStore } from '../../stores/company';
import { useMasterDataStore } from '../../stores/masterData';
import { useToastStore } from '../../stores/toast';
import SkeletonLoader from '../../components/common/SkeletonLoader.vue';
import {
  Building2,
  Mail,
  User,
  Phone,
  Briefcase,
  Save,
  Search,
} from 'lucide-vue-next';

const companyStore = useCompanyStore();
const masterDataStore = useMasterDataStore();
const toastStore = useToastStore();

const formData = ref({
  company_name: '',
  company_email: '',
  pic_name: '',
  pic_position: '',
  pic_contact: '',
  province_id: null as number | null,
  company_sector_id: null as number | null,
  job_vacancy_count: 1,
  application_method: 'email' as 'email' | 'website',
  application_destination: '',
});

const provinceSearch = ref('');
const validationErrors = ref<Record<string, string[]>>({});

const filteredProvinces = computed(() => {
  if (!provinceSearch.value.trim()) {
    return masterDataStore.provinces;
  }
  const q = provinceSearch.value.toLowerCase();
  return masterDataStore.provinces.filter((p) =>
    p.name.toLowerCase().includes(q)
  );
});

onMounted(async () => {
  await Promise.all([
    masterDataStore.init(),
    companyStore.fetchProfile(),
  ]);

  if (companyStore.company) {
    formData.value = {
      company_name: companyStore.company.company_name || '',
      company_email: companyStore.company.company_email || '',
      pic_name: companyStore.company.pic_name || '',
      pic_position: companyStore.company.pic_position || '',
      pic_contact: companyStore.company.pic_contact || '',
      province_id: companyStore.company.province_id || null,
      company_sector_id: companyStore.company.company_sector_id || null,
      job_vacancy_count: companyStore.company.job_vacancy_count || 1,
      application_method: (companyStore.company.application_method as any) || 'email',
      application_destination: companyStore.company.application_destination || '',
    };
  }
});

const handleSubmit = async () => {
  validationErrors.value = {};

  try {
    const res = await companyStore.updateProfile(formData.value);
    if (res.success) {
      toastStore.success('Company profile updated successfully!');
    }
  } catch (err: any) {
    if (err.response?.data?.errors) {
      validationErrors.value = err.response.data.errors;
    } else {
      toastStore.error('Failed to save company profile.');
    }
  }
};
</script>

<template>
  <div class="space-y-6 max-w-4xl mx-auto">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
      <div>
        <h1 class="text-2xl font-bold tracking-tight text-slate-900">
          Company Profile
        </h1>
        <p class="text-xs text-slate-500 mt-1">
          Internal company data used for vacancy auto-population and recruitment administration.
        </p>
      </div>

      <!-- Completion Badge -->
      <div
        v-if="companyStore.company"
        class="flex items-center gap-3 bg-white px-4 py-2 rounded-2xl border border-slate-200/80 shadow-2xs"
      >
        <div class="text-right">
          <p class="text-[10px] uppercase font-bold text-slate-400">Profile Status</p>
          <p class="text-xs font-bold text-slate-800">
            {{ companyStore.company.completion_percentage }}% Complete
          </p>
        </div>
        <div class="w-12 h-2 bg-slate-100 rounded-full overflow-hidden">
          <div
            class="h-full bg-emerald-500 rounded-full transition-all duration-500"
            :style="{ width: `${companyStore.company.completion_percentage}%` }"
          />
        </div>
      </div>
    </div>

    <!-- Main Card Form -->
    <div class="bg-white rounded-3xl border border-slate-200/90 shadow-sm overflow-hidden">
      <div v-if="companyStore.loading" class="p-8">
        <SkeletonLoader :lines="6" />
      </div>

      <form v-else @submit.prevent="handleSubmit" class="p-6 sm:p-8 space-y-8">
        <!-- Section 1: Company Entity Info -->
        <div>
          <h2 class="text-sm font-bold text-slate-900 uppercase tracking-wider border-b border-slate-100 pb-2 mb-4 flex items-center gap-2">
            <Building2 class="w-4 h-4 text-indigo-600" />
            1. Company Information
          </h2>

          <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
            <div>
              <label class="block text-xs font-semibold text-slate-700 mb-1.5">
                Nama Perusahaan <span class="text-rose-500">*</span>
              </label>
              <input
                v-model="formData.company_name"
                type="text"
                required
                placeholder="PT Example Indonesia"
                class="w-full px-3.5 py-2.5 text-sm bg-slate-50/50 border border-slate-300 rounded-xl focus:bg-white focus:ring-2 focus:ring-indigo-500 outline-hidden transition-all"
              />
              <p v-if="validationErrors.company_name" class="text-xs text-rose-600 mt-1">
                {{ validationErrors.company_name[0] }}
              </p>
            </div>

            <div>
              <label class="block text-xs font-semibold text-slate-700 mb-1.5">
                Email Perusahaan <span class="text-rose-500">*</span>
              </label>
              <div class="relative">
                <Mail class="w-4 h-4 text-slate-400 absolute left-3.5 top-3 pointer-events-none" />
                <input
                  v-model="formData.company_email"
                  type="email"
                  required
                  placeholder="contact@company.com"
                  class="w-full pl-10 pr-3.5 py-2.5 text-sm bg-slate-50/50 border border-slate-300 rounded-xl focus:bg-white focus:ring-2 focus:ring-indigo-500 outline-hidden transition-all"
                />
              </div>
              <p v-if="validationErrors.company_email" class="text-xs text-rose-600 mt-1">
                {{ validationErrors.company_email[0] }}
              </p>
            </div>

            <div>
              <label class="block text-xs font-semibold text-slate-700 mb-1.5">
                Jenis / Bidang Usaha (Sector) <span class="text-rose-500">*</span>
              </label>
              <select
                v-model="formData.company_sector_id"
                required
                class="w-full px-3.5 py-2.5 text-sm bg-slate-50/50 border border-slate-300 rounded-xl focus:bg-white focus:ring-2 focus:ring-indigo-500 outline-hidden transition-all"
              >
                <option :value="null" disabled>Select business sector...</option>
                <option
                  v-for="s in masterDataStore.sectors"
                  :key="s.id"
                  :value="s.id"
                >
                  {{ s.name }}
                </option>
              </select>
              <p v-if="validationErrors.company_sector_id" class="text-xs text-rose-600 mt-1">
                {{ validationErrors.company_sector_id[0] }}
              </p>
            </div>

            <div>
              <label class="block text-xs font-semibold text-slate-700 mb-1.5">
                Lokasi Provinsi (Indonesian Province) <span class="text-rose-500">*</span>
              </label>
              <div class="space-y-1.5">
                <div class="relative">
                  <Search class="w-3.5 h-3.5 text-slate-400 absolute left-3 top-3 pointer-events-none" />
                  <input
                    v-model="provinceSearch"
                    type="text"
                    placeholder="Search province..."
                    class="w-full pl-9 pr-3.5 py-1.5 text-xs bg-slate-50 border border-slate-200 rounded-lg focus:bg-white outline-hidden"
                  />
                </div>
                <select
                  v-model="formData.province_id"
                  required
                  class="w-full px-3.5 py-2 text-sm bg-slate-50/50 border border-slate-300 rounded-xl focus:bg-white focus:ring-2 focus:ring-indigo-500 outline-hidden transition-all"
                >
                  <option :value="null" disabled>Select province...</option>
                  <option
                    v-for="p in filteredProvinces"
                    :key="p.id"
                    :value="p.id"
                  >
                    {{ p.name }}
                  </option>
                </select>
              </div>
              <p v-if="validationErrors.province_id" class="text-xs text-rose-600 mt-1">
                {{ validationErrors.province_id[0] }}
              </p>
            </div>
          </div>
        </div>

        <!-- Section 2: PIC Information (Internal Only) -->
        <div>
          <div class="flex items-center justify-between border-b border-slate-100 pb-2 mb-4">
            <h2 class="text-sm font-bold text-slate-900 uppercase tracking-wider flex items-center gap-2">
              <User class="w-4 h-4 text-emerald-600" />
              2. Internal PIC Information
            </h2>
            <span class="text-[11px] font-semibold text-rose-600 bg-rose-50 px-2 py-0.5 rounded-md">
              Internal &bull; Never shown on public vacancy
            </span>
          </div>

          <div class="grid grid-cols-1 sm:grid-cols-3 gap-5">
            <div>
              <label class="block text-xs font-semibold text-slate-700 mb-1.5">
                Nama PIC Perusahaan <span class="text-rose-500">*</span>
              </label>
              <input
                v-model="formData.pic_name"
                type="text"
                required
                placeholder="Budi Santoso"
                class="w-full px-3.5 py-2.5 text-sm bg-slate-50/50 border border-slate-300 rounded-xl focus:bg-white focus:ring-2 focus:ring-indigo-500 outline-hidden transition-all"
              />
              <p v-if="validationErrors.pic_name" class="text-xs text-rose-600 mt-1">
                {{ validationErrors.pic_name[0] }}
              </p>
            </div>

            <div>
              <label class="block text-xs font-semibold text-slate-700 mb-1.5">
                Jabatan PIC <span class="text-rose-500">*</span>
              </label>
              <input
                v-model="formData.pic_position"
                type="text"
                required
                placeholder="HR Manager"
                class="w-full px-3.5 py-2.5 text-sm bg-slate-50/50 border border-slate-300 rounded-xl focus:bg-white focus:ring-2 focus:ring-indigo-500 outline-hidden transition-all"
              />
              <p v-if="validationErrors.pic_position" class="text-xs text-rose-600 mt-1">
                {{ validationErrors.pic_position[0] }}
              </p>
            </div>

            <div>
              <label class="block text-xs font-semibold text-slate-700 mb-1.5">
                Kontak PIC (No. Telp / HP) <span class="text-rose-500">*</span>
              </label>
              <div class="relative">
                <Phone class="w-4 h-4 text-slate-400 absolute left-3.5 top-3 pointer-events-none" />
                <input
                  v-model="formData.pic_contact"
                  type="text"
                  required
                  placeholder="08123456789"
                  class="w-full pl-10 pr-3.5 py-2.5 text-sm bg-slate-50/50 border border-slate-300 rounded-xl focus:bg-white focus:ring-2 focus:ring-indigo-500 outline-hidden transition-all"
                />
              </div>
              <p v-if="validationErrors.pic_contact" class="text-xs text-rose-600 mt-1">
                {{ validationErrors.pic_contact[0] }}
              </p>
            </div>
          </div>
        </div>

        <!-- Section 3: Recruitment & Application Details -->
        <div>
          <h2 class="text-sm font-bold text-slate-900 uppercase tracking-wider border-b border-slate-100 pb-2 mb-4 flex items-center gap-2">
            <Briefcase class="w-4 h-4 text-amber-600" />
            3. Recruitment Defaults
          </h2>

          <div class="grid grid-cols-1 sm:grid-cols-3 gap-5">
            <div>
              <label class="block text-xs font-semibold text-slate-700 mb-1.5">
                Jumlah Kebutuhan Loker
              </label>
              <input
                v-model.number="formData.job_vacancy_count"
                type="number"
                min="1"
                class="w-full px-3.5 py-2.5 text-sm bg-slate-50/50 border border-slate-300 rounded-xl focus:bg-white focus:ring-2 focus:ring-indigo-500 outline-hidden transition-all"
              />
            </div>

            <div>
              <label class="block text-xs font-semibold text-slate-700 mb-1.5">
                Cara Melamar Default <span class="text-rose-500">*</span>
              </label>
              <select
                v-model="formData.application_method"
                required
                class="w-full px-3.5 py-2.5 text-sm bg-slate-50/50 border border-slate-300 rounded-xl focus:bg-white focus:ring-2 focus:ring-indigo-500 outline-hidden transition-all"
              >
                <option value="email">Email</option>
                <option value="website">Website / URL</option>
              </select>
            </div>

            <div>
              <label class="block text-xs font-semibold text-slate-700 mb-1.5">
                {{ formData.application_method === 'email' ? 'Email Tujuan Lamaran' : 'Website / URL Lamaran' }}
                <span class="text-rose-500">*</span>
              </label>
              <input
                v-model="formData.application_destination"
                :type="formData.application_method === 'email' ? 'email' : 'text'"
                required
                :placeholder="formData.application_method === 'email' ? 'career@company.com' : 'https://company.com/career'"
                class="w-full px-3.5 py-2.5 text-sm bg-slate-50/50 border border-slate-300 rounded-xl focus:bg-white focus:ring-2 focus:ring-indigo-500 outline-hidden transition-all"
              />
              <p v-if="validationErrors.application_destination" class="text-xs text-rose-600 mt-1">
                {{ validationErrors.application_destination[0] }}
              </p>
            </div>
          </div>
        </div>

        <!-- Submit Button -->
        <div class="pt-4 border-t border-slate-100 flex items-center justify-end">
          <button
            type="submit"
            :disabled="companyStore.saving"
            class="inline-flex items-center gap-2 px-6 py-3 text-sm font-semibold text-white bg-indigo-600 hover:bg-indigo-700 disabled:opacity-60 rounded-xl shadow-md shadow-indigo-200 transition-all"
          >
            <span
              v-if="companyStore.saving"
              class="w-4 h-4 border-2 border-white border-t-transparent rounded-full animate-spin"
            />
            <Save v-else class="w-4 h-4" />
            Save Company Profile
          </button>
        </div>
      </form>
    </div>
  </div>
</template>
