import { prisma } from '@/lib/prisma';

export class AuthRepository {
  async createRefreshToken(
    userId: number,
    token: string,
    expiresAt: Date,
    userAgent?: string,
    ipAddress?: string
  ) {
    return prisma.refreshToken.create({
      data: { token, userId, expiresAt, userAgent, ipAddress },
    });
  }

  async findRefreshToken(token: string) {
    return prisma.refreshToken.findUnique({
      where: { token },
      include: { user: { select: { id: true, email: true, role: true, isActive: true } } },
    });
  }

  async revokeRefreshToken(token: string) {
    return prisma.refreshToken.update({
      where: { token },
      data: { revokedAt: new Date() },
    });
  }

  async revokeAllUserTokens(userId: number) {
    return prisma.refreshToken.updateMany({
      where: { userId, revokedAt: null },
      data: { revokedAt: new Date() },
    });
  }

  async deleteExpiredTokens() {
    return prisma.refreshToken.deleteMany({
      where: { expiresAt: { lt: new Date() } },
    });
  }

  async createPasswordResetToken(userId: number, token: string, expiresAt: Date) {
    await prisma.passwordResetToken.updateMany({
      where: { userId, usedAt: null },
      data: { usedAt: new Date() },
    });

    return prisma.passwordResetToken.create({
      data: { token, userId, expiresAt },
    });
  }

  async findPasswordResetToken(token: string) {
    return prisma.passwordResetToken.findUnique({
      where: { token },
      include: { user: { select: { id: true, email: true } } },
    });
  }

  async markPasswordResetUsed(token: string) {
    return prisma.passwordResetToken.update({
      where: { token },
      data: { usedAt: new Date() },
    });
  }

  async createEmailVerificationToken(userId: number, token: string, expiresAt: Date) {
    await prisma.emailVerificationToken.updateMany({
      where: { userId, usedAt: null },
      data: { usedAt: new Date() },
    });

    return prisma.emailVerificationToken.create({
      data: { token, userId, expiresAt },
    });
  }

  async findEmailVerificationToken(token: string) {
    return prisma.emailVerificationToken.findUnique({
      where: { token },
      include: { user: { select: { id: true, email: true } } },
    });
  }

  async markEmailVerificationUsed(token: string) {
    return prisma.emailVerificationToken.update({
      where: { token },
      data: { usedAt: new Date() },
    });
  }
}

export const authRepository = new AuthRepository();
