<?php

require_once __DIR__ . "/../../core/models/Model.php";

class CulinaryResource extends Model
{
    protected string $table = 'culinary_resources';

    protected array $fillable = [
        'id',
        'title',
        'description',
        'content',
        'tags',
        'image',
        'file',
        'read_time',
        'created_at',
        'updated_at'
    ];

    protected array $casts = [
        'id' => 'int',
        'tags' => 'array',
    ];

    protected array $hidden = [];
}
