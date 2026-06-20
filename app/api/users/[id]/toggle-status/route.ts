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
    const { isActive } = body;

    if (typeof isActive !== 'boolean') {
      throw new ValidationError('isActive must be a boolean');
    }

    const updated = await userService.toggleUserActive(id, isActive);

    return NextResponse.json({
      success: true,
      data: updated,
      message: `User ${isActive ? 'activated' : 'deactivated'} successfully`,
    });
  } catch (error) {
    const errorResponse = handleError(error);
    return NextResponse.json(
      { success: false, ...errorResponse },
      { status: errorResponse.statusCode }
    );
  }
}
