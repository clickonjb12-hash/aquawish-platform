<?php
/**
 * Customer Authentication Controller
 * Handles customer registration, login, and authentication
 */

class AuthController extends Controller {
    /**
     * Show registration form
     */
    public function showRegister() {
        if (Auth::check()) {
            return $this->redirect(baseUrl('/'));
        }

        $csrf = $this->generateCsrfToken();
        $content = $this->render('customer/auth/register', [
            'csrf' => $csrf,
            'errors' => []
        ]);

        echo $this->view('customer/auth/register', [
            'pageTitle' => 'Register',
            'csrf' => $csrf,
            'errors' => []
        ], 'app');
    }

    /**
     * Handle registration
     */
    public function register() {
        if (!$this->isPost()) {
            return $this->showRegister();
        }

        // Validate CSRF
        if (!$this->validateCsrf()) {
            return $this->json(['error' => 'CSRF token invalid'], 403);
        }

        // Get input
        $data = $this->getAllParams();

        // Validate input
        $validator = Validator::make($data)->rules([
            'name' => 'required|min:3|max:255',
            'email' => 'required|email|unique:users,email',
            'phone' => 'phone',
            'whatsapp_number' => 'required|phone|unique:users,whatsapp_number',
            'password' => 'required|min:8|confirmed',
            'password_confirmation' => 'required',
        ]);

        if (!$validator->validate()) {
            $this->flashMessage('Registration failed. Please check the errors.', 'error');

            return $this->view('customer/auth/register', [
                'pageTitle' => 'Register',
                'errors' => $validator->errors()
            ], 'app');
        }

        // Create user
        $userId = Auth::register([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => $data['password'],
            'whatsapp_number' => $data['whatsapp_number'],
            'phone' => $data['phone'] ?? null
        ]);

        if (!$userId) {
            $this->flashMessage('Registration failed. Please try again.', 'error');
            return $this->showRegister();
        }

        // Auto-login user
        Auth::login($data['email'], $data['password']);

        $this->flashMessage('Registration successful! Welcome to AquaWish.', 'success');
        return $this->redirect(baseUrl('/'));
    }

    /**
     * Show login form
     */
    public function showLogin() {
        if (Auth::check()) {
            return $this->redirect(baseUrl('/'));
        }

        $csrf = $this->generateCsrfToken();

        echo $this->view('customer/auth/login', [
            'pageTitle' => 'Login',
            'csrf' => $csrf,
            'errors' => []
        ], 'app');
    }

    /**
     * Handle login
     */
    public function login() {
        if (!$this->isPost()) {
            return $this->showLogin();
        }

        // Validate CSRF
        if (!$this->validateCsrf()) {
            return $this->json(['error' => 'CSRF token invalid'], 403);
        }

        $email = $this->getParam('email');
        $password = $this->getParam('password');

        // Validate input
        $validator = Validator::make([
            'email' => $email,
            'password' => $password
        ])->rules([
            'email' => 'required|email',
            'password' => 'required'
        ]);

        if (!$validator->validate()) {
            $this->flashMessage('Email and password are required.', 'error');

            return $this->view('customer/auth/login', [
                'pageTitle' => 'Login',
                'errors' => $validator->errors()
            ], 'app');
        }

        // Attempt login
        if (!Auth::login($email, $password)) {
            $this->flashMessage('Invalid email or password.', 'error');

            return $this->view('customer/auth/login', [
                'pageTitle' => 'Login',
                'errors' => ['login' => ['Invalid email or password.']]
            ], 'app');
        }

        $this->flashMessage('Logged in successfully!', 'success');
        return $this->redirect(baseUrl('/account'));
    }

    /**
     * Handle logout
     */
    public function logout() {
        Auth::logout();
        $this->flashMessage('Logged out successfully.', 'success');
        return $this->redirect(baseUrl('/'));
    }

    /**
     * Show forgot password form
     */
    public function showForgot() {
        $csrf = $this->generateCsrfToken();

        echo $this->view('customer/auth/forgot', [
            'pageTitle' => 'Forgot Password',
            'csrf' => $csrf
        ], 'app');
    }

    /**
     * Process password reset
     */
    public function processForgot() {
        if (!$this->isPost()) {
            return $this->showForgot();
        }

        $email = $this->getParam('email');

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $this->flashMessage('Please enter a valid email address.', 'error');
            return $this->showForgot();
        }

        $user = User::findByEmail($email);

        if (!$user) {
            // Don't reveal if email exists
            $this->flashMessage('If that email exists in our system, you will receive password reset instructions.', 'success');
            return $this->redirect(baseUrl('/login'));
        }

        // Create reset token
        $token = Auth::createResetToken($email);

        // Send email (would be implemented with email service)
        // For now, just show success
        $this->flashMessage('Check your email for password reset instructions.', 'success');
        return $this->redirect(baseUrl('/login'));
    }
}
