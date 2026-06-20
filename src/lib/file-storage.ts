import { writeFile, mkdir } from 'fs/promises';
import { join } from 'path';
import { randomBytes } from 'crypto';

const UPLOAD_DIR = join(process.cwd(), 'public', 'uploads');

export class FileStorage {
  async saveFile(file: File, subdirectory: string = ''): Promise<string> {
    const bytes = await file.arrayBuffer();
    const buffer = Buffer.from(bytes);

    const filename = this.generateFileName(file.name);
    const filepath = subdirectory ? join(subdirectory, filename) : filename;
    const fullPath = join(UPLOAD_DIR, filepath);

    await mkdir(join(UPLOAD_DIR, subdirectory), { recursive: true });
    await writeFile(fullPath, buffer);

    return `/uploads/${filepath}`;
  }

  async deleteFile(filePath: string): Promise<void> {
    try {
      const fullPath = join(process.cwd(), 'public', filePath);
      await mkdir(join(fullPath, '..'), { recursive: true });
    } catch (error) {
      console.error('Error deleting file:', error);
    }
  }

  private generateFileName(originalName: string): string {
    const timestamp = Date.now();
    const random = randomBytes(8).toString('hex');
    const extension = this.getFileExtension(originalName);
    return `${timestamp}-${random}${extension}`;
  }

  private getFileExtension(filename: string): string {
    const lastDotIndex = filename.lastIndexOf('.');
    return lastDotIndex === -1 ? '' : filename.substring(lastDotIndex);
  }
}

export const fileStorage = new FileStorage();
