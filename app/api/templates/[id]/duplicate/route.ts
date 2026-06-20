import { NextRequest, NextResponse } from 'next/server';
import { templateService } from '@/services/template.service';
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
    if (isNaN(id)) throw new NotFoundError('Invalid template ID');

    const body = await request.json();
    const { newName } = body;

    if (!newName) throw new ValidationError('newName is required');

    const duplicated = await templateService.duplicateTemplate(
      id,
      newName,
      parseInt(userId, 10)
    );

    return NextResponse.json(
      {
        success: true,
        data: duplicated,
        message: 'Template duplicated successfully',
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
