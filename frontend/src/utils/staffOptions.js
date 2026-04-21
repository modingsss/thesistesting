export const DEPARTMENT_POSITIONS = {
  'Employee Management': ['Employee Management Manager', 'Employee Management Staff', 'Recruitment Specialist', 'Compensation and Benefits Officer'],
  Training: ['Head Coach', 'Trainer', 'Assistant Trainer', 'Program Coordinator'],
  Management: ['Manager', 'Operations Manager', 'Department Supervisor'],
  Finance: ['Finance Manager', 'Finance Staff', 'Payroll Officer', 'Accounting Assistant'],
  'Front Desk': ['Front Desk Supervisor', 'Front Desk Staff', 'Receptionist'],
  Operations: ['Operations Staff', 'Maintenance Staff', 'Facilities Coordinator'],
};

export const DEPARTMENTS = Object.keys(DEPARTMENT_POSITIONS);

export function getPositionsForDepartment(department) {
  if (!department || !DEPARTMENT_POSITIONS[department]) {
    return [];
  }

  return DEPARTMENT_POSITIONS[department];
}

export function getDefaultDepartmentForRole(role) {
  const normalized = String(role || '').toLowerCase();

  if (normalized === 'hr_manager' || normalized === 'hr' || normalized === 'hr_staff') {
    return 'Employee Management';
  }

  if (normalized === 'manager') {
    return 'Management';
  }

  if (normalized === 'finance') {
    return 'Finance';
  }

  if (normalized === 'frontdesk') {
    return 'Front Desk';
  }

  if (normalized === 'employee') {
    return 'Training';
  }

  return '';
}

