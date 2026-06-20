import { userRepository } from '@/repositories/user.repository';
import { UserCreate, UserUpdate, UserPasswordChange, UserRole } from '@/types/user';
import { ValidationError, NotFoundError, ConflictError } from '@/lib/errors';

export class UserService {
  async getUserById(id: number) {
    const user = await userRepository.findById(id);
    if (!user) throw new NotFoundError('User not found');
    return user;
  }

  async getUserByEmail(email: string) {
    const user = await userRepository.findByEmail(email);
    if (!user) throw new NotFoundError('User not found');
    return user;
  }

  async getAllUsers(page: number = 1, pageSize: number = 20, role?: UserRole) {
    if (page < 1 || pageSize < 1 || pageSize > 100) {
      throw new ValidationError('Invalid pagination parameters');
    }
    return userRepository.findAll(page, pageSize, role);
  }

  async createUser(data: UserCreate) {
    this.validateUserData(data);

    const existing = await userRepository.findByEmail(data.email);
    if (existing) throw new ConflictError('Email already registered');

    return userRepository.create(data);
  }

  async updateUser(id: number, data: UserUpdate) {
    await this.getUserById(id);
    this.validateUpdateData(data);
    return userRepository.update(id, data);
  }

  async changePassword(id: number, data: UserPasswordChange) {
    const user = await userRepository.findByEmail((await this.getUserById(id)).email);
    if (!user) throw new NotFoundError('User not found');

    const passwordValid = await userRepository.verifyPassword(
      user.password,
      data.currentPassword
    );
    if (!passwordValid) throw new ValidationError('Current password is incorrect');

    if (!this.isValidPassword(data.newPassword)) {
      throw new ValidationError('Password does not meet security requirements');
    }

    return userRepository.updatePassword(id, data.newPassword);
  }

  async deleteUser(id: number) {
    await this.getUserById(id);
    return userRepository.delete(id);
  }

  async toggleUserActive(id: number, isActive: boolean) {
    await this.getUserById(id);
    return userRepository.toggleActive(id, isActive);
  }

  async verifyUserEmail(id: number) {
    await this.getUserById(id);
    return userRepository.verifyEmail(id);
  }

  async countUsersByRole(role: UserRole) {
    return userRepository.countByRole(role);
  }

  private validateUserData(data: UserCreate) {
    if (!data.email || !this.isValidEmail(data.email)) {
      throw new ValidationError('Invalid email format');
    }
    if (!data.name || data.name.trim().length < 2 || data.name.length > 255) {
      throw new ValidationError('Name must be 2-255 characters');
    }
    if (!this.isValidPassword(data.password)) {
      throw new ValidationError('Password does not meet security requirements');
    }
    if (data.phone && !this.isValidPhone(data.phone)) {
      throw new ValidationError('Invalid phone number format');
    }
  }

  private validateUpdateData(data: UserUpdate) {
    if (data.name && (data.name.trim().length < 2 || data.name.length > 255)) {
      throw new ValidationError('Name must be 2-255 characters');
    }
    if (data.phone && !this.isValidPhone(data.phone)) {
      throw new ValidationError('Invalid phone number format');
    }
  }

  private isValidEmail(email: string): boolean {
    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    return emailRegex.test(email);
  }

  private isValidPassword(password: string): boolean {
    return password.length >= 8;
  }

  private isValidPhone(phone: string): boolean {
    const phoneRegex = /^[+]?[0-9\s]{10,}$/;
    return phoneRegex.test(phone);
  }
}

export const userService = new UserService();
