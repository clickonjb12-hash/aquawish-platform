<?php
/**
 * Notification Model
 */

class Notification extends Model {
    protected static $table = 'notifications';

    protected $fillable = [
        'user_id',
        'type',
        'title',
        'message',
        'is_read',
        'related_order_id',
        'read_at'
    ];

    public function user() {
        return $this->belongsTo('User', 'user_id', 'id');
    }

    public function order() {
        return $this->belongsTo('Order', 'related_order_id', 'id');
    }

    public function markAsRead() {
        return $this->update([
            'is_read' => true,
            'read_at' => date('Y-m-d H:i:s')
        ]);
    }

    public function markAsUnread() {
        return $this->update([
            'is_read' => false,
            'read_at' => null
        ]);
    }

    public static function unread($userId) {
        $db = Database::getInstance();
        return $db->select(static::$table, ['user_id' => $userId, 'is_read' => false])->getAll();
    }

    public static function forUser($userId) {
        $db = Database::getInstance();
        return $db->select(static::$table, ['user_id' => $userId], ['created_at' => 'DESC'])->getAll();
    }

    public static function create($data) {
        $db = Database::getInstance();
        $data['created_at'] = date('Y-m-d H:i:s');

        $id = $db->insert(static::$table, $data);
        return static::find($id);
    }
}
