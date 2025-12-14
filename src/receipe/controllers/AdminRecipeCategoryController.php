<?php

require_once __DIR__ . "/../models/RecipeCategory.php";

class AdminRecipeCategoryController
{
    public static function index()
    {
        $query = trim(input('query', ''));
        $page = (int) input('page', 1);
        $perPage = 12;

        $categoryQuery = RecipeCategory::query();

        if ($query !== '') {
            $categoryQuery
                ->whereLike('title', $query)
                ->orWhereLike('description', $query);
        }

        $pagination = $categoryQuery
            ->orderBy('updated_at', 'DESC')
            ->paginate($perPage, $page);

        return View::render('pages.admin.recipes.category_list_page', [
            'categories'      => $pagination->items,
            'pagination' => $pagination,
            'query'      => $query,
            'page'       => $page,
            'perPage'    => $perPage
        ]);
    }

    public static function createCategory()
    {
        $name = trim(input('name', ''));
        $description = trim(input('description', ''));

        if (!$name) {
            session_flash('error', 'Name is required');
            return redirect_back();
        }

        $category = new RecipeCategory();
        $category->name = $name;
        $category->description = $description;
        $category->save();

        session_old_clear();
        session_flash('success', 'Category created successfully');
        return redirect_back();
    }

    public static function updateCategory($id)
    {
        $category = RecipeCategory::find($id);

        if (!$category) {
            session_flash('error', 'Category not found');
            return redirect_back();
        }

        $name = trim(input('name', ''));
        $description = trim(input('description', ''));

        $errors = [];

        if (!$name) {
            session_flash('error', 'Name is required');
            return redirect_back();
        }

        $category->name = $name;
        $category->description = $description;
        $category->updated_at = date('Y-m-d H:i:s');
        $category->save();

        session_old_clear();
        session_flash('success', 'Category updated successfully');
        return redirect_back();
    }

    public static function deleteCategory($id)
    {
        $category = RecipeCategory::find($id);

        if (!$category) {
            session_flash('error', 'Category not found');
            return redirect_back();
        }

        $recipes = $category->recipes();
        if (!empty($recipes)) {
            session_flash('error', 'Cannot delete category that has recipes');
            return redirect_back();
        }

        $category->delete();
        
        session_flash('success', 'Category deleted successfully');
        return redirect_back();
    }

    public static function deleteSelectedCategories()
    {
        try {
            $ids = input('ids', []);

            if (empty($ids)) {
                session_flash('error', 'No category selected for deletion');
                return redirect_back();
            }

            $categories = RecipeCategory::query()->whereIn('id', $ids)->get();

            foreach ($categories as $category) {
                $category->delete();
            }

            session_flash('success', 'Selected categories deleted successfully');
            return redirect_back();
        } catch (Exception $e) {
            return abort(500, $e->getMessage());
        }
    }

    public static function deleteAllCategories()
    {
        try {
            $categories = RecipeCategory::all();
            foreach ($categories as $category) {
                $category->delete();
            }
            session_flash('success', 'All categories deleted successfully');
            return redirect_back();
        } catch (Exception $e) {
            return abort(500, $e->getMessage());
        }
    }
}
