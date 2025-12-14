<?php

require_once __DIR__ . "/../core/services/ViewService.php";


if (!function_exists('abort')) {
    function abort(int $code = 500, string $message = '', array $data = [])
    {
        http_response_code($code);

        $accept       = $_SERVER['HTTP_ACCEPT'] ?? '';
        $contentType  = $_SERVER['CONTENT_TYPE'] ?? '';
        $isAjax       = ($_SERVER['HTTP_X_REQUESTED_WITH'] ?? '') === 'XMLHttpRequest';
        $isApi        = str_starts_with($_SERVER['REQUEST_URI'] ?? '', '/api');

        $wantsJson =
            str_contains($accept, 'application/json') ||
            str_contains($contentType, 'application/json') ||
            $isAjax ||
            $isApi;

        if ($wantsJson) {
            header('Content-Type: application/json; charset=utf-8');

            echo json_encode([
                'success' => false,
                'status'  => $code,
                'message' => $message ?: 'Request failed',
                'data'    => $data,
            ], JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);

            exit;
        }

        $viewFile = View::resolvePath("errors/{$code}");

        if (file_exists($viewFile)) {
            View::render("errors/{$code}", array_merge(
                ['message' => $message],
                $data
            ));
        } else {
            http_response_code(500);
            View::render("errors/500", [
                'message' => "Something Went Wrong (Error {$code})"
            ]);
        }

        exit;
    }
}
