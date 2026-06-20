import { NextRequest, NextResponse } from 'next/server';
import { userService } from '@/services/user.service';
import { ValidationError } from '@/lib/errors';
import { UserRole } from '@/types/user';
import { withRbac } from '@/middleware/rbac';
import { Resource, Action } from '@/lib/permissions';
import { z } from 'zod';

const createUserSchema = z.object({
  email: z.string().email('Invalid email format'),
  password: z.string().min(8, 'Password must be at least 8 characters'),
  name: z.string().min(2, 'Name must be at least 2 characters'),
  phone: z.string().optional(),
  whatsappNumber: z.string().optional(),
  role: z.enum(['CUSTOMER', 'DESIGNER', 'MANAGER', 'ADMIN', 'SUPER_ADMIN']).optional(),
});

async function listHandler(request: NextRequest) {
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
}

async function createHandler(request: NextRequest) {
  const body = await request.json();
  const parsed = createUserSchema.safeParse(body);

  if (!parsed.success) {
    throw new ValidationError(parsed.error.errors[0].message);
  }

  const user = await userService.createUser({
    email: parsed.data.email,
    password: parsed.data.password,
    name: parsed.data.name,
    phone: parsed.data.phone,
    whatsappNumber: parsed.data.whatsappNumber,
    role: parsed.data.role as UserRole | undefined,
  });

  return NextResponse.json(
    {
      success: true,
      data: user,
      message: 'User created successfully',
    },
    { status: 201 }
  );
}

export const GET = withRbac(Resource.USERS, Action.READ, listHandler);
export const POST = withRbac(Resource.USERS, Action.CREATE, createHandler);
