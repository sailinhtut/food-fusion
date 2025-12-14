<?php

require_once __DIR__ . "/../models/CulinaryResource.php";

class CulinaryResourceController
{
    public static function viewIndexPage()
    {
        $page = input('page', 1);
        $perPage = 12;

        $pagination = CulinaryResource::query()
            ->orderBy('created_at', 'desc')
            ->paginate($perPage, $page);

        return View::render('pages.culinary_resource.index_page', [
            'resources' => $pagination->items,
            'pagination' => $pagination,
            'perPage' => $perPage,
            'page' => $page,
        ]);
    }

    public static function viewSearchPage()
    {
        $query = trim(input('q', ''));

        if ($query === '') {
            return View::render('pages.culinary_resource.search_page', [
                'resources' => [],
                'query' => '',
                'pagination' => null
            ]);
        }

        $page = (int) input('page', 1);
        $perPage = 12;

        $recipesPaginated = CulinaryResource::query()
            ->whereLike('title', $query)
            ->orWhereLike('description', $query)
            ->orWhereLike('content', $query)
            ->orderBy('created_at', 'DESC')
            ->paginate($perPage, $page);

        return View::render('pages.culinary_resource.search_page', [
            'resources' => $recipesPaginated->items,
            'query' => $query,
            'pagination' => $recipesPaginated,
            'page' => $page,
            'perPage' => $perPage
        ]);
    }

    public static function viewDetailPage($id)
    {
        $resource = CulinaryResource::find($id);

        if (!$resource) {
            session_flash('error', "Culinary resource not found");
            return redirect_back();
        }

        $socialShareLinks = generateSocialLinks([
            'url' => app_url('culinary_resources/' . $resource->id),
            'title' => $resource->title,
            'description' => $resource->description,
            'image' => app_url($resource->image ?? 'assets/images/app_logo.png'),
        ]);

        return View::render('pages.culinary_resource.detail_page', ['resource' => $resource, 'socialShareLinks' => $socialShareLinks]);
    }
}
