import { NextRequest, NextResponse } from 'next/server';
import { authService } from '@/services/auth.service';
import { handleError, ValidationError } from '@/lib/errors';
import { setAuthCookies } from '@/lib/cookies';
import { z } from 'zod';

const loginSchema = z.object({
  email: z.string().email('Invalid email format'),
  password: z.string().min(1, 'Password is required'),
});

export async function POST(request: NextRequest) {
  try {
    const body = await request.json();
    const parsed = loginSchema.safeParse(body);

    if (!parsed.success) {
      throw new ValidationError('Invalid credentials');
    }

    const userAgent = request.headers.get('user-agent') || undefined;
    const ip = request.headers.get('x-forwarded-for')?.split(',')[0]?.trim() || undefined;

    const result = await authService.login(
      parsed.data.email,
      parsed.data.password,
      userAgent,
      ip
    );

    const response = NextResponse.json({
      success: true,
      data: { user: result.user },
      message: 'Login successful',
    });

    return setAuthCookies(response, result.accessToken, result.refreshToken);
  } catch (error) {
    const errorResponse = handleError(error);
    return NextResponse.json(
      { success: false, ...errorResponse },
      { status: errorResponse.statusCode }
    );
  }
}
