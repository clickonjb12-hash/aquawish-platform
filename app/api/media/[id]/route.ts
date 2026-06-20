import { NextRequest, NextResponse } from 'next/server';
import { mediaService } from '@/services/media.service';
import { handleError, NotFoundError, UnauthorizedError } from '@/lib/errors';

interface RouteParams {
  params: {
    id: string;
  };
}

export async function GET(_request: NextRequest, { params }: RouteParams) {
  try {
    const id = parseInt(params.id, 10);
    if (isNaN(id)) throw new NotFoundError('Invalid media ID');

    const media = await mediaService.getById(id);

    return NextResponse.json({
      success: true,
      data: media,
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
  } catch (error) {
    const errorResponse = handleError(error);
    return NextResponse.json(
      { success: false, ...errorResponse },
      { status: errorResponse.statusCode }
    );
  }
}
