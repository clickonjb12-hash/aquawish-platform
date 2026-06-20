import { NextRequest, NextResponse } from 'next/server';
import { templateService } from '@/services/template.service';
import { handleError, NotFoundError } from '@/lib/errors';

interface RouteParams {
  params: {
    id: string;
  };
}

export async function GET(_request: NextRequest, { params }: RouteParams) {
  try {
    const id = parseInt(params.id, 10);
    if (isNaN(id)) throw new NotFoundError('Invalid template ID');

    const template = await templateService.getById(id);

    return NextResponse.json({
      success: true,
      data: template,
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
    const id = parseInt(params.id, 10);
    if (isNaN(id)) throw new NotFoundError('Invalid template ID');

    const body = await request.json();
    const updated = await templateService.updateTemplate(id, body);

    return NextResponse.json({
      success: true,
      data: updated,
      message: 'Template updated successfully',
    });
  } catch (error) {
    const errorResponse = handleError(error);
    return NextResponse.json(
      { success: false, ...errorResponse },
      { status: errorResponse.statusCode }
    );
  }
}

export async function DELETE(_request: NextRequest, { params }: RouteParams) {
  try {
    const id = parseInt(params.id, 10);
    if (isNaN(id)) throw new NotFoundError('Invalid template ID');

    await templateService.deleteTemplate(id);

    return NextResponse.json({
      success: true,
      message: 'Template deleted successfully',
    });
  } catch (error) {
    const errorResponse = handleError(error);
    return NextResponse.json(
      { success: false, ...errorResponse },
      { status: errorResponse.statusCode }
    );
  }
}
