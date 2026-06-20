import { NextRequest, NextResponse } from 'next/server';
import { authService } from '@/services/auth.service';
import { clearAuthCookies } from '@/lib/cookies';
import { withAuth, AuthContext } from '@/middleware/auth';

async function handler(_request: NextRequest, auth: AuthContext) {
  await authService.logoutEverywhere(auth.userId);

  const response = NextResponse.json({
    success: true,
    message: 'Logged out from all devices',
  });

  return clearAuthCookies(response);
}

export const POST = withAuth(handler);
