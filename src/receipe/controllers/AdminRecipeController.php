<?php

require_once __DIR__ . "/../models/Recipe.php";

class AdminRecipeController
{
    public static function index()
    {
        $query = trim(input('query', ''));
        $page = (int) input('page', 1);
        $perPage = 12;

        $recipeQuery = Recipe::query();

        if ($query !== '') {
            $recipeQuery
                ->whereLike('title', $query)
                ->orWhereLike('description', $query)
                ->orWhereLike('content', $query);
        }

        $pagination = $recipeQuery->with('category')
            ->orderBy('updated_at', 'DESC')
            ->paginate($perPage, $page);

        return View::render('pages.admin.recipes.recipe_list_page', [
            'recipes'      => $pagination->items,
            'pagination' => $pagination,
            'query'      => $query,
            'page'       => $page,
            'perPage'    => $perPage
        ]);
    }

    public static function viewCreateRecipePage()
    {
        $categories = RecipeCategory::all();
        return View::render('pages.admin.recipes.recipe_add_page', [
            "categories" => $categories,
        ]);
    }

    public static function viewEditRecipePage($id)
    {
        $recipe = Recipe::find($id);
        $categories = RecipeCategory::all();

        if (!$recipe) {
            session_flash('error', 'Recipe not found');
            return redirect_back();
        }

        return View::render('pages.admin.recipes.recipe_add_page', [
            "edit_recipe" => $recipe,
            "categories" => $categories,
        ]);
    }

    public static function createRecipe()
    {
        $title = input('title', '');
        $tags = input('tags', '');
        $category_id = input('category_id', null);
        $description = input('description', '');
        $preparation_time = input('preparation_time', '');
        $cook_time  = input('cook_time', '');
        $dietary_preferences = input('dietary_preferences', '');
        $cooking_difficulty = input('cooking_difficulty', 'easy');
        $content = input('content', '');


        if (!$title) {
            session_flash('error', 'Title is required');
            return redirect_back();
        }

        $imagePath = null;

        if (isset($_FILES['image']) && $_FILES['image']['error'] !== UPLOAD_ERR_NO_FILE) {
            $uploaded = UploadService::uploadFile($_FILES['image'], '/recipes');
            if ($uploaded) {
                $imagePath = $uploaded;
            } else {
                session_flash('error', 'Invalid file or upload failed');
                return redirect_back();
            }
        }

        $recipe = new Recipe();
        $recipe->title = $title;

        $recipe->category_id = empty($category_id) ? null : $category_id;

        $recipe->tags = array_filter(array_map('trim', explode(',', $tags)));
        $recipe->dietary_preferences =  array_filter(array_map('trim', explode(',', $dietary_preferences)));

        $recipe->cooking_difficulty = $cooking_difficulty;
        $recipe->preparation_time = $preparation_time;
        $recipe->cook_time = $cook_time;
        $recipe->description = $description;
        $recipe->content = safer_html($content);
        $recipe->image = $imagePath;
        $recipe->user_id = auth()->user()->id;
        $recipe->save();

        session_old_clear();
        session_flash('success', 'Recipe created successfully');
        return redirect_back();
    }

    public static function updateRecipe($id)
    {
        $recipe = Recipe::find($id);

        if (!$recipe) {
            session_flash('error', 'Recipe not found');
            return redirect_back();
        }

        $title = input('title', '');
        $tags = input('tags', '');
        $category_id = input('category_id', null);
        $description = input('description', '');
        $preparation_time  = input('preparation_time', '');
        $cook_time  = input('cook_time', '');
        $dietary_preferences = input('dietary_preferences', '');
        $cooking_difficulty = input('cooking_difficulty', 'easy');
        $content = input('content', '');
        $is_remove_image = input('remove_image', false);


        if (!$title) {
            session_flash('error', 'Title is required');
            return redirect_back();
        }

        $imagePath = $recipe->image;

        if ($is_remove_image && $recipe->image) {
            if ($recipe->image) {
                UploadService::deleteFile($recipe->image);
                $imagePath = null;
            }
        }

        if (isset($_FILES['image']) && $_FILES['image']['error'] !== UPLOAD_ERR_NO_FILE) {
            $uploaded = UploadService::uploadFile($_FILES['image'], '/recipes');
            if ($uploaded) {
                if ($recipe->image) {
                    UploadService::deleteFile($recipe->image);
                }
                $imagePath = $uploaded;
            } else {
                session_flash('error', 'Invalid file or upload failed');
                return redirect_back();
            }
        }

        $recipe->title = $title;

        $recipe->category_id = empty($category_id) ? null : $category_id;

        $recipe->tags =  array_filter(array_map('trim', explode(',', $tags)));
        $recipe->dietary_preferences =  array_filter(array_map('trim', explode(',', $dietary_preferences)));

        $recipe->cooking_difficulty = $cooking_difficulty;
        $recipe->description = $description;
        $recipe->preparation_time = $preparation_time;
        $recipe->cook_time = $cook_time;
        $recipe->content = safer_html($content);
        $recipe->image = $imagePath;
        $recipe->updated_at = date('Y-m-d H:i:s');
        $recipe->save();

        session_old_clear();
        session_flash('success', 'Recipe updated successfully');
        return redirect_back('');
    }

    public static function deleteRecipe($id)
    {
        if (!auth()->check()) {
            return redirect('/login');
        }

        $recipe = Recipe::find($id);

        if ($recipe === null) {
            session_flash('error', 'No recipe found');
            return redirect_back();
        }

        if ($recipe->image) {
            UploadService::deleteFile($recipe->image);
        }

        $recipe->delete();
        session_flash('success', 'Recipe Deleted Successfully');

        return redirect_back();
    }

    public static function deleteSelectedRecipes()
    {
        try {
            $ids = input('ids', []);

            if (empty($ids)) {
                session_flash('error', 'No recipes selected for deletion');
                return redirect_back();
            }

            $recipes = Recipe::query()->whereIn('id', $ids)->get();

            foreach ($recipes as $recipe) {
                if ($recipe->image) {
                    UploadService::deleteFile($recipe->image);
                }
                $recipe->delete();
            }
            session_flash('success', 'Selected recipes deleted successfully');
            return redirect_back();
        } catch (Exception $e) {
            return abort(500, $e->getMessage());
        }
    }


    public static function deleteAllRecipes()
    {
        try {
            $recipes = Recipe::all();

            foreach ($recipes as $recipe) {
                if ($recipe->image) {
                    UploadService::deleteFile($recipe->image);
                }
                $recipe->delete();
            }

            session_flash('success', 'All recipes deleted successfully');
            return redirect_back();
        } catch (Exception $e) {
            return abort(500, $e->getMessage());
        }
    }
}
