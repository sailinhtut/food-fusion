<?php


if (!function_exists('safer_html')) {
    function safer_html(?string $value): string
    {
        if (!$value) {
            return '';
        }
        $decoded = html_entity_decode($value, ENT_QUOTES | ENT_HTML5, 'UTF-8');

        $cleanValue = preg_replace(
            '#<(script|object|embed|applet|meta|style)(.*?)>(.*?)</\1>#is',
            '',
            $decoded
        );

        return $cleanValue ?? '';
    }
}

if (!function_exists('format_number_short')) {
    function format_number_short($num)
    {
        if ($num >= 1000000) {
            // 1M, 2.5M, etc.
            return round($num / 1000000, ($num >= 10000000 ? 0 : 1)) . 'M';
        } elseif ($num >= 1000) {
            // 1K, 2.4K, etc.
            return round($num / 1000, ($num >= 10000 ? 0 : 1)) . 'K';
        }

        return (string)$num;
    }
}

if (!function_exists('format_datetime')) {
    function format_datetime($datetime)
    {
        if (!$datetime) return null;

        date_default_timezone_set('Asia/Bangkok');

        return (new DateTime($datetime))->format('h:i A d/m/Y');
    }
}

if (!function_exists('time_ago')) {
    function time_ago($datetime)
    {
        if (!$datetime) return null;

        date_default_timezone_set('Asia/Bangkok');

        $now = time();
        $time = strtotime($datetime);
        $diff = $now - $time;

        if ($diff < 0) {
            $diff = abs($diff);
            $future = true;
        } else {
            $future = false;
        }

        $units = [
            31536000 => 'y',
            2592000  => 'mo',
            604800   => 'w',
            86400    => 'd',
            3600     => 'h',
            60       => 'm',
            1        => 's'
        ];

        foreach ($units as $secs => $label) {
            $value = floor($diff / $secs);
            if ($value >= 1) {
                return $future
                    ? "in {$value}{$label}"
                    : "{$value}{$label} ago";
            }
        }

        return 'Just now';
    }
}
