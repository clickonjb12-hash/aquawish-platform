<?php
/**
 * Authentication Class
 * Handles user login, registration, and session management
 */

class Auth {
    private static $user = null;
    private static $isGuest = true;

    /**
     * Register a new user
     *
     * @param array $data User data
     * @return array|false
     */
    public static function register($data) {
        $db = Database::getInstance();

        // Validate required fields
        if (empty($data['name']) || empty($data['email']) || empty($data['password']) || empty($data['whatsapp_number'])) {
            return false;
        }

        // Check if email already exists
        $existingUser = $db->select('users', ['email' => $data['email']])->single();
        if ($existingUser) {
            return ['error' => 'Email already exists'];
        }

        // Hash password
        $data['password_hash'] = password_hash($data['password'], PASSWORD_BCRYPT);
        unset($data['password']);

        // Insert user
        $userData = [
            'name' => $data['name'],
            'email' => $data['email'],
            'password_hash' => $data['password_hash'],
            'whatsapp_number' => $data['whatsapp_number'],
            'phone' => $data['phone'] ?? null,
        ];

        $db->insert('users', $userData);

        return $db->lastInsertId();
    }

    /**
     * Login user
     *
     * @param string $email
     * @param string $password
     * @return bool
     */
    public static function login($email, $password) {
        $db = Database::getInstance();

        $user = $db->select('users', ['email' => $email])->single();

        if (!$user) {
            return false;
        }

        if (!password_verify($password, $user['password_hash'])) {
            return false;
        }

        // Set session
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_email'] = $user['email'];
        $_SESSION['user_name'] = $user['name'];
        $_SESSION['user_type'] = 'customer';
        $_SESSION['logged_in_at'] = time();

        self::$user = $user;
        self::$isGuest = false;

        return true;
    }

    /**
     * Login admin
     *
     * @param string $email
     * @param string $password
     * @return bool
     */
    public static function loginAdmin($email, $password) {
        $db = Database::getInstance();

        $user = $db->select('users', ['email' => $email])->single();

        if (!$user) {
            return false;
        }

        if (!password_verify($password, $user['password_hash'])) {
            return false;
        }

        // Check if user is admin
        $admin = $db->select('admins', ['user_id' => $user['id']])->single();

        if (!$admin || !$admin['is_active']) {
            return false;
        }

        // Set session
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_email'] = $user['email'];
        $_SESSION['user_name'] = $user['name'];
        $_SESSION['user_type'] = 'admin';
        $_SESSION['admin_id'] = $admin['id'];
        $_SESSION['admin_role'] = $admin['role_id'];
        $_SESSION['logged_in_at'] = time();

        self::$user = $user;
        self::$isGuest = false;

        // Update last login
        $db->update('admins', ['last_login' => date('Y-m-d H:i:s')], ['id' => $admin['id']]);

        return true;
    }

    /**
     * Logout user
     */
    public static function logout() {
        session_destroy();
        self::$user = null;
        self::$isGuest = true;
    }

    /**
     * Check if user is authenticated
     */
    public static function check() {
        if (self::$isGuest && !isset($_SESSION['user_id'])) {
            return false;
        }

        if (isset($_SESSION['logged_in_at'])) {
            $elapsed = time() - $_SESSION['logged_in_at'];
            if ($elapsed > (SESSION_LIFETIME * 60)) {
                self::logout();
                return false;
            }
        }

        self::$isGuest = false;
        return true;
    }

    /**
     * Get current user
     */
    public static function user() {
        if (self::$user === null && self::check()) {
            $db = Database::getInstance();
            self::$user = $db->select('users', ['id' => $_SESSION['user_id']])->single();
        }

        return self::$user;
    }

    /**
     * Get user ID
     */
    public static function userId() {
        return $_SESSION['user_id'] ?? null;
    }

    /**
     * Check if user is guest
     */
    public static function isGuest() {
        return !self::check();
    }

    /**
     * Check if user is admin
     */
    public static function isAdmin() {
        return self::check() && ($_SESSION['user_type'] ?? null) === 'admin';
    }

    /**
     * Check if user is customer
     */
    public static function isCustomer() {
        return self::check() && ($_SESSION['user_type'] ?? null) === 'customer';
    }

    /**
     * Get admin ID
     */
    public static function adminId() {
        return $_SESSION['admin_id'] ?? null;
    }

    /**
     * Update password
     */
    public static function updatePassword($userId, $newPassword) {
        $db = Database::getInstance();

        $passwordHash = password_hash($newPassword, PASSWORD_BCRYPT);

        $db->update('users', ['password_hash' => $passwordHash], ['id' => $userId]);

        return true;
    }

    /**
     * Check password
     */
    public static function checkPassword($userId, $password) {
        $db = Database::getInstance();

        $user = $db->select('users', ['id' => $userId])->single();

        if (!$user) {
            return false;
        }

        return password_verify($password, $user['password_hash']);
    }

    /**
     * Create password reset token
     */
    public static function createResetToken($email) {
        $db = Database::getInstance();

        $user = $db->select('users', ['email' => $email])->single();

        if (!$user) {
            return null;
        }

        $token = bin2hex(random_bytes(32));
        $expiresAt = date('Y-m-d H:i:s', strtotime('+1 hour'));

        $_SESSION['reset_token_' . $user['id']] = [
            'token' => $token,
            'expires_at' => $expiresAt
        ];

        return $token;
    }

    /**
     * Verify reset token
     */
    public static function verifyResetToken($userId, $token) {
        $key = 'reset_token_' . $userId;

        if (!isset($_SESSION[$key])) {
            return false;
        }

        $data = $_SESSION[$key];

        if ($data['token'] !== $token || strtotime($data['expires_at']) < time()) {
            unset($_SESSION[$key]);
            return false;
        }

        return true;
    }

    /**
     * Reset password with token
     */
    public static function resetPassword($userId, $token, $newPassword) {
        if (!self::verifyResetToken($userId, $token)) {
            return false;
        }

        self::updatePassword($userId, $newPassword);

        unset($_SESSION['reset_token_' . $userId]);

        return true;
    }
}
