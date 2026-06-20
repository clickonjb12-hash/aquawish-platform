# AQUAWISH PLATFORM - COMPLETE ARCHITECTURE & DEVELOPMENT GUIDE

## Project Overview

**Business:** Custom Event Water Bottle Label Design & Supply Service  
**Technology:** PHP 8+, MySQL, Tailwind CSS, JavaScript, Fabric.js  
**Hosting:** cPanel Shared Hosting (upload-and-run ready)  
**Status:** Production-Ready SaaS Platform

---

## SYSTEM ARCHITECTURE

### High-Level Architecture

```
┌─────────────────────────────────────────────────────────┐
│                    AQUAWISH PLATFORM                    │
├─────────────────────────────────────────────────────────┤
│                                                          │
│  ┌──────────────────┐          ┌──────────────────┐    │
│  │  FRONTEND LAYER  │          │   BACKEND LAYER  │    │
│  │                  │          │                  │    │
│  │ • Customer Site  │◄────────►│ • API Router     │    │
│  │ • Admin Panel    │          │ • Controllers    │    │
│  │ • Designer Tool  │          │ • Services       │    │
│  │ • Order Flow     │          │ • Database       │    │
│  │                  │          │                  │    │
│  └──────────────────┘          └──────────────────┘    │
│         ↓                              ↓                │
│    HTML5/Tailwind              PHP 8+ / MySQL          │
│    JavaScript/AJAX             PDO / Prepared Stmt     │
│    Fabric.js Canvas            RESTful API             │
│    localStorage/IndexedDB       Session Management     │
│                                                         │
├─────────────────────────────────────────────────────────┤
│  EXTERNAL INTEGRATIONS                                 │
├─────────────────────────────────────────────────────────┤
│  • PHPMailer (Email)                                   │
│  • WhatsApp API (Future)                               │
│  • Chart.js (Analytics)                                │
│  • File Upload (Validation)                            │
└─────────────────────────────────────────────────────────┘
```

### Core Application Layers

1. **Presentation Layer**
   - Customer Interface (Public Pages, Designer, Orders)
   - Admin Dashboard (Analytics, Orders, CMS)
   - Responsive Design (Mobile-first)

2. **Business Logic Layer**
   - Order Management
   - Template Management
   - Design Processing
   - Pricing Calculation
   - Status Workflow

3. **Data Access Layer**
   - PDO Database Abstraction
   - Prepared Statements
   - Query Builder Pattern
   - Caching Layer

4. **Service Layer**
   - Authentication
   - Email Service
   - File Management
   - Analytics
   - CMS Management

---

## DATABASE SCHEMA (ERD)

### Tables Overview

