# AquaWish Platform - Phase 9-11 Technical Debt Report

**Date:** 2026-06-20  
**Total Debt Items:** 24  
**Critical Priority:** 8  
**High Priority:** 10  
**Medium Priority:** 6  

---

## 1. AUTHENTICATION & AUTHORIZATION (Critical)

### 1.1 Replace x-user-id Header with JWT
**Priority:** 🔴 CRITICAL  
**Effort:** 6-8 hours  
**Impact:** Medium

**Current State:**
```typescript
const userId = request.headers.get('x-user-id');
if (!userId) throw new UnauthorizedError('User authentication required');
```

**Problem:**
- Header easily spoofed
- No token expiration
- No signature verification
- No refresh token mechanism

**Solution:**
```typescript
// src/lib/jwt.ts
export const verifyToken = (token: string) => {
  return jwt.verify(token, process.env.JWT_SECRET!);
};

// Use in middleware
const token = request.headers.get('Authorization')?.replace('Bearer ', '');
const decoded = verifyToken(token);
const userId = decoded.userId;
```

**Files to Update:**
- All 11 API routes
- Create middleware for auth
- Update TypeScript interfaces

---

### 1.2 Implement Role-Based Access Control (RBAC)
**Priority:** 🔴 CRITICAL  
**Effort:** 4-6 hours  
**Impact:** High

**Current State:**
- No role checking anywhere
- ADMIN operations unprotected
- No permission validation

**Solution:**
```typescript
// src/middleware/require-role.ts
export async function requireRole(
  request: NextRequest,
  requiredRoles: UserRole[]
) {
  const userId = extractUserId(request);
  const user = await userRepository.findById(userId);
  
  if (!requiredRoles.includes(user.role)) {
    throw new ForbiddenError('Insufficient permissions');
  }
  
  return user;
}
```

**Endpoints Needing RBAC:**
- DELETE /api/users/[id] → ADMIN only
- PATCH /api/users/[id] → Self or ADMIN
- DELETE /api/templates/[id] → Creator or ADMIN
- PATCH /api/templates/[id] → Creator or ADMIN

---

### 1.3 Resource Ownership Validation
**Priority:** 🔴 CRITICAL  
**Effort:** 2-3 hours  
**Impact:** High

**Current State:**
- Users can modify others' templates
- Users can delete others' media
- No ownership checks

**Solution:**
```typescript
// In template service
async updateTemplate(id: number, data: TemplateUpdate, userId: number) {
  const template = await templateRepository.findById(id);
  if (template.createdById !== userId && !isAdmin(userId)) {
    throw new ForbiddenError('Not authorized to update this template');
  }
  return templateRepository.update(id, data);
}
```

**Endpoints Needing Ownership Check:**
- PATCH /api/templates/[id]
- DELETE /api/templates/[id]
- DELETE /api/media/[id]
- All future /api/orders/[id] endpoints

---

## 2. INPUT VALIDATION & SANITIZATION (Critical)

### 2.1 Add Input Sanitization
**Priority:** 🔴 CRITICAL  
**Effort:** 3-4 hours  
**Impact:** High

**Current State:**
- Validation only (checking format)
- No sanitization (cleaning content)
- Potential XSS through unescaped output

**Solution:**
```typescript
// src/lib/sanitizer.ts
export const sanitizeString = (input: string): string => {
  return DOMPurify.sanitize(input, { ALLOWED_TAGS: [] });
};

export const sanitizeObject = (obj: any): any => {
  if (typeof obj === 'string') return sanitizeString(obj);
  if (Array.isArray(obj)) return obj.map(sanitizeObject);
  if (typeof obj === 'object') {
    return Object.entries(obj).reduce((acc, [k, v]) => ({
      ...acc,
      [k]: sanitizeObject(v),
    }), {});
  }
  return obj;
};
```

**Apply to:**
- All string inputs in API routes
- User name, email
- Template description
- Media file names

---

### 2.2 Stronger Email Validation
**Priority:** 🟠 HIGH  
**Effort:** 1 hour  
**Impact:** Low

**Current:** `/^[^\s@]+@[^\s@]+\.[^\s@]+$/`

**Better:**
```typescript
const emailRegex = /^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/;
```

**Best:**
```typescript
// Use email-validator library
import { validate as validateEmail } from 'email-validator';
```

---

### 2.3 Add Magic Bytes File Validation
**Priority:** 🟠 HIGH  
**Effort:** 2 hours  
**Impact:** Medium

