<?php
/**
 * Application Constants
 */

// Application
define('APP_NAME', 'AquaWish');
define('APP_VERSION', '1.0.0');

// Paths
define('BASE_PATH', dirname(__DIR__));
define('APP_PATH', BASE_PATH . '/app');
define('PUBLIC_PATH', BASE_PATH . '/public');
define('CONFIG_PATH', BASE_PATH . '/config');
define('STORAGE_PATH', BASE_PATH . '/storage');
define('LOGS_PATH', STORAGE_PATH . '/logs');
define('UPLOADS_PATH', PUBLIC_PATH . '/assets/uploads');
define('CACHE_PATH', STORAGE_PATH . '/cache');

// URLs
define('BASE_URL', rtrim(getenv('APP_URL') ?: 'http://localhost', '/'));
define('ADMIN_URL', BASE_URL . '/admin');

// Database
define('DB_HOST', getenv('DB_HOST') ?: 'localhost');
define('DB_PORT', getenv('DB_PORT') ?: 3306);
define('DB_NAME', getenv('DB_NAME') ?: 'aquawish_db');
define('DB_USER', getenv('DB_USER') ?: 'root');
define('DB_PASS', getenv('DB_PASS') ?: '');
define('DB_CHARSET', 'utf8mb4');
define('DB_COLLATION', 'utf8mb4_unicode_ci');

// Security
define('CSRF_TOKEN_NAME', 'csrf_token');
define('CSRF_TOKEN_EXPIRY', 3600);

// Session
define('SESSION_LIFETIME', (int)(getenv('SESSION_LIFETIME') ?: 1440));
define('SESSION_SECURE', (bool)(getenv('SESSION_SECURE') ?: false));
define('SESSION_HTTPONLY', true);
define('SESSION_SAMESITE', 'Strict');

// File Upload
define('MAX_FILE_SIZE', (int)(getenv('MAX_FILE_SIZE') ?: 10) * 1024 * 1024);
define('ALLOWED_EXTENSIONS', ['jpg', 'jpeg', 'png', 'gif', 'pdf', 'webp']);
define('ALLOWED_MIMETYPES', [
    'image/jpeg',
    'image/png',
    'image/gif',
    'image/webp',
    'application/pdf'
]);

// Pagination
define('ITEMS_PER_PAGE', (int)(getenv('ITEMS_PER_PAGE') ?: 20));

// Order Statuses
define('ORDER_STATUSES', [
    'new' => 'New Order',
    'pending_review' => 'Pending Review',
    'under_review' => 'Under Review',
    'designing' => 'Designing',
    'awaiting_approval' => 'Awaiting Customer Approval',
    'revision_requested' => 'Revision Requested',
    'approved' => 'Approved',
    'printing' => 'Printing',
    'ready_for_delivery' => 'Ready for Delivery',
    'delivered' => 'Delivered',
    'completed' => 'Completed',
    'cancelled' => 'Cancelled'
]);

// Event Types
define('EVENT_TYPES', [
    'wedding' => 'Wedding',
    'walima' => 'Walima',
    'holud' => 'Holud',
    'birthday' => 'Birthday',
    'corporate' => 'Corporate Event',
    'milad' => 'Milad',
    'islamic_event' => 'Islamic Event',
    'anniversary' => 'Anniversary',
    'custom_event' => 'Custom Event'
]);

// Bottle Sizes
define('BOTTLE_SIZES', [
    '250ml' => '250ml',
    '500ml' => '500ml',
    '1000ml' => '1000ml'
]);

// User Roles
define('USER_ROLES', [
    'admin' => 'Administrator',
    'designer' => 'Designer',
    'manager' => 'Manager'
]);

// Email
define('MAIL_HOST', getenv('MAIL_HOST') ?: 'smtp.example.com');
define('MAIL_PORT', (int)(getenv('MAIL_PORT') ?: 587));
define('MAIL_ENCRYPTION', getenv('MAIL_ENCRYPTION') ?: 'tls');
define('MAIL_USERNAME', getenv('MAIL_USERNAME') ?: '');
define('MAIL_PASSWORD', getenv('MAIL_PASSWORD') ?: '');
define('MAIL_FROM_ADDRESS', getenv('MAIL_FROM_ADDRESS') ?: 'noreply@aquawish.com');
define('MAIL_FROM_NAME', getenv('MAIL_FROM_NAME') ?: 'AquaWish');

// Debug
define('APP_DEBUG', getenv('APP_DEBUG') === 'true');
define('SHOW_ERRORS', APP_DEBUG && (getenv('SHOW_ERRORS') === 'true'));

// Logging
define('LOG_LEVEL', getenv('LOG_LEVEL') ?: 'error');
define('ERROR_EMAIL', getenv('ERROR_EMAIL') ?: 'admin@aquawish.com');

// Rate Limiting
define('RATE_LIMIT_LOGIN', (int)(getenv('RATE_LIMIT_LOGIN') ?: 5));
define('RATE_LIMIT_LOGIN_WINDOW', (int)(getenv('RATE_LIMIT_LOGIN_WINDOW') ?: 900));
define('RATE_LIMIT_API', (int)(getenv('RATE_LIMIT_API') ?: 100));
define('RATE_LIMIT_API_WINDOW', (int)(getenv('RATE_LIMIT_API_WINDOW') ?: 3600));

// Languages
define('DEFAULT_LANGUAGE', getenv('DEFAULT_LANGUAGE') ?: 'en');
define('SUPPORTED_LANGUAGES', explode(',', getenv('SUPPORTED_LANGUAGES') ?: 'en,bn'));

// Time Zone
define('TIMEZONE', getenv('TIMEZONE') ?: 'Asia/Dhaka');
date_default_timezone_set(TIMEZONE);

// Business
define('BUSINESS_NAME', getenv('BUSINESS_NAME') ?: 'AquaWish');
define('BUSINESS_EMAIL', getenv('BUSINESS_EMAIL') ?: 'info@aquawish.com');
define('BUSINESS_PHONE', getenv('BUSINESS_PHONE') ?: '+8801700000000');
define('BUSINESS_WHATSAPP', getenv('BUSINESS_WHATSAPP') ?: '+8801700000000');