```
┌──────────────────────────────────────────────────────┐
│                    DATABASE SCHEMA                   │
├──────────────────────────────────────────────────────┤

USERS TABLE
├─ id (PK)
├─ name
├─ email (UNIQUE)
├─ password_hash
├─ whatsapp_number
├─ phone
├─ profile_image
├─ email_verified
├─ created_at
└─ updated_at

ADMINS TABLE
├─ id (PK)
├─ user_id (FK → users)
├─ role_id (FK → roles)
├─ department
├─ permissions (JSON)
├─ is_active
├─ created_at
└─ updated_at

ROLES TABLE
├─ id (PK)
├─ name (admin, designer, manager)
├─ permissions (JSON)
└─ created_at

ORDERS TABLE
├─ id (PK)
├─ user_id (FK → users)
├─ order_number (UNIQUE)
├─ event_type
├─ event_date
├─ delivery_date
├─ location
├─ status (new, pending_review, under_review, designing, ...)
├─ assigned_designer_id (FK → admins)
├─ total_price
├─ created_at
└─ updated_at

ORDER_ITEMS TABLE
├─ id (PK)
├─ order_id (FK → orders)
├─ bottle_size (250ml, 500ml, 1000ml)
├─ quantity
├─ unit_price
├─ subtotal
└─ created_at

ORDER_DETAILS TABLE
├─ id (PK)
├─ order_id (FK → orders)
├─ bride_name
├─ groom_name
├─ family_name
├─ host_name
├─ greeting_message
├─ special_instructions
├─ design_preferences
├─ color_preferences
└─ created_at

TEMPLATES TABLE
├─ id (PK)
├─ name
├─ category (wedding, walima, holud, birthday, ...)
├─ image_url
├─ thumbnail_url
├─ json_config (Fabric.js config)
├─ is_active
├─ created_at
└─ updated_at

DRAFTS TABLE
├─ id (PK)
├─ user_id (FK → users)
├─ order_id (FK → orders, nullable)
├─ template_id (FK → templates, nullable)
├─ canvas_data (Fabric.js JSON)
├─ auto_save_count
├─ last_saved_at
├─ created_at
└─ updated_at

MEDIA TABLE
├─ id (PK)
├─ order_id (FK → orders)
├─ type (couple_photo, family_photo, logo, ...)
├─ file_path
├─ file_name
├─ file_size
├─ mime_type
├─ uploaded_by_id (FK → users)
├─ created_at
└─ updated_at

DESIGN_FILES TABLE
├─ id (PK)
├─ order_id (FK → orders)
├─ file_type (pdf, png, jpg)
├─ file_path
├─ file_name
├─ uploaded_by_id (FK → admins)
├─ created_at
└─ updated_at

ORDER_STATUS_LOGS TABLE
├─ id (PK)
├─ order_id (FK → orders)
├─ old_status
├─ new_status
├─ changed_by_id (FK → admins)
├─ note
├─ created_at
└─ updated_at

NOTIFICATIONS TABLE
├─ id (PK)
├─ user_id (FK → users)
├─ type (status_update, design_ready, order_delivery, ...)
├─ title
├─ message
├─ is_read
├─ related_order_id (FK → orders)
├─ created_at
└─ updated_at

PAGES TABLE
├─ id (PK)
├─ slug (UNIQUE)
├─ title
├─ content (HTML)
├─ sections (JSON)
├─ meta_title
├─ meta_description
├─ is_published
├─ created_at
└─ updated_at

SEO TABLE
├─ id (PK)
├─ page_id (FK → pages)
├─ og_title
├─ og_description
├─ og_image
├─ twitter_title
├─ twitter_description
├─ schema_markup (JSON)
└─ created_at

SETTINGS TABLE
├─ id (PK)
├─ setting_key (UNIQUE)
├─ setting_value (JSON/TEXT)
├─ category
├─ updated_at
└─ updated_by_id (FK → admins)

LANGUAGES TABLE
├─ id (PK)
├─ code (en, bn)
├─ name
├─ content (JSON)
└─ updated_at

ACTIVITY_LOGS TABLE
├─ id (PK)
├─ user_id (FK → users)
├─ action
├─ entity_type
├─ entity_id
├─ old_values (JSON)
├─ new_values (JSON)
├─ ip_address
├─ created_at
└─ updated_at

PRICING TABLE
├─ id (PK)
├─ item_type (bottle_size, design_charge, delivery, ...)
├─ parameter (250ml, 500ml, etc)
├─ price
├─ updated_at
└─ updated_by_id (FK → admins)
```

### Relationships

- **Users** ← → **Orders** (1:M)
- **Users** ← → **Drafts** (1:M)
- **Users** ← → **Notifications** (1:M)
- **Admins** ← → **Orders** (1:M as assigned_designer)
- **Orders** ← → **OrderItems** (1:M)
- **Orders** ← → **Media** (1:M)
- **Orders** ← → **DesignFiles** (1:M)
- **Orders** ← → **OrderStatusLogs** (1:M)
- **Templates** ← → **Drafts** (1:M)
- **Roles** ← → **Admins** (1:M)
- **Pages** ← → **SEO** (1:1)

---

## FOLDER STRUCTURE

