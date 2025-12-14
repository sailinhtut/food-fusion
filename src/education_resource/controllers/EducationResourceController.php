<?php

require_once __DIR__ . "/../models/EducationResource.php";

class EducationResourceController
{
    public static function viewIndexPage()
    {
        $page = input('page', 1);
        $perPage = 12;

        $pagination = EducationResource::query()
            ->orderBy('created_at', 'desc')
            ->paginate($perPage, $page);

        return View::render('pages.education_resource.index_page', [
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
            return View::render('pages.education_resource.search_page', [
                'resources' => [],
                'query' => '',
                'pagination' => null
            ]);
        }

        $page = (int) input('page', 1);
        $perPage = 12;

        $resourcesPaginated = EducationResource::query()
            ->whereLike('title', $query)
            ->orWhereLike('description', $query)
            ->orWhereLike('content', $query)
            ->orderBy('created_at', 'DESC')
            ->paginate($perPage, $page);

        return View::render('pages.education_resource.search_page', [
            'resources' => $resourcesPaginated->items,
            'query' => $query,
            'pagination' => $resourcesPaginated,
            'page' => $page,
            'perPage' => $perPage
        ]);
    }

    public static function viewDetailPage($id)
    {
        $resource = EducationResource::find($id);

        if (!$resource) {
            session_flash('error', "Education resource not found");
            return redirect_back();
        }

        $socialShareLinks = generateSocialLinks([
            'url' => app_url('education_resources/' . $resource->id),
            'title' => $resource->title,
            'description' => $resource->description,
            'image' => app_url($resource->image ?? 'assets/images/app_logo.png'),
        ]);

        return View::render('pages.education_resource.detail_page', ['resource' => $resource, 'socialShareLinks' => $socialShareLinks]);
    }
}
