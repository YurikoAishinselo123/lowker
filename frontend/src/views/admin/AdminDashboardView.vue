<script setup lang="ts">
import { ref, onMounted, computed } from 'vue';
import { adminApi } from '../../api/admin';
import type { AdminDashboardStats } from '../../types';
import StatCard from '../../components/charts/StatCard.vue';
import SimpleBarChart from '../../components/charts/SimpleBarChart.vue';
import Badge from '../../components/common/Badge.vue';
import SkeletonLoader from '../../components/common/SkeletonLoader.vue';
import { formatDate } from '../../utils/formatters';
import {
  Building2,
  Users,
  FileText,
  CheckCircle2,
  Archive,
  ArrowRight,
  ShieldCheck,
} from 'lucide-vue-next';

const stats = ref<AdminDashboardStats | null>(null);
const loading = ref(true);

onMounted(async () => {
  loading.value = true;
  try {
    const res = await adminApi.getDashboard();
    if (res.success && res.data) {
      stats.value = res.data;
    }
  } finally {
    loading.value = false;
  }
});

const sectorChartData = computed(() => {
  if (!stats.value?.sector_stats) return [];
  return stats.value.sector_stats.map((s) => ({
    label: s.name,
    value: s.vacancies_count,
  }));
});

const provinceChartData = computed(() => {
  if (!stats.value?.province_stats) return [];
  return stats.value.province_stats.map((p) => ({
    label: p.name,
    value: p.vacancies_count,
  }));
});

const monthlyTrendData = computed(() => {
  if (!stats.value?.monthly_trends) return [];
  return stats.value.monthly_trends.map((m) => ({
    label: m.month,
    value: m.count,
  }));
});
</script>

