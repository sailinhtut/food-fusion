<?php

class Auth
{
    private ?User $user = null;

    public function id()
    {
        return $this->user()->id ?? null;
    }

    public function check()
    {
        return $this->user() !== null;
    }

    public function isAdmin()
    {
        return $this->user() !== null && $this->user()->role === 'admin';
    }

    public function user()
    {
        if ($this->user !== null) return $this->user;

        if (!empty($_SESSION['user_id'])) {
            $this->user = User::find($_SESSION['user_id']);
            return $this->user;
        }

        if (!empty($_COOKIE['remember_me'])) {
            list($userId, $token) = explode('|', $_COOKIE['remember_me'], 2);

            $user = User::find((int)$userId);

            if ($user && $user->remember_token && password_verify($token, $user->remember_token)) {
                $_SESSION['user_id'] = $user->id;
                $this->user = $user;

                return $user;
            }
        }

        return null;
    }
}

if (!function_exists('auth')) {
    function auth()
    {
        static $auth = null;
        if (!$auth) $auth = new Auth();
        return $auth;
    }
}
