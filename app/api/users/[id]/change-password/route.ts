import { NextRequest, NextResponse } from 'next/server';
import { userService } from '@/services/user.service';
import { handleError, UnauthorizedError, ValidationError, NotFoundError } from '@/lib/errors';

interface RouteParams {
  params: {
    id: string;
  };
}

export async function POST(request: NextRequest, { params }: RouteParams) {
  try {
    const userId = request.headers.get('x-user-id');
    if (!userId) throw new UnauthorizedError('User authentication required');

    const id = parseInt(params.id, 10);
    if (isNaN(id)) throw new NotFoundError('Invalid user ID');

    const body = await request.json();
    const { currentPassword, newPassword } = body;

    if (!currentPassword || !newPassword) {
      throw new ValidationError('currentPassword and newPassword are required');
    }

    await userService.changePassword(id, {
      currentPassword,
      newPassword,
    });

    return NextResponse.json({
      success: true,
      message: 'Password changed successfully',
    });
  } catch (error) {
    const errorResponse = handleError(error);
    return NextResponse.json(
      { success: false, ...errorResponse },
      { status: errorResponse.statusCode }
    );
  }
}
