import api from './client';
import type { ApiResponse, JobVacancy, UserDashboardStats } from '../types';

export interface VacancyFilterParams {
  search?: string;
  status?: string;
  date_from?: string;
  date_to?: string;
  sort_by?: string;
  sort_order?: 'asc' | 'desc';
  page?: number;
  per_page?: number;
}

export const vacancyApi = {
  getVacancies: async (params?: VacancyFilterParams) => {
    const res = await api.get<ApiResponse<JobVacancy[]>>('/vacancies', { params });
    return res.data;
  },

  getStats: async () => {
    const res = await api.get<ApiResponse<UserDashboardStats>>('/vacancies/stats');
    return res.data;
  },

  getVacancy: async (id: number) => {
    const res = await api.get<ApiResponse<JobVacancy>>(`/vacancies/${id}`);
    return res.data;
  },

  createVacancy: async (data: Partial<JobVacancy> & { company_name?: string }) => {
    const res = await api.post<ApiResponse<JobVacancy>>('/vacancies', data);
    return res.data;
  },

  updateVacancy: async (id: number, data: Partial<JobVacancy> & { company_name?: string; regenerate?: boolean }) => {
    const res = await api.put<ApiResponse<JobVacancy>>(`/vacancies/${id}`, data);
    return res.data;
  },

  deleteVacancy: async (id: number) => {
    const res = await api.delete<ApiResponse<void>>(`/vacancies/${id}`);
    return res.data;
  },

  duplicateVacancy: async (id: number) => {
    const res = await api.post<ApiResponse<JobVacancy>>(`/vacancies/${id}/duplicate`);
    return res.data;
  },

  generatePreview: async (data: {
    company_name: string;
    position: string;
    qualifications: string[];
    job_description: string[];
    application_method: string;
    application_destination: string;
    application_deadline: string;
  }) => {
    const res = await api.post<ApiResponse<{ generated_content: string }>>('/vacancies/preview', data);
    return res.data;
  },
};
