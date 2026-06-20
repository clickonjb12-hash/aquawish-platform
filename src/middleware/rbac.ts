import { NextRequest, NextResponse } from 'next/server';
import { Resource, Action, hasPermission } from '@/lib/permissions';
import { extractAuth, AuthContext } from '@/middleware/auth';
import { handleError, ForbiddenError } from '@/lib/errors';

export type RbacHandler = (
  request: NextRequest,
  auth: AuthContext,
  context?: { params: Record<string, string> }
) => Promise<NextResponse>;

export function withRbac(resource: Resource, action: Action, handler: RbacHandler) {
  return async (request: NextRequest, context?: { params: Record<string, string> }) => {
    try {
      const auth = extractAuth(request);

      if (!hasPermission(auth.role, resource, action)) {
        throw new ForbiddenError(
          `You do not have permission to ${action} ${resource}`
        );
      }

      return await handler(request, auth, context);
    } catch (error) {
      const errorResponse = handleError(error);
      return NextResponse.json(
        { success: false, ...errorResponse },
        { status: errorResponse.statusCode }
      );
    }
  };
}

export function withRoles(roles: string[], handler: RbacHandler) {
  return async (request: NextRequest, context?: { params: Record<string, string> }) => {
    try {
      const auth = extractAuth(request);

      if (!roles.includes(auth.role)) {
        throw new ForbiddenError('Insufficient role permissions');
      }

      return await handler(request, auth, context);
    } catch (error) {
      const errorResponse = handleError(error);
      return NextResponse.json(
        { success: false, ...errorResponse },
        { status: errorResponse.statusCode }
      );
    }
  };
}
