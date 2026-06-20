import { NextRequest, NextResponse } from 'next/server';
import { templateService } from '@/services/template.service';
import { handleError, NotFoundError } from '@/lib/errors';
import { withRbac } from '@/middleware/rbac';
import { Resource, Action } from '@/lib/permissions';
import { AuthContext } from '@/middleware/auth';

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

async function updateHandler(
  request: NextRequest,
  _auth: AuthContext,
  context?: { params: Record<string, string> }
) {
  const id = parseInt(context?.params?.id || '', 10);
  if (isNaN(id)) throw new NotFoundError('Invalid template ID');

  const body = await request.json();
  const updated = await templateService.updateTemplate(id, body);

  return NextResponse.json({
    success: true,
    data: updated,
    message: 'Template updated successfully',
  });
}

async function deleteHandler(
  _request: NextRequest,
  _auth: AuthContext,
  context?: { params: Record<string, string> }
) {
  const id = parseInt(context?.params?.id || '', 10);
  if (isNaN(id)) throw new NotFoundError('Invalid template ID');

  await templateService.deleteTemplate(id);

  return NextResponse.json({
    success: true,
    message: 'Template deleted successfully',
  });
}

export const PATCH = withRbac(Resource.TEMPLATES, Action.UPDATE, updateHandler);
export const DELETE = withRbac(Resource.TEMPLATES, Action.DELETE, deleteHandler);
