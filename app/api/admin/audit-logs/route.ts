import { NextRequest, NextResponse } from 'next/server';
import { auditService } from '@/services/audit.service';
import { withRoles } from '@/middleware/rbac';
import { AuthContext } from '@/middleware/auth';

async function handler(request: NextRequest, _auth: AuthContext) {
  const { searchParams } = new URL(request.url);
  const page = parseInt(searchParams.get('page') || '1', 10);
  const pageSize = parseInt(searchParams.get('pageSize') || '50', 10);
  const userId = searchParams.get('userId');
  const action = searchParams.get('action');
  const entityType = searchParams.get('entityType');
  const entityId = searchParams.get('entityId');
  const startDate = searchParams.get('startDate');
  const endDate = searchParams.get('endDate');

  const result = await auditService.getAuditLogs(
    {
      userId: userId ? parseInt(userId, 10) : undefined,
      action: action || undefined,
      entityType: entityType || undefined,
      entityId: entityId ? parseInt(entityId, 10) : undefined,
      startDate: startDate ? new Date(startDate) : undefined,
      endDate: endDate ? new Date(endDate) : undefined,
    },
    page,
    pageSize
  );

  return NextResponse.json({
    success: true,
    data: result.logs,
    pagination: result.pagination,
  });
}

export const GET = withRoles(['SUPER_ADMIN', 'ADMIN'], handler);
