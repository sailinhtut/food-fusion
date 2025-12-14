<?php

require_once __DIR__ . "/../models/CommunityPost.php";

class AdminCommunityPostController
{
    public static function viewIndexPage()
    {
        $query = trim(input('query', ''));
        $page = (int) input('page', 1);
        $perPage = 12;

        $postQuery = CommunityPost::query();

        if ($query !== '') {
            $postQuery
                ->whereLike('title', $query)
                ->orWhereLike('description', $query)
                ->orWhereLike('content', $query);
        }

        $pagination = $postQuery
            ->orderBy('updated_at', 'DESC')
            ->paginate($perPage, $page);

        return View::render('pages.admin.community.community_list_page', [
            'posts'      => $pagination->items,
            'pagination' => $pagination,
            'query'      => $query,
            'page'       => $page,
            'perPage'    => $perPage
        ]);
    }

    public static function createPost()
    {
        $title = input('title', '');
        $description = input('description', '');
        $content = input('content', '');
        $user_id = input('user_id', '');

        if (!$title) {
            session_flash('error', 'Title is required');
            return redirect_back();
        }

        if (!$user_id) {
            session_flash('error', 'User ID is required');
            return redirect_back();
        }

        $imagePath = null;

        if (isset($_FILES['image']) && $_FILES['image']['error'] !== UPLOAD_ERR_NO_FILE) {
            $uploaded = UploadService::uploadFile($_FILES['image'], '/communities');
            if ($uploaded) {
                $imagePath = $uploaded;
            } else {
                session_flash('error', 'Invalid file or upload failed');
                return redirect_back();
            }
        }

        if (!empty($errors)) {
            session_flash('validation_errors', $errors);
            return redirect_back();
        }

        $post = new CommunityPost();
        $post->title = $title;
        $post->description = $description;
        $post->content = safer_html($content);
        $post->image = $imagePath;
        $post->user_id = $user_id;
        $post->save();

        session_old_clear();
        session_flash('success', 'Post created successfully');
        return redirect_back();
    }

    public static function updatePost($id)
    {
        $post = CommunityPost::find($id);
        if (!$post) {
            session_flash('error', 'Post not found');
            return redirect_back();
        }

        $title = input('title', '');
        $description = input('description', '');
        $content = input('content', '');
        $user_id = input('user_id', '');
        $is_remove_image = input('remove_image', false);

        if (!$title) {
            session_flash('error', 'Title is required');
            return redirect_back();
        }

        if (!$user_id) {
            session_flash('error', 'User ID is required');
            return redirect_back();
        }

        $imagePath = $post->image;

        if ($is_remove_image && $post->image) {
            if ($post->image) {
                UploadService::deleteFile($post->image);
                $imagePath = null;
            }
        }

        if (isset($_FILES['image']) && $_FILES['image']['error'] !== UPLOAD_ERR_NO_FILE) {
            $uploaded = UploadService::uploadFile($_FILES['image'], '/communities');
            if ($uploaded) {
                if ($post->image) {
                    UploadService::deleteFile($post->image);
                }
                $imagePath = $uploaded;
            } else {
                session_flash('error', 'Invalid file or upload failed');
                return redirect_back();
            }
        }


        $post->title = $title;
        $post->description = $description;
        $post->content = safer_html($content);
        $post->image = $imagePath;
        $post->user_id = $user_id;
        $post->updated_at = date('Y-m-d H:i:s');
        $post->save();

        session_old_clear();
        session_flash('success', 'Post updated successfully');
        return redirect_back();
    }

    public static function deletePost($id)
    {
        $post = CommunityPost::find($id);

        if (!$post) {
            session_flash('error', 'Post not found');
            return redirect_back();
        }

        if ($post->image) {
            UploadService::deleteFile($post->image);
        }

        $post->delete();

        session_flash('success', 'Post deleted successfully');
        return redirect_back();
    }

    public static function deleteSelectedPosts()
    {
        try {
            $ids = input('ids', []);

            if (empty($ids)) {
                session_flash('error', 'No category selected for deletion');
                return redirect_back();
            }

            $posts = CommunityPost::query()->whereIn('id', $ids)->get();

            foreach ($posts as $post) {
                if ($post->image) {
                    UploadService::deleteFile($post->image);
                }
                $post->delete();
            }

            session_flash('success', 'Selected posts deleted successfully');
            return redirect_back();
        } catch (Exception $e) {
            return abort(500, $e->getMessage());
        }
    }

    public static function deleteAllPosts()
    {
        try {
            $posts = CommunityPost::all();
            foreach ($posts as $post) {
                if ($post->image) {
                    UploadService::deleteFile($post->image);
                }
                $post->delete();
            }
            session_flash('success', 'All posts deleted successfully');
            return redirect_back();
        } catch (Exception $e) {
            return abort(500, $e->getMessage());
        }
    }
}
