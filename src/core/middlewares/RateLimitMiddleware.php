<?php

class RateLimitMiddleware
{
    protected int $maxAttempts;
    protected int $decayMinutes;
    protected int $lockMinutes = 3;
    protected string $key;

    public function __construct(int $maxAttempts = 60, int $decayMinutes = 1)
    {
        $this->maxAttempts  = $maxAttempts;
        $this->decayMinutes = $decayMinutes;
        $this->key = 'rate_limit_' . md5($this->resolveKey());
    }

    public function handle($request, $next)
    {
        $now   = time();
        $decay = $this->decayMinutes * 60;
        $lock  = $this->lockMinutes * 60;

        $data = $_SESSION[$this->key] ?? [
            'count'      => 0,
            'start'      => $now,
            'lock_until' => null,
        ];

        $data['count']      ??= 0;
        $data['start']      ??= $now;
        $data['lock_until'] ??= null;

        if ($data['lock_until'] && $now < $data['lock_until']) {
            $remaining = $data['lock_until'] - $now;

            if ($_SERVER['REQUEST_METHOD'] === 'GET') {
                return abort(429, '', ['seconds' => $remaining]);
            }

            session_flash('rate_limit', $remaining);
            return redirect_back();
        }

        if ($now - $data['start'] >= $decay) {
            $data['count'] = 0;
            $data['start'] = $now;
        }

        if ($data['count'] >= $this->maxAttempts) {
            $data['lock_until'] = $now + $lock;
            $_SESSION[$this->key] = $data;

            if ($_SERVER['REQUEST_METHOD'] === 'GET') {
                return abort(429, '', ['seconds' => $lock]);
            }

            session_flash('rate_limit', $lock);
            return redirect_back();
        }

        $data['count']++;
        $_SESSION[$this->key] = $data;

        return $next($request);
    }

    protected function resolveKey(): string
    {
        return $_SERVER['REMOTE_ADDR'] . '|' . ($_SERVER['REQUEST_URI'] ?? '');
    }
}
