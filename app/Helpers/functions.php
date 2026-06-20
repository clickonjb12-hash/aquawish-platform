<?php
/**
 * Helper Functions
 * Common utility functions used throughout the application
 */

/**
 * Get configuration value
 */
function config($key, $default = null) {
    return Config::get($key, $default);
}

/**
 * Get base URL
 */
function baseUrl($path = '') {
    return BASE_URL . (empty($path) ? '' : '/' . trim($path, '/'));
}

/**
 * Get asset URL
 */
function assetUrl($path) {
    return BASE_URL . '/assets/' . trim($path, '/');
}

/**
 * Get upload URL
 */
function uploadUrl($path) {
    return BASE_URL . '/assets/uploads/' . trim($path, '/');
}

/**
 * Redirect to URL
 */
function redirect($url) {
    header('Location: ' . $url);
    exit;
}

/**
 * Get current user
 */
function auth() {
    return Auth::user();
}

/**
 * Check if user is authenticated
 */
function isAuth() {
    return Auth::check();
}

/**
 * Check if user is admin
 */
function isAdmin() {
    return Auth::isAdmin();
}

/**
 * Get CSRF token
 */
function csrfToken() {
    return Validator::generateCsrfToken();
}

/**
 * Flash a message
 */
function flash($key, $value = null) {
    if ($value === null) {
        return Session::flash($key);
    }

    Session::flash($key, $value);
}

/**
 * Check if has flash message
 */
function hasFlash($key) {
    return Session::has('_flash') && isset($_SESSION['_flash'][$key]);
}

/**
 * Get flash message
 */
function getFlash($key) {
    return Session::flash($key);
}

/**
 * Sanitize input
 */
function sanitize($value) {
    return Validator::sanitizeValue($value);
}

/**
 * Format date
 */
function formatDate($date, $format = 'Y-m-d H:i:s') {
    if (is_string($date)) {
        $date = strtotime($date);
    }

    return date($format, $date);
}

/**
 * Format currency
 */
function formatCurrency($amount, $currency = 'TK') {
    return $currency . ' ' . number_format($amount, 2);
}

/**
 * Format number
 */
function formatNumber($number, $decimals = 2) {
    return number_format($number, $decimals);
}

/**
 * Truncate string
 */
function truncate($string, $length = 100, $ellipsis = '...') {
    if (strlen($string) <= $length) {
        return $string;
    }

    return substr($string, 0, $length) . $ellipsis;
}

/**
 * Generate random string
 */
function randomString($length = 32) {
    return bin2hex(random_bytes($length / 2));
}

/**
 * Check if email is valid
 */
function isValidEmail($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
}

/**
 * Check if URL is valid
 */
function isValidUrl($url) {
    return filter_var($url, FILTER_VALIDATE_URL) !== false;
}

/**
 * Get file extension
 */
function getFileExtension($filename) {
    return strtolower(pathinfo($filename, PATHINFO_EXTENSION));
}

/**
 * Get file MIME type
 */
function getFileMimeType($filename) {
    $finfo = finfo_open(FILEINFO_MIME_TYPE);
    $mime = finfo_file($finfo, $filename);
    finfo_close($finfo);

    return $mime;
}

/**
 * Convert bytes to readable format
 */
function bytesToReadable($bytes) {
    $units = ['B', 'KB', 'MB', 'GB', 'TB'];

    for ($i = 0; $bytes > 1024 && $i < count($units) - 1; $i++) {
        $bytes /= 1024;
    }

    return round($bytes, 2) . ' ' . $units[$i];
}

/**
 * Create directory if not exists
 */
function createDirectoryIfNotExists($path) {
    if (!is_dir($path)) {
        mkdir($path, 0755, true);
    }
}

/**
 * Delete file
 */
function deleteFile($path) {
    if (file_exists($path)) {
        return unlink($path);
    }

    return false;
}

/**
 * Delete directory recursively
 */
function deleteDirectory($path) {
    if (!is_dir($path)) {
        return false;
    }

    $files = scandir($path);

    foreach ($files as $file) {
        if ($file === '.' || $file === '..') {
            continue;
        }

        $filePath = $path . '/' . $file;

        if (is_dir($filePath)) {
            deleteDirectory($filePath);
        } else {
            unlink($filePath);
        }
    }

    return rmdir($path);
}

/**
 * Log message
 */
function logMessage($message, $type = 'info') {
    $logFile = LOGS_PATH . '/' . $type . '.log';

    if (!is_dir(LOGS_PATH)) {
        mkdir(LOGS_PATH, 0755, true);
    }

    $timestamp = date('Y-m-d H:i:s');
    $logMessage = "[$timestamp] $message\n";

    error_log($logMessage, 3, $logFile);
}

/**
 * Get status label
 */
function statusLabel($status) {
    return ORDER_STATUSES[$status] ?? $status;
}

/**
 * Get event type label
 */
function eventTypeLabel($type) {
    return EVENT_TYPES[$type] ?? $type;
}

/**
 * Generate order number
 */
function generateOrderNumber() {
    return '#' . date('Ym') . rand(10000, 99999);
}

/**
 * Check if email exists
 */
function emailExists($email, $excludeId = null) {
    $db = Database::getInstance();

    if ($excludeId) {
        // Will be implemented in database layer
    }

    $result = $db->select('users', ['email' => $email])->single();

    return $result !== false;
}

/**
 * Check if phone exists
 */
function phoneExists($phone, $excludeId = null) {
    $db = Database::getInstance();

    $result = $db->select('users', ['whatsapp_number' => $phone])->single();

    return $result !== false;
}

/**
 * Get user by email
 */
function getUserByEmail($email) {
    $db = Database::getInstance();

    return $db->select('users', ['email' => $email])->single();
}

/**
 * Get user by ID
 */
function getUserById($id) {
    $db = Database::getInstance();

    return $db->select('users', ['id' => $id])->single();
}

/**
 * Get order by number
 */
function getOrderByNumber($orderNumber) {
    $db = Database::getInstance();

    return $db->select('orders', ['order_number' => $orderNumber])->single();
}

/**
 * Get order by ID
 */
function getOrderById($id) {
    $db = Database::getInstance();

    return $db->select('orders', ['id' => $id])->single();
}
