import { NextRequest, NextResponse } from 'next/server';
import { authService } from '@/services/auth.service';
import { handleError, ValidationError } from '@/lib/errors';
import { setAuthCookies } from '@/lib/cookies';
import { checkRateLimit, RATE_LIMITS, rateLimitResponse } from '@/middleware/rate-limit';
import { auditService } from '@/services/audit.service';
import { z } from 'zod';

const registerSchema = z.object({
  email: z.string().email('Invalid email format'),
  password: z.string().min(8, 'Password must be at least 8 characters'),
  name: z.string().min(2, 'Name must be at least 2 characters').max(255),
  phone: z.string().min(10).optional(),
  whatsappNumber: z.string().min(10).optional(),
});

export async function POST(request: NextRequest) {
  const rateCheck = checkRateLimit(request, RATE_LIMITS.register);
  if (!rateCheck.allowed) return rateLimitResponse(rateCheck.resetAt);

  try {
    const body = await request.json();
    const parsed = registerSchema.safeParse(body);

    if (!parsed.success) {
      const errors: Record<string, string[]> = {};
      for (const issue of parsed.error.issues) {
        const field = issue.path.join('.');
        errors[field] = errors[field] || [];
        errors[field].push(issue.message);
      }
      throw new ValidationError('Validation failed', errors);
    }

    const result = await authService.register(parsed.data);

    const ip = request.headers.get('x-forwarded-for')?.split(',')[0]?.trim() || undefined;
    await auditService.logRegister(result.user.id, ip);

    const response = NextResponse.json(
      {
        success: true,
        data: { user: result.user },
        message: 'Registration successful',
      },
      { status: 201 }
    );

    return setAuthCookies(response, result.accessToken, result.refreshToken);
  } catch (error) {
    const errorResponse = handleError(error);
    return NextResponse.json(
      { success: false, ...errorResponse },
      { status: errorResponse.statusCode }
    );
  }
}
