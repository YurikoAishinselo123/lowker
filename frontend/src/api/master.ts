import api from './client';
import type { ApiResponse, Province, CompanySector } from '../types';

export const masterApi = {
  getProvinces: async () => {
    const res = await api.get<ApiResponse<Province[]>>('/provinces');
    return res.data;
  },

  getCompanySectors: async () => {
    const res = await api.get<ApiResponse<CompanySector[]>>('/company-sectors');
    return res.data;
  },
};
