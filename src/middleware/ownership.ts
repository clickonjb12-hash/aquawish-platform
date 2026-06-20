import { NextRequest, NextResponse } from 'next/server';
import { extractAuth, AuthContext } from '@/middleware/auth';
import { handleError, ForbiddenError } from '@/lib/errors';
import { isAdminRole } from '@/lib/permissions';

export type OwnershipHandler = (
  request: NextRequest,
  auth: AuthContext,
  context?: { params: Record<string, string> }
) => Promise<NextResponse>;

export type OwnershipResolver = (
  auth: AuthContext,
  context?: { params: Record<string, string> }
) => Promise<boolean>;

export function withOwnership(
  resolver: OwnershipResolver,
  handler: OwnershipHandler
) {
  return async (request: NextRequest, context?: { params: Record<string, string> }) => {
    try {
      const auth = extractAuth(request);

      if (isAdminRole(auth.role)) {
        return await handler(request, auth, context);
      }

      const isOwner = await resolver(auth, context);
      if (!isOwner) {
        throw new ForbiddenError('You do not have access to this resource');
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

export function withSelfOnly(handler: OwnershipHandler) {
  return withOwnership(
    async (auth, context) => {
      const id = parseInt(context?.params?.id || '', 10);
      return auth.userId === id;
    },
    handler
  );
}
