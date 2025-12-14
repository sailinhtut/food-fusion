<?php

require_once __DIR__ . "/../models/User.php";

class AuthController
{
    public static function register()
    {
        $first_name = input('first_name', '');
        $last_name = input('last_name', '');
        $email = input('email', '');
        $password = input('password', '');
        $remember = input('remember', null);

        $errors = [];

        if (!$first_name || trim($first_name) === '') {
            $errors['name'] = 'First Name is required';
        }

        if (!$email || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors['email'] = 'Invalid email';
        }

        if (!$password || strlen($password) < 8) {
            $errors['password'] = 'Password must be at least 8 characters';
        }

        if (!empty($errors)) {
            session_flash('validation_errors', $errors);
            session_flash('error', array_values($errors)[0] ?? null);
            redirect_back();
        }

        $existing = User::query()->where('email', $email)->first();
        if ($existing) {
            session_flash('error', "User already existed");
            return redirect_back();
        }

        $user = new User();
        $user->first_name = $first_name;
        $user->last_name = $last_name;
        $user->email = $email;
        $user->role = 'user';
        $user->setPassword($password);
        $user->save();

        $_SESSION['user_id'] = $user->id;

        if ($remember) {
            $token = bin2hex(random_bytes(32));
            $user->remember_token = password_hash($token, PASSWORD_BCRYPT);
            $user->save();

            setcookie('remember_me', $user->id . '|' . $token, time() + (86400 * 30), '/', '', false, true);
        }

        return redirect('/recipes');
    }


    public static function login()
    {
        $email = input('email', '');
        $password = input('password', '');
        $remember = input('remember', null);

        $errors = [];

        if (!$email || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors['email'] = 'Invalid email';
        }

        if (!empty($errors)) {
            session_flash('validation_errors', $errors);
            redirect_back();
        }

        $user = User::query()->where('email', $email)->first();

        if (!$user) {
            session_flash("error", "No user found");
            return redirect_back();
        }

        $login_attempt_key = 'login_attempts_' . md5($email);
        $maxAttempts = 3;
        $lockSeconds = 180;

        $attempt = $_SESSION[$login_attempt_key] ?? ['count' => 0, 'time' => time()];

        if ($attempt['count'] >= $maxAttempts) {
            $remaining = ($attempt['time'] + $lockSeconds) - time();

            if ($remaining > 0) {
                log_message(sprintf(
                    "[SECURITY][RATE_LIMIT] Login attempt blocked | IP: %s | Attempts: %d | Lock remaining: %ds | Time: %s | UA: %s",
                    $_SERVER['REMOTE_ADDR'] ?? 'UNKNOWN',
                    $attempt['count'],
                    $remaining,
                    date('Y-m-d H:i:s'),
                    $_SERVER['HTTP_USER_AGENT'] ?? 'UNKNOWN'
                ));

                session_flash('rate_limit', $remaining);
                return redirect_back();
            }

            // reset after lock expired
            unset($_SESSION[$login_attempt_key]);
        }

        if (!password_verify($password, $user->password)) {
            $_SESSION[$login_attempt_key]['count'] = ($_SESSION[$login_attempt_key]['count'] ?? 0) + 1;
            $_SESSION[$login_attempt_key]['time']  = time();

            session_flash("error", "Password is incorrect");
            return redirect_back();
        }

        session_regenerate_id(true);
        unset($_SESSION['csrf_token']);
        $_SESSION['user_id'] = $user->id;

        // clear attempt login
        unset($_SESSION[$login_attempt_key]);

        if ($remember) {
            $token = bin2hex(random_bytes(32));
            $user->remember_token = password_hash($token, PASSWORD_BCRYPT);
            $user->save();

            setcookie('remember_me', $user->id . '|' . $token, time() + (86400 * 30), '/', '', false, true);
        }

        return redirect('/recipes');
    }


    public static function logout()
    {
        if (auth()->user()) {
            $user = auth()->user();
            $user->remember_token = null;
            $user->save();
        }

        setcookie('remember_me', '', time() - 3600, '/');

        unset($_SESSION['user_id']);
        unset($_SESSION['csrf_token']);
        session_regenerate_id(true);

        return redirect('/login');
    }

    public static function profile()
    {
        if (!auth()->check()) {
            return redirect('/login');
        }

        $user = auth()->user();

        if ($user === null) {
            self::logout();
            return redirect('/login');
        }

        return View::render('pages.auth.profile_page');
    }

    public static function updateProfile($id)
    {
        if (!auth()->check()) {
            return redirect('/login');
        }

        $user = auth()->user();

        if ($user === null) {
            self::logout();
            return redirect('/login');
        }

        $first_name = input('first_name', null);
        $last_name = input('last_name', null);
        $is_remove_profile = input('remove_profile', false);

        $errors = [];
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
                $errors['image'] = 'Invalid file or upload failed';
            }
        }

        if (!empty($errors)) {
            session_flash('validation_errors', $errors);
            return redirect_back();
        }

        $user->first_name = $first_name ?? $user->first_name;
        $user->last_name = $last_name ?? $user->last_name;
        $user->profile = $imagePath;
        $user->save();
        session_flash('success', 'Profile Updated Successfully');

        return redirect('/profile');
    }

    public static function deleteProfile($id)
    {

        if (!auth()->check()) {
            return redirect('/login');
        }

        $user = auth()->user();

        if ($user === null) {
            self::logout();
            return redirect('/login');
        }

        if ($user->profile) {
            UploadService::deleteFile($user->profile);
        }
        $user->delete();
        session_flash('success', 'Profile Deleted Successfully. See You Again ❤️');

        return redirect('/login');
    }
}