```
aquawish-platform/
│
├── public/                          # Public web root (cPanel document root)
│   ├── index.php                    # Main entry point
│   ├── admin/
│   │   └── index.php                # Admin panel entry
│   │
│   ├── assets/
│   │   ├── css/
│   │   │   ├── tailwind.css         # Compiled Tailwind
│   │   │   ├── custom.css           # Custom styles
│   │   │   └── admin.css            # Admin-specific
│   │   ├── js/
│   │   │   ├── app.js               # Main app JS
│   │   │   ├── designer.js          # Label designer
│   │   │   ├── admin.js             # Admin functions
│   │   │   ├── ajax.js              # AJAX utilities
│   │   │   └── libs/
│   │   │       ├── fabric.min.js
│   │   │       ├── chart.min.js
│   │   │       └── dropzone.min.js
│   │   └── images/
│   │       ├── templates/
│   │       ├── uploads/             # Customer uploads
│   │       └── static/
│   │
│   └── .htaccess                    # URL rewriting rules
│
├── src/                             # Application source code
│   │
│   ├── config/
│   │   ├── config.php               # Main config
│   │   ├── database.php             # DB connection
│   │   └── constants.php            # Constants
│   │
│   ├── core/
│   │   ├── Router.php               # Route handler
│   │   ├── Database.php             # PDO wrapper
│   │   ├── Controller.php           # Base controller
│   │   ├── Model.php                # Base model
│   │   ├── Service.php              # Base service
│   │   ├── Auth.php                 # Authentication
│   │   ├── Validator.php            # Input validation
│   │   ├── FileUpload.php           # File handling
│   │   └── Session.php              # Session management
│   │
│   ├── models/
│   │   ├── User.php
│   │   ├── Admin.php
│   │   ├── Order.php
│   │   ├── OrderItem.php
│   │   ├── OrderDetail.php
│   │   ├── Template.php
│   │   ├── Draft.php
│   │   ├── Media.php
│   │   ├── DesignFile.php
│   │   ├── Notification.php
│   │   ├── Page.php
│   │   ├── Setting.php
│   │   └── Language.php
│   │
│   ├── controllers/
│   │   ├── customer/
│   │   │   ├── HomeController.php
│   │   │   ├── AuthController.php
│   │   │   ├── DesignerController.php
│   │   │   ├── OrderController.php
│   │   │   ├── DraftController.php
│   │   │   ├── AccountController.php
│   │   │   └── NotificationController.php
│   │   └── admin/
│   │       ├── DashboardController.php
│   │       ├── OrderManagementController.php
│   │       ├── TemplateController.php
│   │       ├── UserController.php
│   │       ├── MediaController.php
│   │       ├── PageController.php
│   │       ├── SettingController.php
│   │       ├── AnalyticsController.php
│   │       └── AdminAuthController.php
│   │
│   ├── services/
│   │   ├── OrderService.php         # Order logic
│   │   ├── DesignService.php        # Design processing
│   │   ├── EmailService.php         # Email handling
│   │   ├── FileService.php          # File management
│   │   ├── PricingService.php       # Pricing calc
│   │   ├── TemplateService.php      # Template logic
│   │   ├── CMSService.php           # CMS operations
│   │   ├── AnalyticsService.php     # Analytics
│   │   └── NotificationService.php
│   │
│   ├── middleware/
│   │   ├── AuthMiddleware.php       # Auth check
│   │   ├── AdminMiddleware.php      # Admin check
│   │   ├── CSRFMiddleware.php       # CSRF protection
│   │   └── RateLimitMiddleware.php
│   │
│   ├── helpers/
│   │   ├── functions.php
│   │   ├── ImageHelper.php
│   │   └── MailHelper.php
│   │
│   └── views/
│       ├── customer/
│       │   ├── layouts/
│       │   │   ├── header.php
│       │   │   ├── footer.php
│       │   │   └── sidebar.php
│       │   ├── home/
│       │   ├── auth/
│       │   ├── designer/
│       │   ├── orders/
│       │   ├── account/
│       │   └── dashboard/
│       └── admin/
│           ├── layouts/
│           ├── dashboard/
│           ├── orders/
│           ├── templates/
│           ├── pages/
│           ├── settings/
│           └── auth/
│
├── database/
│   ├── schema.sql                   # Complete schema
│   ├── migrations/                  # (Optional for versioning)
│   └── seeders/                     # Initial data
│
├── storage/
│   ├── uploads/
│   │   ├── orders/
│   │   ├── media/
│   │   ├── designs/
│   │   └── temp/
│   ├── cache/
│   └── logs/
│
├── scripts/
│   ├── install.php                  # Installation script
│   ├── migrate.php                  # Migration runner
│   └── seed.php                     # Seeder runner
│
├── tests/                           # Unit tests (optional)
│   ├── unit/
│   └── integration/
│
├── .env.example                     # Environment template
├── .gitignore
├── .htaccess                        # Root .htaccess
├── composer.json                    # PHP dependencies
├── README.md
└── CLAUDE.md                        # This file
```

