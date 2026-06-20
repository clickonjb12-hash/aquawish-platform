import { NextRequest, NextResponse } from 'next/server';
import { templateService } from '@/services/template.service';
import { handleError, ValidationError } from '@/lib/errors';

export async function GET(request: NextRequest) {
  try {
    const { searchParams } = new URL(request.url);
    const page = parseInt(searchParams.get('page') || '1', 10);
    const pageSize = parseInt(searchParams.get('pageSize') || '20', 10);
    const category = searchParams.get('category') || undefined;
    const isActive = searchParams.get('isActive') === 'true' ? true : undefined;

    if (page < 1 || pageSize < 1 || pageSize > 100) {
      throw new ValidationError('Invalid pagination parameters');
    }

    const result = await templateService.getAll(page, pageSize, category, isActive);

    return NextResponse.json({
      success: true,
      data: result.templates,
      pagination: result.pagination,
    });
  } catch (error) {
    const errorResponse = handleError(error);
    return NextResponse.json(
      { success: false, ...errorResponse },
      { status: errorResponse.statusCode }
    );
  }
}
