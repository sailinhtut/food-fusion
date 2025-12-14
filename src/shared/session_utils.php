<?php

if (!function_exists('session')) {
    function session(string $key, $value = null)
    {
        if ($value === null) {
            return $_SESSION[$key] ?? null;
        }

        $_SESSION[$key] = $value;
        return $value;
    }
}

if (!function_exists('session_all')) {
    function session_all(): array
    {
        return $_SESSION;
    }
}

if (!function_exists('session_delete')) {
    function session_delete(string $key): void
    {
        if (isset($_SESSION[$key])) {
            unset($_SESSION[$key]);
        }
    }
}

if (!function_exists('session_clear')) {
    function session_clear(): void
    {
        $_SESSION = [];
        session_unset();
    }
}

if (!function_exists('session_flash')) {
    function session_flash(string $key, $value = null)
    {
        if ($value !== null) {
            $_SESSION['_flash']['new'][$key] = $value;
            return $value;
        }

        // Get flash from previous request (old), don't remove
        return $_SESSION['_flash']['old'][$key] ?? null;
    }
}

if (!function_exists('session_flash_exist')) {
    function session_flash_exist(string $key)
    {
        return isset($_SESSION['_flash']['old'][$key]);
    }
}

if (!function_exists('session_flash_forget')) {
    function session_flash_forget(string $key)
    {
        unset($_SESSION['_flash']['old'][$key]);
        unset($_SESSION['_flash']['new'][$key]);
    }
}

if (!function_exists('session_old_form')) {
    function session_old_form(string $key, $value = null)
    {
        if ($value === null) {
            $saved_value = $_SESSION['_old'][$key] ?? null;
            return $saved_value;
        }

        $_SESSION['_old'][$key] = $value;

        return $value;
    }
}

if (!function_exists('session_old_clear')) {
    function session_old_clear(string $key = "")
    {
        if (empty($key)) {
            unset($_SESSION['_old']);
            $_SESSION['_old'] = [];
        } else {
            unset($_SESSION['_old'][$key]);
        }
    }
}

if (!function_exists('remove_all_cookies')) {
    function remove_all_cookies()
    {
        if (empty($_COOKIE)) {
            return;
        }

        foreach ($_COOKIE as $name => $value) {

            setcookie($name, '', time() - 3600, '/');
            setcookie($name, '', time() - 3600, '/', '', false, true);
            setcookie($name, '', time() - 3600, '/', '', true, true);

            if (isset($_SERVER['HTTP_HOST'])) {
                $domain = $_SERVER['HTTP_HOST'];
                setcookie($name, '', time() - 3600, '/', $domain);
                setcookie($name, '', time() - 3600, '/', '.' . $domain);
            }
        }
        return redirect('/');
    }
}
