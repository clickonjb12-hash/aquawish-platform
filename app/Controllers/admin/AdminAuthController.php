<?php
/**
 * Admin Authentication Controller
 * Handles admin login and authentication
 */

class AdminAuthController extends Controller {
    /**
     * Show admin login form
     */
    public function showLogin() {
        if (Auth::isAdmin()) {
            return $this->redirect(baseUrl('/admin/dashboard'));
        }

        $csrf = $this->generateCsrfToken();

        require APP_PATH . '/Views/admin/auth/login.php';
    }

    /**
     * Handle admin login
     */
    public function login() {
        if (!$this->isPost()) {
            return $this->showLogin();
        }

        // Validate CSRF
        if (!$this->validateCsrf()) {
            $this->setStatusCode(403);
            $this->json(['error' => 'CSRF token invalid'], 403);
        }

        $email = $this->getParam('email');
        $password = $this->getParam('password');

        // Validate input
        if (empty($email) || empty($password)) {
            $this->flashMessage('Email and password are required.', 'error');
            return $this->showLogin();
        }

        // Attempt admin login
        if (!Auth::loginAdmin($email, $password)) {
            $this->flashMessage('Invalid email or password.', 'error');

            // Add attempt logging (rate limiting)
            logMessage("Failed admin login attempt: $email from " . $_SERVER['REMOTE_ADDR']);

            return $this->showLogin();
        }

        // Log successful login
        logMessage("Admin login successful: $email");

        $this->flashMessage('Logged in successfully!', 'success');
        return $this->redirect(baseUrl('/admin/dashboard'));
    }

    /**
     * Handle admin logout
     */
    public function logout() {
        $adminEmail = Auth::user()['email'] ?? 'unknown';
        Auth::logout();

        logMessage("Admin logout: $adminEmail");

        $this->flashMessage('Logged out successfully.', 'success');
        return $this->redirect(baseUrl('/admin/login'));
    }
}