---

## ROUTE STRUCTURE

### Customer Routes

```
GET  /                              → HomeController@index
GET  /about                         → PageController@show('about')
GET  /services                      → PageController@show('services')
GET  /contact                       → PageController@show('contact')

# Auth
GET  /register                      → AuthController@showRegister
POST /register                      → AuthController@register
GET  /login                         → AuthController@showLogin
POST /login                         → AuthController@login
GET  /logout                        → AuthController@logout
GET  /forgot-password               → AuthController@showForgot
POST /forgot-password               → AuthController@processForgot

# Designer
GET  /designer                      → DesignerController@index
GET  /designer/template/:id         → DesignerController@loadTemplate
POST /designer/save-draft           → DraftController@saveDraft
GET  /designer/preview              → DesignerController@preview

# Orders
GET  /orders                        → OrderController@list
GET  /orders/:id                    → OrderController@show
POST /orders                        → OrderController@create
PUT  /orders/:id                    → OrderController@update
GET  /orders/:id/download/:type     → OrderController@downloadFile

# Drafts
GET  /drafts                        → DraftController@list
GET  /drafts/:id                    → DraftController@show
DELETE /drafts/:id                  → DraftController@delete

# Account
GET  /account                       → AccountController@dashboard
GET  /account/profile               → AccountController@editProfile
POST /account/profile               → AccountController@updateProfile
GET  /account/orders                → AccountController@orders
GET  /account/notifications         → NotificationController@list

# API
POST /api/upload                    → FileController@upload
POST /api/generate-preview          → DesignerController@generatePreview
GET  /api/settings                  → SettingController@getPublic
```

### Admin Routes

```
GET  /admin                         → AdminAuthController@showLogin
POST /admin/login                   → AdminAuthController@login
GET  /admin/logout                  → AdminAuthController@logout

# Dashboard
GET  /admin/dashboard               → DashboardController@index
GET  /admin/analytics               → AnalyticsController@index
POST /admin/analytics/export        → AnalyticsController@export

# Order Management
GET  /admin/orders                  → OrderManagementController@index
GET  /admin/orders/:id              → OrderManagementController@show
PUT  /admin/orders/:id/status       → OrderManagementController@updateStatus
PUT  /admin/orders/:id/assign       → OrderManagementController@assignDesigner
POST /admin/orders/:id/upload-file  → OrderManagementController@uploadFile
DELETE /admin/orders/:id            → OrderManagementController@delete

# Templates
GET  /admin/templates               → TemplateController@index
GET  /admin/templates/create        → TemplateController@showCreate
POST /admin/templates               → TemplateController@create
GET  /admin/templates/:id/edit      → TemplateController@showEdit
PUT  /admin/templates/:id           → TemplateController@update
DELETE /admin/templates/:id         → TemplateController@delete

# Users
GET  /admin/users                   → UserController@index
GET  /admin/users/:id              → UserController@show
DELETE /admin/users/:id            → UserController@delete

# CMS
GET  /admin/pages                   → PageController@index
GET  /admin/pages/create            → PageController@showCreate
POST /admin/pages                   → PageController@create
GET  /admin/pages/:id/edit          → PageController@showEdit
PUT  /admin/pages/:id               → PageController@update
DELETE /admin/pages/:id             → PageController@delete

# Settings
GET  /admin/settings                → SettingController@index
POST /admin/settings                → SettingController@update
GET  /admin/settings/pricing        → SettingController@pricingForm
POST /admin/settings/pricing        → SettingController@updatePricing

# Media
GET  /admin/media                   → MediaController@index
POST /admin/media/upload            → MediaController@upload
DELETE /admin/media/:id             → MediaController@delete

# Logs
GET  /admin/activity-logs           → LogController@index
GET  /admin/status-logs/:order_id   → LogController@orderStatusLogs
```

