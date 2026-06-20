import { NextRequest, NextResponse } from 'next/server';
import { mediaService } from '@/services/media.service';
import { ValidationError } from '@/lib/errors';
import { withRbac } from '@/middleware/rbac';
import { Resource, Action } from '@/lib/permissions';
import { AuthContext } from '@/middleware/auth';

async function handler(
  request: NextRequest,
  _auth: AuthContext,
) {
  const { searchParams } = new URL(request.url);
  const orderId = searchParams.get('orderId');

  if (!orderId) throw new ValidationError('orderId is required');

  const stats = await mediaService.getOrderMediaStats(parseInt(orderId, 10));

  return NextResponse.json({
    success: true,
    data: stats,
  });
}

export const GET = withRbac(Resource.MEDIA, Action.READ, handler);
