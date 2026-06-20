export enum UserRole {
  CUSTOMER = 'CUSTOMER',
  ADMIN = 'ADMIN',
  DESIGNER = 'DESIGNER',
  MANAGER = 'MANAGER',
}

export interface UserCreate {
  email: string;
  password: string;
  name: string;
  phone?: string;
  whatsappNumber?: string;
  role?: UserRole;
}

export interface UserUpdate {
  name?: string;
  phone?: string;
  whatsappNumber?: string;
  profileImage?: string;
  isActive?: boolean;
}

export interface UserPasswordChange {
  currentPassword: string;
  newPassword: string;
}

export interface UserResponse {
  id: number;
  email: string;
  name: string;
  phone: string | null;
  whatsappNumber: string | null;
  profileImage: string | null;
  emailVerified: boolean;
  isActive: boolean;
  role: UserRole;
  createdAt: Date;
  updatedAt: Date;
}

export interface UserPaginatedResponse {
  data: UserResponse[];
  pagination: {
    page: number;
    pageSize: number;
    total: number;
    totalPages: number;
  };
}

export interface AuthResponse {
  user: UserResponse;
  token: string;
}