---

## ORDER WORKFLOW STATE MACHINE

```
┌──────────────────────────────────────────────────────────┐
│              ORDER STATUS WORKFLOW                        │
└──────────────────────────────────────────────────────────┘

Customer Submits Order
         ↓
    ┌─────────────────┐
    │   NEW ORDER     │  (Auto status when order created)
    └────────┬────────┘
             ↓
    ┌─────────────────┐
    │ PENDING REVIEW  │  (Payment/Data verification)
    └────────┬────────┘
             ↓
    ┌─────────────────┐
    │  UNDER REVIEW   │  (Admin assigns designer)
    └────────┬────────┘
             ↓
    ┌─────────────────┐
    │   DESIGNING     │  (Designer creates mockup)
    └────────┬────────┘
             ↓
    ┌──────────────────────────┐
    │ AWAITING CUSTOMER APPROVAL│ (Design sent to customer)
    └────────┬────────┬────────┘
             │        │
             │        └─→ REVISION REQUESTED (Customer wants changes)
             │             ↓ (Designer revises)
             │             ↑ (Loops back to approval)
             │
             ↓
    ┌─────────────────┐
    │    APPROVED     │  (Customer approved design)
    └────────┬────────┘
             ↓
    ┌─────────────────┐
    │    PRINTING     │  (Manufacturing)
    └────────┬────────┘
             ↓
    ┌─────────────────┐
    │ READY FOR DELIVERY│ (Awaiting shipment)
    └────────┬────────┘
             ↓
    ┌─────────────────┐
    │   DELIVERED     │  (Delivered to customer)
    └────────┬────────┘
             ↓
    ┌─────────────────┐
    │   COMPLETED     │  (Order closed)
    └─────────────────┘

Cancel Possible At:
- NEW ORDER
- PENDING REVIEW
- UNDER REVIEW
```

---

## SECURITY ARCHITECTURE

### Authentication & Authorization

```
┌──────────────────────────────────────────┐
│      AUTHENTICATION LAYER                │
├──────────────────────────────────────────┤

1. Customer Login
   • Email + Password
   • Password hashed with password_hash()
   • Session token with secure httponly cookie
   • CSRF token required
   • 2-factor ready (WhatsApp)

2. Admin Login
   • Separate admin table
   • Role-based access control
   • Session limited to 24 hours
   • All actions logged

3. Password Reset
   • Token-based (unique, one-time use)
   • Expires in 1 hour
   • Email verification
   • Must be 8+ chars with mixed case
```

### CSRF Protection

```
• Every form includes CSRF token
• Token validated on every POST/PUT/DELETE
• Token regenerated on each request
• Stored in session

Example: $_SESSION['csrf_token']
HTML: <input type="hidden" name="csrf_token" value="...">
PHP: Validator::validateCSRF($_POST['csrf_token'])
```

### SQL Injection Prevention

```
• ALWAYS use prepared statements
• PDO with parameterized queries
• NO string concatenation in queries
• Input validation + parameterization

Example (BAD):
$query = "SELECT * FROM users WHERE email = '$email'";

Example (GOOD):
$stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
$stmt->execute([$email]);
```

### XSS Protection

```
• Output escaping everywhere
• htmlspecialchars() for user content
• Content Security Policy headers
• No eval() or inline JavaScript

Example:
<?= htmlspecialchars($user->name, ENT_QUOTES, 'UTF-8') ?>
```

### File Upload Security

```
• Whitelist allowed extensions
• Validate MIME type
• Check file content (magic bytes)
• Rename files to random names
• Store outside public_html if possible
• Max file size enforced
• Scan for malicious content

Allowed Types:
- Images: jpg, jpeg, png, gif, webp
- Documents: pdf
- Videos: mp4, mov (future)

Example Validation:
- Check $_FILES['upload']['type']
- Read actual file bytes
- Validate dimensions
- Use random filename
```

### Rate Limiting

```
• Login attempts: 5 attempts per IP per 15 minutes
• API calls: 100 requests per hour per user
• File uploads: 10 per hour per user
• Email sends: 5 per hour per user

Implementation:
- Store in database
- Check before action
- Return 429 Too Many Requests
```

