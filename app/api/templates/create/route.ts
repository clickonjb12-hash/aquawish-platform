import { NextRequest, NextResponse } from 'next/server';
import { templateService } from '@/services/template.service';
import { ValidationError } from '@/lib/errors';
import { withRbac } from '@/middleware/rbac';
import { Resource, Action } from '@/lib/permissions';
import { AuthContext } from '@/middleware/auth';
import { TemplateCategory } from '@/types/template';
import { z } from 'zod';

const createTemplateSchema = z.object({
  name: z.string().min(1, 'Name is required'),
  category: z.string().min(1, 'Category is required'),
  description: z.string().optional(),
  imageUrl: z.string().optional(),
  thumbnailUrl: z.string().optional(),
  jsonConfig: z.string().min(1, 'jsonConfig is required'),
});

async function handler(request: NextRequest, auth: AuthContext) {
  const body = await request.json();
  const parsed = createTemplateSchema.safeParse(body);

  if (!parsed.success) {
    throw new ValidationError(parsed.error.errors[0].message);
  }

  const template = await templateService.createTemplate(
    {
      ...parsed.data,
      category: parsed.data.category as TemplateCategory,
    },
    auth.userId
  );

  return NextResponse.json(
    {
      success: true,
      data: template,
      message: 'Template created successfully',
    },
    { status: 201 }
  );
}

export const POST = withRbac(Resource.TEMPLATES, Action.CREATE, handler);
