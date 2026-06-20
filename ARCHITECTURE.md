# AQUAWISH PLATFORM - DETAILED ARCHITECTURE DIAGRAMS

## 1. SYSTEM COMPONENT DIAGRAM

```
┌─────────────────────────────────────────────────────────────────┐
│                     AQUAWISH SYSTEM                             │
├─────────────────────────────────────────────────────────────────┤
│                                                                 │
│  ┌──────────────────────────┐      ┌──────────────────────┐    │
│  │   PRESENTATION LAYER     │      │   BUSINESS LAYER     │    │
│  │  (Frontend & Views)      │      │   (Logic & Rules)    │    │
│  ├──────────────────────────┤      ├──────────────────────┤    │
│  │                          │      │                      │    │
│  │ ┌────────────────────┐  │      │ ┌────────────────┐   │    │
│  │ │  Customer Pages    │  │◄────►│ │ OrderService   │   │    │
│  │ │  - Homepage        │  │      │ └────────────────┘   │    │
│  │ │  - Designer        │  │      │                      │    │
│  │ │  - Orders          │  │      │ ┌────────────────┐   │    │
│  │ │  - Account         │  │◄────►│ │ DesignService  │   │    │
│  │ └────────────────────┘  │      │ └────────────────┘   │    │
│  │                          │      │                      │    │
│  │ ┌────────────────────┐  │      │ ┌────────────────┐   │    │
│  │ │  Admin Dashboard   │  │◄────►│ │ CMSService     │   │    │
│  │ │  - Analytics       │  │      │ └────────────────┘   │    │
│  │ │  - Orders          │  │      │                      │    │
│  │ │  - Templates       │  │◄────►│ ┌────────────────┐   │    │
│  │ │  - Settings        │  │      │ │ EmailService   │   │    │
│  │ └────────────────────┘  │      │ └────────────────┘   │    │
│  │                          │      │                      │    │
│  │ ┌────────────────────┐  │      │ ┌────────────────┐   │    │
│  │ │   JSON Responses   │  │      │ │PricingService  │   │    │
│  │ │   (REST API)       │  │◄────►│ └────────────────┘   │    │
│  │ └────────────────────┘  │      │                      │    │
│  │                          │      └──────────────────────┘    │
│  └──────────────────────────┘                                  │
│           ▲                                                     │
│           │ HTTP Requests                                      │
│           │ AJAX/Forms                                         │
│           │                                                    │
│  ┌────────▼──────────────────────────────────────┐            │
│  │         DATA ACCESS LAYER                     │            │
│  │  (Database Abstraction & Models)              │            │
│  ├───────────────────────────────────────────────┤            │
│  │                                               │            │
│  │  ┌─────────────┐     ┌─────────────────┐    │            │
│  │  │   Models    │     │  Query Builder  │    │            │
│  │  │             │     │                 │    │            │
│  │  │ - User      │     │  PDO Prepared   │    │            │
│  │  │ - Order     │     │  Statements     │    │            │
│  │  │ - Template  │     │                 │    │            │
│  │  │ - Draft     │     │  Connection     │    │            │
│  │  └─────────────┘     │  Pool           │    │            │
│  │                      └─────────────────┘    │            │
│  │                                               │            │
│  └───────────────────────────────────────────────┘            │
│           ▲                                                    │
│           │ SQL Queries                                       │
│           │ Prepared Statements                               │
│           │                                                   │
│  ┌────────▼──────────────────────────────────────┐            │
│  │      DATABASE LAYER                          │            │
│  │  (MySQL with InnoDB)                         │            │
│  └───────────────────────────────────────────────┘            │
│                                                                │
│  ┌──────────────────────────────────────────────┐             │
│  │   EXTERNAL SERVICES                          │             │
│  ├──────────────────────────────────────────────┤             │
│  │                                              │             │
│  │ ┌────────────────┐   ┌───────────────────┐  │             │
│  │ │ Email Service  │   │ WhatsApp API      │  │             │
│  │ │ (PHPMailer)    │   │ (Future)          │  │             │
│  │ └────────────────┘   └───────────────────┘  │             │
│  │                                              │             │
│  └──────────────────────────────────────────────┘             │
│                                                                │
└─────────────────────────────────────────────────────────────────┘
```

---

## 2. REQUEST/RESPONSE FLOW

