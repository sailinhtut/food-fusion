<?php

require_once __DIR__ . "/../../core/models/Model.php";
require_once __DIR__ . "/RecipeCategory.php";

class Recipe extends Model
{
    protected string $table = 'recipes';

    protected array $fillable = [
        'id',
        'category_id',
        'title',
        'description',
        'content',
        'image',
        'tags',
        'preparation_time',
        'cook_time',
        'dietary_preferences',
        'cooking_difficulty',
        'views',
        'created_at',
        'updated_at'
    ];

    protected array $casts = [
        'id' => 'int',
        'views' => 'int',
        'tags' => 'array',
        'dietary_preferences' => 'array'
    ];

    protected array $hidden = [];

    public function category()
    {
        if ($this->category_id === null) {
            return null;
        }

        return $this->belongsTo(RecipeCategory::class, 'category_id');
    }
}
