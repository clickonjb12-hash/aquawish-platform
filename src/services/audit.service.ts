import { auditRepository, AuditLogFilter } from '@/repositories/audit.repository';

export enum AuditAction {
  LOGIN = 'LOGIN',
  LOGOUT = 'LOGOUT',
  REGISTER = 'REGISTER',
  PASSWORD_CHANGE = 'PASSWORD_CHANGE',
  PASSWORD_RESET = 'PASSWORD_RESET',
  EMAIL_VERIFIED = 'EMAIL_VERIFIED',

  USER_CREATED = 'USER_CREATED',
  USER_UPDATED = 'USER_UPDATED',
  USER_DELETED = 'USER_DELETED',
  USER_ACTIVATED = 'USER_ACTIVATED',
  USER_DEACTIVATED = 'USER_DEACTIVATED',

  ORDER_CREATED = 'ORDER_CREATED',
  ORDER_UPDATED = 'ORDER_UPDATED',
  ORDER_STATUS_CHANGED = 'ORDER_STATUS_CHANGED',
  ORDER_ASSIGNED = 'ORDER_ASSIGNED',
  ORDER_DELETED = 'ORDER_DELETED',

  TEMPLATE_CREATED = 'TEMPLATE_CREATED',
  TEMPLATE_UPDATED = 'TEMPLATE_UPDATED',
  TEMPLATE_DELETED = 'TEMPLATE_DELETED',
  TEMPLATE_DUPLICATED = 'TEMPLATE_DUPLICATED',

  MEDIA_UPLOADED = 'MEDIA_UPLOADED',
  MEDIA_DELETED = 'MEDIA_DELETED',

  SETTINGS_UPDATED = 'SETTINGS_UPDATED',
}

export enum EntityType {
  USER = 'USER',
  ORDER = 'ORDER',
  TEMPLATE = 'TEMPLATE',
  MEDIA = 'MEDIA',
  SETTINGS = 'SETTINGS',
  SESSION = 'SESSION',
}

class AuditService {
  async log(params: {
    userId: number;
    action: AuditAction;
    entityType: EntityType;
    entityId: number;
    oldValues?: Record<string, unknown>;
    newValues?: Record<string, unknown>;
    ipAddress?: string;
    userAgent?: string;
  }) {
    return auditRepository.create({
      userId: params.userId,
      action: params.action,
      entityType: params.entityType,
      entityId: params.entityId,
      oldValues: params.oldValues,
      newValues: params.newValues,
      ipAddress: params.ipAddress,
      userAgent: params.userAgent,
    });
  }

  async logLogin(userId: number, ipAddress?: string, userAgent?: string) {
    return this.log({
      userId,
      action: AuditAction.LOGIN,
      entityType: EntityType.SESSION,
      entityId: userId,
      ipAddress,
      userAgent,
    });
  }

  async logLogout(userId: number) {
    return this.log({
      userId,
      action: AuditAction.LOGOUT,
      entityType: EntityType.SESSION,
      entityId: userId,
    });
  }

  async logRegister(userId: number, ipAddress?: string) {
    return this.log({
      userId,
      action: AuditAction.REGISTER,
      entityType: EntityType.USER,
      entityId: userId,
      ipAddress,
    });
  }

  async getAuditLogs(filter: AuditLogFilter, page?: number, pageSize?: number) {
    return auditRepository.findMany(filter, page, pageSize);
  }

  async getEntityHistory(entityType: string, entityId: number) {
    return auditRepository.findByEntity(entityType, entityId);
  }
}

export const auditService = new AuditService();
