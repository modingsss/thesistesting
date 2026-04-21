export function normalizeRole(user) {
  if (!user) return '';
  if (user.is_admin || user.role === 'admin') return 'admin';
  return String(user.role || '').toLowerCase();
}

export function hasCustomRoleProfile(user) {
  return Boolean(user?.custom_role_profile);
}

function isInternallyCreatedStaff(user) {
  if (!user) return false;

  const createdByUserId = Number(user.created_by_user_id || 0);
  if (createdByUserId <= 0) return false;

  const primary = normalizeRole(user);
  return primary !== 'admin' && primary !== 'owner' && primary !== 'member';
}

export function getEffectiveRoles(user) {
  if (!user) return [];

  const primary = normalizeRole(user);
  const assigned = Array.isArray(user.assigned_roles)
    ? user.assigned_roles.map((r) => String(r).toLowerCase())
    : [];

  const derived = [];
  const createdByUserId = Number(user.created_by_user_id || 0);
  if (
    createdByUserId > 0
    && primary !== 'admin'
    && primary !== 'owner'
    && primary !== 'member'
    && !assigned.includes('employee')
    && primary !== 'employee'
  ) {
    derived.push('employee');
  }

  return Array.from(new Set([primary, ...assigned, ...derived].filter(Boolean)));
}

function getUserPermissionNames(user) {
  if (!user) return [];

  if (Array.isArray(user.permission_names)) {
    return user.permission_names.map((name) => String(name || '').toLowerCase()).filter(Boolean);
  }

  if (Array.isArray(user.permissions)) {
    return user.permissions
      .map((permission) => (typeof permission === 'string' ? permission : permission?.name || ''))
      .map((name) => String(name || '').toLowerCase())
      .filter(Boolean);
  }

  return [];
}

function hasModuleAccess(user, moduleKey) {
  const permissions = getUserPermissionNames(user);
  if (!permissions.length) return false;

  return permissions.some((permissionName) => permissionName.startsWith(`${moduleKey}_`));
}

function hasPermissionAccessForPath(user, path) {
  const normalizedPath = String(path || '').toLowerCase();

  if (normalizedPath === '/frontdesk') {
    return hasModuleAccess(user, 'frontdesk');
  }

  if (normalizedPath === '/finance' || normalizedPath === '/finance-department') {
    return hasModuleAccess(user, 'finance');
  }

  if (normalizedPath === '/role-dashboard/finance') {
    return hasModuleAccess(user, 'finance');
  }

  if (normalizedPath === '/hr-manager') {
    return hasModuleAccess(user, 'staff_accounts');
  }

  if (normalizedPath === '/hr' || normalizedPath === '/hr-department') {
    return [
      'employees',
      'attendance',
      'leave_management',
      'payroll',
      'training_sessions',
      'staff_accounts',
    ].some((moduleKey) => hasModuleAccess(user, moduleKey));
  }

  if (normalizedPath === '/training-dashboard' || normalizedPath === '/dashboard/app') {
    return [
      'dashboard_reports',
      'staff_accounts',
      'location_management',
      'training_sessions',
    ].some((moduleKey) => hasModuleAccess(user, moduleKey));
  }

  return false;
}

export function hasAnyRole(user, roles) {
  const effective = new Set(getEffectiveRoles(user));
  return roles.some((role) => effective.has(String(role).toLowerCase()));
}

const ROLE_DASHBOARDS = {
  staff: { name: 'Staff Dashboard', path: '/role-dashboard', icon: 'layout' },
};

const ROLE_PORTAL_ITEMS = [
  { role: 'staff', name: 'Staff Dashboard', path: '/role-dashboard', icon: 'layout' },
];

const ROLE_ALLOWED_PATHS = {
  staff: ['/role-dashboard'],
};

// Get all accessible dashboards for a user based on their assigned_roles and primary role
export function getAllAccessibleDashboards(user) {
  if (!user) return [];

  const role = normalizeRole(user);

  if (role === 'admin') {
    return [{ name: 'Admin Dashboard', path: '/admin/dashboard', icon: 'shield', role: 'admin' }];
  }

  if (role === 'member') {
    const path = user?.status === 'approved' ? '/member/dashboard' : '/member/verification';
    return [{ name: 'Member Dashboard', path, icon: 'user', role: 'member' }];
  }

  if (role === 'owner') {
    const status = String(user?.training_center?.status || '').toLowerCase();
    const path = status === 'approved' ? '/training-dashboard' : '/dashboard/requirements';
    return [{ name: 'Training Center Dashboard', path, icon: 'building', role: 'owner' }];
  }

  return [{ ...ROLE_DASHBOARDS.staff, role: 'staff' }];
}

// Get only secondary dashboards (excluding primary role) for sidebar navigation
export function getSecondaryDashboards(user) {
  if (!user) return [];
  return [];
}

export function getRolePortalDashboards(user, options = {}) {
  const { excludePrimary = true, includeLocked = false } = options;

  if (!user) return [];

  const primaryPath = getDesignatedDashboardPath(user);

  const items = ROLE_PORTAL_ITEMS
    .filter((item) => (excludePrimary ? item.path !== primaryPath : true))
    .map((item) => ({
      ...item,
      accessible: isPathAllowedForUser(user, item.path),
    }));

  if (includeLocked) {
    return items;
  }

  return items.filter((item) => item.accessible);
}

export function getDesignatedDashboardPath(user) {
  const role = normalizeRole(user);

  if (role === 'admin') return '/admin/dashboard';

  if (role === 'member') {
    return user?.status === 'approved' ? '/member/dashboard' : '/member/verification';
  }

  if (role === 'owner') {
    const status = String(user?.training_center?.status || '').toLowerCase();
    return status === 'approved' ? '/training-dashboard' : '/dashboard/requirements';
  }

  return '/role-dashboard';
}

export function isPathAllowedForUser(user, path) {
  const role = normalizeRole(user);
  const normalizedPath = String(path || '').toLowerCase();

  if (role === 'admin') {
    return path === '/admin/dashboard';
  }

  if (role === 'member') {
    if (user?.status === 'approved') return path === '/member/dashboard';
    return path === '/member/verification';
  }

  if (role === 'owner') {
    const status = String(user?.training_center?.status || '').toLowerCase();
    if (status === 'approved') {
      return [
        '/training-dashboard',
        '/dashboard/app',
      ].includes(path);
    }
    return path === '/dashboard/requirements';
  }

  if (normalizedPath === '/role-dashboard') {
    return true;
  }

  if (normalizedPath === '/role-dashboard/hr' || normalizedPath === '/hr' || normalizedPath === '/hr-department' || normalizedPath === '/hr-manager') {
    return [
      'employees',
      'leave_management',
      'payroll',
      'training_sessions',
    ].some((moduleKey) => hasModuleAccess(user, moduleKey));
  }

  if (normalizedPath === '/role-dashboard/finance' || normalizedPath === '/finance' || normalizedPath === '/finance-department') {
    return hasModuleAccess(user, 'finance');
  }

  if (normalizedPath === '/role-dashboard/frontdesk' || normalizedPath === '/frontdesk') {
    return hasModuleAccess(user, 'frontdesk');
  }

  return false;
}