```
┌─────────────────────────────────────────────────────────────┐
│            CUSTOMER ORDER CREATION FLOW                     │
└─────────────────────────────────────────────────────────────┘

Browser                Router               Controller          Service
  │                     │                      │                  │
  │ POST /orders        │                      │                  │
  ├────────────────────►│                      │                  │
  │                     │ Route Matched        │                  │
  │                     │ Auth Check           │                  │
  │                     │ CSRF Validation      │                  │
  │                     │ Input Validation     │                  │
  │                     │ OrderController      │                  │
  │                     ├─────────────────────►│                  │
  │                     │                      │ Process Order    │
  │                     │                      │ Save Files       │
  │                     │                      │ Calculate Price  │
  │                     │                      ├─────────────────►│
  │                     │                      │                  │ Validate
  │                     │                      │                  │ Save to DB
  │                     │                      │                  │ Send Email
  │                     │                      │◄─────────────────┤
  │                     │◄─────────────────────┤                  │
  │◄────────────────────┤                      │                  │
  │ JSON Response       │                      │                  │
  │ Order ID            │                      │                  │
  │ Status              │                      │                  │
  │                     │                      │                  │
```

---

## 3. AUTHENTICATION FLOW

```
┌──────────────────────────────────────────────────────────┐
│          CUSTOMER LOGIN FLOW                             │
└──────────────────────────────────────────────────────────┘

User Input → Validation → Hash Check → Session Create

1. User enters email & password
2. Server validates input format
3. Queries database for user
4. Verifies password with password_verify()
5. Generates secure session ID
6. Stores in $_SESSION
7. Returns success with session cookie

┌──────────────────────────────────────────────────────────┐
│          ADMIN LOGIN FLOW                                │
└──────────────────────────────────────────────────────────┘

Admin Input → Validation → Hash Check → Role Check → Audit Log

1. Admin enters username & password
2. Validates against admin table
3. Verifies password
4. Checks role/permissions
5. Generates admin session
6. Logs login event
7. Tracks last_login timestamp
```

---

## 4. LABEL DESIGNER FLOW

```
┌──────────────────────────────────────────────────┐
│       LABEL DESIGNER WORKFLOW                    │
└──────────────────────────────────────────────────┘

1. SELECT TEMPLATE
   ├─ Load Fabric.js config
   ├─ Render preview
   └─ Initialize canvas

2. CUSTOMIZE DESIGN
   ├─ Upload images
   ├─ Add text (names, messages)
   ├─ Adjust fonts/colors/sizes
   ├─ Position elements
   ├─ Rotate/resize objects
   └─ Live preview updates

3. SAVE DRAFT
   ├─ Canvas data → JSON
   ├─ Auto-save every 30 seconds
   ├─ Manual save to database
   └─ Enable "Continue Later"

4. SUBMIT ORDER
   ├─ Design data → Server
   ├─ Files uploaded
   ├─ Order created
   ├─ Status = "New Order"
   └─ Confirmation email sent
```

---

## 5. ORDER WORKFLOW DETAILED

```
┌────────────────────────────────────────────────────────────┐
│           ORDER PROCESSING WORKFLOW                        │
└────────────────────────────────────────────────────────────┘

STAGE 1: CUSTOMER SUBMISSION
┌─────────────────────┐
│  1. New Order       │
│  ├─ Auto-status     │
│  ├─ Assign ID       │
│  ├─ Send confirm    │
│  ├─ Notification    │
│  └─ Auto-save draft │
└──────────┬──────────┘
           │
STAGE 2: PAYMENT & VERIFICATION
┌─────────────────────┐
│  2. Pending Review  │
│  ├─ Payment check   │
│  ├─ Data verify     │
│  ├─ Admin review    │
│  └─ 24h auto-pass   │
└──────────┬──────────┘
           │
STAGE 3: DESIGN ASSIGNMENT
┌─────────────────────┐
│  3. Under Review    │
│  ├─ Assign designer │
│  ├─ Create brief    │
│  ├─ Set deadline    │
│  └─ Notify designer │
└──────────┬──────────┘
           │
STAGE 4: DESIGN CREATION
┌─────────────────────┐
│  4. Designing       │
│  ├─ Create mockup   │
│  ├─ Quality check   │
│  ├─ Prepare files   │
│  └─ Upload designs  │
└──────────┬──────────┘
           │
STAGE 5: CUSTOMER REVIEW
┌──────────────────────────────┐
│  5. Awaiting Customer Approval│
│  ├─ Design files sent        │
│  ├─ Email notification       │
│  ├─ Dashboard notification   │
│  ├─ Download available       │
│  └─ 7 day deadline           │
└──────────┬───────────────────┘
           │
       ┌───┴──────────────────┐
       │                      │
       │ APPROVED             │ REVISIONS NEEDED
       │                      │
       ▼                      ▼
   ┌────────┐         ┌──────────────┐
   │Approved│         │Revision      │
   │        │         │Requested     │
   │        │         │              │
   │        │         │(Loop back to │
   │        │         │ Designing)   │
   │        │         └──────┬───────┘
   │        │                │
   └────┬───┘                │
        │◄───────────────────┘
        │
STAGE 6: MANUFACTURING
┌─────────────────┐
│  6. Printing    │
│  ├─ Print files │
│  ├─ Quality QC  │
│  ├─ Package     │
│  └─ 3-5 days    │
└────────┬────────┘
         │
STAGE 7: DELIVERY PREP
┌──────────────────────┐
│  7. Ready for Delivery│
│  ├─ Packed & ready   │
│  ├─ Tracking created │
│  └─ Customer notified│
└────────┬─────────────┘
         │
STAGE 8: DELIVERY
┌──────────────────┐
│  8. Delivered    │
│  ├─ Shipping     │
│  ├─ Tracking     │
│  └─ Confirmation │
└────────┬─────────┘
         │
STAGE 9: COMPLETION
┌──────────────────┐
│  9. Completed    │
│  ├─ Order closed │
│  ├─ Feedback ask │
│  └─ Record kept  │
└──────────────────┘

STATUS CHANGE ACTIONS:
• Every status change:
  ├─ Logged to order_status_logs
  ├─ Notification sent to customer
  ├─ Email notification
  ├─ Dashboard updated
  └─ Timestamp recorded
```

