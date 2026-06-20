import { NextRequest, NextResponse } from 'next/server';
import { authService } from '@/services/auth.service';
import { handleError, ValidationError } from '@/lib/errors';
import { setAuthCookies } from '@/lib/cookies';
import { checkRateLimit, RATE_LIMITS, rateLimitResponse } from '@/middleware/rate-limit';
import { auditService } from '@/services/audit.service';
import { z } from 'zod';

const loginSchema = z.object({
  email: z.string().email('Invalid email format'),
  password: z.string().min(1, 'Password is required'),
});

export async function POST(request: NextRequest) {
  const rateCheck = checkRateLimit(request, RATE_LIMITS.login);
  if (!rateCheck.allowed) return rateLimitResponse(rateCheck.resetAt);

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

    await auditService.logLogin(result.user.id, ip, userAgent);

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
