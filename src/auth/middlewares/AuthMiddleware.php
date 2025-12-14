<?php


class AuthMiddleware
{
    public function handle($request, $next)
    {
        if (is_uri('/admin/*') && !auth()->isAdmin()) {
            session_flash('error', 'You are not authorized to access admin area.');
            return redirect_back('/');
        }

        if (!auth()->check()) {
            return redirect('/login');
        }
        return $next($request);
    }
}
