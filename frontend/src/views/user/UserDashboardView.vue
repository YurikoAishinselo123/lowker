<script setup lang="ts">
import { onMounted } from 'vue';
import { useVacancyStore } from '../../stores/vacancy';
import { useCompanyStore } from '../../stores/company';
import StatCard from '../../components/charts/StatCard.vue';
import Badge from '../../components/common/Badge.vue';
import SkeletonLoader from '../../components/common/SkeletonLoader.vue';
import { formatDate } from '../../utils/formatters';
import {
  FileText,
  CheckCircle2,
  FileEdit,
  Archive,
  Building2,
  Calendar,
  Sparkles,
  ArrowRight,
  Plus,
  ChevronRight,
} from 'lucide-vue-next';

const vacancyStore = useVacancyStore();
const companyStore = useCompanyStore();

onMounted(async () => {
  await Promise.all([
    vacancyStore.fetchStats(),
    companyStore.fetchProfile(),
  ]);
});
</script>

<template>
  <div class="space-y-8">
    <!-- Header banner with CTA -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 bg-gradient-to-r from-indigo-900 via-indigo-800 to-slate-900 p-6 sm:p-8 rounded-3xl text-white shadow-xl shadow-indigo-950/10">
      <div class="space-y-1">
        <h1 class="text-2xl sm:text-3xl font-extrabold tracking-tight">
          Employer Dashboard
        </h1>
        <p class="text-sm text-indigo-200">
          Generate standardized vacancies and manage active recruitment postings.
        </p>
      </div>

      <div class="flex items-center gap-3">
        <RouterLink
          to="/dashboard/vacancies/create"
          class="inline-flex items-center gap-2 px-5 py-2.5 text-sm font-bold text-slate-900 bg-white hover:bg-slate-100 rounded-xl shadow-md transition-transform hover:scale-[1.02]"
        >
          <Sparkles class="w-4 h-4 text-indigo-600" />
          Create New Vacancy
        </RouterLink>
      </div>
    </div>

    <!-- Company Profile Completion Alert Card -->
    <div
      v-if="companyStore.company"
      class="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-2xs flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4"
    >
      <div class="flex items-center gap-4">
        <div class="p-3 bg-indigo-50 text-indigo-600 rounded-xl">
          <Building2 class="w-6 h-6" />
        </div>
        <div>
          <h3 class="text-sm font-bold text-slate-900">
            {{ companyStore.company.company_name || 'Your Company Profile' }}
          </h3>
          <div class="flex items-center gap-3 mt-1.5">
            <div class="w-36 sm:w-48 h-2 bg-slate-100 rounded-full overflow-hidden">
              <div
                class="h-full bg-emerald-500 rounded-full transition-all duration-500"
                :style="{ width: `${companyStore.company.completion_percentage || 0}%` }"
              />
            </div>
            <span class="text-xs font-bold text-slate-700">
              {{ companyStore.company.completion_percentage || 0 }}% Complete
            </span>
          </div>
        </div>
      </div>

      <RouterLink
        to="/dashboard/company"
        class="inline-flex items-center gap-1.5 text-xs font-semibold text-indigo-600 hover:text-indigo-700 bg-indigo-50 hover:bg-indigo-100 px-3.5 py-2 rounded-xl transition-colors"
      >
        <span>Complete Company Profile</span>
        <ChevronRight class="w-3.5 h-3.5" />
      </RouterLink>
    </div>

    <div
      v-else-if="!companyStore.loading"
      class="bg-amber-50 border border-amber-200 rounded-2xl p-5 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4"
    >
      <div class="flex items-center gap-3">
        <Building2 class="w-6 h-6 text-amber-600" />
        <div>
          <h3 class="text-sm font-bold text-amber-900">No Company Profile Set</h3>
          <p class="text-xs text-amber-700 mt-0.5">
            Set up your company information to auto-populate future vacancies.
          </p>
        </div>
      </div>
      <RouterLink
        to="/dashboard/company"
        class="px-4 py-2 text-xs font-bold bg-amber-600 hover:bg-amber-700 text-white rounded-xl shadow-xs transition-colors"
      >
        Set Up Company Profile
      </RouterLink>
    </div>

    <!-- Summary Metric Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
      <StatCard
        title="Total Vacancies"
        :value="vacancyStore.dashboardStats?.counts.total ?? 0"
        subtitle="All created records"
        color="indigo"
      >
        <template #icon>
          <FileText class="w-5 h-5" />
        </template>
      </StatCard>

      <StatCard
        title="Active / Published"
        :value="vacancyStore.dashboardStats?.counts.published ?? 0"
        subtitle="Live announcements"
        color="emerald"
      >
        <template #icon>
          <CheckCircle2 class="w-5 h-5" />
        </template>
      </StatCard>

      <StatCard
        title="Draft Vacancies"
        :value="vacancyStore.dashboardStats?.counts.draft ?? 0"
        subtitle="Unpublished drafts"
        color="amber"
      >
        <template #icon>
          <FileEdit class="w-5 h-5" />
        </template>
      </StatCard>

      <StatCard
        title="Closed / Archived"
        :value="vacancyStore.dashboardStats?.counts.closed ?? 0"
        subtitle="Expired or completed"
        color="rose"
      >
        <template #icon>
          <Archive class="w-5 h-5" />
        </template>
      </StatCard>
    </div>

    <!-- Content Sections: Recent Vacancies & Upcoming Deadlines -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
      <!-- Recent Vacancies (2 cols) -->
      <div class="lg:col-span-2 bg-white rounded-2xl border border-slate-200/80 shadow-2xs overflow-hidden">
        <div class="p-5 border-b border-slate-100 flex items-center justify-between">
          <div class="flex items-center gap-2">
            <FileText class="w-4 h-4 text-indigo-600" />
            <h2 class="text-sm font-bold text-slate-900">Recent Vacancies</h2>
          </div>
          <RouterLink
            to="/dashboard/vacancies"
            class="text-xs font-semibold text-indigo-600 hover:text-indigo-700 flex items-center gap-1"
          >
            View all
            <ArrowRight class="w-3.5 h-3.5" />
          </RouterLink>
        </div>

        <div v-if="vacancyStore.statsLoading" class="p-6">
          <SkeletonLoader :lines="4" />
        </div>

        <div
          v-else-if="!vacancyStore.dashboardStats?.recent_vacancies?.length"
          class="p-10 text-center text-slate-400 text-xs"
        >
          <FileText class="w-8 h-8 mx-auto text-slate-300 mb-2" />
          No vacancies generated yet.
          <div class="mt-3">
            <RouterLink
              to="/dashboard/vacancies/create"
              class="inline-flex items-center gap-1 px-3 py-1.5 bg-indigo-50 text-indigo-600 font-semibold rounded-lg text-xs hover:bg-indigo-100"
            >
              <Plus class="w-3.5 h-3.5" />
              Create First Vacancy
            </RouterLink>
          </div>
        </div>

        <div v-else class="divide-y divide-slate-100">
          <div
            v-for="v in vacancyStore.dashboardStats.recent_vacancies"
            :key="v.id"
            class="p-4 hover:bg-slate-50 transition-colors flex items-center justify-between gap-4"
          >
            <div class="min-w-0">
              <RouterLink
                :to="`/dashboard/vacancies/${v.id}`"
                class="text-sm font-semibold text-slate-900 hover:text-indigo-600 truncate block"
              >
                {{ v.position }}
              </RouterLink>
              <p class="text-xs text-slate-400 mt-0.5">
                Created on {{ formatDate(v.created_at) }} &bull; Deadline {{ formatDate(v.application_deadline) }}
              </p>
            </div>

            <div class="flex items-center gap-3 shrink-0">
              <Badge :status="v.status" size="sm" />
              <RouterLink
                :to="`/dashboard/vacancies/${v.id}`"
                class="p-1.5 text-slate-400 hover:text-slate-600 hover:bg-slate-100 rounded-lg transition-colors"
                title="View details"
              >
                <ChevronRight class="w-4 h-4" />
              </RouterLink>
            </div>
          </div>
        </div>
      </div>

      <!-- Upcoming Deadlines (1 col) -->
      <div class="bg-white rounded-2xl border border-slate-200/80 shadow-2xs overflow-hidden flex flex-col">
        <div class="p-5 border-b border-slate-100 flex items-center justify-between">
          <div class="flex items-center gap-2">
            <Calendar class="w-4 h-4 text-amber-500" />
            <h2 class="text-sm font-bold text-slate-900">Upcoming Deadlines</h2>
          </div>
        </div>

        <div v-if="vacancyStore.statsLoading" class="p-6">
          <SkeletonLoader :lines="3" />
        </div>

        <div
          v-else-if="!vacancyStore.dashboardStats?.upcoming_deadlines?.length"
          class="p-8 text-center text-slate-400 text-xs my-auto"
        >
          <Calendar class="w-7 h-7 mx-auto text-slate-300 mb-2" />
          No active deadlines coming up.
        </div>

        <div v-else class="divide-y divide-slate-100 flex-1">
          <div
            v-for="item in vacancyStore.dashboardStats.upcoming_deadlines"
            :key="item.id"
            class="p-4 hover:bg-slate-50 transition-colors"
          >
            <div class="flex items-center justify-between gap-2">
              <span class="text-xs font-bold text-slate-900 truncate">
                {{ item.position }}
              </span>
              <span class="text-[11px] font-semibold text-rose-600 bg-rose-50 px-2 py-0.5 rounded-md shrink-0">
                {{ formatDate(item.application_deadline) }}
              </span>
            </div>
            <p class="text-[11px] text-slate-400 mt-1 truncate">
              Via {{ item.application_method }}: {{ item.application_destination }}
            </p>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>
