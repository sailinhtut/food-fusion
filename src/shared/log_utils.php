<?php


if (!function_exists('log_message')) {

    function log_message(string $message, string $level = 'INFO')
    {
        $logFile = __DIR__ . '/../../storage/logs/app.log';

        if (!is_dir(dirname($logFile))) {
            mkdir(dirname($logFile), 0777, true);
        }

        $date = date('Y-m-d H:i:s');
        $formatted = "[$date] [$level] $message" . PHP_EOL;

        file_put_contents($logFile, $formatted, FILE_APPEND | LOCK_EX);
    }
}
