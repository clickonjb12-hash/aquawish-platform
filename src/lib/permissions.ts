export enum Resource {
  ORDERS = 'orders',
  TEMPLATES = 'templates',
  USERS = 'users',
  MEDIA = 'media',
  ANALYTICS = 'analytics',
  SETTINGS = 'settings',
  CMS = 'cms',
}

export enum Action {
  CREATE = 'create',
  READ = 'read',
  UPDATE = 'update',
  DELETE = 'delete',
  MANAGE = 'manage',
}

export type Permission = `${Resource}:${Action}`;

const SUPER_ADMIN_PERMISSIONS: Permission[] = [
  'orders:create', 'orders:read', 'orders:update', 'orders:delete', 'orders:manage',
  'templates:create', 'templates:read', 'templates:update', 'templates:delete', 'templates:manage',
  'users:create', 'users:read', 'users:update', 'users:delete', 'users:manage',
  'media:create', 'media:read', 'media:update', 'media:delete', 'media:manage',
  'analytics:read', 'analytics:manage',
  'settings:read', 'settings:update', 'settings:manage',
  'cms:create', 'cms:read', 'cms:update', 'cms:delete', 'cms:manage',
];

const ADMIN_PERMISSIONS: Permission[] = [
  'orders:create', 'orders:read', 'orders:update', 'orders:delete',
  'templates:create', 'templates:read', 'templates:update', 'templates:delete',
  'users:read', 'users:update',
  'media:create', 'media:read', 'media:update', 'media:delete',
  'analytics:read',
  'settings:read',
  'cms:create', 'cms:read', 'cms:update', 'cms:delete',
];

const MANAGER_PERMISSIONS: Permission[] = [
  'orders:read', 'orders:update',
  'templates:read',
  'users:read',
  'media:read',
  'analytics:read',
  'settings:read',
  'cms:read',
];

const DESIGNER_PERMISSIONS: Permission[] = [
  'orders:read', 'orders:update',
  'templates:create', 'templates:read', 'templates:update',
  'media:create', 'media:read',
];

const CUSTOMER_PERMISSIONS: Permission[] = [
  'orders:create', 'orders:read',
  'templates:read',
  'media:create', 'media:read',
];

const ROLE_PERMISSIONS: Record<string, Permission[]> = {
  SUPER_ADMIN: SUPER_ADMIN_PERMISSIONS,
  ADMIN: ADMIN_PERMISSIONS,
  MANAGER: MANAGER_PERMISSIONS,
  DESIGNER: DESIGNER_PERMISSIONS,
  CUSTOMER: CUSTOMER_PERMISSIONS,
};

export function getRolePermissions(role: string): Permission[] {
  return ROLE_PERMISSIONS[role] || [];
}

export function hasPermission(role: string, resource: Resource, action: Action): boolean {
  const permissions = getRolePermissions(role);
  const required: Permission = `${resource}:${action}`;
  const managePermission: Permission = `${resource}:manage`;
  return permissions.includes(required) || permissions.includes(managePermission);
}

export function isAdminRole(role: string): boolean {
  return ['SUPER_ADMIN', 'ADMIN', 'MANAGER', 'DESIGNER'].includes(role);
}

export function isSuperAdmin(role: string): boolean {
  return role === 'SUPER_ADMIN';
}
