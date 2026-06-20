export enum MediaType {
  COUPLE_PHOTO = 'COUPLE_PHOTO',
  FAMILY_PHOTO = 'FAMILY_PHOTO',
  LOGO = 'LOGO',
  EVENT_PHOTO = 'EVENT_PHOTO',
  OTHER = 'OTHER',
}

export interface MediaUpload {
  file: File;
  type: MediaType;
  orderId: number;
}

export interface MediaCreate {
  type: MediaType;
  filePath: string;
  fileName: string;
  fileSize: number;
  mimeType: string;
  orderId: number;
  uploadedById: number;
}

export interface MediaResponse {
  id: number;
  orderId: number;
  type: MediaType;
  filePath: string;
  fileName: string;
  fileSize: number;
  mimeType: string;
  uploadedById: number;
  createdAt: Date;
}

export interface MediaPaginatedResponse {
  data: MediaResponse[];
  pagination: {
    page: number;
    pageSize: number;
    total: number;
    totalPages: number;
  };
}

export const ALLOWED_MIME_TYPES = [
  'image/jpeg',
  'image/png',
  'image/gif',
  'image/webp',
  'application/pdf',
];

export const MAX_FILE_SIZE = 10 * 1024 * 1024;
