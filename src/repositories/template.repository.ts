import { prisma } from '@/lib/prisma';
import { TemplateCategory, TemplateCreate, TemplateUpdate } from '@/types/template';

export class TemplateRepository {
  async findById(id: number) {
    return prisma.template.findUnique({
      where: { id },
    });
  }

  async findAll(
    page: number = 1,
    pageSize: number = 20,
    category?: TemplateCategory,
    isActive?: boolean
  ) {
    const skip = (page - 1) * pageSize;

    const where: any = {};
    if (category) where.category = category;
    if (isActive !== undefined) where.isActive = isActive;

    const [templates, total] = await Promise.all([
      prisma.template.findMany({
        where,
        skip,
        take: pageSize,
        orderBy: { createdAt: 'desc' },
      }),
      prisma.template.count({ where }),
    ]);

    return {
      templates,
      pagination: {
        page,
        pageSize,
        total,
        totalPages: Math.ceil(total / pageSize),
      },
    };
  }

  async findByCategory(category: TemplateCategory, isActive: boolean = true) {
    return prisma.template.findMany({
      where: { category, isActive },
      orderBy: { usageCount: 'desc' },
    });
  }

  async findActive() {
    return prisma.template.findMany({
      where: { isActive: true },
      orderBy: { usageCount: 'desc' },
    });
  }

  async create(data: TemplateCreate, createdById: number) {
    return prisma.template.create({
      data: {
        ...data,
        createdById,
      },
    });
  }

  async update(id: number, data: TemplateUpdate) {
    return prisma.template.update({
      where: { id },
      data,
    });
  }

  async delete(id: number) {
    return prisma.template.delete({
      where: { id },
    });
  }

  async incrementUsage(id: number) {
    return prisma.template.update({
      where: { id },
      data: { usageCount: { increment: 1 } },
    });
  }

  async duplicate(id: number, newName: string, createdById: number) {
    const template = await this.findById(id);
    if (!template) throw new Error('Template not found');

    return prisma.template.create({
      data: {
        name: newName,
        category: template.category,
        description: template.description,
        imageUrl: template.imageUrl,
        thumbnailUrl: template.thumbnailUrl,
        jsonConfig: template.jsonConfig,
        createdById,
      },
    });
  }
}

export const templateRepository = new TemplateRepository();
