import { NextRequest, NextResponse } from 'next/server';
import { authService } from '@/services/auth.service';
import { handleError, ValidationError } from '@/lib/errors';
import { z } from 'zod';

const verifySchema = z.object({
  token: z.string().min(1, 'Token is required'),
});

export async function POST(request: NextRequest) {
  try {
    const body = await request.json();
    const parsed = verifySchema.safeParse(body);

    if (!parsed.success) {
      throw new ValidationError('Invalid token');
    }

    await authService.verifyEmail(parsed.data.token);

    return NextResponse.json({
      success: true,
      message: 'Email verified successfully',
    });
  } catch (error) {
    const errorResponse = handleError(error);
    return NextResponse.json(
      { success: false, ...errorResponse },
      { status: errorResponse.statusCode }
    );
  }
}
