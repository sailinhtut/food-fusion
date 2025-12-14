<?php

require_once __DIR__ . "/../../core/models/Model.php";

class EducationResource extends Model
{
    protected string $table = 'education_resources';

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
