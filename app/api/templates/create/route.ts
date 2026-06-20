import { NextRequest, NextResponse } from 'next/server';
import { templateService } from '@/services/template.service';
import { handleError, ValidationError, UnauthorizedError } from '@/lib/errors';

export async function POST(request: NextRequest) {
  try {
    const userId = request.headers.get('x-user-id');
    if (!userId) throw new UnauthorizedError('User authentication required');

    const body = await request.json();
    const { name, category, description, imageUrl, thumbnailUrl, jsonConfig } = body;

    if (!name || !category || !jsonConfig) {
      throw new ValidationError('Missing required fields: name, category, jsonConfig');
    }

    const template = await templateService.createTemplate(
      {
        name,
        category,
        description,
        imageUrl,
        thumbnailUrl,
        jsonConfig,
      },
      parseInt(userId, 10)
    );

    return NextResponse.json(
      {
        success: true,
        data: template,
        message: 'Template created successfully',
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
