<?php
/**
 * User Model
 * Handles user data operations
 */

class User extends Model {
    protected $table = 'users';
    protected $fillable = [
        'name',
        'email',
        'password_hash',
        'whatsapp_number',
        'phone',
        'profile_image',
        'email_verified',
        'email_verified_at'
    ];

    /**
     * Get all customer orders
     */
    public function orders() {
        return $this->db->select('orders', ['user_id' => $this->id])->getAll();
    }

    /**
     * Get all customer drafts
     */
    public function drafts() {
        return $this->db->select('drafts', ['user_id' => $this->id])->getAll();
    }

    /**
     * Get all customer notifications
     */
    public function notifications() {
        return $this->db->select('notifications', ['user_id' => $this->id])->getAll();
    }

    /**
     * Get unread notifications count
     */
    public function unreadNotificationsCount() {
        $result = $this->db->raw(
            'SELECT COUNT(*) as count FROM notifications WHERE user_id = ? AND is_read = 0',
            [$this->id]
        )->single();

        return $result['count'] ?? 0;
    }

    /**
     * Verify email
     */
    public function verifyEmail() {
        $this->email_verified = true;
        $this->email_verified_at = date('Y-m-d H:i:s');
        return $this->save();
    }

    /**
     * Is email verified
     */
    public function isEmailVerified() {
        return $this->email_verified == true;
    }

    /**
     * Update profile
     */
    public function updateProfile($data) {
        foreach ($data as $key => $value) {
            if (in_array($key, $this->fillable) && $key !== 'password_hash') {
                $this->$key = $value;
            }
        }

        return $this->save();
    }

    /**
     * Change password
     */
    public function changePassword($currentPassword, $newPassword) {
        // Verify current password
        if (!password_verify($currentPassword, $this->password_hash)) {
            return false;
        }

        $this->password_hash = password_hash($newPassword, PASSWORD_BCRYPT);

        return $this->save();
    }

    /**
     * Check if is admin
     */
    public function isAdmin() {
        $admin = $this->db->select('admins', ['user_id' => $this->id])->single();

        return $admin !== false && $admin['is_active'];
    }

    /**
     * Get admin data
     */
    public function admin() {
        return $this->db->select('admins', ['user_id' => $this->id])->single();
    }

    /**
     * Get admin role
     */
    public function adminRole() {
        $admin = $this->admin();

        if (!$admin) {
            return null;
        }

        return $this->db->select('roles', ['id' => $admin['role_id']])->single();
    }

    /**
     * Find by email
     */
    public static function findByEmail($email) {
        return self::findWhere('email', $email);
    }

    /**
     * Find by phone
     */
    public static function findByPhone($phone) {
        return self::findWhere('whatsapp_number', $phone);
    }

    /**
     * Create new user
     */
    public static function create($data) {
        $user = new self();

        $user->fill($data);
        $user->password_hash = password_hash($data['password'] ?? '', PASSWORD_BCRYPT);

        $user->save();

        return $user;
    }
}
