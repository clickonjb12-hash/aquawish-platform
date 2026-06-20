import { NextRequest, NextResponse } from 'next/server';
import { authService } from '@/services/auth.service';
import { handleError, UnauthorizedError } from '@/lib/errors';

export async function POST(request: NextRequest) {
  try {
    const refreshToken = request.cookies.get('refresh_token')?.value;

    if (!refreshToken) {
      throw new UnauthorizedError('No refresh token provided');
    }

    const result = await authService.refreshAccessToken(refreshToken);

    const response = NextResponse.json({
      success: true,
      message: 'Token refreshed',
    });

    response.cookies.set('access_token', result.accessToken, {
      httpOnly: true,
      secure: process.env.NODE_ENV === 'production',
      sameSite: 'strict',
      path: '/',
      maxAge: 15 * 60,
    });

    return response;
  } catch (error) {
    const errorResponse = handleError(error);
    return NextResponse.json(
      { success: false, ...errorResponse },
      { status: errorResponse.statusCode }
    );
  }
}
