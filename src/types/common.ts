import { NextRequest } from 'next/server';

export interface RouteParams {
  params: {
    id: string;
  };
}

export interface AuthenticatedRequest extends NextRequest {
  userId: number;
  userEmail: string;
  userRole: string;
}

export interface PaginationParams {
  page: number;
  pageSize: number;
}

export interface PaginationResult {
  page: number;
  pageSize: number;
  total: number;
  totalPages: number;
}
