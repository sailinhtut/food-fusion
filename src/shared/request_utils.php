<?php
require_once __DIR__ . "/session_utils.php";

if (!function_exists('input')) {
    function input(string $key, $default = null)
    {
        if (array_key_exists($key, $_POST)) {
            $value = $_POST[$key];
            session_old_form($key, $value);
            return $value;
        }

        if (array_key_exists($key, $_GET)) {
            $value = $_GET[$key];
            session_old_form($key, $value);
            return $value;
        }

        // Only store old value if default is scalar
        if (!is_array($default)) {
            session_old_form($key, $default);
        }

        return $default;
    }
}


if (!function_exists('query')) {
    function query(string $key, $default = null)
    {
        return $_GET[$key] ?? $default;
    }
}
