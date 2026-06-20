<?php
/**
 * Base Controller Class
 * All controllers inherit from this class
 */

abstract class Controller {
    protected $viewPath = '';
    protected $layoutPath = '';
    protected $data = [];

    /**
     * Constructor
     */
    public function __construct() {
        $this->viewPath = APP_PATH . '/Views';
        $this->layoutPath = $this->viewPath . '/Layouts';
    }

    /**
     * Render a view
     */
    protected function render($view, $data = []) {
        $this->data = array_merge($this->data, $data);

        $viewFile = $this->viewPath . '/' . str_replace('.', '/', $view) . '.php';

        if (!file_exists($viewFile)) {
            throw new Exception("View file not found: $viewFile");
        }

        // Extract data for view
        extract($this->data);

        // Start output buffering
        ob_start();
        require $viewFile;
        return ob_get_clean();
    }

    /**
     * Render view with layout
     */
    protected function view($view, $data = [], $layout = 'app') {
        $content = $this->render($view, $data);

        // Load layout
        $layoutFile = $this->layoutPath . '/' . $layout . '.php';

        if (!file_exists($layoutFile)) {
            throw new Exception("Layout file not found: $layoutFile");
        }

        extract($this->data);

        ob_start();
        require $layoutFile;
        return ob_get_clean();
    }

    /**
     * Return JSON response
     */
    protected function json($data = [], $statusCode = 200, $message = '') {
        header('Content-Type: application/json');
        http_response_code($statusCode);

        $response = [
            'success' => $statusCode >= 200 && $statusCode < 300,
            'message' => $message,
            'data' => $data,
            'timestamp' => date('Y-m-d\TH:i:s\Z')
        ];

        echo json_encode($response);
        exit;
    }

    /**
     * Redirect to URL
     */
    protected function redirect($url, $statusCode = 302) {
        header('Location: ' . $url, true, $statusCode);
        exit;
    }

    /**
     * Get request parameter
     */
    protected function getParam($key, $default = null) {
        if ($_SERVER['REQUEST_METHOD'] === 'GET') {
            return $_GET[$key] ?? $default;
        } elseif ($_SERVER['REQUEST_METHOD'] === 'POST') {
            return $_POST[$key] ?? $default;
        }
        return $default;
    }

    /**
     * Get all request parameters
     */
    protected function getAllParams() {
        if ($_SERVER['REQUEST_METHOD'] === 'GET') {
            return $_GET;
        } elseif ($_SERVER['REQUEST_METHOD'] === 'POST') {
            return $_POST;
        }
        return [];
    }

    /**
     * Get JSON request body
     */
    protected function getJsonBody() {
        $input = file_get_contents('php://input');
        return json_decode($input, true);
    }

    /**
     * Check if request is AJAX
     */
    protected function isAjax() {
        return !empty($_SERVER['HTTP_X_REQUESTED_WITH']) &&
               strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest';
    }

    /**
     * Check if request method is POST
     */
    protected function isPost() {
        return $_SERVER['REQUEST_METHOD'] === 'POST';
    }

    /**
     * Check if request method is GET
     */
    protected function isGet() {
        return $_SERVER['REQUEST_METHOD'] === 'GET';
    }

    /**
     * Check if request method is PUT
     */
    protected function isPut() {
        return $_SERVER['REQUEST_METHOD'] === 'PUT';
    }

    /**
     * Check if request method is DELETE
     */
    protected function isDelete() {
        return $_SERVER['REQUEST_METHOD'] === 'DELETE';
    }

    /**
     * Set HTTP header
     */
    protected function setHeader($header, $value) {
        header($header . ': ' . $value);
    }

    /**
     * Set HTTP status code
     */
    protected function setStatusCode($code) {
        http_response_code($code);
    }

    /**
     * Get uploaded file
     */
    protected function getFile($key) {
        return $_FILES[$key] ?? null;
    }

    /**
     * Get all uploaded files
     */
    protected function getAllFiles() {
        return $_FILES;
    }

    /**
     * Validate CSRF token
     */
    protected function validateCsrf($token = null) {
        if ($token === null) {
            $token = $this->getParam(CSRF_TOKEN_NAME);
        }

        if (!isset($_SESSION[CSRF_TOKEN_NAME]) || $_SESSION[CSRF_TOKEN_NAME] !== $token) {
            return false;
        }

        return true;
    }

    /**
     * Generate CSRF token
     */
    protected function generateCsrfToken() {
        if (!isset($_SESSION[CSRF_TOKEN_NAME])) {
            $_SESSION[CSRF_TOKEN_NAME] = bin2hex(random_bytes(32));
        }
        return $_SESSION[CSRF_TOKEN_NAME];
    }

    /**
     * Get CSRF token
     */
    protected function getCsrfToken() {
        return $_SESSION[CSRF_TOKEN_NAME] ?? '';
    }

    /**
     * Set view data
     */
    protected function setData($key, $value = null) {
        if (is_array($key)) {
            $this->data = array_merge($this->data, $key);
        } else {
            $this->data[$key] = $value;
        }
    }

    /**
     * Flash message
     */
    protected function flashMessage($message, $type = 'info') {
        $_SESSION['flash_message'] = $message;
        $_SESSION['flash_type'] = $type;
    }

    /**
     * Get flash message
     */
    protected function getFlashMessage() {
        $message = $_SESSION['flash_message'] ?? null;
        unset($_SESSION['flash_message']);
        return $message;
    }

    /**
     * Get flash message type
     */
    protected function getFlashType() {
        $type = $_SESSION['flash_type'] ?? 'info';
        unset($_SESSION['flash_type']);
        return $type;
    }

    /**
     * Check authentication
     */
    protected function auth() {
        return Auth::user();
    }

    /**
     * Check if authenticated
     */
    protected function isAuthenticated() {
        return Auth::check();
    }

    /**
     * Abort with error
     */
    protected function abort($code, $message = '') {
        http_response_code($code);
        echo "<h1>Error $code</h1>";
        if ($message) {
            echo "<p>$message</p>";
        }
        exit;
    }
}
