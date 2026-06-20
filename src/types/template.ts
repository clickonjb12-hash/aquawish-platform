export enum TemplateCategory {
  WEDDING = 'WEDDING',
  WALIMA = 'WALIMA',
  HOLUD = 'HOLUD',
  BIRTHDAY = 'BIRTHDAY',
  CORPORATE = 'CORPORATE',
  MILAD = 'MILAD',
  ISLAMIC_EVENT = 'ISLAMIC_EVENT',
  ANNIVERSARY = 'ANNIVERSARY',
  CUSTOM_EVENT = 'CUSTOM_EVENT',
}

export interface TemplateCreate {
  name: string;
  category: TemplateCategory;
  description?: string;
  imageUrl?: string;
  thumbnailUrl?: string;
  jsonConfig: string;
}

export interface TemplateUpdate {
  name?: string;
  category?: TemplateCategory;
  description?: string;
  imageUrl?: string;
  thumbnailUrl?: string;
  jsonConfig?: string;
  isActive?: boolean;
}

export interface TemplateResponse {
  id: number;
  name: string;
  category: TemplateCategory;
  description: string | null;
  imageUrl: string | null;
  thumbnailUrl: string | null;
  jsonConfig: string;
  isActive: boolean;
  usageCount: number;
  createdById: number;
  createdAt: Date;
  updatedAt: Date;
}

export interface TemplatePaginatedResponse {
  data: TemplateResponse[];
  pagination: {
    page: number;
    pageSize: number;
    total: number;
    totalPages: number;
  };
}
