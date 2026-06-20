import { NextRequest, NextResponse } from 'next/server';
import { mediaService } from '@/services/media.service';
import { handleError, UnauthorizedError, ValidationError } from '@/lib/errors';

export async function GET(request: NextRequest) {
  try {
    const userId = request.headers.get('x-user-id');
    if (!userId) throw new UnauthorizedError('User authentication required');

    const { searchParams } = new URL(request.url);
    const orderId = searchParams.get('orderId');

    if (!orderId) throw new ValidationError('orderId is required');

    const stats = await mediaService.getOrderMediaStats(parseInt(orderId, 10));

    return NextResponse.json({
      success: true,
      data: stats,
    });
  } catch (error) {
    const errorResponse = handleError(error);
    return NextResponse.json(
      { success: false, ...errorResponse },
      { status: errorResponse.statusCode }
    );
  }
}
