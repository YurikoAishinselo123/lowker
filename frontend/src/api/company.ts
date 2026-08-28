import api from './client';
import type { ApiResponse, Company } from '../types';

export const companyApi = {
  getProfile: async () => {
    const res = await api.get<ApiResponse<Company | null>>('/company');
    return res.data;
  },

  updateProfile: async (data: Partial<Company>) => {
    const res = await api.put<ApiResponse<Company>>('/company', data);
    return res.data;
  },
};
