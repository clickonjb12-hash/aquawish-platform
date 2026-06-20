import { mediaRepository } from '@/repositories/media.repository';
import { MediaCreate, MediaType, ALLOWED_MIME_TYPES, MAX_FILE_SIZE } from '@/types/media';
import { ValidationError, NotFoundError } from '@/lib/errors';

export class MediaService {
  async getById(id: number) {
    const media = await mediaRepository.findById(id);
    if (!media) throw new NotFoundError('Media not found');
    return media;
  }

  async getByOrderId(orderId: number, page: number = 1, pageSize: number = 20) {
    if (page < 1 || pageSize < 1 || pageSize > 100) {
      throw new ValidationError('Invalid pagination parameters');
    }
    return mediaRepository.findByOrderId(orderId, page, pageSize);
  }

  async getByType(type: MediaType, page: number = 1, pageSize: number = 20) {
    if (!Object.values(MediaType).includes(type)) {
      throw new ValidationError('Invalid media type');
    }
    if (page < 1 || pageSize < 1 || pageSize > 100) {
      throw new ValidationError('Invalid pagination parameters');
    }
    return mediaRepository.findByType(type, page, pageSize);
  }

  async getByUserId(userId: number, page: number = 1, pageSize: number = 20) {
    if (page < 1 || pageSize < 1 || pageSize > 100) {
      throw new ValidationError('Invalid pagination parameters');
    }
    return mediaRepository.findByUserId(userId, page, pageSize);
  }

  async uploadMedia(data: MediaCreate) {
    this.validateMediaData(data);
    return mediaRepository.create(data);
  }

  async deleteMedia(id: number) {
    await this.getById(id);
    return mediaRepository.delete(id);
  }

  async deleteOrderMedia(orderId: number) {
    const count = await mediaRepository.countByOrderId(orderId);
    if (count === 0) throw new NotFoundError('No media found for order');
    return mediaRepository.deleteByOrderId(orderId);
  }

  async getOrderMediaStats(orderId: number) {
    const count = await mediaRepository.countByOrderId(orderId);
    const totalSize = await mediaRepository.getTotalSize(orderId);

    return {
      count,
      totalSize,
      totalSizeFormatted: this.formatFileSize(totalSize),
    };
  }

  async getTotalMediaSize(userId?: number) {
    const totalSize = await mediaRepository.getTotalSize(userId);
    return totalSize;
  }

  private validateMediaData(data: MediaCreate) {
    if (!data.fileName || data.fileName.trim().length === 0) {
      throw new ValidationError('File name is required');
    }

    if (data.fileSize > MAX_FILE_SIZE) {
      throw new ValidationError(
        `File size exceeds maximum of ${this.formatFileSize(MAX_FILE_SIZE)}`
      );
    }

    if (!ALLOWED_MIME_TYPES.includes(data.mimeType)) {
      throw new ValidationError(
        `File type ${data.mimeType} is not allowed. Allowed types: ${ALLOWED_MIME_TYPES.join(', ')}`
      );
    }

    if (!Object.values(MediaType).includes(data.type)) {
      throw new ValidationError('Invalid media type');
    }

    if (!data.filePath || data.filePath.trim().length === 0) {
      throw new ValidationError('File path is required');
    }
  }

  private formatFileSize(bytes: number): string {
    if (bytes === 0) return '0 Bytes';
    const k = 1024;
    const sizes = ['Bytes', 'KB', 'MB', 'GB'];
    const i = Math.floor(Math.log(bytes) / Math.log(k));
    return Math.round((bytes / Math.pow(k, i)) * 100) / 100 + ' ' + sizes[i];
  }
}

export const mediaService = new MediaService();
