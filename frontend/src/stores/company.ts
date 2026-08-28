import { defineStore } from 'pinia';
import { ref } from 'vue';
import { companyApi } from '../api/company';
import type { Company } from '../types';

export const useCompanyStore = defineStore('company', () => {
  const company = ref<Company | null>(null);
  const loading = ref(false);
  const saving = ref(false);

  const fetchProfile = async () => {
    loading.value = true;
    try {
      const res = await companyApi.getProfile();
      if (res.success) {
        company.value = res.data;
      }
      return res.data;
    } finally {
      loading.value = false;
    }
  };

  const updateProfile = async (data: Partial<Company>) => {
    saving.value = true;
    try {
      const res = await companyApi.updateProfile(data);
      if (res.success && res.data) {
        company.value = res.data;
      }
      return res;
    } finally {
      saving.value = false;
    }
  };

  return {
    company,
    loading,
    saving,
    fetchProfile,
    updateProfile,
  };
});
