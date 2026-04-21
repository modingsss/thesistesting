import { createRouter, createWebHistory } from 'vue-router';
import { getDesignatedDashboardPath, isPathAllowedForUser, normalizeRole } from '../utils/roleRouting';

const LandingPage = () => import('../pages/LandingPage.vue');
const Register = () => import('../pages/Register.vue');
const Login = () => import('../pages/Login.vue');
const RegisterMember = () => import('../pages/RegisterMember.vue');
const MemberVerification = () => import('../pages/MemberVerification.vue');
const MemberDashboard = () => import('../pages/MemberDashboard.vue');
const Contact = () => import('../pages/Contact.vue');
const ForgotPassword = () => import('../pages/ForgotPassword.vue');

const AdminDashboard = () => import('../pages/AdminDashboard.vue');
const RequirementsDashboard = () => import('../pages/Dashboard.vue');
const TrainingDashboard = () => import('../pages/TrainingDashboard.vue');
const DynamicRoleDashboard = () => import('../pages/DynamicRoleDashboard.vue');

function redirectToRoleDashboardTab(tab) {
  return (to) => ({
    path: '/role-dashboard',
    query: {
      ...to.query,
      tab,
    },
  });
}

const LEGACY_ROLE_TAB_ALIASES = {
  '/finance': 'finance',
  '/finance-department': 'finance',
  '/frontdesk': 'frontdesk',
  '/role-dashboard/finance': 'finance',
  '/role-dashboard/frontdesk': 'frontdesk',
  '/hr': 'employee-management',
  '/hr-department': 'employee-management',
  '/hr-manager': 'employee-management',
  '/role-dashboard/hr': 'employee-management',
};

const router = createRouter({
  history: createWebHistory(),
  routes: [
    { path: '/', component: LandingPage },
    { path: '/login', component: Login },
    { path: '/register', component: Register },
    { path: '/register/member', component: RegisterMember },
    { path: '/member/verification', component: MemberVerification, meta: { requiresAuth: true } },
    { path: '/member/dashboard', component: MemberDashboard, meta: { requiresAuth: true } },
    { path: '/contact', component: Contact },
    { path: '/forgot-password', component: ForgotPassword },

    // ✅ Redirect /dashboard to /dashboard/requirements
    {
      path: '/dashboard',
      redirect: '/dashboard/requirements',
    },

    // 🟡 TRAINING CENTER – REQUIREMENTS (pending / rejected)
    {
      path: '/dashboard/requirements',
      component: RequirementsDashboard,
      meta: { requiresAuth: true },
    },

    // 🟢 TRAINING CENTER – MAIN APP (approved)
    {
      path: '/dashboard/app',
      component: TrainingDashboard,
      meta: { requiresAuth: true },
    },
    
    // Alternative route for training dashboard
    {
      path: '/training-dashboard',
      component: TrainingDashboard,
      meta: { requiresAuth: true },
    },

    // 🧑‍💼 HUMAN RESOURCES
    {
      path: '/hr-department',
      redirect: redirectToRoleDashboardTab('employee-management'),
    },
    
    // Alternative route
    {
      path: '/hr',
      redirect: redirectToRoleDashboardTab('employee-management'),
    },

    // 💳 FINANCE
    {
      path: '/finance-department',
      redirect: redirectToRoleDashboardTab('finance'),
    },

    {
      path: '/finance',
      redirect: redirectToRoleDashboardTab('finance'),
    },

    // 👷 STAFF DASHBOARD
    {
      path: '/employee',
      redirect: '/role-dashboard',
    },

    // 🎫 FRONTDESK DASHBOARD
    {
      path: '/frontdesk',
      redirect: redirectToRoleDashboardTab('frontdesk'),
    },

    // 👔 HUMAN RESOURCES MANAGER DASHBOARD
    {
      path: '/hr-manager',
      redirect: redirectToRoleDashboardTab('employee-management'),
    },

    {
      path: '/role-dashboard',
      component: DynamicRoleDashboard,
      meta: { requiresAuth: true },
    },

    {
      path: '/role-dashboard/hr',
      redirect: redirectToRoleDashboardTab('employee-management'),
    },

    {
      path: '/role-dashboard/finance',
      redirect: redirectToRoleDashboardTab('finance'),
    },

    {
      path: '/role-dashboard/frontdesk',
      redirect: redirectToRoleDashboardTab('frontdesk'),
    },

    // 👑 ADMIN
    {
      path: '/admin/dashboard',
      component: AdminDashboard,
      meta: { requiresAuth: true, adminOnly: true },
    },
  ],
});

/**
 * 🔐 GLOBAL NAVIGATION GUARD
 */
router.beforeEach(async (to, from, next) => {
  // Keep module access inside DynamicRoleDashboard tabs.
  const normalizedToPath = String(to.path || '').toLowerCase();
  const mappedTab = LEGACY_ROLE_TAB_ALIASES[normalizedToPath];
  if (mappedTab) {
    return next({
      path: '/role-dashboard',
      query: {
        ...to.query,
        tab: mappedTab,
      },
      replace: true,
    });
  }

  const publicPaths = new Set([
    '/',
    '/login',
    '/register',
    '/register/member',
    '/contact',
    '/forgot-password',
  ]);

  const token = localStorage.getItem('token') || localStorage.getItem('member_token');
  const isPublicPath = publicPaths.has(to.path);

  if (!token) {
    if (to.meta.requiresAuth) return next('/login');
    return next();
  }

  try {
    const res = await fetch('http://localhost:8000/api/user', {
      headers: {
        Authorization: `Bearer ${token}`,
        Accept: 'application/json',
      },
    });

    // 🚨 handle unauthorized properly
    if (res.status === 401) {
      localStorage.removeItem('token');
      localStorage.removeItem('member_token');
      if (!to.meta.requiresAuth) return next();
      return next('/login');
    }

    const user = await res.json();
    const designatedPath = getDesignatedDashboardPath(user);
    const role = normalizeRole(user);

    if (role === 'owner' && normalizedToPath.startsWith('/role-dashboard')) {
      return next(designatedPath);
    }

    // 👑 ADMIN ACCESS
    if (to.meta.adminOnly && role !== 'admin') {
      return next(designatedPath);
    }

    if (isPublicPath) {
      return next(designatedPath);
    }

    if (!isPathAllowedForUser(user, to.path)) {
      return next(designatedPath);
    }

    next();
  } catch (error) {
    localStorage.removeItem('token');
    localStorage.removeItem('member_token');
    if (!to.meta.requiresAuth) return next();
    return next('/login');
  }
});

export default router;