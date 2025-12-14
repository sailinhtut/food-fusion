<?php

class SessionMiddleware
{
    public function handle($request, $next)
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        if (!isset($_SESSION['_flash'])) {
            $_SESSION['_flash'] = [
                'old' => [],
                'new' => []
            ];
        }

        $_SESSION['_flash']['old'] = $_SESSION['_flash']['new'] ?? [];
        $_SESSION['_flash']['new'] = [];
        
        $response =  $next($request);
        session_old_clear();

        return $response;
    }
}
