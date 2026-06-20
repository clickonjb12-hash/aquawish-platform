<?php
/**
 * Account Controller
 * Handles customer account and profile management
 */

class AccountController extends Controller {
    public function dashboard() {
        if (!Auth::check()) {
            return $this->redirect(baseUrl('/login?redirect=/account'));
        }

        $userId = Auth::userId();
        $db = Database::getInstance();

        $user = User::find($userId);
        $orders = Order::where(['user_id' => $userId]);
        $recentOrders = $db->select('orders', ['user_id' => $userId], ['created_at' => 'DESC'], 5)->getAll();

        $statistics = [
            'total_orders' => count($orders),
            'pending_orders' => count($db->select('orders', ['user_id' => $userId, 'status' => 'new'])->getAll()),
            'completed_orders' => count($db->select('orders', ['user_id' => $userId, 'status' => 'completed'])->getAll()),
            'total_spent' => 0
        ];

        // Calculate total spent
        $result = $db->raw(
            'SELECT SUM(total_price) as total FROM orders WHERE user_id = ? AND status = ?',
            [$userId, 'completed']
        )->single();
        $statistics['total_spent'] = $result['total'] ?? 0;

        return $this->view('customer/account/dashboard', [
            'pageTitle' => 'My Dashboard',
            'user' => $user,
            'statistics' => $statistics,
            'recentOrders' => $recentOrders ?? []
        ]);
    }

    public function editProfile() {
        if (!Auth::check()) {
            return $this->redirect(baseUrl('/login'));
        }

        $user = User::find(Auth::userId());

        return $this->view('customer/account/edit-profile', [
            'pageTitle' => 'Edit Profile',
            'user' => $user
        ]);
    }

    public function updateProfile() {
        if (!Auth::check() || !$this->isPost()) {
            return $this->json(['success' => false], 400);
        }

        $userId = Auth::userId();
        $data = $this->getJsonBody() ?? $this->getAllParams();

        $validator = Validator::make($data, [
            'name' => 'required|min:3|max:255',
            'email' => 'required|email|unique:users,email,' . $userId,
            'phone' => 'phone',
            'whatsapp_number' => 'required|phone'
        ]);

        if (!$validator->validate()) {
            return $this->json([
                'success' => false,
                'message' => 'Validation error',
                'errors' => $validator->errors()
            ], 422);
        }

        $user = User::find($userId);
        $user->fill($data)->save();

        return $this->json([
            'success' => true,
            'message' => 'Profile updated successfully'
        ]);
    }

    public function changePassword() {
        if (!Auth::check() || !$this->isPost()) {
            return $this->json(['success' => false], 400);
        }

        $userId = Auth::userId();
        $data = $this->getJsonBody() ?? $this->getAllParams();

        $validator = Validator::make($data, [
            'current_password' => 'required',
            'new_password' => 'required|min:8|confirmed'
        ]);

        if (!$validator->validate()) {
            return $this->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        $user = User::find($userId);

        if (!password_verify($data['current_password'], $user['password_hash'])) {
            return $this->json([
                'success' => false,
                'message' => 'Current password is incorrect'
            ], 400);
        }

        $user->fill(['password_hash' => password_hash($data['new_password'], PASSWORD_BCRYPT)])->save();

        return $this->json([
            'success' => true,
            'message' => 'Password changed successfully'
        ]);
    }

    public function notifications() {
        if (!Auth::check()) {
            return $this->redirect(baseUrl('/login'));
        }

        $userId = Auth::userId();
        $notifications = Notification::forUser($userId);
        if (!is_array($notifications)) {
            $notifications = [];
        }

        return $this->view('customer/account/notifications', [
            'pageTitle' => 'Notifications',
            'notifications' => $notifications
        ]);
    }

    public function markNotificationRead($id) {
        if (!Auth::check() || !$this->isPost()) {
            return $this->json(['success' => false], 400);
        }

        $notification = Notification::find($id);
        if (!$notification || $notification['user_id'] != Auth::userId()) {
            return $this->json(['success' => false], 404);
        }

        $notification->markAsRead();

        return $this->json(['success' => true]);
    }
}
