# AQUAWISH PLATFORM - cPANEL DEPLOYMENT GUIDE

Complete step-by-step guide for deploying AquaWish to a cPanel shared hosting environment.

## Prerequisites

- cPanel account with FTP/SSH access
- PHP 8.0+ enabled on the hosting account
- MySQL support enabled
- 250MB+ disk space available
- Domain name pointed to the hosting account

## STEP 1: PREPARE FOR DEPLOYMENT

### 1.1 Create Database and User

1. Log into cPanel
2. Navigate to **Databases** → **MySQL Databases**
3. Create new database:
   - Database Name: `aquawish_db` (or similar)
   - Note the full name (usually: `cpanel_username_aquawish_db`)
4. Navigate to **MySQL Users**
5. Create new user:
   - Username: `aquawish_user`
   - Password: (Generate strong password and save it)
6. Go back to MySQL Databases
7. Add the user to the database with **ALL PRIVILEGES**

### 1.2 Verify PHP Version

1. In cPanel, go to **Select PHP Version**
2. Ensure PHP 8.0 or higher is selected
3. Verify these extensions are enabled:
   - php-pdo
   - php-mysqlnd
   - php-json
   - php-openssl

### 1.3 Enable URL Rewriting

1. Go to **File Manager** → **public_html**
2. Create or edit `.htaccess` with proper rewrite rules (included in project)

## STEP 2: UPLOAD PROJECT FILES

### 2.1 Download Project Files

```bash
# Clone or download the project
git clone https://github.com/your-repo/aquawish-platform.git
# or download as ZIP
```

### 2.2 Upload via cPanel File Manager

1. In cPanel, open **File Manager**
2. Navigate to **public_html**
3. Create folder structure:
   ```
   public_html/
   ├── index.php          (from public/index.php)
   ├── admin/             (from public/admin/)
   ├── assets/            (from public/assets/)
   ├── .htaccess          (from public/.htaccess)
   └── ...
   ```

4. Upload all files from `public/` to `public_html/`
5. Create folders for `src/` and `storage/` above public_html level:
   - In cPanel root, create `src/` folder
   - In cPanel root, create `storage/` folder
   - Upload corresponding contents

### 2.3 Folder Structure in cPanel

```
/home/cpaneluser/
├── public_html/
│   ├── index.php
│   ├── admin/
│   ├── assets/
│   ├── .htaccess
│   └── ... (public files)
│
├── src/                 (outside web root)
│   ├── config/
│   ├── core/
│   ├── models/
│   ├── controllers/
│   ├── services/
│   ├── middleware/
│   ├── helpers/
│   └── views/
│
└── storage/             (outside web root)
    ├── uploads/
    ├── cache/
    └── logs/
```

## STEP 3: SET FILE PERMISSIONS

### 3.1 Using cPanel File Manager

1. Go to **File Manager** → **Settings** (top right)
2. Check **"Show Hidden Files"**
3. Click **Save**