---

## 6. DATABASE RELATIONSHIPS

```
┌────────────────────────────────────────────────────────┐
│          ENTITY RELATIONSHIP DIAGRAM                   │
└────────────────────────────────────────────────────────┘

USERS
  ├─ 1:M ──► ORDERS
  ├─ 1:M ──► DRAFTS
  ├─ 1:M ──► NOTIFICATIONS
  └─ 1:M ──► ACTIVITY_LOGS

ADMINS
  ├─ M:1 ◄── ROLES
  ├─ 1:M ──► ORDERS (as assigned_designer)
  └─ 1:M ──► ACTIVITY_LOGS

ORDERS
  ├─ M:1 ◄── USERS
  ├─ M:1 ◄── ADMINS (designer assignment)
  ├─ 1:M ──► ORDER_ITEMS
  ├─ 1:M ──► ORDER_DETAILS
  ├─ 1:M ──► MEDIA
  ├─ 1:M ──► DESIGN_FILES
  └─ 1:M ──► ORDER_STATUS_LOGS

ORDER_ITEMS
  ├─ M:1 ◄── ORDERS
  └─ M:1 ◄── PRICING

TEMPLATES
  ├─ 1:M ──► DRAFTS

DRAFTS
  ├─ M:1 ◄── USERS
  ├─ M:1 ◄── ORDERS (optional)
  └─ M:1 ◄── TEMPLATES

MEDIA
  ├─ M:1 ◄── ORDERS
  └─ M:1 ◄── USERS (uploader)

PAGES
  ├─ 1:1 ──► SEO

LANGUAGES
  └─ Global settings

SETTINGS
  └─ Key-value configuration
```

---

## 7. FILE UPLOAD & STORAGE ARCHITECTURE

```
┌────────────────────────────────────────────────┐
│        FILE UPLOAD SYSTEM                      │
└────────────────────────────────────────────────┘

UPLOAD FLOW:
1. Browser → form.enctype="multipart/form-data"
2. Server validates:
   ├─ File size < 10MB
   ├─ MIME type whitelist
   ├─ Extension whitelist
   ├─ Magic bytes verification
   └─ Image dimension check (if image)
3. Generate random filename
4. Move to storage directory
5. Record in database
6. Return metadata

STORAGE STRUCTURE:
public/
  └── assets/
      └── uploads/
          ├── orders/
          │   ├── order_1/
          │   │   ├── couple_photo.jpg
          │   │   ├── family_photo.jpg
          │   │   ├── logo.png
          │   │   └── design_files/
          │   │       ├── final_design.pdf
          │   │       └── final_design.png
          │   └── order_2/
          │
          └── temp/
              └── processing/

SECURITY MEASURES:
• Random filename: a1b2c3d4e5f6.jpg
• Original name stored in database
• Outside public/index location (ideal)
• .htaccess prevents execution
• MIME type validation
• File size limits
• Virus scan ready
• Cleanup old temps daily

DOWNLOAD SYSTEM:
• Customer downloads via /api/download/:file_id
• Server validates ownership
• Return file with proper headers
• Track downloads in logs
```