**Current State:**
```typescript
if (!ALLOWED_MIME_TYPES.includes(file.type)) {
  throw new ValidationError('Invalid MIME type');
}
```

**Problem:**
- MIME type can be spoofed
- No actual file content verification

**Solution:**
```typescript
// src/lib/file-validator.ts
const MAGIC_BYTES = {
  'image/jpeg': [0xFF, 0xD8, 0xFF],
  'image/png': [0x89, 0x50, 0x4E, 0x47],
  'image/gif': [0x47, 0x49, 0x46],
  'application/pdf': [0x25, 0x50, 0x44, 0x46],
};

export const validateFileMagicBytes = (buffer: Buffer, mimeType: string) => {
  const expected = MAGIC_BYTES[mimeType];
  if (!expected) return false;
  
  for (let i = 0; i < expected.length; i++) {
    if (buffer[i] !== expected[i]) return false;
  }
  return true;
};
```

---

## 3. SECURITY FEATURES (Critical)

### 3.1 Implement CORS Middleware
**Priority:** 🔴 CRITICAL  
**Effort:** 1 hour  
**Impact:** High

**Current:** No CORS configuration

**Solution:**
```typescript
// src/middleware/cors.ts
export async function cors(request: NextRequest) {
  const origin = request.headers.get('origin');
  
  const response = NextResponse.next();
  response.headers.set('Access-Control-Allow-Origin', origin || '*');
  response.headers.set('Access-Control-Allow-Methods', 'GET, POST, PUT, DELETE');
  response.headers.set('Access-Control-Allow-Headers', 'Content-Type, Authorization');
  response.headers.set('Access-Control-Max-Age', '86400');
  
  return response;
}
```

---

### 3.2 Implement Rate Limiting
**Priority:** 🔴 CRITICAL  
**Effort:** 3-4 hours  
**Impact:** High

**Current:** No rate limiting

**Solution:**
```typescript
// src/middleware/rate-limit.ts
const store = new Map<string, number[]>();

export function rateLimit(limit: number = 100, window: number = 60000) {
  return async (request: NextRequest) => {
    const ip = request.ip || 'unknown';
    const now = Date.now();
    const key = `${ip}:${request.nextUrl.pathname}`;
    
    const times = store.get(key) || [];
    const recent = times.filter(t => now - t < window);
    
    if (recent.length >= limit) {
      return new NextResponse('Too many requests', { status: 429 });
    }
    
    recent.push(now);
    store.set(key, recent);
  };
}
```

**Apply to:**
- `/api/users` POST
- `/api/media` POST (5 per hour)
- `/api/templates/create` POST (10 per hour)

---

### 3.3 Implement CSRF Protection
**Priority:** 🟠 HIGH  
**Effort:** 2-3 hours  
**Impact:** High

**Current:** No CSRF tokens

**Solution:**
```typescript
// src/middleware/csrf.ts
export function generateCsrfToken(sessionId: string): string {
  return crypto
    .createHash('sha256')
    .update(sessionId + process.env.JWT_SECRET!)
    .digest('hex');
}

export function validateCsrfToken(token: string, sessionId: string): boolean {
  const expected = generateCsrfToken(sessionId);
  return crypto.timingSafeEqual(Buffer.from(token), Buffer.from(expected));
}
```

**Apply to:**
- All POST routes
- All PUT routes
- All DELETE routes

---

### 3.4 Implement Audit Logging
**Priority:** 🟠 HIGH  
**Effort:** 4-5 hours  
**Impact:** Medium

**Current:** No audit logging

**Solution:**
```typescript
// src/services/audit.service.ts
export class AuditService {
  async log(
    userId: number,
    action: string,
    entityType: string,
    entityId: number,
    oldValues?: any,
    newValues?: any
  ) {
    return prisma.activityLog.create({
      data: {
        userId,
        action,
        entityType,
        entityId,
        oldValues,
        newValues,
        ipAddress: request.ip,
        userAgent: request.headers.get('user-agent'),
      },
    });
  }
}
```

**Log These Actions:**
- User login/logout
- User creation/deletion
- Template creation/update/deletion
- Media upload/deletion
- Password changes

---

## 4. CODE DUPLICATION (High Priority)

### 4.1 Deduplicate RouteParams Interface
**Priority:** 🟠 HIGH  
**Effort:** 1 hour  
**Impact:** Low

**Current:** Defined in 3 files:
- app/api/templates/[id]/route.ts
- app/api/users/[id]/route.ts
- app/api/media/[id]/route.ts

