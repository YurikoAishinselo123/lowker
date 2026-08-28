import api from './client';
import type { ApiResponse, User } from '../types';

export const authApi = {
  login: async (credentials: { email: string; password: string }) => {
    const res = await api.post<ApiResponse<{ user: User; token: string }>>('/auth/login', credentials);
    return res.data;
  },

  register: async (data: { name: string; email: string; password: string; password_confirmation: string }) => {
    const res = await api.post<ApiResponse<{ user: User; token: string }>>('/auth/register', data);
    return res.data;
  },

  logout: async () => {
    const res = await api.post<ApiResponse<void>>('/auth/logout');
    return res.data;
  },

  me: async () => {
    const res = await api.get<ApiResponse<User>>('/me');
    return res.data;
  },

  forgotPassword: async (email: string) => {
    const res = await api.post<ApiResponse<{ token: string; email: string }>>('/auth/forgot-password', { email });
    return res.data;
  },

  resetPassword: async (data: { email: string; token: string; password: string; password_confirmation: string }) => {
    const res = await api.post<ApiResponse<void>>('/auth/reset-password', data);
    return res.data;
  },
};
