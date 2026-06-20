import { NextRequest, NextResponse } from 'next/server';
import { authService } from '@/services/auth.service';
import { handleError, ValidationError } from '@/lib/errors';
import { checkRateLimit, RATE_LIMITS, rateLimitResponse } from '@/middleware/rate-limit';
import { z } from 'zod';

const forgotSchema = z.object({
  email: z.string().email('Invalid email format'),
});

export async function POST(request: NextRequest) {
  const rateCheck = checkRateLimit(request, RATE_LIMITS.passwordReset);
  if (!rateCheck.allowed) return rateLimitResponse(rateCheck.resetAt);

  try {
    const body = await request.json();
    const parsed = forgotSchema.safeParse(body);

    if (!parsed.success) {
      throw new ValidationError('Invalid email format');
    }

    await authService.requestPasswordReset(parsed.data.email);

    return NextResponse.json({
      success: true,
      message: 'If an account exists with that email, a reset link has been sent',
    });
  } catch (error) {
    if ((error as Error).message === 'No account found with that email') {
      return NextResponse.json({
        success: true,
        message: 'If an account exists with that email, a reset link has been sent',
      });
    }

    const errorResponse = handleError(error);
    return NextResponse.json(
      { success: false, ...errorResponse },
      { status: errorResponse.statusCode }
    );
  }
}