**Solution:**
```typescript
// src/types/common.ts
export interface RouteParams {
  params: {
    id: string;
  };
}

// Import in routes
import { RouteParams } from '@/types/common';
```

---

### 4.2 Extract Error Handling to Middleware
**Priority:** 🟠 HIGH  
**Effort:** 2 hours  
**Impact:** Low

**Current:** Try-catch-handleError duplicated in all 11 routes

**Solution:**
```typescript
// src/middleware/with-error-handling.ts
export function withErrorHandling(
  handler: (req: NextRequest, ctx: any) => Promise<NextResponse>
) {
  return async (req: NextRequest, ctx: any) => {
    try {
      return await handler(req, ctx);
    } catch (error) {
      const errorResponse = handleError(error);
      return NextResponse.json(
        { success: false, ...errorResponse },
        { status: errorResponse.statusCode }
      );
    }
  };
}
```

---

### 4.3 Extract Pagination Logic to Base Repository
**Priority:** 🟠 HIGH  
**Effort:** 2 hours  
**Impact:** Medium

**Current:** Pagination implemented in all 3 repositories

**Solution:**
```typescript
// src/repositories/base.repository.ts
export abstract class BaseRepository {
  protected async paginate(
    query: any,
    page: number = 1,
    pageSize: number = 20
  ) {
    const skip = (page - 1) * pageSize;
    const [data, total] = await Promise.all([
      query.skip(skip).take(pageSize),
      query.count(),
    ]);
    return {
      data,
      pagination: {
        page,
        pageSize,
        total,
        totalPages: Math.ceil(total / pageSize),
      },
    };
  }
}
```

---

## 5. VALIDATION & TYPE SAFETY (High Priority)

### 5.1 Add Constants for Magic Numbers
**Priority:** 🟠 HIGH  
**Effort:** 1 hour  
**Impact:** Low

**Current:**
- Pagination default 20 hardcoded everywhere
- Max page size 100 hardcoded
- Max file size 10MB hardcoded

**Solution:**
```typescript
// src/lib/constants.ts
export const PAGINATION = {
  DEFAULT_PAGE_SIZE: 20,
  MAX_PAGE_SIZE: 100,
  MIN_PAGE_SIZE: 1,
};

export const FILE_UPLOAD = {
  MAX_FILE_SIZE: 10 * 1024 * 1024,
  ALLOWED_EXTENSIONS: ['.jpg', '.png', '.gif', '.webp', '.pdf'],
  ALLOWED_MIME_TYPES: [
    'image/jpeg',
    'image/png',
    'image/gif',
    'image/webp',
    'application/pdf',
  ],
};

export const PASSWORD = {
  MIN_LENGTH: 8,
  REQUIRE_UPPERCASE: true,
  REQUIRE_NUMBERS: true,
  REQUIRE_SPECIAL: false,
};
```

---

### 5.2 Standardize Error Messages
**Priority:** 🟠 HIGH  
**Effort:** 1 hour  
**Impact:** Low

**Current:** Inconsistent error messages
- "is required"
- "Missing required"
- "required"

**Solution:**
```typescript
// src/lib/error-messages.ts
export const ERROR_MESSAGES = {
  REQUIRED_FIELD: (field: string) => `${field} is required`,
  INVALID_FORMAT: (field: string) => `Invalid ${field} format`,
  TOO_SHORT: (field: string, min: number) => `${field} must be at least ${min} characters`,
  TOO_LONG: (field: string, max: number) => `${field} must not exceed ${max} characters`,
  UNAUTHORIZED: 'User authentication required',
  FORBIDDEN: 'You do not have permission to perform this action',
  NOT_FOUND: (resource: string) => `${resource} not found`,
};
```

---

## 6. LOGGING & OBSERVABILITY (High Priority)

### 6.1 Implement Request Logging
**Priority:** 🟠 HIGH  
**Effort:** 2-3 hours  
**Impact:** Medium

**Current:** No logging

**Solution:**
```typescript
// src/middleware/logger.ts
import pino from 'pino';

const logger = pino();

export function logRequest(request: NextRequest) {
  logger.info({
    method: request.method,
    path: request.nextUrl.pathname,
    ip: request.ip,
    timestamp: new Date().toISOString(),
  });
}
```

---

### 6.2 Add Error Logging
**Priority:** 🟠 HIGH  
**Effort:** 1 hour  
**Impact:** Medium

**Current:** Errors not logged

