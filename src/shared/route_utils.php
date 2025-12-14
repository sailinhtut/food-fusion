<?php

require_once __DIR__ . "/../core/services/RouteService.php";

if (!function_exists('redirect')) {
    function redirect(string $url, int $status = 302)
    {
        // If URL is not absolute, convert to full URL
        if (!preg_match('#^https?://#i', $url)) {
            $url = rtrim(base_url(), '/') . '/' . ltrim($url, '/');
        }

        http_response_code($status);
        header('Location: ' . $url);
        exit;
    }
}

if (!function_exists('redirect_back')) {
    function redirect_back(string $fallback = '/')
    {
        $target = $_SERVER['HTTP_REFERER'] ?? $fallback;
        return redirect($target);
    }
}


if (!function_exists('route')) {
    function route(string $name, array $params = [])
    {
        $router = Router::getInstance();
        $routes = $router->getRoutes();

        foreach ($routes as $route) {
            if ($route['name'] === $name) {

                $url = $route['path'];

                // Replace parameters
                foreach ($params as $key => $value) {
                    $url = str_replace("{" . $key . "}", $value, $url);
                    $url = str_replace("{" . $key . "?}", $value, $url);
                }

                return app_url($url);
            }
        }

        throw new Exception("Route name '$name' not found.");
    }
}
