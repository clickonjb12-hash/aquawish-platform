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
