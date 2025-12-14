<?php



if (!function_exists('config')) {
    function config($key, $default = null)
    {
        static $config = null;

        if ($config === null) {
            $config = include __DIR__ . '/../../configs.php';
        }

        $keys = explode('.', $key);
        $value = $config;

        foreach ($keys as $k) {
            if (isset($value[$k])) {
                $value = $value[$k];
            } else {
                return $default;
            }
        }
        return $value;
    }
}


if (!function_exists('response')) {
    function response(string $content = '', int $status = 200, array $headers = [])
    {
        http_response_code($status);
        foreach ($headers as $key => $value) {
            header("$key: $value");
        }

        echo $content;
        exit;
    }
}

if (!function_exists('csrf_token')) {
    function csrf_token()
    {
        return $_SESSION['csrf_token'] ?? null;
    }
}

if (!function_exists('csrf_field')) {
    function csrf_field()
    {
        return '<input type="hidden" name="csrf_token" value="' . csrf_token() . '">';
    }
}
