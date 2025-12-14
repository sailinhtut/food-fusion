<?php

class CSRFValidator
{
    protected string $sessionKey = 'csrf_token';

    public function handle($request, $next)
    {
        // 1. Create token if user has none
        if (!$this->hasToken()) {
            $this->generateToken();
        }

        // 2. Only validate unsafe HTTP methods
        if (!$this->isReadingRequest() && !$this->isValidToken()) {
            http_response_code(419);
            abort(419, "CSRF token mismatch.");
        }


        return $next($request);
    }

    protected function hasToken(): bool
    {
        return isset($_SESSION[$this->sessionKey]);
    }

    protected function generateToken(): void
    {
        $_SESSION[$this->sessionKey] = bin2hex(random_bytes(32));
    }

    protected function isReadingRequest(): bool
    {
        return in_array($_SERVER['REQUEST_METHOD'], ['GET', 'HEAD', 'OPTIONS']);
    }

    protected function incomingToken(): ?string
    {
        if (!empty($_POST['csrf_token'])) return $_POST['csrf_token'];
        if (!empty($_SERVER['HTTP_X_CSRF_TOKEN'])) return $_SERVER['HTTP_X_CSRF_TOKEN'];
        return null;
    }

    protected function isValidToken(): bool
    {
        $submitted = $this->incomingToken();
        $session   = $_SESSION[$this->sessionKey] ?? null;
        if (!$submitted || !$session) return false;
        return hash_equals($session, $submitted);
    }
}
