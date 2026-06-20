<?php
/**
 * Application Routes
 * Define all routes for the customer and admin sections
 */

// ============================================================================
// AUTH ROUTES (CUSTOMER)
// ============================================================================

// Register
$router->get('/register', 'customer/AuthController@showRegister');
$router->post('/register', 'customer/AuthController@register');

// Login
$router->get('/login', 'customer/AuthController@showLogin');
$router->post('/login', 'customer/AuthController@login');

// Logout
$router->get('/logout', 'customer/AuthController@logout');

// Forgot Password
$router->get('/forgot-password', 'customer/AuthController@showForgot');
$router->post('/forgot-password', 'customer/AuthController@processForgot');

// ============================================================================
// ADMIN ROUTES
// ============================================================================

// Admin login
$router->get('/admin/login', 'admin/AdminAuthController@showLogin');
$router->post('/admin/login', 'admin/AdminAuthController@login');

// Admin logout
$router->get('/admin/logout', 'admin/AdminAuthController@logout');

// Admin dashboard
$router->get('/admin/dashboard', 'admin/DashboardController@index');

// Admin analytics
$router->get('/admin/analytics', 'admin/AnalyticsController@index');
$router->post('/admin/analytics/export', 'admin/AnalyticsController@export');

// Admin orders
$router->get('/admin/orders', 'admin/OrderManagementController@index');
$router->get('/admin/orders/{id}', 'admin/OrderManagementController@show');
$router->post('/admin/orders/{id}/status', 'admin/OrderManagementController@updateStatus');
$router->post('/admin/orders/{id}/assign', 'admin/OrderManagementController@assignDesigner');
$router->post('/admin/orders/{id}/upload', 'admin/OrderManagementController@uploadFile');
$router->delete('/admin/orders/{id}', 'admin/OrderManagementController@delete');
$router->post('/admin/orders/bulk-status', 'admin/OrderManagementController@bulkUpdateStatus');

// ============================================================================
// DESIGNER ROUTES
// ============================================================================

// Designer main page
$router->get('/designer', 'customer/DesignerController@index');

// Designer editor (with or without draft ID)
$router->get('/designer/editor/{id}', 'customer/DesignerController@editor');
$router->get('/designer/editor', 'customer/DesignerController@editor');

// ============================================================================
// ORDER ROUTES
// ============================================================================

// Order listing
$router->get('/orders', 'customer/OrderController@list');

// Order creation
$router->get('/orders/create', 'customer/OrderController@create');
$router->post('/orders/create', 'customer/OrderController@store');

// Order details
$router->get('/orders/{id}', 'customer/OrderController@show');
$router->put('/orders/{id}', 'customer/OrderController@update');
$router->post('/orders/{id}/cancel', 'customer/OrderController@cancel');

// ============================================================================
// ACCOUNT ROUTES
// ============================================================================

// Account dashboard
$router->get('/account', 'customer/AccountController@dashboard');

// Profile management
$router->get('/account/profile', 'customer/AccountController@editProfile');
$router->post('/account/profile', 'customer/AccountController@updateProfile');
$router->post('/account/password', 'customer/AccountController@changePassword');

// Notifications
$router->get('/account/notifications', 'customer/AccountController@notifications');
$router->post('/account/notifications/{id}/read', 'customer/AccountController@markNotificationRead');

// ============================================================================
// API ROUTES
// ============================================================================

// Template API
$router->get('/api/templates/{id}', 'customer/DesignerController@loadTemplate');

// Draft API
$router->post('/api/drafts/save', 'customer/DraftController@save');
$router->get('/api/drafts/{id}', 'customer/DraftController@show');
$router->delete('/api/drafts/{id}', 'customer/DraftController@delete');

// Designer API
$router->post('/api/designer/preview', 'customer/DesignerController@preview');
$router->post('/api/designer/submit', 'customer/DesignerController@submitDesign');

// ============================================================================
// HOME PAGE
// ============================================================================

// Home page (must be before {slug} route)
$router->get('/', 'customer/HomeController@index');

// ============================================================================
// DYNAMIC PAGES
// ============================================================================

// Dynamic pages (like /about, /contact, /services)
$router->get('/{slug}', 'customer/PageController@show');
