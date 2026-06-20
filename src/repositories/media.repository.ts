import { prisma } from '@/lib/prisma';
import { MediaCreate, MediaType } from '@/types/media';

export class MediaRepository {
  async findById(id: number) {
    return prisma.media.findUnique({
      where: { id },
    });
  }

  async findByOrderId(orderId: number, page: number = 1, pageSize: number = 20) {
    const skip = (page - 1) * pageSize;

    const [media, total] = await Promise.all([
      prisma.media.findMany({
        where: { orderId },
        skip,
        take: pageSize,
        orderBy: { createdAt: 'desc' },
      }),
      prisma.media.count({ where: { orderId } }),
    ]);

    return {
      media,
      pagination: {
        page,
        pageSize,
        total,
        totalPages: Math.ceil(total / pageSize),
      },
    };
  }

  async findByType(type: MediaType, page: number = 1, pageSize: number = 20) {
    const skip = (page - 1) * pageSize;

    const [media, total] = await Promise.all([
      prisma.media.findMany({
        where: { type },
        skip,
        take: pageSize,
        orderBy: { createdAt: 'desc' },
      }),
      prisma.media.count({ where: { type } }),
    ]);

    return {
      media,
      pagination: {
        page,
        pageSize,
        total,
        totalPages: Math.ceil(total / pageSize),
      },
    };
  }

  async findByUserId(userId: number, page: number = 1, pageSize: number = 20) {
    const skip = (page - 1) * pageSize;

    const [media, total] = await Promise.all([
      prisma.media.findMany({
        where: { uploadedById: userId },
        skip,
        take: pageSize,
        orderBy: { createdAt: 'desc' },
      }),
      prisma.media.count({ where: { uploadedById: userId } }),
    ]);

    return {
      media,
      pagination: {
        page,
        pageSize,
        total,
        totalPages: Math.ceil(total / pageSize),
      },
    };
  }

  async create(data: MediaCreate) {
    return prisma.media.create({
      data,
    });
  }

  async delete(id: number) {
    return prisma.media.delete({
      where: { id },
    });
  }

  async deleteByOrderId(orderId: number) {
    return prisma.media.deleteMany({
      where: { orderId },
    });
  }

  async countByOrderId(orderId: number) {
    return prisma.media.count({
      where: { orderId },
    });
  }

  async getTotalSize(orderId?: number) {
    const where = orderId ? { orderId } : {};
    const result = await prisma.media.aggregate({
      _sum: {
        fileSize: true,
      },
      where,
    });
    return result._sum.fileSize || 0;
  }
}

export const mediaRepository = new MediaRepository();
