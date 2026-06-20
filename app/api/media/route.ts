import { NextRequest, NextResponse } from 'next/server';
import { mediaService } from '@/services/media.service';
import { ValidationError } from '@/lib/errors';
import { fileStorage } from '@/lib/file-storage';
import { ALLOWED_MIME_TYPES, MAX_FILE_SIZE, MediaType } from '@/types/media';
import { withRbac } from '@/middleware/rbac';
import { Resource, Action } from '@/lib/permissions';
import { AuthContext } from '@/middleware/auth';

async function listHandler(
  request: NextRequest,
  auth: AuthContext,
) {
  const { searchParams } = new URL(request.url);
  const page = parseInt(searchParams.get('page') || '1', 10);
  const pageSize = parseInt(searchParams.get('pageSize') || '20', 10);
  const orderId = searchParams.get('orderId');
  const type = searchParams.get('type');

  if (orderId) {
    const result = await mediaService.getByOrderId(
      parseInt(orderId, 10),
      page,
      pageSize
    );
    return NextResponse.json({
      success: true,
      data: result.media,
      pagination: result.pagination,
    });
  }

  if (type) {
    const result = await mediaService.getByType(
      type as MediaType,
      page,
      pageSize
    );
    return NextResponse.json({
      success: true,
      data: result.media,
      pagination: result.pagination,
    });
  }

  const result = await mediaService.getByUserId(auth.userId, page, pageSize);
  return NextResponse.json({
    success: true,
    data: result.media,
    pagination: result.pagination,
  });
}

async function uploadHandler(
  request: NextRequest,
  auth: AuthContext,
) {
  const formData = await request.formData();
  const file = formData.get('file') as File;
  const type = formData.get('type') as string;
  const orderId = formData.get('orderId') as string;

  if (!file) throw new ValidationError('File is required');
  if (!type) throw new ValidationError('Media type is required');
  if (!orderId) throw new ValidationError('Order ID is required');

  if (file.size > MAX_FILE_SIZE) {
    throw new ValidationError(`File exceeds maximum size of ${MAX_FILE_SIZE} bytes`);
  }

  if (!ALLOWED_MIME_TYPES.includes(file.type)) {
    throw new ValidationError(`File type ${file.type} is not allowed`);
  }

  const filePath = await fileStorage.saveFile(
    file,
    `orders/${orderId}`
  );

  const media = await mediaService.uploadMedia({
    type: type as MediaType,
    filePath,
    fileName: file.name,
    fileSize: file.size,
    mimeType: file.type,
    orderId: parseInt(orderId, 10),
    uploadedById: auth.userId,
  });

  return NextResponse.json(
    {
      success: true,
      data: media,
      message: 'File uploaded successfully',
    },
    { status: 201 }
  );
}

export const GET = withRbac(Resource.MEDIA, Action.READ, listHandler);
export const POST = withRbac(Resource.MEDIA, Action.CREATE, uploadHandler);
