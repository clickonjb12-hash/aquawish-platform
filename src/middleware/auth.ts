import { NextRequest, NextResponse } from 'next/server';
import { verifyAccessToken, DecodedToken } from '@/lib/jwt';
import { handleError, UnauthorizedError } from '@/lib/errors';

export interface AuthContext {
  userId: number;
  email: string;
  role: string;
}

export function extractAuth(request: NextRequest): AuthContext {
  const authHeader = request.headers.get('Authorization');
  const cookieToken = request.cookies.get('access_token')?.value;

  const token = authHeader?.startsWith('Bearer ')
    ? authHeader.slice(7)
    : cookieToken;

  if (!token) {
    throw new UnauthorizedError('Authentication required');
  }

  let decoded: DecodedToken;
  try {
    decoded = verifyAccessToken(token);
  } catch {
    throw new UnauthorizedError('Invalid or expired token');
  }

  return {
    userId: decoded.userId,
    email: decoded.email,
    role: decoded.role,
  };
}

export type AuthenticatedHandler = (
  request: NextRequest,
  auth: AuthContext,
  context?: { params: Record<string, string> }
) => Promise<NextResponse>;

export function withAuth(handler: AuthenticatedHandler) {
  return async (request: NextRequest, context?: { params: Record<string, string> }) => {
    try {
      const auth = extractAuth(request);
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

export function withOptionalAuth(
  handler: (
    request: NextRequest,
    auth: AuthContext | null,
    context?: { params: Record<string, string> }
  ) => Promise<NextResponse>
) {
  return async (request: NextRequest, context?: { params: Record<string, string> }) => {
    try {
      let auth: AuthContext | null = null;
      try {
        auth = extractAuth(request);
      } catch {
        // Auth is optional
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
