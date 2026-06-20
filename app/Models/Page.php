<?php
/**
 * Page Model
 */

class Page extends Model {
    protected static $table = 'pages';

    protected $fillable = [
        'slug',
        'title',
        'meta_title',
        'meta_description',
        'content',
        'sections',
        'is_published',
        'created_by_id',
        'updated_by_id',
        'published_at'
    ];

    public function seo() {
        return $this->hasOne('SEO', 'page_id', 'id');
    }

    public function creator() {
        return $this->belongsTo('User', 'created_by_id', 'id');
    }

    public function updater() {
        return $this->belongsTo('User', 'updated_by_id', 'id');
    }

    public function publish() {
        return $this->update([
            'is_published' => true,
            'published_at' => date('Y-m-d H:i:s')
        ]);
    }

    public function unpublish() {
        return $this->update([
            'is_published' => false,
            'published_at' => null
        ]);
    }

    public function getSections() {
        $sections = json_decode($this->sections, true);
        return $sections ?? [];
    }

    public function setSections($sections) {
        $this->sections = json_encode($sections);
        return $this;
    }

    public function getMetaTitle() {
        return $this->meta_title ?? $this->title;
    }

    public function getMetaDescription() {
        return $this->meta_description ?? substr(strip_tags($this->content), 0, 160);
    }

    public static function bySlug($slug) {
        return static::findWhere('slug', $slug);
    }

    public static function published() {
        $db = Database::getInstance();
        return $db->select(static::$table, ['is_published' => true])->getAll();
    }

    public static function bySlugPublished($slug) {
        $db = Database::getInstance();
        return $db->select(static::$table, ['slug' => $slug, 'is_published' => true])->single();
    }

    public static function create($data) {
        $db = Database::getInstance();
        $data['created_by_id'] = Auth::userId();
        $data['created_at'] = date('Y-m-d H:i:s');
        $data['updated_at'] = date('Y-m-d H:i:s');

        $id = $db->insert(static::$table, $data);
        return static::find($id);
    }
}
