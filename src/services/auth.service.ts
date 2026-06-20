import bcrypt from 'bcryptjs';
import { prisma } from '@/lib/prisma';
import { authRepository } from '@/repositories/auth.repository';
import {
  signAccessToken,
  generateRefreshToken,
  getRefreshTokenExpiry,
  generateSecureToken,
  getPasswordResetExpiry,
  getEmailVerificationExpiry,
} from '@/lib/jwt';
import { ValidationError, UnauthorizedError, NotFoundError } from '@/lib/errors';

interface LoginResult {
  accessToken: string;
  refreshToken: string;
  user: {
    id: number;
    email: string;
    name: string;
    role: string;
  };
}

interface RegisterData {
  email: string;
  password: string;
  name: string;
  phone?: string;
  whatsappNumber?: string;
}

export class AuthService {
  async register(data: RegisterData): Promise<LoginResult> {
    const existing = await prisma.user.findUnique({ where: { email: data.email.toLowerCase() } });
    if (existing) {
      throw new ValidationError('Email already registered');
    }

    if (data.password.length < 8) {
      throw new ValidationError('Password must be at least 8 characters');
    }

    const hashedPassword = await bcrypt.hash(data.password, 12);
    const user = await prisma.user.create({
      data: {
        email: data.email.toLowerCase(),
        password: hashedPassword,
        name: data.name,
        phone: data.phone,
        whatsappNumber: data.whatsappNumber,
      },
      select: { id: true, email: true, name: true, role: true },
    });

    const accessToken = signAccessToken({ userId: user.id, email: user.email, role: user.role });
    const refreshTokenValue = generateRefreshToken();
    await authRepository.createRefreshToken(user.id, refreshTokenValue, getRefreshTokenExpiry());

    const verifyToken = generateSecureToken();
    await authRepository.createEmailVerificationToken(
      user.id,
      verifyToken,
      getEmailVerificationExpiry()
    );

    return { accessToken, refreshToken: refreshTokenValue, user };
  }

  async login(
    email: string,
    password: string,
    userAgent?: string,
    ipAddress?: string
  ): Promise<LoginResult> {
    const user = await prisma.user.findUnique({
      where: { email: email.toLowerCase() },
      select: { id: true, email: true, name: true, password: true, role: true, isActive: true },
    });

    if (!user) {
      throw new UnauthorizedError('Invalid email or password');
    }

    if (!user.isActive) {
      throw new UnauthorizedError('Account is deactivated');
    }

    const valid = await bcrypt.compare(password, user.password);
    if (!valid) {
      throw new UnauthorizedError('Invalid email or password');
    }

    const accessToken = signAccessToken({ userId: user.id, email: user.email, role: user.role });
    const refreshTokenValue = generateRefreshToken();
    await authRepository.createRefreshToken(
      user.id,
      refreshTokenValue,
      getRefreshTokenExpiry(),
      userAgent,
      ipAddress
    );

    return {
      accessToken,
      refreshToken: refreshTokenValue,
      user: { id: user.id, email: user.email, name: user.name, role: user.role },
    };
  }

  async refreshAccessToken(refreshTokenValue: string): Promise<{ accessToken: string }> {
    const tokenRecord = await authRepository.findRefreshToken(refreshTokenValue);

    if (!tokenRecord) {
      throw new UnauthorizedError('Invalid refresh token');
    }

    if (tokenRecord.revokedAt) {
      await authRepository.revokeAllUserTokens(tokenRecord.userId);
      throw new UnauthorizedError('Token has been revoked');
    }

    if (tokenRecord.expiresAt < new Date()) {
      throw new UnauthorizedError('Refresh token expired');
    }

    if (!tokenRecord.user.isActive) {
      throw new UnauthorizedError('Account is deactivated');
    }

    const accessToken = signAccessToken({
      userId: tokenRecord.user.id,
      email: tokenRecord.user.email,
      role: tokenRecord.user.role,
    });

    return { accessToken };
  }

  async logout(refreshTokenValue: string): Promise<void> {
    const tokenRecord = await authRepository.findRefreshToken(refreshTokenValue);
    if (tokenRecord && !tokenRecord.revokedAt) {
      await authRepository.revokeRefreshToken(refreshTokenValue);
    }
  }

  async logoutEverywhere(userId: number): Promise<void> {
    await authRepository.revokeAllUserTokens(userId);
  }

  async requestPasswordReset(email: string): Promise<string> {
    const user = await prisma.user.findUnique({
      where: { email: email.toLowerCase() },
      select: { id: true },
    });

    if (!user) {
      throw new NotFoundError('No account found with that email');
    }

    const token = generateSecureToken();
    await authRepository.createPasswordResetToken(user.id, token, getPasswordResetExpiry());
    return token;
  }

  async resetPassword(token: string, newPassword: string): Promise<void> {
    if (newPassword.length < 8) {
      throw new ValidationError('Password must be at least 8 characters');
    }

    const tokenRecord = await authRepository.findPasswordResetToken(token);
    if (!tokenRecord || tokenRecord.usedAt || tokenRecord.expiresAt < new Date()) {
      throw new UnauthorizedError('Invalid or expired reset token');
    }

    const hashedPassword = await bcrypt.hash(newPassword, 12);
    await prisma.user.update({
      where: { id: tokenRecord.userId },
      data: { password: hashedPassword },
    });

    await authRepository.markPasswordResetUsed(token);
    await authRepository.revokeAllUserTokens(tokenRecord.userId);
  }

  async verifyEmail(token: string): Promise<void> {
    const tokenRecord = await authRepository.findEmailVerificationToken(token);
    if (!tokenRecord || tokenRecord.usedAt || tokenRecord.expiresAt < new Date()) {
      throw new UnauthorizedError('Invalid or expired verification token');
    }

    await prisma.user.update({
      where: { id: tokenRecord.userId },
      data: { emailVerified: true, emailVerifiedAt: new Date() },
    });

    await authRepository.markEmailVerificationUsed(token);
  }
}

export const authService = new AuthService();
