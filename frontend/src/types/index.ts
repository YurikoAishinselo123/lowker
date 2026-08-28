export type Role = 'user' | 'admin';
export type UserStatus = 'active' | 'inactive';
export type VacancyStatus = 'draft' | 'published' | 'closed' | 'archived';
export type ApplicationMethod = 'email' | 'website';

export interface User {
  id: number;
  name: string;
  email: string;
  role: Role;
  status: UserStatus;
  company?: Company;
  job_vacancies_count?: number;
  created_at?: string;
  updated_at?: string;
}

export interface Province {
  id: number;
  name: string;
  code: string | null;
}

export interface CompanySector {
  id: number;
  name: string;
  status: 'active' | 'inactive';
  companies_count?: number;
}

export interface Company {
  id: number;
  user_id: number;
  company_name: string;
  company_email: string;
  pic_name: string;
  pic_position: string;
  pic_contact: string;
  province_id: number | null;
  company_sector_id: number | null;
  job_vacancy_count: number;
  application_method: ApplicationMethod | null;
  application_destination: string | null;
  completion_percentage?: number;
  province?: Province;
  company_sector?: CompanySector;
  job_vacancies_count?: number;
  job_vacancies?: JobVacancy[];
  user?: User;
  created_at?: string;
  updated_at?: string;
}

export interface JobVacancy {
  id: number;
  company_id: number;
  user_id: number;
  position: string;
  qualifications: string[];
  job_description: string[];
  application_method: ApplicationMethod;
  application_destination: string;
  application_deadline: string;
  generated_content: string | null;
  status: VacancyStatus;
  company?: Company;
  user?: User;
  created_at?: string;
  updated_at?: string;
}

/**
 * Strictly isolates vacancy data from internal PIC and private company fields.
 */
export interface VacancyTemplateData {
  companyName: string;
  position: string;
  qualifications: string[];
  jobDescription: string[];
  applicationMethod: ApplicationMethod;
  applicationDestination: string;
  applicationDeadline: string;
}

export interface ApiResponse<T = any> {
  success: boolean;
  message?: string;
  data: T;
  meta?: {
    current_page: number;
    last_page: number;
    per_page: number;
    total: number;
  };
  errors?: Record<string, string[]>;
}

export interface UserDashboardStats {
  counts: {
    total: number;
    published: number;
    draft: number;
    closed: number;
  };
  company_completion: number;
  recent_vacancies: JobVacancy[];
  upcoming_deadlines: JobVacancy[];
}

export interface AdminDashboardStats {
  counts: {
    total_companies: number;
    total_users: number;
    total_vacancies: number;
    active_vacancies: number;
    closed_vacancies: number;
    draft_vacancies: number;
  };
  sector_stats: Array<{ id: number; name: string; vacancies_count: number }>;
  province_stats: Array<{ id: number; name: string; vacancies_count: number }>;
  monthly_trends: Array<{ month: string; count: number }>;
  recent_vacancies: JobVacancy[];
  recent_companies: Company[];
}
