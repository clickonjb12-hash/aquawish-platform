<?php
/**
 * Draft Model
 * Handles draft save data operations
 */

class Draft extends Model {
    protected $table = 'drafts';
    protected $fillable = [
        'user_id',
        'order_id',
        'template_id',
        'name',
        'canvas_data'
    ];

    /**
     * Get user
     */
    public function user() {
        return $this->db->select('users', ['id' => $this->user_id])->single();
    }

    /**
     * Get template
     */
    public function template() {
        if (!$this->template_id) {
            return null;
        }

        return $this->db->select('templates', ['id' => $this->template_id])->single();
    }

    /**
     * Get order
     */
    public function order() {
        if (!$this->order_id) {
            return null;
        }

        return $this->db->select('orders', ['id' => $this->order_id])->single();
    }

    /**
     * Get canvas data
     */
    public function getCanvasData() {
        if ($this->canvas_data) {
            return json_decode($this->canvas_data, true);
        }

        return [];
    }

    /**
     * Set canvas data
     */
    public function setCanvasData($data) {
        $this->canvas_data = json_encode($data);

        return $this;
    }

    /**
     * Auto save draft
     */
    public function autoSave($canvasData) {
        $this->canvas_data = json_encode($canvasData);
        $this->auto_save_count = ($this->auto_save_count ?? 0) + 1;
        $this->last_saved_at = date('Y-m-d H:i:s');

        $this->save();

        return $this;
    }

    /**
     * Get drafts for user
     */
    public static function forUser($userId) {
        return self::where('user_id', $userId);
    }

    /**
     * Get draft for order
     */
    public static function forOrder($orderId) {
        return self::findWhere('order_id', $orderId);
    }

    /**
     * Get draft by name for user
     */
    public static function findByNameForUser($name, $userId) {
        $db = Database::getInstance();

        $result = $db->select('drafts', ['name' => $name, 'user_id' => $userId])->single();

        if ($result) {
            $instance = new self();
            $instance->attributes = $result;
            $instance->original = $result;
            return $instance;
        }

        return null;
    }

    /**
     * Create new draft
     */
    public static function create($data) {
        $draft = new self();

        if (isset($data['canvas_data']) && is_array($data['canvas_data'])) {
            $data['canvas_data'] = json_encode($data['canvas_data']);
        }

        $draft->fill($data);
        $draft->auto_save_count = 0;
        $draft->last_saved_at = date('Y-m-d H:i:s');

        $draft->save();

        return $draft;
    }

    /**
     * Get recent drafts
     */
    public static function recent($limit = 10) {
        $db = Database::getInstance();

        $results = $db->select('drafts', [], ['updated_at' => 'DESC'], $limit)->getAll();

        $collection = [];
        foreach ($results as $result) {
            $instance = new self();
            $instance->attributes = $result;
            $instance->original = $result;
            $collection[] = $instance;
        }

        return $collection;
    }
}
