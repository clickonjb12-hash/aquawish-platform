import { NextRequest, NextResponse } from 'next/server';
import { templateService } from '@/services/template.service';
import { ValidationError, NotFoundError } from '@/lib/errors';
import { withRbac } from '@/middleware/rbac';
import { Resource, Action } from '@/lib/permissions';
import { AuthContext } from '@/middleware/auth';
import { z } from 'zod';

const duplicateSchema = z.object({
  newName: z.string().min(1, 'newName is required'),
});

async function handler(
  request: NextRequest,
  auth: AuthContext,
  context?: { params: Record<string, string> }
) {
  const id = parseInt(context?.params?.id || '', 10);
  if (isNaN(id)) throw new NotFoundError('Invalid template ID');

  const body = await request.json();
  const parsed = duplicateSchema.safeParse(body);

  if (!parsed.success) {
    throw new ValidationError(parsed.error.errors[0].message);
  }

  const duplicated = await templateService.duplicateTemplate(
    id,
    parsed.data.newName,
    auth.userId
  );

  return NextResponse.json(
    {
      success: true,
      data: duplicated,
      message: 'Template duplicated successfully',
    },
    { status: 201 }
  );
}

export const POST = withRbac(Resource.TEMPLATES, Action.CREATE, handler);
