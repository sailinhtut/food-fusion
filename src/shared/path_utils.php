<?php

require_once __DIR__ . "/web_utils.php";

if (!function_exists('base_url')) {
    function base_url(bool $include_scheme = true, bool $include_host = true, bool $include_uri = true)
    {
        $root = rtrim(config('app.base_url'), '/');
        $parsed = parse_url($root);

        $scheme = $parsed['scheme'] ?? 'http';
        $host   = $parsed['host'] ?? '';
        $port   = isset($parsed['port']) ? ':' . $parsed['port'] : '';
        $path   = $parsed['path'] ?? '';

        if (!$include_scheme && !$include_host && !$include_uri) {
            return $scheme . '://' . $host . $port . $path . '/';
        }

        $result = '';

        if ($include_scheme) {
            $result .= $scheme . '://';
        }

        if ($include_host) {
            $result .= $host . $port;
        }

        if ($include_uri) {
            $result .= $path;
        }

        return rtrim($result, '/') . '/';
    }
}

if (!function_exists('app_url')) {
    function app_url($path = '')
    {
        return base_url() . ltrim($path, '/');
    }
}


if (!function_exists('json')) {
    function json($data = [], $status = 200)
    {
        http_response_code($status);
        header('Content-Type: application/json');
        echo json_encode($data);
        exit;
    }
}

if (!function_exists('is_uri')) {
    function is_uri($pattern)
    {
        $current = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
        if (is_array($pattern)) {
            foreach ($pattern as $p) {
                if (is_uri($p)) {
                    return true;
                }
            }
            return false;
        }
        $current = '/' . trim($current, '/');
        $base = '/' . trim(config('app.base_uri'), '/');
        if (!str_starts_with($pattern, $base)) {
            $pattern = $base . '/' . ltrim($pattern, '/');
        }
        $pattern = '/' . trim($pattern, '/');
        if (str_ends_with($pattern, '/*')) {
            $basePattern = rtrim($pattern, '/*');
            return str_starts_with($current, $basePattern);
        }
        return $current === $pattern;
    }
}

if (!function_exists('generateSocialLinks')) {
    function generateSocialLinks(array $data = []): array
    {
        $url   = urlencode($data['url']);
        $title = urlencode($data['title'] ?? '');
        $desc  = urlencode(substr(strip_tags($data['description'] ?? ''), 0, 100));
        $image = urlencode($data['image'] ?? '');

        return [
            'facebook' => "https://www.facebook.com/sharer/sharer.php?u={$url}",
            'twitter'  => "https://twitter.com/intent/tweet?url={$url}&text={$title}",
            'linkedin' => "https://www.linkedin.com/shareArticle?url={$url}&title={$title}&summary={$desc}",
            'whatsapp' => "https://api.whatsapp.com/send?text={$title}%20{$url}",
            'telegram' => "https://t.me/share/url?url={$url}&text={$title}",
        ];
    }
}
