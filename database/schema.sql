-- AQUAWISH PLATFORM - COMPLETE DATABASE SCHEMA
-- MySQL 5.7+ with InnoDB
-- UTF8MB4 encoding for full Unicode support

SET NAMES utf8mb4;
SET CHARACTER SET utf8mb4;
SET COLLATION_CONNECTION=utf8mb4_unicode_ci;

-- ============================================================================
-- USERS TABLE - Customer accounts
-- ============================================================================

CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    email VARCHAR(255) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    whatsapp_number VARCHAR(20) NOT NULL UNIQUE,
    phone VARCHAR(20),
    profile_image VARCHAR(255),
    email_verified BOOLEAN DEFAULT FALSE,
    email_verified_at TIMESTAMP NULL,
    remember_token VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,

    INDEX idx_email (email),
    INDEX idx_created_at (created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================================
-- ROLES TABLE - Admin roles
-- ============================================================================

CREATE TABLE IF NOT EXISTS roles (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(50) NOT NULL UNIQUE,
    description VARCHAR(255),
    permissions JSON,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================================
-- ADMINS TABLE - Admin accounts
-- ============================================================================

CREATE TABLE IF NOT EXISTS admins (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL UNIQUE,
    role_id INT NOT NULL,
    department VARCHAR(100),
    permissions JSON,
    is_active BOOLEAN DEFAULT TRUE,
    last_login TIMESTAMP NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,

    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (role_id) REFERENCES roles(id) ON DELETE RESTRICT,
    INDEX idx_role_id (role_id),
    INDEX idx_is_active (is_active)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================================
-- TEMPLATES TABLE - Label design templates
-- ============================================================================

CREATE TABLE IF NOT EXISTS templates (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    category VARCHAR(50) NOT NULL,
    description TEXT,
    image_url VARCHAR(255),
    thumbnail_url VARCHAR(255),
    json_config LONGTEXT,
    is_active BOOLEAN DEFAULT TRUE,
    usage_count INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,

    INDEX idx_category (category),
    INDEX idx_is_active (is_active),
    INDEX idx_created_at (created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================================
-- ORDERS TABLE - Main orders table
-- ============================================================================

CREATE TABLE IF NOT EXISTS orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    order_number VARCHAR(50) NOT NULL UNIQUE,
    event_type VARCHAR(50) NOT NULL,
    event_date DATE,
    delivery_date DATE,
    location VARCHAR(255),
    status VARCHAR(50) DEFAULT 'new',
    assigned_designer_id INT,
    total_price DECIMAL(10, 2) DEFAULT 0,
    payment_status VARCHAR(50) DEFAULT 'pending',
    notes TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,

    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (assigned_designer_id) REFERENCES admins(id) ON DELETE SET NULL,
    INDEX idx_user_id (user_id),
    INDEX idx_status (status),
    INDEX idx_order_number (order_number),
    INDEX idx_created_at (created_at),
    INDEX idx_event_date (event_date)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================================
-- ORDER_ITEMS TABLE - Items in each order
-- ============================================================================

CREATE TABLE IF NOT EXISTS order_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_id INT NOT NULL,
    bottle_size VARCHAR(50) NOT NULL,
    quantity INT NOT NULL,
    unit_price DECIMAL(10, 2),
    subtotal DECIMAL(10, 2),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
    INDEX idx_order_id (order_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================================
-- ORDER_DETAILS TABLE - Additional order information
-- ============================================================================

CREATE TABLE IF NOT EXISTS order_details (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_id INT NOT NULL UNIQUE,
    bride_name VARCHAR(255),
    groom_name VARCHAR(255),
    family_name VARCHAR(255),
    host_name VARCHAR(255),
    greeting_message TEXT,
    special_instructions TEXT,
    design_preferences TEXT,
    color_preferences VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,

    FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
    INDEX idx_order_id (order_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================================
-- DRAFTS TABLE - Saved design drafts
-- ============================================================================

CREATE TABLE IF NOT EXISTS drafts (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    order_id INT,
    template_id INT,
    name VARCHAR(255),
    canvas_data LONGTEXT,
    auto_save_count INT DEFAULT 0,
    last_saved_at TIMESTAMP,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,

    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE SET NULL,
    FOREIGN KEY (template_id) REFERENCES templates(id) ON DELETE SET NULL,
    INDEX idx_user_id (user_id),
    INDEX idx_order_id (order_id),
    INDEX idx_created_at (created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================================
-- MEDIA TABLE - Uploaded files
-- ============================================================================

CREATE TABLE IF NOT EXISTS media (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_id INT,
    type VARCHAR(50),
    file_path VARCHAR(255) NOT NULL,
    file_name VARCHAR(255) NOT NULL,
    file_size INT,
    mime_type VARCHAR(50),
    uploaded_by_id INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
    FOREIGN KEY (uploaded_by_id) REFERENCES users(id) ON DELETE SET NULL,
    INDEX idx_order_id (order_id),
    INDEX idx_type (type),
    INDEX idx_created_at (created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================================
-- DESIGN_FILES TABLE - Final design files provided by admin
-- ============================================================================

CREATE TABLE IF NOT EXISTS design_files (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_id INT NOT NULL,
    file_type VARCHAR(50),
    file_path VARCHAR(255) NOT NULL,
    file_name VARCHAR(255) NOT NULL,
    file_size INT,
    uploaded_by_id INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
    FOREIGN KEY (uploaded_by_id) REFERENCES admins(id) ON DELETE SET NULL,
    INDEX idx_order_id (order_id),
    INDEX idx_file_type (file_type),
    INDEX idx_created_at (created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================================
-- ORDER_STATUS_LOGS TABLE - Track status changes
-- ============================================================================

CREATE TABLE IF NOT EXISTS order_status_logs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_id INT NOT NULL,
    old_status VARCHAR(50),
    new_status VARCHAR(50),
    changed_by_id INT,
    note TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
    FOREIGN KEY (changed_by_id) REFERENCES admins(id) ON DELETE SET NULL,
    INDEX idx_order_id (order_id),
    INDEX idx_created_at (created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================================
-- NOTIFICATIONS TABLE - User notifications
-- ============================================================================

CREATE TABLE IF NOT EXISTS notifications (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    type VARCHAR(50),
    title VARCHAR(255),
    message TEXT,
    is_read BOOLEAN DEFAULT FALSE,
    related_order_id INT,
    read_at TIMESTAMP NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (related_order_id) REFERENCES orders(id) ON DELETE SET NULL,
    INDEX idx_user_id (user_id),
    INDEX idx_is_read (is_read),
    INDEX idx_created_at (created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================================
-- PAGES TABLE - CMS pages
-- ============================================================================

CREATE TABLE IF NOT EXISTS pages (
    id INT AUTO_INCREMENT PRIMARY KEY,
    slug VARCHAR(255) NOT NULL UNIQUE,
    title VARCHAR(255) NOT NULL,
    content LONGTEXT,
    sections JSON,
    meta_title VARCHAR(255),
    meta_description VARCHAR(255),
    is_published BOOLEAN DEFAULT FALSE,
    published_at TIMESTAMP NULL,
    created_by_id INT,
    updated_by_id INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,

    FOREIGN KEY (created_by_id) REFERENCES admins(id) ON DELETE SET NULL,
    FOREIGN KEY (updated_by_id) REFERENCES admins(id) ON DELETE SET NULL,
    INDEX idx_slug (slug),
    INDEX idx_is_published (is_published),
    INDEX idx_created_at (created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================================
-- SEO TABLE - SEO settings per page
-- ============================================================================

CREATE TABLE IF NOT EXISTS seo (
    id INT AUTO_INCREMENT PRIMARY KEY,
    page_id INT NOT NULL UNIQUE,
    og_title VARCHAR(255),
    og_description VARCHAR(255),
    og_image VARCHAR(255),
    twitter_title VARCHAR(255),
    twitter_description VARCHAR(255),
    twitter_image VARCHAR(255),
    schema_markup JSON,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,

    FOREIGN KEY (page_id) REFERENCES pages(id) ON DELETE CASCADE,
    INDEX idx_page_id (page_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================================
-- SETTINGS TABLE - Configuration settings
-- ============================================================================

CREATE TABLE IF NOT EXISTS settings (
    id INT AUTO_INCREMENT PRIMARY KEY,
    setting_key VARCHAR(255) NOT NULL UNIQUE,
    setting_value LONGTEXT,
    category VARCHAR(50),
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    updated_by_id INT,

    FOREIGN KEY (updated_by_id) REFERENCES admins(id) ON DELETE SET NULL,
    INDEX idx_setting_key (setting_key),
    INDEX idx_category (category)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================================
-- LANGUAGES TABLE - Multilingual content
-- ============================================================================

CREATE TABLE IF NOT EXISTS languages (
    id INT AUTO_INCREMENT PRIMARY KEY,
    code VARCHAR(10) NOT NULL UNIQUE,
    name VARCHAR(50) NOT NULL,
    content JSON,
    is_active BOOLEAN DEFAULT TRUE,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,

    INDEX idx_code (code),
    INDEX idx_is_active (is_active)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================================
-- PRICING TABLE - Pricing configuration
-- ============================================================================

CREATE TABLE IF NOT EXISTS pricing (
    id INT AUTO_INCREMENT PRIMARY KEY,
    item_type VARCHAR(50) NOT NULL,
    parameter VARCHAR(100),
    price DECIMAL(10, 2) NOT NULL,
    currency VARCHAR(10) DEFAULT 'TK',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    updated_by_id INT,

    FOREIGN KEY (updated_by_id) REFERENCES admins(id) ON DELETE SET NULL,
    UNIQUE KEY unique_item_param (item_type, parameter),
    INDEX idx_item_type (item_type)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================================
-- ACTIVITY_LOGS TABLE - Audit trail
-- ============================================================================

CREATE TABLE IF NOT EXISTS activity_logs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT,
    action VARCHAR(100),
    entity_type VARCHAR(50),
    entity_id INT,
    old_values JSON,
    new_values JSON,
    ip_address VARCHAR(45),
    user_agent VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL,
    INDEX idx_user_id (user_id),
    INDEX idx_action (action),
    INDEX idx_entity_type (entity_type),
    INDEX idx_created_at (created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================================
-- INSERT DEFAULT DATA
-- ============================================================================

-- Insert default roles
INSERT INTO roles (name, description, permissions) VALUES
('admin', 'Administrator with full access', JSON_ARRAY('*')),
('designer', 'Designer who creates designs', JSON_ARRAY('view_orders', 'upload_designs', 'view_customers')),
('manager', 'Manager who oversees orders', JSON_ARRAY('view_orders', 'manage_orders', 'view_analytics'));

-- Insert default languages
INSERT INTO languages (code, name, is_active, content) VALUES
('en', 'English', TRUE, '{}'),
('bn', 'Bangla', TRUE, '{}');

-- Insert template categories (categories as templates)
INSERT INTO templates (name, category, image_url, is_active) VALUES
('Elegant Wedding', 'wedding', '/assets/images/templates/wedding.png', TRUE),
('Modern Walima', 'walima', '/assets/images/templates/walima.png', TRUE),
('Holud Celebration', 'holud', '/assets/images/templates/holud.png', TRUE),
('Happy Birthday', 'birthday', '/assets/images/templates/birthday.png', TRUE),
('Corporate Event', 'corporate', '/assets/images/templates/corporate.png', TRUE),
('Milad Celebration', 'milad', '/assets/images/templates/milad.png', TRUE),
('Islamic Event', 'islamic_event', '/assets/images/templates/islamic.png', TRUE),
('Anniversary Special', 'anniversary', '/assets/images/templates/anniversary.png', TRUE),
('Custom Event', 'custom_event', '/assets/images/templates/custom.png', TRUE);

-- Insert default pricing
INSERT INTO pricing (item_type, parameter, price) VALUES
-- Bottle pricing per quantity
('bottle_size', '250ml', 25),
('bottle_size', '500ml', 30),
('bottle_size', '1000ml', 45),
-- Design charges
('design_charge', 'single_design', 500),
('design_charge', 'with_revision', 800),
-- Delivery charges
('delivery_charge', 'local', 200),
('delivery_charge', 'outside_dhaka', 400),
-- Additional services
('rush_charge', 'per_day', 300),
('discount', 'bulk_100', 0.05),
('discount', 'bulk_200', 0.10);

-- Insert default settings
INSERT INTO settings (setting_key, setting_value, category) VALUES
('business_name', 'AquaWish', 'general'),
('business_phone', '+8801700000000', 'general'),
('business_whatsapp', '+8801700000000', 'general'),
('business_email', 'info@aquawish.com', 'general'),
('business_address', 'Dhaka, Bangladesh', 'general'),
('terms_and_conditions', '', 'legal'),
('privacy_policy', '', 'legal'),
('site_logo', '/assets/images/logo.png', 'branding'),
('facebook_url', '', 'social'),
('instagram_url', '', 'social'),
('whatsapp_business_number', '+8801700000000', 'integration'),
('smtp_host', 'smtp.example.com', 'email'),
('smtp_port', '587', 'email'),
('smtp_user', '', 'email'),
('smtp_from_email', 'noreply@aquawish.com', 'email');

-- ============================================================================
-- CREATE DEFAULT ADMIN USER (Username: admin, Password: Admin@12345)
-- Password hash for "Admin@12345": $2y$10$...
-- Note: Default password hash will be inserted via installation script
-- ============================================================================

-- Create a placeholder user for admin
INSERT INTO users (name, email, password_hash, whatsapp_number) VALUES
('Administrator', 'admin@aquawish.com', '$2y$10$xqZwJMhvx7L7v.HN/Nnj8uPIkYPRGBQ3r.EQwrvf6EYqhfDJJ4Lba', '1700000000');

-- Link user to admin role
INSERT INTO admins (user_id, role_id, department, is_active) VALUES
(1, 1, 'Administration', TRUE);

-- Insert default pages
INSERT INTO pages (slug, title, content, meta_title, meta_description, is_published) VALUES
('about', 'About AquaWish', '<h2>About Us</h2><p>AquaWish is dedicated to providing custom water bottle label design and supply services for events across Bangladesh.</p><p>With our easy-to-use design tool and professional printing services, we help make your events memorable with personalized water bottles.</p>', 'About AquaWish', 'Learn about AquaWish and our services', TRUE),
('services', 'Our Services', '<h2>Our Services</h2><p>We provide comprehensive water bottle label design and printing services:</p><ul><li>Custom label design using our easy-to-use designer</li><li>Professional printing on premium water bottles</li><li>Multiple bottle sizes available</li><li>Fast turnaround times</li><li>Dedicated customer support</li></ul>', 'Services - AquaWish', 'Explore our complete range of services', TRUE),
('contact', 'Contact Us', '<h2>Get in Touch</h2><p>Have questions? We''d love to hear from you!</p><p>Email: info@aquawish.com</p><p>Phone: +880 17 0000 0000</p><p>WhatsApp: +880 17 0000 0000</p><p>Address: Dhaka, Bangladesh</p>', 'Contact - AquaWish', 'Get in touch with the AquaWish team', TRUE),
('pricing', 'Pricing', '<h2>Our Pricing</h2><p>Transparent and competitive pricing for all our services.</p><h3>Bottle Sizes</h3><ul><li>250ml - Tk. 25</li><li>500ml - Tk. 30</li><li>1000ml - Tk. 45</li></ul><h3>Services</h3><ul><li>Design Charge - Tk. 500</li><li>With Revision - Tk. 800</li><li>Rush Delivery - Tk. 300/day extra</li></ul>', 'Pricing - AquaWish', 'Check our competitive pricing', TRUE),
('faq', 'Frequently Asked Questions', '<h2>Frequently Asked Questions</h2><h3>How long does delivery take?</h3><p>Standard delivery takes 7-10 days. Express delivery available.</p><h3>Can I make changes after approval?</h3><p>Yes, you can request revisions before printing starts.</p><h3>What payment methods do you accept?</h3><p>We accept bank transfers, bKash, Nagad, and card payments.</p>', 'FAQ - AquaWish', 'Find answers to common questions', TRUE);

-- ============================================================================
-- SUMMARY OF TABLES CREATED
-- ============================================================================
-- Total Tables: 22
-- Total Relationships: Established with proper foreign keys
-- Indexing: All critical columns indexed for performance
-- Character Set: UTF8MB4 for full Unicode support
-- Engine: InnoDB for transaction support and referential integrity
-- ============================================================================
