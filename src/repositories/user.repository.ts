import { prisma } from '@/lib/prisma';
import { UserRole, UserCreate, UserUpdate } from '@/types/user';
import bcrypt from 'bcryptjs';

export class UserRepository {
  async findById(id: number) {
    return prisma.user.findUnique({
      where: { id },
      select: {
        id: true,
        email: true,
        name: true,
        phone: true,
        whatsappNumber: true,
        profileImage: true,
        emailVerified: true,
        isActive: true,
        role: true,
        createdAt: true,
        updatedAt: true,
      },
    });
  }

  async findByEmail(email: string) {
    return prisma.user.findUnique({
      where: { email },
      select: {
        id: true,
        email: true,
        password: true,
        name: true,
        role: true,
        isActive: true,
      },
    });
  }

  async findAll(page: number = 1, pageSize: number = 20, role?: UserRole) {
    const skip = (page - 1) * pageSize;
    const where = role ? { role } : {};

    const [users, total] = await Promise.all([
      prisma.user.findMany({
        where,
        skip,
        take: pageSize,
        select: {
          id: true,
          email: true,
          name: true,
          phone: true,
          whatsappNumber: true,
          profileImage: true,
          emailVerified: true,
          isActive: true,
          role: true,
          createdAt: true,
          updatedAt: true,
        },
        orderBy: { createdAt: 'desc' },
      }),
      prisma.user.count({ where }),
    ]);

    return {
      users,
      pagination: {
        page,
        pageSize,
        total,
        totalPages: Math.ceil(total / pageSize),
      },
    };
  }

  async create(data: UserCreate) {
    const hashedPassword = await bcrypt.hash(data.password, 10);

    return prisma.user.create({
      data: {
        email: data.email.toLowerCase(),
        password: hashedPassword,
        name: data.name,
        phone: data.phone,
        whatsappNumber: data.whatsappNumber,
        role: data.role || UserRole.CUSTOMER,
      },
      select: {
        id: true,
        email: true,
        name: true,
        phone: true,
        whatsappNumber: true,
        profileImage: true,
        emailVerified: true,
        isActive: true,
        role: true,
        createdAt: true,
        updatedAt: true,
      },
    });
  }

  async update(id: number, data: UserUpdate) {
    return prisma.user.update({
      where: { id },
      data,
      select: {
        id: true,
        email: true,
        name: true,
        phone: true,
        whatsappNumber: true,
        profileImage: true,
        emailVerified: true,
        isActive: true,
        role: true,
        createdAt: true,
        updatedAt: true,
      },
    });
  }

  async updatePassword(id: number, newPassword: string) {
    const hashedPassword = await bcrypt.hash(newPassword, 10);
    return prisma.user.update({
      where: { id },
      data: { password: hashedPassword },
    });
  }

  async verifyPassword(passwordHash: string, password: string): Promise<boolean> {
    return bcrypt.compare(password, passwordHash);
  }

  async delete(id: number) {
    return prisma.user.delete({
      where: { id },
    });
  }

  async toggleActive(id: number, isActive: boolean) {
    return prisma.user.update({
      where: { id },
      data: { isActive },
      select: {
        id: true,
        email: true,
        name: true,
        isActive: true,
      },
    });
  }

  async verifyEmail(id: number) {
    return prisma.user.update({
      where: { id },
      data: {
        emailVerified: true,
        emailVerifiedAt: new Date(),
      },
    });
  }

  async countByRole(role: UserRole) {
    return prisma.user.count({ where: { role } });
  }
}

export const userRepository = new UserRepository();