**Solution:**
```typescript
// src/lib/errors.ts - Enhanced
export function handleError(error: unknown) {
  const response = {
    statusCode: 500,
    message: 'An unexpected error occurred',
  };
  
  if (error instanceof AppError) {
    logger.warn({ error: error.message, statusCode: error.statusCode });
    return {
      statusCode: error.statusCode,
      message: error.message,
      errors: error.errors,
    };
  }
  
  logger.error({ error });
  return response;
}
```

---

## 7. TESTING & QUALITY ASSURANCE (Medium Priority)

### 7.1 Add Unit Tests for Services
**Priority:** 🟡 MEDIUM  
**Effort:** 8-10 hours  
**Impact:** Medium

**Missing Tests:**
- TemplateService (10 tests)
- UserService (12 tests)
- MediaService (8 tests)
- All repositories (15 tests)

---

### 7.2 Add Integration Tests
**Priority:** 🟡 MEDIUM  
**Effort:** 10-12 hours  
**Impact:** Medium

**Missing Tests:**
- Full API flow for templates
- Full API flow for users
- Full API flow for media

---

### 7.3 Add Type Validation Tests
**Priority:** 🟡 MEDIUM  
**Effort:** 4-5 hours  
**Impact:** Low

---

## 8. PERFORMANCE & OPTIMIZATION (Medium Priority)

### 8.1 Add Database Query Optimization
**Priority:** 🟡 MEDIUM  
**Effort:** 2-3 hours  
**Impact:** Medium

**Current Issues:**
- No query optimization
- Potential N+1 queries
- No caching

**Solutions:**
- Add Prisma select to limit fields
- Use include for relations strategically
- Consider Redis caching for frequently accessed data

---

### 8.2 Add Request Compression
**Priority:** 🟡 MEDIUM  
**Effort:** 1 hour  
**Impact:** Low

---

### 8.3 Add Response Caching
**Priority:** 🟡 MEDIUM  
**Effort:** 2-3 hours  
**Impact:** Medium

**Candidates:**
- GET /api/templates (public, cache 1 hour)
- GET /api/templates/[id] (public, cache 1 hour)

---

## 9. DATABASE & SCHEMA (Medium Priority)

### 9.1 Add Database Constraints
**Priority:** 🟡 MEDIUM  
**Effort:** 1 hour  
**Impact:** Low

**Missing:**
```prisma
model User {
  email String @unique @db.VarChar(255)
  name String @db.VarChar(255)
  password String @db.VarChar(255)
  phone String? @db.VarChar(20)
}
```

---

### 9.2 Add Composite Indexes
**Priority:** 🟡 MEDIUM  
**Effort:** 1 hour  
**Impact:** Medium

**Missing:**
```prisma
model Order {
  @@index([userId, createdAt])
  @@index([status, createdAt])
}

model Media {
  @@index([orderId, type])
}
```

---

## PRIORITY MATRIX

| Item | Priority | Effort | Impact | Order |
|------|----------|--------|--------|-------|
| JWT Auth | CRITICAL | 6-8h | HIGH | 1 |
| RBAC | CRITICAL | 4-6h | HIGH | 2 |
| Ownership Check | CRITICAL | 2-3h | HIGH | 3 |
| Input Sanitization | CRITICAL | 3-4h | HIGH | 4 |
| CORS | CRITICAL | 1h | HIGH | 5 |
| Rate Limiting | CRITICAL | 3-4h | HIGH | 6 |
| CSRF Protection | HIGH | 2-3h | HIGH | 7 |
| Audit Logging | HIGH | 4-5h | MEDIUM | 8 |
| Deduplicate Routes | HIGH | 1h | LOW | 9 |
| Error Middleware | HIGH | 2h | LOW | 10 |
| Magic Bytes | HIGH | 2h | MEDIUM | 11 |
| Constants | HIGH | 1h | LOW | 12 |
| Logging | HIGH | 2-3h | MEDIUM | 13 |
| Email Validation | MEDIUM | 1h | LOW | 14 |
| DB Constraints | MEDIUM | 1h | LOW | 15 |
| Unit Tests | MEDIUM | 8-10h | MEDIUM | 16 |

---

## TOTAL EFFORT ESTIMATE

**Critical:** 19-23 hours  
**High:** 14-17 hours  
**Medium:** 15-18 hours  

**Total:** 48-58 hours (~6-7 working days)

---

**Report Generated:** 2026-06-20  
**Next Review:** Quarterly
