<?php

require_once __DIR__ . "/../models/User.php";

class AdminAuthController
{
    public static function index()
    {
        $query = trim(input('query', ''));
        $page = (int) input('page', 1);
        $perPage = 12;

        $userQuery = User::query();

        if ($query !== '') {
            $userQuery
                ->whereLike('first_name', $query)
                ->whereLike('last_name', $query)
                ->orWhereLike('email', $query)
                ->orWhereLike('role', $query ?? '');
        }

        $pagination = $userQuery
            ->orderBy('created_at', 'DESC')
            ->paginate($perPage, $page);

        return View::render('pages.admin.users.user_list_page', [
            'users'      => $pagination->items,
            'pagination' => $pagination,
            'query'      => $query,
            'page'       => $page,
            'perPage'    => $perPage
        ]);
    }

    public static function createUser()
    {
        $first_name = input('first_name', '');
        $last_name = input('last_name', '');
        $email = input('email', '');
        $password = input('password', '');
        $role = input('role', 'user');

        if (!$first_name || trim($first_name) === '') {
            session_flash('error', "First Name is required");
            return redirect_back();
        }

        if (!$email || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            session_flash('error', "Invalid email");
            return redirect_back();
        }

        if (!$password || strlen($password) < 8) {
            session_flash('error', "Password must be at least 8 characters");
            return redirect_back();
        }

        $existing = User::query()->where('email', $email)->first();
        if ($existing) {
            session_flash('error', "User already existed");
            return redirect_back();
        }

        $imagePath = null;

        if (isset($_FILES['profile']) && $_FILES['profile']['error'] !== UPLOAD_ERR_NO_FILE) {
            $uploaded = UploadService::uploadFile($_FILES['profile'], '/users');
            if ($uploaded) {
                $imagePath = $uploaded;
            } else {
                session_flash('error', "Invalid file or upload failed");
                return redirect_back();
            }
        }

        $user = new User();
        $user->first_name = $first_name;
        $user->last_name = $last_name;
        $user->email = $email;
        $user->role = $role;
        $user->profile = $imagePath;
        $user->setPassword($password);
        $user->save();

        session_old_clear();
        return redirect_back();
    }

    public static function updateUser($id)
    {
        $first_name = input('first_name', '');
        $last_name = input('last_name', '');
        $email = input('email', '');
        $password = input('password', '');
        $role = input('role', 'user');
        $is_remove_profile = input('remove_profile', false);

        if (!$first_name || trim($first_name) === '') {
            session_flash('error', "First Name is required");
            return redirect_back();
        }

        if (!$email || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            session_flash('error', "Invalid email");
            return redirect_back();
        }

        if ($password && strlen($password) < 8) {
            session_flash('error', "Password must be at least 8 characters");
            return redirect_back();
        }

        $user = User::find($id);

        if ($user === null) {
            session_flash('error', 'No user found');
            return redirect_back();
        }

        $imagePath = $user->profile;

        if ($is_remove_profile && $user->profile) {
            if ($user->profile) {
                UploadService::deleteFile($user->profile);
                $imagePath = null;
            }
        }

        if (isset($_FILES['profile']) && $_FILES['profile']['error'] !== UPLOAD_ERR_NO_FILE) {
            $uploaded = UploadService::uploadFile($_FILES['profile'], '/users');
            if ($uploaded) {
                if ($user->profile) {
                    UploadService::deleteFile($user->profile);
                }
                $imagePath = $uploaded;
            } else {
                session_flash('error', 'Invalid file or upload failed');
                return redirect_back();
            }
        }

        $user->first_name = $first_name ?? $user->first_name;
        $user->last_name = $last_name ?? $user->first_name;
        $user->role = $role;
        $user->profile = $imagePath;
        $user->setPassword($password);
        $user->save();
        session_flash('success', 'Profile Updated Successfully');

        session_old_clear();
        return redirect_back();
    }

    public static function deleteUser($id)
    {

        if (!auth()->check()) {
            return redirect('/login');
        }

        $user = User::find($id);

        if ($user === null) {
            session_flash('error', 'No user found');
            return redirect_back();
        }

        if ($user->profile) {
            UploadService::deleteFile($user->profile);
        }

        $user->delete();
        session_flash('success', 'User Deleted Successfully');

        return redirect_back();
    }

    public static function deleteSelectedUsers()
    {
        try {
            $ids = input('ids', []);

            if (empty($ids)) {
                session_flash('error', 'No users selected for deletion');
                return redirect_back();
            }

            $users = User::query()->whereIn('id', $ids)->get();

            foreach ($users as $user) {
                if ($user->profile) {
                    UploadService::deleteFile($user->profile);
                }
                $user->delete();
            }
            session_flash('success', 'Selected users deleted successfully');
            return redirect_back();
        } catch (Exception $e) {
            return abort(500, $e->getMessage());
        }
    }


    public static function deleteAllUsers()
    {
        $users = User::all();

        foreach ($users as $user) {
            if ($user->profile) {
                UploadService::deleteFile($user->profile);
            }
            $user->delete();
        }

        session_flash('success', 'All users deleted successfully');
        return redirect_back();
    }
}
