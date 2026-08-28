import { defineStore } from 'pinia';
import { ref } from 'vue';
import { vacancyApi, type VacancyFilterParams } from '../api/vacancy';
import type { JobVacancy, UserDashboardStats } from '../types';

export const useVacancyStore = defineStore('vacancy', () => {
  const vacancies = ref<JobVacancy[]>([]);
  const currentVacancy = ref<JobVacancy | null>(null);
  const dashboardStats = ref<UserDashboardStats | null>(null);
  const loading = ref(false);
  const statsLoading = ref(false);
  const meta = ref({
    current_page: 1,
    last_page: 1,
    per_page: 10,
    total: 0,
  });

  const fetchVacancies = async (params?: VacancyFilterParams) => {
    loading.value = true;
    try {
      const res = await vacancyApi.getVacancies(params);
      if (res.success && res.data) {
        vacancies.value = res.data;
        if (res.meta) {
          meta.value = res.meta;
        }
      }
      return res;
    } finally {
      loading.value = false;
    }
  };

  const fetchStats = async () => {
    statsLoading.value = true;
    try {
      const res = await vacancyApi.getStats();
      if (res.success && res.data) {
        dashboardStats.value = res.data;
      }
      return res.data;
    } finally {
      statsLoading.value = false;
    }
  };

  const fetchVacancy = async (id: number) => {
    loading.value = true;
    try {
      const res = await vacancyApi.getVacancy(id);
      if (res.success && res.data) {
        currentVacancy.value = res.data;
      }
      return res.data;
    } finally {
      loading.value = false;
    }
  };

  const createVacancy = async (data: any) => {
    return await vacancyApi.createVacancy(data);
  };

  const updateVacancy = async (id: number, data: any) => {
    return await vacancyApi.updateVacancy(id, data);
  };

  const deleteVacancy = async (id: number) => {
    const res = await vacancyApi.deleteVacancy(id);
    if (res.success) {
      vacancies.value = vacancies.value.filter((v) => v.id !== id);
    }
    return res;
  };

  const duplicateVacancy = async (id: number) => {
    return await vacancyApi.duplicateVacancy(id);
  };

  return {
    vacancies,
    currentVacancy,
    dashboardStats,
    loading,
    statsLoading,
    meta,
    fetchVacancies,
    fetchStats,
    fetchVacancy,
    createVacancy,
    updateVacancy,
    deleteVacancy,
    duplicateVacancy,
  };
});