### Audit Logging

```
• Track all critical actions
• Store in activity_logs table

Logged Events:
- User login/logout
- Order creation/modification
- Status changes
- File uploads
- CMS edits
- Settings changes
- Admin actions

Contains:
- user_id, action, entity_type, entity_id
- old_values, new_values (JSON)
- ip_address, timestamp
```

---

## API RESPONSE STRUCTURE

### Success Response

```json
{
  "success": true,
  "message": "Operation successful",
  "data": {
    "id": 1,
    "name": "John Doe"
  },
  "timestamp": "2026-06-20T10:30:00Z"
}
```

### Error Response

```json
{
  "success": false,
  "message": "Validation error",
  "errors": {
    "email": "Invalid email format",
    "phone": "Phone number is required"
  },
  "timestamp": "2026-06-20T10:30:00Z"
}
```

### Pagination Response

```json
{
  "success": true,
  "data": [...],
  "pagination": {
    "current_page": 1,
    "per_page": 20,
    "total": 100,
    "total_pages": 5
  }
}
```

---

## MODULE BREAKDOWN

### 1. Customer Module
- [ ] Public website (Home, About, Services, Contact)
- [ ] Customer registration & login
- [ ] Label designer with Fabric.js
- [ ] Order form with validation
- [ ] Draft auto-save system
- [ ] Customer dashboard
- [ ] Order tracking
- [ ] File downloads
- [ ] Notifications

### 2. Admin Module
- [ ] Admin authentication
- [ ] Dashboard with analytics
- [ ] Order management system
- [ ] Designer assignment
- [ ] File upload system
- [ ] Status tracking
- [ ] Order search & filters
- [ ] User management

### 3. Template Management
- [ ] Template CRUD
- [ ] Template categories
- [ ] Template preview
- [ ] Fabric.js config storage
- [ ] Template duplication

### 4. CMS Module
- [ ] Page builder
- [ ] Section management
- [ ] Content editor
- [ ] SEO management
- [ ] Meta tags
- [ ] Open Graph support
- [ ] Schema markup

### 5. Design System
- [ ] Template selector
- [ ] Canvas editor
- [ ] Image upload
- [ ] Text tools
- [ ] Font management
- [ ] Color picker
- [ ] Live preview
- [ ] Export/Save

### 6. Email System
- [ ] Welcome email
- [ ] Order confirmation
- [ ] Status notifications
- [ ] Design ready email
- [ ] Password reset
- [ ] Custom templates

### 7. Analytics
- [ ] Order metrics
- [ ] Revenue tracking
- [ ] Customer growth
- [ ] Popular templates
- [ ] Event categories
- [ ] Chart.js visualizations

### 8. Settings & Configuration
- [ ] Pricing management
- [ ] Business info
- [ ] Email config
- [ ] Site content
- [ ] Feature flags

### 9. Media Library
- [ ] Image upload
- [ ] File management
- [ ] Folder organization
- [ ] Search functionality

### 10. Localization
- [ ] English content
- [ ] Bangla content
- [ ] Auto-detection
- [ ] Language switcher
- [ ] RTL support (Bangla)

---

## KEY FEATURES CHECKLIST

### Customer Features
- [x] Public website (planned)
- [x] Registration/Login
- [x] Email verification ready
- [x] Label designer tool
- [x] Template selection
- [x] Image uploads (couple, family, logo)
- [x] Text customization (names, messages)
- [x] Font/size/color selection
- [x] Element positioning
- [x] Live bottle preview
- [x] Draft saving
- [x] Auto-save functionality
- [x] Order form
- [x] Order tracking
- [x] Design file downloads
- [x] WhatsApp integration ready
- [x] Notification system
- [x] Customer dashboard
- [x] Saved designs list
- [x] Order history

### Admin Features
- [x] Secure login
- [x] Dashboard with KPIs
- [x] Order list/search/filter
- [x] Order detail view
- [x] Designer assignment
- [x] Status updates
- [x] File upload (design files)
- [x] Template CRUD
- [x] User management
- [x] Analytics & reports
- [x] Calendar view
- [x] CMS content management
- [x] Pricing management
- [x] Activity logs
- [x] Bulk actions

