<?php
/**
 * Order Model
 * Handles order data operations
 */

class Order extends Model {
    protected $table = 'orders';
    protected $fillable = [
        'user_id',
        'order_number',
        'event_type',
        'event_date',
        'delivery_date',
        'location',
        'status',
        'assigned_designer_id',
        'total_price',
        'payment_status',
        'notes'
    ];

    /**
     * Get customer
     */
    public function customer() {
        return $this->db->select('users', ['id' => $this->user_id])->single();
    }

    /**
     * Get assigned designer
     */
    public function designer() {
        if (!$this->assigned_designer_id) {
            return null;
        }

        $admin = $this->db->select('admins', ['id' => $this->assigned_designer_id])->single();

        if (!$admin) {
            return null;
        }

        return $this->db->select('users', ['id' => $admin['user_id']])->single();
    }

    /**
     * Get order items
     */
    public function items() {
        return $this->db->select('order_items', ['order_id' => $this->id])->getAll();
    }

    /**
     * Get order details
     */
    public function details() {
        return $this->db->select('order_details', ['order_id' => $this->id])->single();
    }

    /**
     * Get order media
     */
    public function media() {
        return $this->db->select('media', ['order_id' => $this->id])->getAll();
    }

    /**
     * Get design files
     */
    public function designFiles() {
        return $this->db->select('design_files', ['order_id' => $this->id])->getAll();
    }

    /**
     * Get status logs
     */
    public function statusLogs() {
        return $this->db->select('order_status_logs', ['order_id' => $this->id], ['created_at' => 'ASC'])->getAll();
    }

    /**
     * Update status
     */
    public function updateStatus($newStatus, $adminId = null, $note = '') {
        $oldStatus = $this->status;

        // Update order status
        $this->status = $newStatus;
        $this->save();

        // Log status change
        $logData = [
            'order_id' => $this->id,
            'old_status' => $oldStatus,
            'new_status' => $newStatus,
            'changed_by_id' => $adminId,
            'note' => $note
        ];

        $this->db->insert('order_status_logs', $logData);

        // Create notification
        $notificationData = [
            'user_id' => $this->user_id,
            'type' => 'status_update',
            'title' => 'Order Status Updated',
            'message' => 'Your order #' . $this->order_number . ' status is now: ' . ORDER_STATUSES[$newStatus],
            'related_order_id' => $this->id
        ];

        $this->db->insert('notifications', $notificationData);

        return true;
    }

    /**
     * Assign designer
     */
    public function assignDesigner($adminId) {
        $this->assigned_designer_id = $adminId;

        return $this->save();
    }

    /**
     * Add item
     */
    public function addItem($bottleSize, $quantity, $unitPrice) {
        $itemData = [
            'order_id' => $this->id,
            'bottle_size' => $bottleSize,
            'quantity' => $quantity,
            'unit_price' => $unitPrice,
            'subtotal' => $quantity * $unitPrice
        ];

        $this->db->insert('order_items', $itemData);

        // Update total price
        $this->recalculateTotal();

        return $this->db->lastInsertId();
    }

    /**
     * Add details
     */
    public function addDetails($data) {
        $data['order_id'] = $this->id;

        $this->db->insert('order_details', $data);

        return $this->db->lastInsertId();
    }

    /**
     * Recalculate total price
     */
    public function recalculateTotal() {
        $result = $this->db->raw(
            'SELECT SUM(subtotal) as total FROM order_items WHERE order_id = ?',
            [$this->id]
        )->single();

        $this->total_price = $result['total'] ?? 0;

        $this->db->update($this->table, ['total_price' => $this->total_price], ['id' => $this->id]);

        return $this->total_price;
    }

    /**
     * Add media file
     */
    public function addMedia($type, $filePath, $fileName, $fileSize, $mimeType, $uploadedById) {
        $mediaData = [
            'order_id' => $this->id,
            'type' => $type,
            'file_path' => $filePath,
            'file_name' => $fileName,
            'file_size' => $fileSize,
            'mime_type' => $mimeType,
            'uploaded_by_id' => $uploadedById
        ];

        $this->db->insert('media', $mediaData);

        return $this->db->lastInsertId();
    }

    /**
     * Add design file
     */
    public function addDesignFile($fileType, $filePath, $fileName, $fileSize, $uploadedById) {
        $fileData = [
            'order_id' => $this->id,
            'file_type' => $fileType,
            'file_path' => $filePath,
            'file_name' => $fileName,
            'file_size' => $fileSize,
            'uploaded_by_id' => $uploadedById
        ];

        $this->db->insert('design_files', $fileData);

        return $this->db->lastInsertId();
    }

    /**
     * Get pending orders
     */
    public static function pending() {
        $statuses = ['new', 'pending_review', 'under_review'];

        $orders = [];
        foreach ($statuses as $status) {
            $results = self::where('status', $status);
            $orders = array_merge($orders, $results);
        }

        return $orders;
    }

    /**
     * Get completed orders
     */
    public static function completed() {
        return self::where('status', 'completed');
    }

    /**
     * Generate unique order number
     */
    public static function generateOrderNumber() {
        do {
            $orderNumber = '#' . date('Ym') . rand(10000, 99999);
            $exists = self::findWhere('order_number', $orderNumber);
        } while ($exists !== null);

        return $orderNumber;
    }

    /**
     * Create new order
     */
    public static function create($data) {
        $order = new self();

        $data['order_number'] = self::generateOrderNumber();
        $data['status'] = 'new';

        $order->fill($data);
        $order->save();

        return $order;
    }
}
