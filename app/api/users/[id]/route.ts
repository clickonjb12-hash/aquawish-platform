import { NextRequest, NextResponse } from 'next/server';
import { userService } from '@/services/user.service';
import { NotFoundError } from '@/lib/errors';
import { withRbac } from '@/middleware/rbac';
import { Resource, Action } from '@/lib/permissions';
import { AuthContext } from '@/middleware/auth';

async function getHandler(
  _request: NextRequest,
  _auth: AuthContext,
  context?: { params: Record<string, string> }
) {
  const id = parseInt(context?.params?.id || '', 10);
  if (isNaN(id)) throw new NotFoundError('Invalid user ID');

  const user = await userService.getUserById(id);

  return NextResponse.json({
    success: true,
    data: user,
  });
}

async function updateHandler(
  request: NextRequest,
  _auth: AuthContext,
  context?: { params: Record<string, string> }
) {
  const id = parseInt(context?.params?.id || '', 10);
  if (isNaN(id)) throw new NotFoundError('Invalid user ID');

  const body = await request.json();
  const updated = await userService.updateUser(id, body);

  return NextResponse.json({
    success: true,
    data: updated,
    message: 'User updated successfully',
  });
}

async function deleteHandler(
  _request: NextRequest,
  _auth: AuthContext,
  context?: { params: Record<string, string> }
) {
  const id = parseInt(context?.params?.id || '', 10);
  if (isNaN(id)) throw new NotFoundError('Invalid user ID');

  await userService.deleteUser(id);

  return NextResponse.json({
    success: true,
    message: 'User deleted successfully',
  });
}

export const GET = withRbac(Resource.USERS, Action.READ, getHandler);
export const PATCH = withRbac(Resource.USERS, Action.UPDATE, updateHandler);
export const DELETE = withRbac(Resource.USERS, Action.DELETE, deleteHandler);
