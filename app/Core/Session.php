<?php
/**
 * Session Manager
 * Handles session initialization and management
 */

class Session {
    private static $initialized = false;

    /**
     * Initialize session
     */
    public static function start() {
        if (self::$initialized) {
            return;
        }

        // Set session configuration
        ini_set('session.use_strict_mode', 1);
        ini_set('session.use_only_cookies', 1);

        $options = [
            'lifetime' => SESSION_LIFETIME * 60,
            'path' => '/',
            'domain' => parse_url(BASE_URL, PHP_URL_HOST),
            'secure' => SESSION_SECURE,
            'httponly' => SESSION_HTTPONLY,
            'samesite' => SESSION_SAMESITE
        ];

        session_set_cookie_params($options);

        // Start session
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        self::$initialized = true;

        // Regenerate session ID periodically
        if (!isset($_SESSION['created'])) {
            $_SESSION['created'] = time();
        } elseif (time() - $_SESSION['created'] > 3600) {
            session_regenerate_id(true);
            $_SESSION['created'] = time();
        }
    }

    /**
     * Get session value
     */
    public static function get($key, $default = null) {
        return $_SESSION[$key] ?? $default;
    }

    /**
     * Set session value
     */
    public static function set($key, $value) {
        $_SESSION[$key] = $value;
    }

    /**
     * Check if key exists
     */
    public static function has($key) {
        return isset($_SESSION[$key]);
    }

    /**
     * Delete session value
     */
    public static function delete($key) {
        unset($_SESSION[$key]);
    }

    /**
     * Flush all session data
     */
    public static function flush() {
        $_SESSION = [];
    }

    /**
     * Destroy session
     */
    public static function destroy() {
        session_destroy();
        self::$initialized = false;
    }

    /**
     * Flash data
     */
    public static function flash($key, $value = null) {
        if ($value === null) {
            $data = self::get('_flash', []);
            $value = $data[$key] ?? null;
            unset($data[$key]);
            self::set('_flash', $data);
            return $value;
        } else {
            $data = self::get('_flash', []);
            $data[$key] = $value;
            self::set('_flash', $data);
        }
    }

    /**
     * Check if session is active
     */
    public static function isActive() {
        return session_status() === PHP_SESSION_ACTIVE;
    }

    /**
     * Get session ID
     */
    public static function getId() {
        return session_id();
    }

    /**
     * Get all session data
     */
    public static function all() {
        return $_SESSION;
    }
}
