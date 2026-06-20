import { NextRequest, NextResponse } from 'next/server';
import { userService } from '@/services/user.service';
import { handleError, NotFoundError, UnauthorizedError } from '@/lib/errors';

interface RouteParams {
  params: {
    id: string;
  };
}

export async function GET(_request: NextRequest, { params }: RouteParams) {
  try {
    const id = parseInt(params.id, 10);
    if (isNaN(id)) throw new NotFoundError('Invalid user ID');

    const user = await userService.getUserById(id);

    return NextResponse.json({
      success: true,
      data: user,
    });
  } catch (error) {
    const errorResponse = handleError(error);
    return NextResponse.json(
      { success: false, ...errorResponse },
      { status: errorResponse.statusCode }
    );
  }
}

export async function PATCH(request: NextRequest, { params }: RouteParams) {
  try {
    const userId = request.headers.get('x-user-id');
    if (!userId) throw new UnauthorizedError('User authentication required');

    const id = parseInt(params.id, 10);
    if (isNaN(id)) throw new NotFoundError('Invalid user ID');

    const body = await request.json();
    const updated = await userService.updateUser(id, body);

    return NextResponse.json({
      success: true,
      data: updated,
      message: 'User updated successfully',
    });
  } catch (error) {
    const errorResponse = handleError(error);
    return NextResponse.json(
      { success: false, ...errorResponse },
      { status: errorResponse.statusCode }
    );
  }
}

export async function DELETE(request: NextRequest, { params }: RouteParams) {
  try {
    const userId = request.headers.get('x-user-id');
    if (!userId) throw new UnauthorizedError('User authentication required');

    const id = parseInt(params.id, 10);
    if (isNaN(id)) throw new NotFoundError('Invalid user ID');

    await userService.deleteUser(id);

    return NextResponse.json({
      success: true,
      message: 'User deleted successfully',
    });
  } catch (error) {
    const errorResponse = handleError(error);
    return NextResponse.json(
      { success: false, ...errorResponse },
      { status: errorResponse.statusCode }
    );
  }
}