### Technical Features
- [x] Responsive design
- [x] Mobile-first approach
- [x] CSRF protection
- [x] SQL injection prevention
- [x] XSS protection
- [x] Rate limiting
- [x] Secure file uploads
- [x] Audit logging
- [x] Session management
- [x] Email system
- [x] Multi-language support
- [x] SEO optimization
- [x] Analytics
- [x] Caching
- [x] Error handling

---

## DEVELOPMENT ROADMAP

### Phase 1: Foundation
- [ ] Database schema creation
- [ ] Core classes (Model, Controller, Service)
- [ ] Authentication system
- [ ] Basic routing

### Phase 2: Customer Module
- [ ] Public pages
- [ ] Registration & Login
- [ ] Designer interface
- [ ] Order form
- [ ] Order management

### Phase 3: Admin Module
- [ ] Admin login
- [ ] Dashboard
- [ ] Order management
- [ ] Template management
- [ ] File uploads

### Phase 4: Advanced Features
- [ ] CMS system
- [ ] Analytics
- [ ] Email system
- [ ] Multi-language
- [ ] SEO

### Phase 5: Polish & Deployment
- [ ] Security audit
- [ ] Performance optimization
- [ ] Testing
- [ ] Deployment guide
- [ ] Documentation

---

## TECHNOLOGY STACK DETAILS

### Frontend
- **HTML5**: Semantic markup
- **Tailwind CSS**: Utility-first CSS framework
- **JavaScript**: Vanilla JS (no frameworks required)
- **Fabric.js**: Canvas library for designer
- **Chart.js**: Analytics charts
- **AJAX**: XMLHttpRequest for async operations

### Backend
- **PHP 8.0+**: Object-oriented code
- **PDO**: Database abstraction
- **Sessions**: Built-in PHP sessions
- **PHPMailer**: Email handling
- **File I/O**: Image processing, uploads

### Database
- **MySQL 5.7+**: Relational data
- **InnoDB**: Transactions & foreign keys
- **UTF-8mb4**: Unicode support
- **Indexes**: Query optimization

### Hosting Requirements
- PHP 8.0+ enabled
- MySQL database
- 250MB disk space (initial)
- cPanel with file manager
- Email capability

---

## NEXT STEPS

This document outlines the complete architecture. The next phase will be to:

1. **Create the database schema** (database/schema.sql)
2. **Build core framework files** (Router, Database, Model, Controller)
3. **Implement authentication** (User, Admin login systems)
4. **Develop customer module** (Pages, Designer, Orders)
5. **Develop admin module** (Dashboard, Order Management)
6. **Add advanced features** (CMS, Analytics, Email)
7. **Testing & optimization**
8. **Deployment documentation**

---

## CONFIGURATION

### Environment Setup

Create `.env` file:
```
DB_HOST=localhost
DB_USER=aquawish_user
DB_PASS=secure_password
DB_NAME=aquawish_db

APP_NAME=AquaWish
APP_URL=https://aquawish.com
ADMIN_EMAIL=admin@aquawish.com

MAIL_HOST=smtp.mailer.com
MAIL_USER=noreply@aquawish.com
MAIL_PASS=password

WHATSAPP_BUSINESS_NUMBER=+8801700000000
```

### Default Admin Account
- URL: `/admin`
- Username: `admin`
- Password: `Admin@12345`
- **MUST be changed on first login**

---

## PRODUCTION CHECKLIST

- [ ] Database backups configured
- [ ] SSL certificate installed
- [ ] Error logging enabled
- [ ] Debug mode disabled
- [ ] Sensitive files protected
- [ ] File permissions secured (644/755)
- [ ] .env file not in git
- [ ] Storage directory writable
- [ ] Cache directory writable
- [ ] Logs directory writable
- [ ] Email service configured
- [ ] Backup system in place
- [ ] Monitoring enabled
- [ ] Admin password changed
- [ ] Security headers set

---

**Status**: Architecture & Planning Complete  
**Next**: Awaiting approval to begin code generation