---

## 8. NOTIFICATION SYSTEM

```
┌──────────────────────────────────────────────────┐
│         NOTIFICATION ARCHITECTURE                │
└──────────────────────────────────────────────────┘

NOTIFICATION TYPES:
1. Order Status Updates
   └─ Trigger: Status changed
      ├─ Store in database
      ├─ Send email
      └─ Dashboard badge

2. Design Ready
   └─ Trigger: Design files uploaded
      ├─ Email with download link
      ├─ Dashboard notification
      └─ WhatsApp ready

3. Payment Confirmed
   └─ Trigger: Payment verified
      └─ Order moves to Under Review

4. Order Delivered
   └─ Trigger: Delivery status
      ├─ Confirmation email
      └─ Feedback request

NOTIFICATION CHANNELS:
├─ Email (Primary)
│  ├─ SMTP via PHPMailer
│  ├─ HTML templates
│  └─ Retry on failure
│
├─ Dashboard (Secondary)
│  ├─ Stored in database
│  ├─ Real-time badge
│  └─ Persistent history
│
└─ WhatsApp (Future)
   ├─ Business API
   └─ Quick updates

NOTIFICATION QUEUE (Future):
• Store undelivered notifications
• Retry mechanism
• Rate limiting
• Delivery tracking
```

---

## 9. ANALYTICS ARCHITECTURE

```
┌──────────────────────────────────────────────────┐
│         ANALYTICS & REPORTING                    │
└──────────────────────────────────────────────────┘

DATA COLLECTION:
Every action recorded:
├─ Order creation
├─ Status changes
├─ File uploads
├─ Page visits (future)
└─ User actions

ANALYTICS DASHBOARD METRICS:

1. ORDERS
   ├─ Total orders (all time)
   ├─ Orders this month
   ├─ Pending orders
   ├─ Completed orders
   └─ Completion rate

2. REVENUE
   ├─ Total revenue
   ├─ Monthly revenue (chart)
   ├─ Average order value
   ├─ Revenue by event type
   └─ Revenue by template

3. CUSTOMERS
   ├─ Total customers
   ├─ New customers (month)
   ├─ Repeat customers
   ├─ Customer growth (chart)
   └─ Retention rate

4. TEMPLATES
   ├─ Most used templates
   ├─ Template usage by type
   ├─ Template performance
   └─ Template popularity (chart)

5. EVENTS
   ├─ Orders by event type
   ├─ Upcoming events
   ├─ Delivery calendar
   └─ Event type breakdown

CHART VISUALIZATIONS:
• Chart.js integration
• Monthly order trends
• Revenue line charts
• Category pie charts
• Event type bar charts
• Customer growth curves

DATA EXPORT:
• CSV export
• PDF reports
• Email scheduled reports
• Date range selection
```

---

## 10. SECURITY FLOW

```
┌──────────────────────────────────────────────────┐
│       SECURITY LAYER ARCHITECTURE                │
└──────────────────────────────────────────────────┘

REQUEST ENTERS SYSTEM:
    ↓
┌─────────────────────────┐
│ 1. INPUT VALIDATION     │
│ ├─ Data type check      │
│ ├─ Length limits        │
│ ├─ Format validation    │
│ └─ Reject invalid       │
└────────┬────────────────┘
         ↓
┌─────────────────────────┐
│ 2. CSRF TOKEN CHECK     │
│ ├─ Token in request?    │
│ ├─ Matches session?     │
│ ├─ Not expired?         │
│ └─ Reject if invalid    │
└────────┬────────────────┘
         ↓
┌─────────────────────────┐
│ 3. AUTHENTICATION       │
│ ├─ Session valid?       │
│ ├─ Not expired?         │
│ ├─ User exists?         │
│ └─ Reject if invalid    │
└────────┬────────────────┘
         ↓
┌─────────────────────────┐
│ 4. AUTHORIZATION        │
│ ├─ Has permission?      │
│ ├─ Role check           │
│ ├─ Resource ownership?  │
│ └─ Reject if denied     │
└────────┬────────────────┘
         ↓
┌─────────────────────────┐
│ 5. RATE LIMITING        │
│ ├─ Check IP/user limit  │
│ ├─ Request count?       │
│ ├─ Time window?         │
│ └─ Reject if exceeded   │
└────────┬────────────────┘
         ↓
┌─────────────────────────┐
│ 6. FILE UPLOAD CHECK    │
│ ├─ Size limit?          │
│ ├─ Type whitelist?      │
│ ├─ MIME validation?     │
│ ├─ Magic bytes?         │
│ └─ Reject if invalid    │
└────────┬────────────────┘
         ↓
┌─────────────────────────┐
│ 7. DATABASE QUERY       │
│ ├─ Parameterized query  │
│ ├─ Prepared statement   │
│ ├─ No string concat     │
│ └─ Escaped parameters   │
└────────┬────────────────┘
         ↓
┌─────────────────────────┐
│ 8. OUTPUT ENCODING      │
│ ├─ HTML escape content  │
│ ├─ htmlspecialchars()   │
│ ├─ JSON encode arrays   │
│ └─ URL encode links     │
└────────┬────────────────┘
         ↓
┌─────────────────────────┐
│ 9. RESPONSE HEADERS     │
│ ├─ CSP headers          │
│ ├─ X-Frame-Options      │
│ ├─ X-Content-Type       │
│ └─ X-XSS-Protection     │
└────────┬────────────────┘
         ↓
    RESPONSE SENT
```

