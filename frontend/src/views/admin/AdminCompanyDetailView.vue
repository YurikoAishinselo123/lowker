<script setup lang="ts">
import { ref, onMounted } from 'vue';
import { useRoute, useRouter } from 'vue-router';
import { adminApi } from '../../api/admin';
import { useToastStore } from '../../stores/toast';
import type { Company } from '../../types';
import Badge from '../../components/common/Badge.vue';
import SkeletonLoader from '../../components/common/SkeletonLoader.vue';
import { formatDate } from '../../utils/formatters';
import {
  Building2,
  User,
  Mail,
  Phone,
  MapPin,
  Layers,
  ArrowLeft,
  FileText,
  Eye,
  Send,
} from 'lucide-vue-next';

const route = useRoute();
const router = useRouter();
const toastStore = useToastStore();

const companyId = Number(route.params.id);
const company = ref<Company | null>(null);
const loading = ref(true);

onMounted(async () => {
  loading.value = true;
  try {
    const res = await adminApi.getCompany(companyId);
    if (res.success && res.data) {
      company.value = res.data;
    }
  } catch (err) {
    toastStore.error('Failed to load company details.');
    router.push('/admin/companies');
  } finally {
    loading.value = false;
  }
});
</script>

<template>
  <div class="space-y-8 max-w-6xl mx-auto">
    <!-- Header -->
    <div class="flex items-center gap-3">
      <RouterLink
        to="/admin/companies"
        class="p-2 text-slate-400 hover:text-slate-700 bg-white hover:bg-slate-50 border border-slate-200 rounded-xl transition-colors"
      >
        <ArrowLeft class="w-4 h-4" />
      </RouterLink>
      <div>
        <h1 class="text-2xl font-bold tracking-tight text-slate-900">
          {{ company?.company_name || 'Company Details' }}
        </h1>
        <p class="text-xs text-slate-500 mt-0.5">
          Internal administrative record &bull; Registered on {{ formatDate(company?.created_at) }}
        </p>
      </div>
    </div>

    <div v-if="loading" class="p-12">
      <SkeletonLoader :lines="8" />
    </div>

    <div v-else-if="company" class="space-y-8">
      <!-- SECTION 1: Company Internal Information -->
      <div class="bg-white rounded-3xl border border-slate-200/90 shadow-2xs overflow-hidden">
        <div class="p-6 bg-slate-50/80 border-b border-slate-200/80 flex items-center justify-between">
          <div class="flex items-center gap-2.5">
            <Building2 class="w-5 h-5 text-rose-600" />
            <h2 class="text-base font-bold text-slate-900">
              1. Company Internal Information
            </h2>
          </div>
          <span class="text-xs font-semibold text-rose-700 bg-rose-50 px-3 py-1 rounded-full ring-1 ring-rose-600/20">
            Admin Eyes Only
          </span>
        </div>

        <div class="p-6 sm:p-8 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6 text-xs">
          <!-- Company Name -->
          <div class="p-4 bg-slate-50/50 rounded-2xl border border-slate-100 space-y-1">
            <span class="text-slate-400 font-medium block">Nama Perusahaan</span>
            <p class="text-sm font-bold text-slate-900">{{ company.company_name }}</p>
          </div>

          <!-- Company Email -->
          <div class="p-4 bg-slate-50/50 rounded-2xl border border-slate-100 space-y-1">
            <span class="text-slate-400 font-medium block">Email Perusahaan</span>
            <p class="text-sm font-bold text-slate-900 flex items-center gap-1.5">
              <Mail class="w-4 h-4 text-slate-400" />
              {{ company.company_email }}
            </p>
          </div>

          <!-- Sector -->
          <div class="p-4 bg-slate-50/50 rounded-2xl border border-slate-100 space-y-1">
            <span class="text-slate-400 font-medium block">Jenis / Bidang Usaha</span>
            <p class="text-sm font-bold text-slate-900 flex items-center gap-1.5">
              <Layers class="w-4 h-4 text-indigo-500" />
              {{ company.company_sector?.name || '-' }}
            </p>
          </div>

          <!-- Province -->
          <div class="p-4 bg-slate-50/50 rounded-2xl border border-slate-100 space-y-1">
            <span class="text-slate-400 font-medium block">Provinsi (Location)</span>
            <p class="text-sm font-bold text-slate-900 flex items-center gap-1.5">
              <MapPin class="w-4 h-4 text-emerald-500" />
              {{ company.province?.name || '-' }}
            </p>
          </div>

          <!-- PIC Name & Position -->
          <div class="p-4 bg-slate-50/50 rounded-2xl border border-slate-100 space-y-1">
            <span class="text-slate-400 font-medium block">Nama PIC & Jabatan</span>
            <p class="text-sm font-bold text-slate-900 flex items-center gap-1.5">
              <User class="w-4 h-4 text-rose-500" />
              {{ company.pic_name }} ({{ company.pic_position }})
            </p>
          </div>

          <!-- PIC Contact -->
          <div class="p-4 bg-slate-50/50 rounded-2xl border border-slate-100 space-y-1">
            <span class="text-slate-400 font-medium block">Kontak PIC</span>
            <p class="text-sm font-mono font-bold text-slate-900 flex items-center gap-1.5">
              <Phone class="w-4 h-4 text-slate-400" />
              {{ company.pic_contact }}
            </p>
          </div>

          <!-- Requirement Count -->
          <div class="p-4 bg-slate-50/50 rounded-2xl border border-slate-100 space-y-1">
            <span class="text-slate-400 font-medium block">Jumlah Kebutuhan Loker</span>
            <p class="text-sm font-bold text-slate-900">{{ company.job_vacancy_count || 1 }} Position(s)</p>
          </div>

          <!-- Application Method & Destination -->
          <div class="p-4 bg-slate-50/50 rounded-2xl border border-slate-100 space-y-1 lg:col-span-2">
            <span class="text-slate-400 font-medium block">Default Cara Melamar & Tujuan</span>
            <p class="text-sm font-bold text-slate-900 flex items-center gap-2">
              <Send class="w-4 h-4 text-slate-400" />
              Via {{ company.application_method || 'Email' }}:
              <span class="font-mono text-indigo-600 font-normal">{{ company.application_destination || '-' }}</span>
            </p>
          </div>
        </div>
      </div>

      <!-- SECTION 2: Job Vacancies for this Company -->
      <div class="bg-white rounded-3xl border border-slate-200/90 shadow-2xs overflow-hidden">
        <div class="p-6 bg-slate-50/80 border-b border-slate-200/80 flex items-center justify-between">
          <div class="flex items-center gap-2.5">
            <FileText class="w-5 h-5 text-indigo-600" />
            <h2 class="text-base font-bold text-slate-900">
              2. Job Vacancies ({{ company.job_vacancies?.length || 0 }})
            </h2>
          </div>
        </div>

        <div v-if="!company.job_vacancies?.length" class="p-8 text-center text-xs text-slate-400">
          This company has not created any job vacancies yet.
        </div>

        <div v-else class="divide-y divide-slate-100">
          <div
            v-for="v in company.job_vacancies"
            :key="v.id"
            class="p-5 hover:bg-slate-50/80 transition-colors flex flex-col sm:flex-row sm:items-center justify-between gap-4 text-xs"
          >
            <div class="space-y-1">
              <RouterLink
                :to="`/admin/vacancies/${v.id}`"
                class="font-bold text-sm text-slate-900 hover:text-indigo-600 block"
              >
                {{ v.position }}
              </RouterLink>
              <p class="text-slate-500">
                Deadline: <strong class="text-slate-700">{{ formatDate(v.application_deadline) }}</strong> &bull;
                Method: {{ v.application_method }} ({{ v.application_destination }})
              </p>
            </div>

            <div class="flex items-center gap-3 shrink-0">
              <Badge :status="v.status" size="sm" />
              <RouterLink
                :to="`/admin/vacancies/${v.id}`"
                class="inline-flex items-center gap-1.5 px-3 py-1.5 text-xs font-semibold text-slate-700 bg-slate-100 hover:bg-slate-200 rounded-lg transition-colors"
              >
                <Eye class="w-3.5 h-3.5" />
                Inspect
              </RouterLink>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>
