# AquaWish - Custom Water Bottle Label Ordering Platform

A complete, production-ready SaaS platform for managing custom water bottle label design and ordering for weddings, events, and special occasions.

## 🎯 Features Overview

### For Customers
- 🎨 **Professional Label Designer** - Drag-and-drop canvas editor with Fabric.js
- 📱 **9+ Event Templates** - Wedding, Walima, Holud, Birthday, Corporate, Milad, and more
- 💾 **Draft Management** - Auto-save and continue later
- 📦 **Order Tracking** - Real-time status updates and timeline
- 🔐 **Secure Account** - Registration, login, profile management
- 📧 **Notifications** - Email and in-app notifications
- 📲 **WhatsApp Integration** - Primary communication channel

### For Administrators
- 📊 **Analytics Dashboard** - Orders, revenue, customer growth metrics
- 📋 **Order Management** - Full workflow with designer assignment
- 🎨 **Template Management** - Create, edit, organize templates
- 📄 **CMS System** - Drag-and-drop page builder
- 💰 **Pricing Management** - Flexible pricing configuration
- 👥 **User Management** - Customer and admin user control
- 📂 **Media Library** - File organization and management
- 📜 **Activity Logs** - Audit trail of all actions

### Technical Features
- ✅ **Production-Grade Security** - CSRF, SQL injection, XSS protection
- ⚡ **Performance Optimized** - Query optimization, lazy loading, caching
- 📱 **Mobile Responsive** - Mobile-first responsive design
- 🌍 **Multi-Language** - English and Bangla with auto-detection
- 🔍 **SEO Ready** - Meta tags, schema markup, clean URLs
- 📧 **Email System** - HTML templates with PHPMailer
- 🗄️ **Robust Database** - 22 optimized tables with relationships
- 📈 **Scalable** - Handles high-volume orders

## 🚀 Quick Start

### Prerequisites
- PHP 8.0 or higher
- MySQL 5.7 or higher
- cPanel hosting account
- SSL certificate (for production)

### Installation

1. **Upload to cPanel**
   ```bash
   # Upload the entire project to your cPanel account
   # Place public/ contents in public_html
   # Place src/ folder at root level
   ```

2. **Create Database**
   - Log into cPanel
   - Create new MySQL database
   - Create new MySQL user with all permissions
   - Note: database name, username, password

3. **Import Database Schema**
   ```bash
   # In cPanel phpMyAdmin:
   # Select your database
   # Go to Import tab
   # Upload database/schema.sql
   ```

4. **Configure Environment**
   ```bash
   # Copy and configure .env file
   cp .env.example .env
   
   # Edit .env with your settings:
   # - Database credentials
   # - Email settings
   # - WhatsApp number
   # - Business information
   ```

5. **Set File Permissions**
   ```bash
   # In cPanel File Manager:
   # storage/ directory: 755 (writable)
   # public/assets/uploads/: 755 (writable)
   # .env file: 600 (read-only)
   ```

6. **Change Admin Password**
   - Default login: admin@aquawish.com / Admin@12345
   - Log in to /admin
   - Change password immediately

7. **Test Installation**
   - Visit your domain
   - Test customer registration
   - Test admin login
   - Check email sending

## 📁 Project Structure

```
aquawish-platform/
├── public/                    # Web root
│   ├── index.php             # Main entry
│   ├── admin/index.php       # Admin entry
│   ├── assets/               # CSS, JS, images
│   └── .htaccess             # URL rewriting
│
├── src/                      # Application code
│   ├── config/               # Configuration files
│   ├── core/                 # Framework classes
│   ├── models/               # Database models
│   ├── controllers/          # Request handlers
│   ├── services/             # Business logic
│   ├── middleware/           # HTTP middleware
│   ├── helpers/              # Utility functions
│   └── views/                # Templates
│
├── database/
│   ├── schema.sql            # Database schema
│   └── seeders/              # Initial data
│
├── storage/                  # Application storage
│   ├── uploads/              # User uploads
│   ├── cache/                # Cache files
│   └── logs/                 # Log files
│
├── CLAUDE.md                 # Architecture documentation
├── ARCHITECTURE.md           # Technical diagrams
├── UI_SPECIFICATIONS.md      # Design system
├── IMPLEMENTATION_PLAN.md    # Development guide
└── README.md                 # This file
```

## 🔐 Security

The platform implements production-grade security:

- **Authentication**: Password hashing with `password_hash()`
- **CSRF Protection**: Token validation on all state-changing requests
- **SQL Injection Prevention**: Prepared statements for all queries
- **XSS Protection**: Output escaping with `htmlspecialchars()`
- **File Upload Security**: MIME type validation, random filenames
- **Rate Limiting**: Protects against brute force attacks
- **Session Security**: HttpOnly, Secure, and SameSite flags
- **Audit Logging**: All critical actions logged

