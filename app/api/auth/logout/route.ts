import { NextRequest, NextResponse } from 'next/server';
import { authService } from '@/services/auth.service';
import { handleError } from '@/lib/errors';
import { clearAuthCookies } from '@/lib/cookies';

export async function POST(request: NextRequest) {
  try {
    const refreshToken = request.cookies.get('refresh_token')?.value;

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
