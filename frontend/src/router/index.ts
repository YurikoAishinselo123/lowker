import { createRouter, createWebHistory, type RouteRecordRaw } from 'vue-router';
import { useAuthStore } from '../stores/auth';

// Public Views
import LandingView from '../views/LandingView.vue';
import LoginView from '../views/auth/LoginView.vue';
import RegisterView from '../views/auth/RegisterView.vue';
import ForgotPasswordView from '../views/auth/ForgotPasswordView.vue';
import ResetPasswordView from '../views/auth/ResetPasswordView.vue';

// Layouts
import AppLayout from '../layouts/AppLayout.vue';
import AdminLayout from '../layouts/AdminLayout.vue';

// User Views
import UserDashboardView from '../views/user/UserDashboardView.vue';
import CompanyProfileView from '../views/user/CompanyProfileView.vue';
import VacancyListView from '../views/user/VacancyListView.vue';
import VacancyCreateView from '../views/user/VacancyCreateView.vue';
import VacancyEditView from '../views/user/VacancyEditView.vue';
import VacancyDetailView from '../views/user/VacancyDetailView.vue';

// Admin Views
import AdminDashboardView from '../views/admin/AdminDashboardView.vue';
import AdminCompanyListView from '../views/admin/AdminCompanyListView.vue';
import AdminCompanyDetailView from '../views/admin/AdminCompanyDetailView.vue';
import AdminVacancyListView from '../views/admin/AdminVacancyListView.vue';
import AdminVacancyDetailView from '../views/admin/AdminVacancyDetailView.vue';
import AdminUserListView from '../views/admin/AdminUserListView.vue';
import AdminSectorListView from '../views/admin/AdminSectorListView.vue';

const routes: Array<RouteRecordRaw> = [
  // Public
  {
    path: '/',
    name: 'landing',
    component: LandingView,
    meta: { guestOnly: false },
  },
  {
    path: '/login',
    name: 'login',
    component: LoginView,
    meta: { guestOnly: true },
  },
  {
    path: '/register',
    name: 'register',
    component: RegisterView,
    meta: { guestOnly: true },
  },
  {
    path: '/forgot-password',
    name: 'forgot-password',
    component: ForgotPasswordView,
    meta: { guestOnly: true },
  },
  {
    path: '/reset-password',
    name: 'reset-password',
    component: ResetPasswordView,
    meta: { guestOnly: true },
  },

  // User Space (Inside AppLayout)
  {
    path: '/dashboard',
    component: AppLayout,
    meta: { requiresAuth: true },
    children: [
      {
        path: '',
        name: 'user-dashboard',
        component: UserDashboardView,
      },
      {
        path: 'company',
        name: 'user-company-profile',
        component: CompanyProfileView,
      },
      {
        path: 'vacancies',
        name: 'user-vacancies',
        component: VacancyListView,
      },
      {
        path: 'vacancies/create',
        name: 'user-vacancy-create',
        component: VacancyCreateView,
      },
      {
        path: 'vacancies/:id',
        name: 'user-vacancy-detail',
        component: VacancyDetailView,
      },
      {
        path: 'vacancies/:id/edit',
        name: 'user-vacancy-edit',
        component: VacancyEditView,
      },
    ],
  },

  // Admin Space (Inside AdminLayout)
  {
    path: '/admin',
    component: AdminLayout,
    meta: { requiresAuth: true, role: 'admin' },
    children: [
      {
        path: 'dashboard',
        name: 'admin-dashboard',
        component: AdminDashboardView,
      },
      {
        path: 'companies',
        name: 'admin-companies',
        component: AdminCompanyListView,
      },
      {
        path: 'companies/:id',
        name: 'admin-company-detail',
        component: AdminCompanyDetailView,
      },
      {
        path: 'vacancies',
        name: 'admin-vacancies',
        component: AdminVacancyListView,
      },
      {
        path: 'vacancies/:id',
        name: 'admin-vacancy-detail',
        component: AdminVacancyDetailView,
      },
      {
        path: 'users',
        name: 'admin-users',
        component: AdminUserListView,
      },
      {
        path: 'sectors',
        name: 'admin-sectors',
        component: AdminSectorListView,
      },
    ],
  },

  // 404 Fallback
  {
    path: '/:pathMatch(.*)*',
    redirect: '/',
  },
];

const router = createRouter({
  history: createWebHistory(),
  routes,
  scrollBehavior() {
    return { top: 0 };
  },
});

// Navigation Guards
router.beforeEach((to, _from, next) => {
  const authStore = useAuthStore();

  if (to.meta.requiresAuth && !authStore.isAuthenticated) {
    next({ name: 'login' });
    return;
  }

  if (to.meta.role === 'admin' && !authStore.isAdmin) {
    next({ name: 'user-dashboard' });
    return;
  }

  if (to.meta.guestOnly && authStore.isAuthenticated) {
    if (authStore.isAdmin) {
      next({ name: 'admin-dashboard' });
    } else {
      next({ name: 'user-dashboard' });
    }
    return;
  }

  next();
});

export default router;
