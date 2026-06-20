import { prisma } from '@/lib/prisma';
import { AuthContext } from '@/middleware/auth';
import { OwnershipResolver } from '@/middleware/ownership';

export const isOrderOwner: OwnershipResolver = async (
  auth: AuthContext,
  context?: { params: Record<string, string> }
): Promise<boolean> => {
  const orderId = parseInt(context?.params?.id || '', 10);
  if (isNaN(orderId)) return false;

  const order = await prisma.order.findUnique({
    where: { id: orderId },
    select: { userId: true },
  });

  return order?.userId === auth.userId;
};

export const isMediaOwner: OwnershipResolver = async (
  auth: AuthContext,
  context?: { params: Record<string, string> }
): Promise<boolean> => {
  const mediaId = parseInt(context?.params?.id || '', 10);
  if (isNaN(mediaId)) return false;

  const media = await prisma.media.findUnique({
    where: { id: mediaId },
    select: { uploadedById: true },
  });

  return media?.uploadedById === auth.userId;
};

export const isSelfUser: OwnershipResolver = async (
  auth: AuthContext,
  context?: { params: Record<string, string> }
): Promise<boolean> => {
  const userId = parseInt(context?.params?.id || '', 10);
  return auth.userId === userId;
};
