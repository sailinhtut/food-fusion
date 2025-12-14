<?php

require_once __DIR__ . "/../../core/models/Model.php";
require_once __DIR__ . "/Recipe.php";

class RecipeCategory extends Model
{
    protected string $table = 'recipe_categories';

    protected array $fillable = [
        'id',
        'name',
        'description',
        'created_at',
        'updated_at'
    ];

    protected array $casts = [
        'id' => 'int'
    ];

    protected array $hidden = [];

    public function recipes()
    {
        return $this->hasMany(Recipe::class, 'category_id');
    }
}
