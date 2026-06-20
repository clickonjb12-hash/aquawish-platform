<?php
/**
 * Configuration Loader
 * Loads environment variables from .env file
 */

class Config {
    private static $config = [];
    private static $loaded = false;

    /**
     * Load environment variables from .env file
     */
    public static function load() {
        if (self::$loaded) {
            return;
        }

        $envFile = dirname(__DIR__) . '/.env';

        if (!file_exists($envFile)) {
            throw new Exception(".env file not found at: $envFile");
        }

        $lines = file($envFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);

        foreach ($lines as $line) {
            if (strpos(trim($line), '#') === 0) {
                continue; // Skip comments
            }

            if (strpos($line, '=') === false) {
                continue; // Skip lines without =
            }

            list($key, $value) = explode('=', $line, 2);
            $key = trim($key);
            $value = trim($value);

            // Remove quotes if present
            if (in_array($value[0] ?? null, ['"', "'"])) {
                $value = substr($value, 1, -1);
            }

            self::$config[$key] = $value;
            putenv("$key=$value");
        }

        self::$loaded = true;
    }

    /**
     * Get a configuration value
     *
     * @param string $key Configuration key
     * @param mixed $default Default value if key not found
     * @return mixed
     */
    public static function get($key, $default = null) {
        if (!self::$loaded) {
            self::load();
        }

        return self::$config[$key] ?? $default;
    }

    /**
     * Set a configuration value
     *
     * @param string $key
     * @param mixed $value
     */
    public static function set($key, $value) {
        self::$config[$key] = $value;
    }

    /**
     * Check if a key exists
     *
     * @param string $key
     * @return bool
     */
    public static function has($key) {
        if (!self::$loaded) {
            self::load();
        }

        return isset(self::$config[$key]);
    }

    /**
     * Get all configuration
     *
     * @return array
     */
    public static function all() {
        if (!self::$loaded) {
            self::load();
        }

        return self::$config;
    }
}
