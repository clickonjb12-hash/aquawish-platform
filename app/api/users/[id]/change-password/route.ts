import { NextRequest, NextResponse } from 'next/server';
import { userService } from '@/services/user.service';
import { ValidationError, NotFoundError } from '@/lib/errors';
import { withAuth, AuthContext } from '@/middleware/auth';
import { z } from 'zod';

const changePasswordSchema = z.object({
  currentPassword: z.string().min(1, 'Current password is required'),
  newPassword: z.string().min(8, 'New password must be at least 8 characters'),
});

async function handler(
  request: NextRequest,
  auth: AuthContext,
  context?: { params: Record<string, string> }
) {
  const id = parseInt(context?.params?.id || '', 10);
  if (isNaN(id)) throw new NotFoundError('Invalid user ID');

  if (auth.userId !== id) {
    throw new ValidationError('You can only change your own password');
  }

  const body = await request.json();
  const parsed = changePasswordSchema.safeParse(body);

  if (!parsed.success) {
    throw new ValidationError(parsed.error.errors[0].message);
  }

  await userService.changePassword(id, {
    currentPassword: parsed.data.currentPassword,
    newPassword: parsed.data.newPassword,
  });

  return NextResponse.json({
    success: true,
    message: 'Password changed successfully',
  });
}

export const POST = withAuth(handler);
