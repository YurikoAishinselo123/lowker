import api from './client';
import type {
  AdminDashboardStats,
  ApiResponse,
  Company,
  CompanySector,
  JobVacancy,
  User,
} from '../types';

export const adminApi = {
  getDashboard: async () => {
    const res = await api.get<ApiResponse<AdminDashboardStats>>('/admin/dashboard');
    return res.data;
  },

  getCompanies: async (params?: Record<string, any>) => {
    const res = await api.get<ApiResponse<Company[]>>('/admin/companies', { params });
    return res.data;
  },

  getCompany: async (id: number) => {
    const res = await api.get<ApiResponse<Company>>(`/admin/companies/${id}`);
    return res.data;
  },

  updateCompany: async (id: number, data: Partial<Company>) => {
    const res = await api.put<ApiResponse<Company>>(`/admin/companies/${id}`, data);
    return res.data;
  },

  deleteCompany: async (id: number) => {
    const res = await api.delete<ApiResponse<void>>(`/admin/companies/${id}`);
    return res.data;
  },

  getVacancies: async (params?: Record<string, any>) => {
    const res = await api.get<ApiResponse<JobVacancy[]>>('/admin/vacancies', { params });
    return res.data;
  },

  getVacancy: async (id: number) => {
    const res = await api.get<ApiResponse<JobVacancy>>(`/admin/vacancies/${id}`);
    return res.data;
  },

  updateVacancy: async (id: number, data: Partial<JobVacancy>) => {
    const res = await api.put<ApiResponse<JobVacancy>>(`/admin/vacancies/${id}`, data);
    return res.data;
  },

  deleteVacancy: async (id: number) => {
    const res = await api.delete<ApiResponse<void>>(`/admin/vacancies/${id}`);
    return res.data;
  },

  getUsers: async (params?: Record<string, any>) => {
    const res = await api.get<ApiResponse<User[]>>('/admin/users', { params });
    return res.data;
  },

  updateUserStatus: async (id: number, status: 'active' | 'inactive') => {
    const res = await api.patch<ApiResponse<User>>(`/admin/users/${id}/status`, { status });
    return res.data;
  },

  getSectors: async () => {
    const res = await api.get<ApiResponse<CompanySector[]>>('/admin/company-sectors');
    return res.data;
  },

  createSector: async (data: { name: string; status: 'active' | 'inactive' }) => {
    const res = await api.post<ApiResponse<CompanySector>>('/admin/company-sectors', data);
    return res.data;
  },

  updateSector: async (id: number, data: { name: string; status: 'active' | 'inactive' }) => {
    const res = await api.put<ApiResponse<CompanySector>>(`/admin/company-sectors/${id}`, data);
    return res.data;
  },

  deleteSector: async (id: number) => {
    const res = await api.delete<ApiResponse<void>>(`/admin/company-sectors/${id}`);
    return res.data;
  },
};
