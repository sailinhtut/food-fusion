<?php

require_once __DIR__ . "/../../core/models/Model.php";
require_once __DIR__ . "/../../auth/models/User.php";

class CommunityPost extends Model
{
    protected string $table = 'community_posts';

    protected array $fillable = [
        'id',
        'user_id',
        'title',
        'description',
        'content',
        'image',
        'tags',
        'views',
        'created_at',
        'updated_at'
    ];

    protected array $casts = [
        'id' => 'int',
        'views' => 'int',
        'tags' => 'array'
    ];

    protected array $hidden = [];

    public function user()
    {
        if ($this->user_id === null) {
            return null;
        }

        return $this->belongsTo(User::class, 'user_id');
    }
}
