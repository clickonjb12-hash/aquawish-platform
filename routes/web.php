<?php
/**
 * Application Routes
 * Define all routes for the customer and admin sections
 */

// ============================================================================
// CUSTOMER ROUTES
// ============================================================================

// Home page
$router->get('/', function() {
    http_response_code(200);
    echo '<h1>Welcome to AquaWish</h1>';
    echo '<p>Platform is operational</p>';
    echo '<p><a href="' . baseUrl('/api/test') . '">API Test</a></p>';
});

// API Test route
$router->get('/api/test', function() {
    $response = [
        'success' => true,
        'message' => 'API is operational',
        'platform' => 'AquaWish',
        'version' => APP_VERSION,
        'timestamp' => date('Y-m-d\TH:i:s\Z')
    ];

    header('Content-Type: application/json');
    echo json_encode($response);
});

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
// CATCH-ALL 404
// ============================================================================

// This should be last - catch any unmatched routes
$router->any('/{page}', function($page) {
    http_response_code(404);
    echo '<h1>404 - Page Not Found</h1>';
    echo '<p>The page "' . htmlspecialchars($page) . '" does not exist.</p>';
    echo '<p><a href="' . baseUrl('/') . '">Back to Home</a></p>';
});
