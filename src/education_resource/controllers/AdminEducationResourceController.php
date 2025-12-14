<?php

require_once __DIR__ . "/../models/EducationResource.php";

class AdminEducationResourceController
{
    public static function viewIndexPage()
    {
        $query = trim(input('query', ''));
        $page = (int) input('page', 1);
        $perPage = 12;

        $resourceQuery = EducationResource::query();

        if ($query !== '') {
            $resourceQuery
                ->whereLike('title', $query)
                ->orWhereLike('description', $query)
                ->orWhereLike('content', $query);
        }

        $pagination = $resourceQuery
            ->orderBy('updated_at', 'DESC')
            ->paginate($perPage, $page);

        return View::render('pages.admin.education_resource.education_resource_list_page', [
            'resources' => $pagination->items,
            'pagination' => $pagination,
            'query' => $query,
            'page' => $page,
            'perPage' => $perPage
        ]);
    }

    public static function viewCreatePage()
    {
        return View::render('pages.admin.education_resource.education_resource_add_page', []);
    }

    public static function viewEditPage($id)
    {
        $recipe = EducationResource::find($id);

        if (!$recipe) {
            session_flash('error', 'Resource not found');
            return redirect_back();
        }

        return View::render('pages.admin.education_resource.education_resource_add_page', [
            "edit_resource" => $recipe,
        ]);
    }

    public static function createResource()
    {
        $title = trim(input('title', ''));
        $description = trim(input('description', ''));
        $content = trim(input('content', ''));
        $tags = input('tags', []);
        $read_time = trim(input('read_time', ''));

        if (!$title) {
            session_flash('error', 'Title is required');
            return redirect_back();
        }

        $imagePath = null;

        if (isset($_FILES['image']) && $_FILES['image']['error'] !== UPLOAD_ERR_NO_FILE) {
            $uploaded = UploadService::uploadFile($_FILES['image'], '/education_resources/images');
            if ($uploaded) {
                $imagePath = $uploaded;
            } else {
                session_flash('error', 'Invalid image or upload failed');
                return redirect_back();
            }
        }

        $filePath = null;

        if (isset($_FILES['file']) && $_FILES['file']['error'] !== UPLOAD_ERR_NO_FILE) {
            $uploaded = UploadService::uploadFile($_FILES['file'], '/education_resources/files');
            if ($uploaded) {
                $filePath = $uploaded;
            } else {
                session_flash('error', 'Invalid file or upload failed');
                return redirect_back();
            }
        }

        $resource = new EducationResource();
        $resource->title = $title;
        $resource->description = $description;
        $resource->content = safe_html($content);
        $resource->tags = array_filter(array_map('trim', explode(',', $tags)));
        $resource->image = $imagePath;
        $resource->file = $filePath;
        $resource->read_time = $read_time;
        $resource->save();

        session_old_clear();
        session_flash('success', 'Education resource created successfully');
        return redirect_back();
    }

    public static function updateResource($id)
    {
        $resource = EducationResource::find($id);

        if (!$resource) {
            session_flash('error', 'Resource not found');
            return redirect_back();
        }

        $title = trim(input('title', ''));
        $description = trim(input('description', ''));
        $content = trim(input('content', ''));
        $tags = input('tags', []);
        $read_time = trim(input('read_time', ''));
        $is_remove_image = input('remove_image', false);
        $is_remove_file = input('remove_file', false);

        if (!$title) {
            session_flash('error', 'Title is required');
            return redirect_back();
        }

        $imagePath = $resource->image;

        if ($is_remove_image && $resource->image) {
            if ($resource->image) {
                UploadService::deleteFile($resource->image);
                $imagePath = null;
            }
        }

        if (isset($_FILES['image']) && $_FILES['image']['error'] !== UPLOAD_ERR_NO_FILE) {
            $uploaded = UploadService::uploadFile($_FILES['image'], '/education_resources/images');
            if ($uploaded) {
                if ($resource->image) {
                    UploadService::deleteFile($resource->image);
                }
                $imagePath = $uploaded;
            } else {
                session_flash('error', 'Invalid image or upload failed');
                return redirect_back();
            }
        }

        $filePath = $resource->file;

        if ($is_remove_file && $resource->file) {
            if ($resource->file) {
                UploadService::deleteFile($resource->file);
                $filePath = null;
            }
        }

        if (isset($_FILES['file']) && $_FILES['file']['error'] !== UPLOAD_ERR_NO_FILE) {
            $uploaded = UploadService::uploadFile($_FILES['file'], '/education_resources/files');
            if ($uploaded) {
                if ($resource->file) {
                    UploadService::deleteFile($resource->file);
                }
                $filePath = $uploaded;
            } else {
                session_flash('error', 'Invalid file or upload failed');
                return redirect_back();
            }
        }

        $resource->title = $title;
        $resource->description = $description;
        $resource->content = safer_html($content);
        $resource->tags = array_filter(array_map('trim', explode(',', $tags)));
        $resource->image = $imagePath;
        $resource->file = $filePath;
        $resource->read_time = $read_time;
        $resource->updated_at = date('Y-m-d H:i:s');
        $resource->save();

        session_old_clear();
        session_flash('success', 'Education resource updated successfully');
        return redirect_back();
    }

    public static function deleteResource($id)
    {
        $resource = EducationResource::find($id);

        if (!$resource) {
            session_flash('error', 'Resource not found');
            return redirect_back();
        }

        if ($resource->image) {
            UploadService::deleteFile($resource->image);
        }

        if ($resource->file) {
            UploadService::deleteFile($resource->file);
        }

        $resource->delete();

        session_flash('success', 'Education resource deleted successfully');
        return redirect_back();
    }

    public static function deleteSelectedResources()
    {
        try {
            $ids = input('ids', []);

            if (empty($ids)) {
                session_flash('error', 'No resource selected for deletion');
                return redirect_back();
            }

            $resources = EducationResource::query()->whereIn('id', $ids)->get();

            foreach ($resources as $resource) {
                if ($resource->image) {
                    UploadService::deleteFile($resource->image);
                }
                if ($resource->file) {
                    UploadService::deleteFile($resource->file);
                }
                $resource->delete();
            }

            session_flash('success', 'Selected resources deleted successfully');
            return redirect_back();
        } catch (Exception $e) {
            return abort(500, $e->getMessage());
        }
    }

    public static function deleteAllResources()
    {
        try {
            $resources = EducationResource::all();
            foreach ($resources as $resource) {
                if ($resource->image) {
                    UploadService::deleteFile($resource->image);
                }
                if ($resource->file) {
                    UploadService::deleteFile($resource->file);
                }
                $resource->delete();
            }
            session_flash('success', 'All education resources deleted successfully');
            return redirect_back();
        } catch (Exception $e) {
            return abort(500, $e->getMessage());
        }
    }
}
