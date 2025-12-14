<?php

require_once __DIR__ . "/../models/Recipe.php";

class RecipeController
{
    public static function index()
    {
        $page = input('page', 1);
        $perPage = 12;

        $pagination = Recipe::query()
            ->with('user')
            ->with('category')
            ->orderBy('created_at', 'desc')
            ->paginate($perPage, $page);

        return View::render('pages.recipes.index_page', [
            'recipes' => $pagination->items,
            'pagination' => $pagination,
            'perPage' => $perPage,
            'page' => $page,
        ]);
    }

    public static function search()
    {
        $query = trim(input('q', ''));

        if ($query === '') {
            return View::render('pages.recipes.search_page', [
                'recipes' => [],
                'query' => '',
                'pagination' => null
            ]);
        }

        $page = (int) input('page', 1);
        $perPage = 12;

        $recipesPaginated = Recipe::query()
            ->with('user')
            ->with('category')
            ->whereLike('title', $query)
            ->orWhereLike('description', $query)
            ->orWhereLike('content', $query)
            ->orderBy('created_at', 'DESC')
            ->paginate($perPage, $page);

        return View::render('pages.recipes.search_page', [
            'recipes' => $recipesPaginated->items,
            'query' => $query,
            'pagination' => $recipesPaginated,
            'page' => $page,
            'perPage' => $perPage
        ]);
    }

    public static function show($id)
    {
        $recipe = Recipe::find($id);

        if (!$recipe) {
            session_flash('error', "Recipe not found");
            return redirect_back();
        }

        $recipe->views = ($recipe->views ?? 0) + 1;
        $recipe->save();

        $socialShareLinks = generateSocialLinks([
            'url' => app_url('recipes/' . $recipe->id),
            'title' => $recipe->title,
            'description' => $recipe->description,
            'image' => app_url($recipe->image ?? 'assets/images/app_logo.png'),
        ]);

        return View::render('pages.recipes.detail_page', ['recipe' => $recipe, 'socialShareLinks' => $socialShareLinks]);
    }

    public static function create()
    {
        return View::render('pages.recipes.create_page');
    }

    public static function store()
    {
        $title = input('title', '');
        $description = input('description', '');
        $content = input('content', '');
        $errors = [];

        if (!$title) {
            $errors['title'] = 'Title is required';
        }

        $imagePath = null;

        if (isset($_FILES['image']) && $_FILES['image']['error'] !== UPLOAD_ERR_NO_FILE) {
            $uploaded = UploadService::uploadFile($_FILES['image'], '/recipes');
            if ($uploaded) {
                $imagePath = $uploaded;
            } else {
                $errors['image'] = 'Invalid file or upload failed';
            }
        }

        if (!empty($errors)) {
            session_flash('validation_errors', $errors);
            return redirect_back();
        }

        $recipe = new Recipe();
        $recipe->title = $title;
        $recipe->description = $description;
        $recipe->content = safer_html($content);
        $recipe->image = $imagePath;
        $recipe->user_id = auth()->user()->id;
        $recipe->save();

        session_flash('success', 'Recipe created successfully');
        return redirect('/recipes');
    }


    // Show edit form
    public static function edit($id)
    {
        $recipe = Recipe::find($id);
        if (!$recipe) {
            session_flash('error', 'Recipe not found');
            return redirect('/recipes');
        }
        return View::render('pages.recipes.edit_page', ['recipe' => $recipe]);
    }


    public static function update($id)
    {
        $recipe = Recipe::find($id);
        if (!$recipe) {
            session_flash('error', 'Recipe not found');
            return redirect('/recipes');
        }

        $title = input('title', '');
        $description = input('description', '');
        $content = input('content', '');
        $is_remove_image = input('remove_image', false);

        $errors = [];

        if (!$title) {
            $errors['title'] = 'Title is required';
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
                $errors['image'] = 'Invalid file or upload failed';
            }
        }

        if (!empty($errors)) {
            session_flash('validation_errors', $errors);
            return redirect_back();
        }

        $recipe->title = $title;
        $recipe->description = $description;
        $recipe->content = safer_html($content);
        $recipe->image = $imagePath;
        $recipe->updated_at = date('Y-m-d H:i:s');
        $recipe->save();

        session_flash('success', 'Recipe updated successfully');
        return redirect('/recipes');
    }

    public static function destroy($id)
    {
        $recipe = Recipe::find($id);
        if (!$recipe) {
            session_flash('error', 'Recipe not found');
            return redirect('/recipes');
        }

        if ($recipe->image) {
            UploadService::deleteFile($recipe->image);
        }

        $recipe->delete();
        session_flash('success', 'Recipe deleted successfully');

        return redirect('/recipes');
    }
}
