import { NextRequest, NextResponse } from 'next/server';
import { userService } from '@/services/user.service';
import { handleError, ValidationError, UnauthorizedError } from '@/lib/errors';
import { UserRole } from '@/types/user';

export async function GET(request: NextRequest) {
  try {
    const userId = request.headers.get('x-user-id');
    if (!userId) throw new UnauthorizedError('User authentication required');

    const { searchParams } = new URL(request.url);
    const page = parseInt(searchParams.get('page') || '1', 10);
    const pageSize = parseInt(searchParams.get('pageSize') || '20', 10);
    const role = searchParams.get('role') as UserRole | null;

    if (page < 1 || pageSize < 1 || pageSize > 100) {
      throw new ValidationError('Invalid pagination parameters');
    }

    const result = await userService.getAllUsers(page, pageSize, role || undefined);

    return NextResponse.json({
      success: true,
      data: result.users,
      pagination: result.pagination,
    });
  } catch (error) {
    const errorResponse = handleError(error);
    return NextResponse.json(
      { success: false, ...errorResponse },
      { status: errorResponse.statusCode }
    );
  }
}

export async function POST(request: NextRequest) {
  try {
    const userId = request.headers.get('x-user-id');
    if (!userId) throw new UnauthorizedError('User authentication required');

    const body = await request.json();
    const { email, password, name, phone, whatsappNumber, role } = body;

    if (!email || !password || !name) {
      throw new ValidationError('Missing required fields: email, password, name');
    }

    const user = await userService.createUser({
      email,
      password,
      name,
      phone,
      whatsappNumber,
      role: role as UserRole | undefined,
    });

    return NextResponse.json(
      {
        success: true,
        data: user,
        message: 'User created successfully',
      },
      { status: 201 }
    );
  } catch (error) {
    const errorResponse = handleError(error);
    return NextResponse.json(
      { success: false, ...errorResponse },
      { status: errorResponse.statusCode }
    );
  }
}
