<?php
/**
 * Base Model Class
 * Provides database interaction methods for all models
 */

abstract class Model {
    protected $db;
    protected $table = '';
    protected $fillable = [];
    protected $attributes = [];
    protected $original = [];

    /**
     * Constructor
     */
    public function __construct() {
        $this->db = Database::getInstance();
    }

    /**
     * Find by ID
     */
    public static function find($id) {
        $model = new static();
        $result = $model->db->select($model->table, ['id' => $id])->single();

        if ($result) {
            $instance = new static();
            $instance->attributes = $result;
            $instance->original = $result;
            return $instance;
        }

        return null;
    }

    /**
     * Find all
     */
    public static function all() {
        $model = new static();
        $results = $model->db->select($model->table)->getAll();

        $collection = [];
        foreach ($results as $result) {
            $instance = new static();
            $instance->attributes = $result;
            $instance->original = $result;
            $collection[] = $instance;
        }

        return $collection;
    }

    /**
     * Get where conditions
     */
    public static function where($column, $value = null, $operator = '=') {
        // Support multiple conditions
        if (is_array($column)) {
            $conditions = $column;
        } else {
            $conditions = [$column => $value];
        }

        $model = new static();
        $results = $model->db->select($model->table, $conditions)->getAll();

        $collection = [];
        foreach ($results as $result) {
            $instance = new static();
            $instance->attributes = $result;
            $instance->original = $result;
            $collection[] = $instance;
        }

        return $collection;
    }

    /**
     * Get single record with conditions
     */
    public static function findWhere($column, $value) {
        $model = new static();
        $result = $model->db->select($model->table, [$column => $value])->single();

        if ($result) {
            $instance = new static();
            $instance->attributes = $result;
            $instance->original = $result;
            return $instance;
        }

        return null;
    }

    /**
     * Save model
     */
    public function save() {
        if (isset($this->attributes['id']) && $this->attributes['id'] != null) {
            // Update existing record
            $changes = [];
            foreach ($this->attributes as $key => $value) {
                if (!isset($this->original[$key]) || $this->original[$key] !== $value) {
                    if ($key !== 'id') {
                        $changes[$key] = $value;
                    }
                }
            }

            if (!empty($changes)) {
                $changes['updated_at'] = date('Y-m-d H:i:s');
                $this->db->update($this->table, $changes, ['id' => $this->attributes['id']]);
            }

            return true;
        } else {
            // Insert new record
            $data = [];
            foreach ($this->fillable as $field) {
                if (isset($this->attributes[$field])) {
                    $data[$field] = $this->attributes[$field];
                }
            }

            $data['created_at'] = date('Y-m-d H:i:s');
            $data['updated_at'] = date('Y-m-d H:i:s');

            $this->db->insert($this->table, $data);
            $this->attributes['id'] = $this->db->lastInsertId();

            return true;
        }
    }

    /**
     * Delete model
     */
    public function delete() {
        if (!isset($this->attributes['id'])) {
            return false;
        }

        return $this->db->delete($this->table, ['id' => $this->attributes['id']]) ? true : false;
    }

    /**
     * Get attribute
     */
    public function __get($name) {
        return $this->attributes[$name] ?? null;
    }

    /**
     * Set attribute
     */
    public function __set($name, $value) {
        $this->attributes[$name] = $value;
    }

    /**
     * Check if attribute exists
     */
    public function __isset($name) {
        return isset($this->attributes[$name]);
    }

    /**
     * Convert model to array
     */
    public function toArray() {
        return $this->attributes;
    }

    /**
     * Convert model to JSON
     */
    public function toJson() {
        return json_encode($this->attributes);
    }

    /**
     * Fill model with attributes
     */
    public function fill($data) {
        foreach ($data as $key => $value) {
            if (in_array($key, $this->fillable)) {
                $this->attributes[$key] = $value;
            }
        }
        return $this;
    }

    /**
     * Get fillable attributes
     */
    public function getFillable() {
        return $this->fillable;
    }

    /**
     * Execute raw query
     */
    public function query($sql, $params = []) {
        return $this->db->raw($sql, $params);
    }

    /**
     * Get all results as JSON response
     */
    public static function apiAll() {
        return json_encode(self::all());
    }

    /**
     * Get paginated results
     */
    public static function paginate($page = 1, $perPage = ITEMS_PER_PAGE) {
        $model = new static();
        $offset = ($page - 1) * $perPage;

        $total = count($model->db->select($model->table)->getAll());
        $results = $model->db->select($model->table, [], [], $perPage, $offset)->getAll();

        $collection = [];
        foreach ($results as $result) {
            $instance = new static();
            $instance->attributes = $result;
            $instance->original = $result;
            $collection[] = $instance;
        }

        return [
            'data' => $collection,
            'current_page' => $page,
            'per_page' => $perPage,
            'total' => $total,
            'total_pages' => ceil($total / $perPage)
        ];
    }
}
