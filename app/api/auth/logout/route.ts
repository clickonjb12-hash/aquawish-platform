import { NextRequest, NextResponse } from 'next/server';
import { authService } from '@/services/auth.service';
import { handleError } from '@/lib/errors';
import { clearAuthCookies } from '@/lib/cookies';
import { extractAuth } from '@/middleware/auth';
import { auditService } from '@/services/audit.service';

export async function POST(request: NextRequest) {
  try {
    const refreshToken = request.cookies.get('refresh_token')?.value;

    try {
      const auth = extractAuth(request);
      await auditService.logLogout(auth.userId);
    } catch {
      // Token may already be expired on logout
    }

    if (refreshToken) {
      await authService.logout(refreshToken);
    }

    const response = NextResponse.json({
      success: true,
      message: 'Logged out successfully',
    });

    return clearAuthCookies(response);
  } catch (error) {
    const errorResponse = handleError(error);
    return NextResponse.json(
      { success: false, ...errorResponse },
      { status: errorResponse.statusCode }
    );
  }
}
