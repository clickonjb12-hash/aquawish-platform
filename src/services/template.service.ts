import { templateRepository } from '@/repositories/template.repository';
import { TemplateCategory, TemplateCreate, TemplateUpdate } from '@/types/template';

export class TemplateService {
  async getById(id: number) {
    const template = await templateRepository.findById(id);
    if (!template) {
      throw new Error('Template not found');
    }
    return template;
  }

  async getAll(
    page: number = 1,
    pageSize: number = 20,
    category?: TemplateCategory,
    isActive?: boolean
  ) {
    return templateRepository.findAll(page, pageSize, category, isActive);
  }

  async getByCategory(category: TemplateCategory, isActive: boolean = true) {
    return templateRepository.findByCategory(category, isActive);
  }

  async getActiveTemplates() {
    return templateRepository.findActive();
  }

  async createTemplate(data: TemplateCreate, createdById: number) {
    this.validateTemplateData(data);
    return templateRepository.create(data, createdById);
  }

  async updateTemplate(id: number, data: TemplateUpdate) {
    await this.getById(id);
    if (data.name || data.category || data.jsonConfig) {
      this.validateTemplateData(data as TemplateCreate);
    }
    return templateRepository.update(id, data);
  }

  async deleteTemplate(id: number) {
    await this.getById(id);
    return templateRepository.delete(id);
  }

  async recordUsage(id: number) {
    await this.getById(id);
    return templateRepository.incrementUsage(id);
  }

  async duplicateTemplate(id: number, newName: string, createdById: number) {
    if (!newName || newName.trim().length === 0) {
      throw new Error('Template name is required');
    }
    return templateRepository.duplicate(id, newName, createdById);
  }

  private validateTemplateData(data: Partial<TemplateCreate>) {
    if (data.name && (!data.name.trim() || data.name.length > 255)) {
      throw new Error('Template name must be 1-255 characters');
    }
    if (data.category && !Object.values(TemplateCategory).includes(data.category)) {
      throw new Error('Invalid template category');
    }
    if (data.description && data.description.length > 1000) {
      throw new Error('Description must be under 1000 characters');
    }
    if (data.jsonConfig && !this.isValidJson(data.jsonConfig)) {
      throw new Error('Invalid JSON configuration');
    }
  }

  private isValidJson(json: string): boolean {
    try {
      JSON.parse(json);
      return true;
    } catch {
      return false;
    }
  }
}

export const templateService = new TemplateService();