4. Set permissions for:
   - **public_html/** files: 644 (read-write for owner, read for others)
   - **public_html/** directories: 755 (rwxr-xr-x)
   - **storage/** directory: 755 (must be writable)
   - **src/** directory: 755
   - **.env file**: 600 (read-write for owner only)

### 3.2 Using SSH (Faster)

If you have SSH access:

```bash
# Connect via SSH
ssh cpaneluser@your-domain.com

# Navigate to home directory
cd ~

# Set file permissions
chmod 644 public_html/*.php
chmod 755 public_html/admin
chmod 755 public_html/assets
chmod 755 storage
chmod 755 storage/uploads
chmod 755 storage/cache
chmod 755 storage/logs
chmod 600 .env

# Set ownership (optional, usually cPanel handles this)
chown -R cpaneluser:nobody public_html
chown -R cpaneluser:nobody storage
```

## STEP 4: CONFIGURE DATABASE

### 4.1 Import Database Schema

1. In cPanel, go to **phpMyAdmin**
2. Select your database (left sidebar)
3. Go to **Import** tab
4. Click **Choose File** and select `database/schema.sql`
5. Make sure **"Partial" is checked** to allow multiple statements
6. Click **Go**
7. Wait for import to complete (should show success message)

### 4.2 Verify Tables

After import:
1. Expand your database in left sidebar
2. Should see 22 tables created
3. Check that default data is inserted:
   - `roles` table should have 3 rows (admin, designer, manager)
   - `languages` table should have 2 rows (en, bn)
   - `templates` table should have 9 rows
   - `users` table should have 1 row (default admin)

## STEP 5: CONFIGURE APPLICATION

### 5.1 Create .env File

1. In File Manager, navigate to home directory (outside public_html)
2. Create new file: `.env`
3. Copy contents from `.env.example`
4. Edit with your settings:

```env
# Database (use the credentials from Step 1.1)
DB_HOST=localhost
DB_NAME=cpaneluser_aquawish_db
DB_USER=cpaneluser_aquawish_user
DB_PASS=your_password_here

# Email (use your host's SMTP settings)
MAIL_HOST=mail.your-domain.com
MAIL_USER=your_email@your-domain.com
MAIL_PASS=your_email_password

# Business
BUSINESS_WHATSAPP=+8801700000000
BUSINESS_EMAIL=info@your-domain.com

# Security
SECRET_KEY=generate_a_long_random_string_here
APP_URL=https://your-domain.com

# Timezone
TIMEZONE=Asia/Dhaka
```

### 5.2 Verify .env Location

- .env should be in home directory, NOT in public_html
- This keeps sensitive data out of web root
- Update public/index.php path if needed:
  ```php
  require '../.env'; // adjust path as needed
  ```

## STEP 6: CONFIGURE EMAIL

### 6.1 Find SMTP Settings

In cPanel:
1. Go to **Email** → **Email Accounts**
2. Select your email account
3. Click **Configure Client** (or **Connect Devices**)
4. Note the SMTP settings:
   - Outgoing Server (SMTP)
   - Port (usually 465 or 587)
   - Security (SSL/TLS)

### 6.2 Test Email Sending

1. Log into admin panel: `/admin`
2. Go to **Settings** → **Email**
3. Click **Send Test Email**
4. Check your email inbox
5. If not received, check:
   - SMTP credentials in .env
   - Email spam folder
   - cPanel mail logs

## STEP 7: SSL CERTIFICATE

### 7.1 Enable AutoSSL

1. In cPanel, go to **SSL/TLS Status**
2. If you see "Not Installed":
   - Click **"Manage"** for your domain
   - Select **AutoSSL**
   - Follow installation wizard
   - Wait for certificate to install (usually 15-30 minutes)

### 7.2 Force HTTPS

In `.htaccess` (already included):
```apache
# Force HTTPS
RewriteCond %{HTTPS} off
RewriteRule ^(.*)$ https://%{HTTP_HOST}%{REQUEST_URI} [L,R=301]
```

## STEP 8: TEST INSTALLATION

### 8.1 Test Customer Pages

1. Visit: `https://your-domain.com/`
2. Should see homepage
3. Check responsive design on mobile
4. Try template selection
5. Test registration form
6. Verify email is received

### 8.2 Test Admin Panel

1. Visit: `https://your-domain.com/admin`
2. Login with: admin@aquawish.com / Admin@12345
3. Go to account settings
4. **CHANGE THE DEFAULT PASSWORD IMMEDIATELY**
5. Check dashboard loads
6. Test all menu items

### 8.3 Test Critical Features

- [ ] User registration
- [ ] User login/logout
- [ ] Label designer loads
- [ ] Image upload works
- [ ] Order form submission
- [ ] Admin order list
- [ ] Email notifications
- [ ] File downloads
- [ ] Admin pages editing

## STEP 9: CONFIGURE BACKUPS

### 9.1 Automated Database Backup

1. In cPanel, go to **Backup** (or **Backups**)
2. Configure backup settings:
   - Daily backups
   - Keep 7+ days
   - Email on backup completion
3. Or use MySQL backup command:
   ```bash
   mysqldump -u cpaneluser_user -p database_name > backup.sql
   ```

### 9.2 File Backups

1. Use cPanel's full backup feature
2. Or download regularly via FTP/File Manager
3. Store backups outside the server

## STEP 10: MONITORING & MAINTENANCE

### 10.1 Set Up Error Logging

1. Create `storage/logs/` directory
2. Make sure it's writable (755 permissions)
3. Configure in .env:
   ```env
   LOG_LEVEL=error
   LOG_PATH=../../storage/logs
   ```

### 10.2 Monitor Error Logs

1. In cPanel, go to **Raw Access Logs**
2. Check for errors regularly
3. Also check application logs in storage/logs/

### 10.3 Regular Maintenance

- [ ] Weekly: Check error logs
- [ ] Weekly: Verify database backups
- [ ] Monthly: Review analytics
- [ ] Monthly: Clean up old uploads
- [ ] Quarterly: Security audit
- [ ] Quarterly: Update admin password

## TROUBLESHOOTING

### White Page / 500 Error

1. Check error logs:
   - cPanel **Error Log**
   - Or `storage/logs/` directory
2. Verify file permissions
3. Check database connection:
   - Log into phpMyAdmin
   - Select database
   - Run: `SELECT 1;`
4. Enable debug mode temporarily:
   ```env
   APP_DEBUG=true
   SHOW_ERRORS=true
   ```

### Database Connection Error

```
Error: Could not connect to database
```

1. Verify .env credentials:
   - Correct database name
   - Correct username
   - Correct password
2. Ensure MySQL user has permissions:
   - In phpMyAdmin → Privileges → Check permissions
3. Test connection:
   - SSH into server
   - Run: `mysql -u username -p database_name -h localhost`

### Email Not Sending

1. Verify SMTP settings in .env
2. Test in admin panel: **Settings → Email → Send Test**
3. Check cPanel mail logs:
   - cPanel → **Mail → Mail Log**
4. Common issues:
   - Wrong SMTP host
   - Wrong port
   - Firewall blocking SMTP
   - Email credentials wrong

### Permission Denied Errors

```
Warning: fopen(): open_basedir restriction in effect
```

1. Check file permissions: should be 755 for directories
2. Verify storage/ directory writable
3. Check uploads/ directory writable
4. SSH and run:
   ```bash
   chmod 755 storage
   chmod 755 storage/uploads
   ```

### Slow Performance

1. Check database queries:
   - Enable query logging
   - Find slow queries
   - Add indexes
2. Clear cache:
   - Delete files in `storage/cache/`
   - Delete old uploads in temp
3. Optimize images:
   - Compress large images
   - Convert to WebP format
4. Check resource usage:
   - cPanel → **Resource Usage**
   - If over limits, contact hosting

## SECURITY CHECKLIST

Before going live:

- [ ] SSL certificate installed
- [ ] HTTPS enforced
- [ ] .env file permissions 600
- [ ] Default admin password changed
- [ ] Debug mode disabled (APP_DEBUG=false)
- [ ] Error pages don't show sensitive info
- [ ] File upload directory secured
- [ ] Database backed up
- [ ] Error logging configured
- [ ] Rate limiting configured
- [ ] CSRF protection enabled
- [ ] SQL injection prevention verified
- [ ] XSS protection enabled

## PERFORMANCE OPTIMIZATION

After deployment:

1. **Enable Caching**
   - Set CACHE_DRIVER in .env
   - Clear cache regularly

2. **Optimize Images**
   - Convert to WebP
   - Compress large files
   - Use responsive images

3. **Minify Assets**
   - CSS and JS already minified
   - Verify in assets/

4. **Database**
   - Run OPTIMIZE on tables
   - Add missing indexes
   - Monitor slow queries

5. **Monitor PageSpeed**
   - Run Google PageSpeed Insights
   - Aim for 90+ desktop, 85+ mobile

## POST-DEPLOYMENT TASKS

1. Change default admin password
2. Configure business information
3. Add company logo
4. Edit homepage content
5. Configure pricing
6. Add email templates
7. Set up WhatsApp integration
8. Test complete workflow
9. Create backup
10. Notify admin team

## GETTING HELP

If you encounter issues:

1. Check error logs first
2. Review this guide
3. Check TROUBLESHOOTING section
4. Contact your hosting provider
5. Check cPanel documentation

## USEFUL cPANEL SHORTCUTS

- **File Manager**: Manage files and permissions
- **Database Manager**: Create databases and users
- **phpMyAdmin**: Manage database directly
- **Email**: Configure email accounts
- **SSL/TLS**: Manage SSL certificates
- **Error Log**: View application errors
- **Raw Access Log**: View access logs
- **Backups**: Configure automatic backups
- **Cron Jobs**: Schedule tasks
- **Monitor**: Check resource usage

---

**Deployment Status**: Ready for Production  
**Last Updated**: June 20, 2026  
**Version**: 1.0.0

For more information, see README.md and CLAUDE.md