<template>
  <div class="space-y-8 max-w-7xl mx-auto">
    <!-- Admin Hero Banner -->
    <div class="bg-gradient-to-r from-rose-900 via-rose-800 to-slate-900 p-6 sm:p-8 rounded-3xl text-white shadow-xl shadow-rose-950/10 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
      <div>
        <div class="inline-flex items-center gap-1.5 px-3 py-1 bg-white/10 backdrop-blur-md rounded-full text-xs font-semibold text-rose-200 mb-3">
          <ShieldCheck class="w-3.5 h-3.5" />
          System Administrator Oversight
        </div>
        <h1 class="text-2xl sm:text-3xl font-extrabold tracking-tight">
          Admin Operations Dashboard
        </h1>
        <p class="text-xs text-rose-200 mt-1 max-w-xl leading-relaxed">
          Monitor registered companies, access internal PIC intelligence, and review generated vacancies.
        </p>
      </div>

      <div class="flex items-center gap-2">
        <RouterLink
          to="/admin/companies"
          class="px-4 py-2 text-xs font-bold text-slate-900 bg-white hover:bg-slate-100 rounded-xl shadow-xs transition-colors"
        >
          View All Companies
        </RouterLink>
      </div>
    </div>

    <!-- Summary KPI Cards -->
    <div v-if="loading" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-4">
      <SkeletonLoader v-for="i in 5" :key="i" type="card" />
    </div>

    <div v-else-if="stats" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-4">
      <StatCard
        title="Total Companies"
        :value="stats.counts.total_companies"
        subtitle="Registered entities"
        color="indigo"
      >
        <template #icon><Building2 class="w-5 h-5" /></template>
      </StatCard>

      <StatCard
        title="Total Users"
        :value="stats.counts.total_users"
        subtitle="Active user accounts"
        color="sky"
      >
        <template #icon><Users class="w-5 h-5" /></template>
      </StatCard>

      <StatCard
        title="Total Vacancies"
        :value="stats.counts.total_vacancies"
        subtitle="All announcements"
        color="amber"
      >
        <template #icon><FileText class="w-5 h-5" /></template>
      </StatCard>

      <StatCard
        title="Active Vacancies"
        :value="stats.counts.active_vacancies"
        subtitle="Live announcements"
        color="emerald"
      >
        <template #icon><CheckCircle2 class="w-5 h-5" /></template>
      </StatCard>

      <StatCard
        title="Closed Vacancies"
        :value="stats.counts.closed_vacancies"
        subtitle="Completed or closed"
        color="rose"
      >
        <template #icon><Archive class="w-5 h-5" /></template>
      </StatCard>
    </div>

    <!-- Charts Breakdown Grid -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
      <SimpleBarChart
        title="Vacancies by Business Sector"
        :data="sectorChartData"
        bar-color="bg-indigo-600"
      />

      <SimpleBarChart
        title="Vacancies by Province"
        :data="provinceChartData"
        bar-color="bg-emerald-600"
      />

      <SimpleBarChart
        title="Monthly Vacancy Creation Trend"
        :data="monthlyTrendData"
        bar-color="bg-rose-600"
      />
    </div>

    <!-- Cross-Company Recent Activities -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
      <!-- Recent Vacancies -->
      <div class="bg-white rounded-2xl border border-slate-200/80 shadow-2xs overflow-hidden">
        <div class="p-5 border-b border-slate-100 flex items-center justify-between">
          <div class="flex items-center gap-2">
            <FileText class="w-4 h-4 text-indigo-600" />
            <h3 class="text-sm font-bold text-slate-900">Recent Generated Vacancies</h3>
          </div>
          <RouterLink
            to="/admin/vacancies"
            class="text-xs font-semibold text-rose-600 hover:text-rose-700 flex items-center gap-1"
          >
            Manage all
            <ArrowRight class="w-3.5 h-3.5" />
          </RouterLink>
        </div>

        <div v-if="loading" class="p-6">
          <SkeletonLoader :lines="4" />
        </div>

        <div v-else-if="!stats?.recent_vacancies?.length" class="p-8 text-center text-xs text-slate-400">
          No vacancies in the system.
        </div>

        <div v-else class="divide-y divide-slate-100">
          <div
            v-for="v in stats.recent_vacancies"
            :key="v.id"
            class="p-4 hover:bg-slate-50 transition-colors flex items-center justify-between gap-4 text-xs"
          >
            <div class="min-w-0">
              <RouterLink
                :to="`/admin/vacancies/${v.id}`"
                class="font-bold text-slate-900 hover:text-rose-600 truncate block"
              >
                {{ v.position }}
              </RouterLink>
              <p class="text-slate-400 mt-0.5">
                {{ v.company?.company_name }} &bull; {{ formatDate(v.created_at) }}
              </p>
            </div>
            <div class="flex items-center gap-2 shrink-0">
              <Badge :status="v.status" size="sm" />
              <RouterLink
                :to="`/admin/vacancies/${v.id}`"
                class="p-1 text-slate-400 hover:text-slate-600"
              >
                <ArrowRight class="w-4 h-4" />
              </RouterLink>
            </div>
          </div>
        </div>
      </div>

      <!-- Recent Companies -->
      <div class="bg-white rounded-2xl border border-slate-200/80 shadow-2xs overflow-hidden">
        <div class="p-5 border-b border-slate-100 flex items-center justify-between">
          <div class="flex items-center gap-2">
            <Building2 class="w-4 h-4 text-rose-600" />
            <h3 class="text-sm font-bold text-slate-900">Recently Registered Companies</h3>
          </div>
          <RouterLink
            to="/admin/companies"
            class="text-xs font-semibold text-rose-600 hover:text-rose-700 flex items-center gap-1"
          >
            View all
            <ArrowRight class="w-3.5 h-3.5" />
          </RouterLink>
        </div>

        <div v-if="loading" class="p-6">
          <SkeletonLoader :lines="4" />
        </div>

        <div v-else-if="!stats?.recent_companies?.length" class="p-8 text-center text-xs text-slate-400">
          No companies registered yet.
        </div>

        <div v-else class="divide-y divide-slate-100">
          <div
            v-for="c in stats.recent_companies"
            :key="c.id"
            class="p-4 hover:bg-slate-50 transition-colors flex items-center justify-between gap-4 text-xs"
          >
            <div class="min-w-0">
              <RouterLink
                :to="`/admin/companies/${c.id}`"
                class="font-bold text-slate-900 hover:text-rose-600 truncate block"
              >
                {{ c.company_name }}
              </RouterLink>
              <p class="text-slate-400 mt-0.5">
                PIC: {{ c.pic_name }} ({{ c.pic_contact }}) &bull; {{ c.province?.name || '-' }}
              </p>
            </div>
            <div class="flex items-center gap-2 shrink-0">
              <span class="text-[11px] font-semibold text-indigo-700 bg-indigo-50 px-2 py-0.5 rounded-md">
                {{ c.company_sector?.name || 'General' }}
              </span>
              <RouterLink
                :to="`/admin/companies/${c.id}`"
                class="p-1 text-slate-400 hover:text-slate-600"
              >
                <ArrowRight class="w-4 h-4" />
              </RouterLink>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>
