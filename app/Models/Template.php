<?php
/**
 * Template Model
 * Handles template data operations
 */

class Template extends Model {
    protected $table = 'templates';
    protected $fillable = [
        'name',
        'category',
        'description',
        'image_url',
        'thumbnail_url',
        'json_config',
        'is_active'
    ];

    /**
     * Get by category
     */
    public static function byCategory($category) {
        return self::where('category', $category);
    }

    /**
     * Get active templates
     */
    public static function active() {
        return self::where('is_active', 1);
    }

    /**
     * Get active by category
     */
    public static function activeBycategory($category) {
        $db = Database::getInstance();

        $results = $db->select('templates', [
            'category' => $category,
            'is_active' => 1
        ])->getAll();

        $collection = [];
        foreach ($results as $result) {
            $instance = new self();
            $instance->attributes = $result;
            $instance->original = $result;
            $collection[] = $instance;
        }

        return $collection;
    }

    /**
     * Increment usage count
     */
    public function incrementUsage() {
        $newCount = ($this->usage_count ?? 0) + 1;

        $this->db->update($this->table, ['usage_count' => $newCount], ['id' => $this->id]);

        $this->usage_count = $newCount;

        return $this;
    }

    /**
     * Get Fabric.js config
     */
    public function getConfig() {
        if ($this->json_config) {
            return json_decode($this->json_config, true);
        }

        return [];
    }

    /**
     * Set Fabric.js config
     */
    public function setConfig($config) {
        $this->json_config = json_encode($config);

        return $this;
    }

    /**
     * Duplicate template
     */
    public function duplicate($newName = null) {
        $newTemplate = new self();

        $newTemplate->name = $newName ?? $this->name . ' (Copy)';
        $newTemplate->category = $this->category;
        $newTemplate->description = $this->description;
        $newTemplate->image_url = $this->image_url;
        $newTemplate->thumbnail_url = $this->thumbnail_url;
        $newTemplate->json_config = $this->json_config;
        $newTemplate->is_active = $this->is_active;

        $newTemplate->save();

        return $newTemplate;
    }

    /**
     * Get most used templates
     */
    public static function mostUsed($limit = 5) {
        $db = Database::getInstance();

        $results = $db->select('templates', [], ['usage_count' => 'DESC'], $limit)->getAll();

        $collection = [];
        foreach ($results as $result) {
            $instance = new self();
            $instance->attributes = $result;
            $instance->original = $result;
            $collection[] = $instance;
        }

        return $collection;
    }

    /**
     * Get templates by status
     */
    public static function byStatus($isActive) {
        return self::where('is_active', $isActive ? 1 : 0);
    }

    /**
     * Create new template
     */
    public static function create($data) {
        $template = new self();

        $template->fill($data);
        $template->is_active = true;

        $template->save();

        return $template;
    }
}
