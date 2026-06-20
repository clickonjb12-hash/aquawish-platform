import { NextRequest, NextResponse } from 'next/server';
import { mediaService } from '@/services/media.service';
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
  if (isNaN(id)) throw new NotFoundError('Invalid media ID');

  const media = await mediaService.getById(id);

  return NextResponse.json({
    success: true,
    data: media,
  });
}

async function deleteHandler(
  _request: NextRequest,
  _auth: AuthContext,
  context?: { params: Record<string, string> }
) {
  const id = parseInt(context?.params?.id || '', 10);
  if (isNaN(id)) throw new NotFoundError('Invalid media ID');

  const media = await mediaService.getById(id);
  await mediaService.deleteMedia(id);

  return NextResponse.json({
    success: true,
    message: 'Media deleted successfully',
    data: {
      id: media.id,
      filePath: media.filePath,
    },
  });
}

export const GET = withRbac(Resource.MEDIA, Action.READ, getHandler);
export const DELETE = withRbac(Resource.MEDIA, Action.DELETE, deleteHandler);
