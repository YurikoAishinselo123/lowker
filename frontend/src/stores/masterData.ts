import { defineStore } from 'pinia';
import { ref } from 'vue';
import { masterApi } from '../api/master';
import type { Province, CompanySector } from '../types';

export const useMasterDataStore = defineStore('masterData', () => {
  const provinces = ref<Province[]>([]);
  const sectors = ref<CompanySector[]>([]);
  const loadingProvinces = ref(false);
  const loadingSectors = ref(false);

  const fetchProvinces = async (force = false) => {
    if (provinces.value.length > 0 && !force) return;
    loadingProvinces.value = true;
    try {
      const res = await masterApi.getProvinces();
      if (res.success) {
        provinces.value = res.data;
      }
    } finally {
      loadingProvinces.value = false;
    }
  };

  const fetchSectors = async (force = false) => {
    if (sectors.value.length > 0 && !force) return;
    loadingSectors.value = true;
    try {
      const res = await masterApi.getCompanySectors();
      if (res.success) {
        sectors.value = res.data;
      }
    } finally {
      loadingSectors.value = false;
    }
  };

  const init = async () => {
    await Promise.all([fetchProvinces(), fetchSectors()]);
  };

  return {
    provinces,
    sectors,
    loadingProvinces,
    loadingSectors,
    fetchProvinces,
    fetchSectors,
    init,
  };
});
