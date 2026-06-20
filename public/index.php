<?php
/**
 * AquaWish Platform - Main Entry Point
 * All requests are routed through this file
 */

// Define base path
define('BASE_PATH_ROOT', dirname(__DIR__));

// Error handling
error_reporting(E_ALL);
ini_set('display_errors', 0);
ini_set('log_errors', 1);
ini_set('error_log', BASE_PATH_ROOT . '/storage/logs/errors.log');

// Load configuration
require_once BASE_PATH_ROOT . '/config/constants.php';
require_once BASE_PATH_ROOT . '/config/config.php';

// Load core classes
require_once APP_PATH . '/Core/Database.php';
require_once APP_PATH . '/Core/Router.php';
require_once APP_PATH . '/Core/Model.php';
require_once APP_PATH . '/Core/Controller.php';
require_once APP_PATH . '/Core/Auth.php';
require_once APP_PATH . '/Core/Validator.php';
require_once APP_PATH . '/Core/Session.php';

// Load helpers
require_once APP_PATH . '/Helpers/functions.php';

// Initialize configuration
Config::load();

// Initialize session
Session::start();

// Create database connection (will be used by models)
$db = Database::getInstance();

// Create router
$router = new Router();

// Load routes
require_once BASE_PATH_ROOT . '/routes/web.php';

// Dispatch request
$router->dispatch();
