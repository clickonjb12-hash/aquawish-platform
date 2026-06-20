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
$router->get('/register', function() {
    echo '<h2>Customer Registration (Coming Soon)</h2>';
});

$router->post('/register', function() {
    echo '<h2>Customer Registration Process</h2>';
});

// Login
$router->get('/login', function() {
    echo '<h2>Customer Login (Coming Soon)</h2>';
});

$router->post('/login', function() {
    echo '<h2>Customer Login Process</h2>';
});

// Logout
$router->get('/logout', function() {
    Auth::logout();
    redirect(baseUrl('/'));
});

// ============================================================================
// ADMIN ROUTES
// ============================================================================

// Admin login
$router->get('/admin/login', function() {
    echo '<h2>Admin Login (Coming Soon)</h2>';
});

$router->post('/admin/login', function() {
    echo '<h2>Admin Login Process</h2>';
});

// Admin logout
$router->get('/admin/logout', function() {
    Auth::logout();
    redirect(baseUrl('/admin/login'));
});

// Admin dashboard
$router->get('/admin/dashboard', function() {
    if (!Auth::isAdmin()) {
        redirect(baseUrl('/admin/login'));
    }

    echo '<h2>Admin Dashboard (Coming Soon)</h2>';
    echo '<p>Admin ID: ' . Auth::adminId() . '</p>';
    echo '<p><a href="' . baseUrl('/admin/logout') . '">Logout</a></p>';
});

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
