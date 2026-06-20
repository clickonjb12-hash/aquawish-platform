import { NextRequest, NextResponse } from 'next/server';
import { userService } from '@/services/user.service';
import { ValidationError, NotFoundError } from '@/lib/errors';
import { withRbac } from '@/middleware/rbac';
import { Resource, Action } from '@/lib/permissions';
import { AuthContext } from '@/middleware/auth';
import { z } from 'zod';

const toggleSchema = z.object({
  isActive: z.boolean({ required_error: 'isActive must be a boolean' }),
});

async function handler(
  request: NextRequest,
  _auth: AuthContext,
  context?: { params: Record<string, string> }
) {
  const id = parseInt(context?.params?.id || '', 10);
  if (isNaN(id)) throw new NotFoundError('Invalid user ID');

  const body = await request.json();
  const parsed = toggleSchema.safeParse(body);

  if (!parsed.success) {
    throw new ValidationError(parsed.error.errors[0].message);
  }

  const updated = await userService.toggleUserActive(id, parsed.data.isActive);

  return NextResponse.json({
    success: true,
    data: updated,
    message: `User ${parsed.data.isActive ? 'activated' : 'deactivated'} successfully`,
  });
}

export const POST = withRbac(Resource.USERS, Action.UPDATE, handler);