---

## 11. DEPLOYMENT ARCHITECTURE (cPanel)

```
┌──────────────────────────────────────────────────┐
│        cPANEL HOSTING STRUCTURE                  │
└──────────────────────────────────────────────────┘

cPanel Account Root
│
├── public_html/                    [Document Root]
│   ├── index.php                  [Main entry]
│   ├── admin/
│   │   └── index.php              [Admin entry]
│   │
│   ├── .htaccess                  [URL rewriting]
│   ├── .env                       [Config - NOT in repo]
│   │
│   ├── assets/
│   │   ├── css/
│   │   ├── js/
│   │   └── uploads/               [Writable 755]
│   │
│   └── src/                       [Application code]
│       ├── config/
│       ├── core/
│       ├── models/
│       ├── controllers/
│       ├── services/
│       ├── middleware/
│       ├── helpers/
│       └── views/
│
├── storage/                       [OUTSIDE web root - writable]
│   ├── uploads/                   [Order files]
│   ├── cache/                     [Cache files]
│   └── logs/                      [Log files]
│
└── database/
    └── schema.sql                 [Backup schema]

FILE PERMISSIONS:
• Files: 644 (rw-r--r--)
• Directories: 755 (rwxr-xr-x)
• .env: 600 (rw-------)
• storage/: 755 (writable by PHP)
• uploads/: 755 (writable by PHP)

DEPLOYMENT STEPS:
1. Upload src/ and public/ to cPanel
2. Create database via cPanel MySQL
3. Copy .env.example to .env
4. Run database/schema.sql
5. Set file permissions
6. Configure email in .env
7. Set default admin password
8. Test admin login
9. Enable HTTPS
10. Configure backups
```

---

## 12. PERFORMANCE OPTIMIZATION

```
┌──────────────────────────────────────────────────┐
│        PERFORMANCE STRATEGY                      │
└──────────────────────────────────────────────────┘

FRONTEND OPTIMIZATION:
├─ Minified CSS/JS
├─ Lazy load images
├─ WebP image format
├─ CSS sprites (icons)
├─ Async script loading
├─ Browser caching headers
├─ Gzip compression
└─ CDN ready (future)

BACKEND OPTIMIZATION:
├─ Query optimization
│  ├─ Indexes on FK
│  ├─ Select only needed columns
│  ├─ JOIN optimization
│  └─ Avoid N+1 queries
│
├─ Database optimization
│  ├─ InnoDB tables
│  ├─ Proper data types
│  ├─ Connection pooling
│  └─ Prepared statements
│
├─ Caching
│  ├─ Query results cache
│  ├─ Page fragment cache
│  ├─ Settings cache
│  └─ Template cache (future)
│
└─ Code optimization
   ├─ Minimize redirects
   ├─ Reduce database calls
   ├─ Optimize loops
   └─ Remove unused code

PERFORMANCE TARGETS:
• Desktop PageSpeed: 90+
• Mobile PageSpeed: 85+
• First Contentful Paint: < 2s
• Largest Contentful Paint: < 2.5s
• Cumulative Layout Shift: < 0.1
• Time to Interactive: < 3.5s

MONITORING:
• Google PageSpeed Insights
• GTmetrix analysis
• Database query logs
• Error logs
• Slow query log
```

---

**This architecture is production-grade and ready for implementation.**