## 📊 Database Schema

The platform uses 22 optimized MySQL tables:

- **users** - Customer accounts
- **admins** - Admin accounts with roles
- **orders** - Main order data
- **order_items** - Items in orders
- **order_details** - Additional order information
- **templates** - Design templates
- **drafts** - Saved designs
- **media** - Uploaded files
- **design_files** - Final design deliverables
- **order_status_logs** - Order history
- **notifications** - User notifications
- **pages** - CMS pages
- **seo** - SEO settings
- **settings** - Configuration
- **languages** - Multi-language content
- **pricing** - Pricing configuration
- **activity_logs** - Audit trail
- **roles** - Admin roles
- And 4 additional support tables

## 🔧 Configuration

### Email Setup
1. Get SMTP credentials from your email provider
2. Update .env:
   ```
   MAIL_HOST=smtp.example.com
   MAIL_USER=your_email@example.com
   MAIL_PASS=your_password
   ```

### WhatsApp Integration
1. Set WhatsApp business number in .env
2. Future: Integrate with WhatsApp Business API

### Pricing
1. Go to Admin → Settings → Pricing
2. Configure:
   - Bottle sizes (250ml, 500ml, 1000ml)
   - Design charges
   - Delivery charges
   - Discounts

## 📖 Documentation

Comprehensive documentation is provided:

- **CLAUDE.md** - Complete architecture and system overview
- **ARCHITECTURE.md** - Technical diagrams and workflows
- **UI_SPECIFICATIONS.md** - Design system and wireframes
- **IMPLEMENTATION_PLAN.md** - Development roadmap and checklists

## 🎨 Customization

### Add Custom Templates
1. Go to Admin → Templates → Add New
2. Configure template name and category
3. Add template image
4. Set Fabric.js configuration

### Edit Homepage
1. Go to Admin → Pages → Homepage
2. Edit sections using drag-and-drop
3. Preview before publishing

### Add New Event Type
1. Edit database to add to templates
2. Update form options
3. Add template for new type

## 📈 Analytics

The admin dashboard provides:

- **Order Metrics**: Total, pending, completed orders
- **Revenue Tracking**: Monthly and total revenue
- **Customer Growth**: New and returning customers
- **Template Analytics**: Most used templates
- **Event Breakdown**: Orders by event type
- **Charts**: Visual representations using Chart.js

## 🌍 Multi-Language Support

- **Auto-Detection**: Bangladesh = Bangla, Others = English
- **Manual Switch**: Language switcher on website
- **Content Management**: Edit all content in both languages
- **RTL Support**: Bangla content displayed right-to-left

## 🚀 Deployment Checklist

Before going live:

- [ ] Database backup configured
- [ ] SSL certificate installed
- [ ] Error logging enabled
- [ ] Debug mode disabled
- [ ] Sensitive files protected
- [ ] File permissions secured
- [ ] Email service tested
- [ ] Admin password changed
- [ ] Backups automated
- [ ] Monitoring enabled

## 🐛 Troubleshooting

### Database Connection Error
- Check .env credentials
- Verify database user has all permissions
- Ensure MySQL is running

### Email Not Sending
- Verify SMTP credentials in .env
- Check email logs
- Test with simple email first

### File Upload Issues
- Check directory permissions (755)
- Verify file size limits
- Check MIME type restrictions

### Performance Issues
- Clear cache files
- Check database queries (enable query logging)
- Optimize images
- Enable lazy loading

## 📞 Support & Contact

For support or questions:
- Email: info@aquawish.com
- WhatsApp: +8801700000000
- Address: Dhaka, Bangladesh

## 📄 License

This project is proprietary software for AquaWish. All rights reserved.

## 🙏 Acknowledgments

Built with:
- PHP 8+
- MySQL
- Tailwind CSS
- Fabric.js
- Chart.js
- PHPMailer

## 📝 Changelog

### Version 1.0.0 (Initial Release)
- Complete customer platform
- Admin dashboard
- Order management
- Template system
- CMS
- Multi-language support
- Email notifications
- Analytics

## 🔄 Update Instructions

1. **Backup Database**
   ```bash
   # Export database from cPanel phpMyAdmin
   ```

2. **Backup Files**
   ```bash
   # Download all files from cPanel
   ```

3. **Update Code**
   ```bash
   # Upload new version to cPanel
   ```

4. **Test Thoroughly**
   - Test all features
   - Check database compatibility
   - Verify email sending

---

**Status**: Production Ready  
**Last Updated**: June 20, 2026  
**Version**: 1.0.0

For complete technical documentation, see ARCHITECTURE.md and IMPLEMENTATION_PLAN.md
