<?php

require_once __DIR__ . "/../models/CommunityPost.php";

class CommunityPostController
{
    public static function viewIndexPage()
    {
        $page = input('page', 1);
        $perPage = 12;

        $pagination = CommunityPost::query()
            ->with('user')
            ->orderBy('created_at', 'desc')
            ->paginate($perPage, $page);

        return View::render('pages.community.index_page', [
            'posts' => $pagination->items,
            'pagination' => $pagination,
            'perPage' => $perPage,
            'page' => $page,
        ]);
    }

    public static function viewSearchPage()
    {
        $query = trim(input('q', ''));



        if ($query === '') {
            return View::render('pages.community.search_page', [
                'posts' => [],
                'query' => '',
                'pagination' => null
            ]);
        }

        $page = (int) input('page', 1);
        $perPage = 12;

        $postsPaginated = CommunityPost::query()
            ->with('user')
            ->whereLike('title', $query)
            ->orWhereLike('description', $query)
            ->orWhereLike('content', $query)
            ->orderBy('created_at', 'DESC')
            ->paginate($perPage, $page);

        return View::render('pages.community.search_page', [
            'posts' => $postsPaginated->items,
            'query' => $query,
            'pagination' => $postsPaginated,
            'page' => $page,
            'perPage' => $perPage
        ]);
    }

    public static function viewDetailPage($id)
    {
        $post = CommunityPost::find($id);

        if (!$post) {
            session_flash('error', "Post not found");
            return redirect('/community');
        }

        $post->views = ($post->views ?? 0) + 1;
        $post->save();

        $socialShareLinks = generateSocialLinks([
            'url' => app_url('community/' . $post->id),
            'title' => $post->title,
            'description' => $post->description,
            'image' => app_url($post->image ?? 'assets/images/app_logo.png'),
        ]);

        return View::render('pages.community.detail_page', ['post' => $post, 'socialShareLinks' => $socialShareLinks]);
    }

    public static function viewCreatePage()
    {
        return View::render('pages.community.create_page');
    }

    public static function createPost()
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
            $uploaded = UploadService::uploadFile($_FILES['image'], '/communities');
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

        $post = new CommunityPost();
        $post->title = $title;
        $post->description = $description;
        $post->content = safer_html($content);
        $post->image = $imagePath;
        $post->user_id = auth()->user()->id;
        $post->save();

        session_old_clear();
        session_flash('success', 'Post created successfully');
        return redirect_back();
    }


    public static function viewEditPage($id)
    {
        $post = CommunityPost::find($id);
        if (!$post) {
            session_flash('error', 'Post not found');
            return redirect_back();
        }
        return View::render('pages.community.edit_page', ['post' => $post]);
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
        $is_remove_image = input('remove_image', false);

        $errors = [];

        if (!$title) {
            $errors['title'] = 'Title is required';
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
                $errors['image'] = 'Invalid file or upload failed';
            }
        }

        if (!empty($errors)) {
            session_flash('validation_errors', $errors);
            return redirect_back();
        }

        $post->title = $title;
        $post->description = $description;
        $post->content = safer_html($content);
        $post->image = $imagePath;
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
}
