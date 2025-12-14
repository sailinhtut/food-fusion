<?php

if (!function_exists('e')) {
    function e($value)
    {
        return htmlspecialchars($value, ENT_QUOTES, 'UTF-8', false);
    }
}

if (!function_exists('attr')) {
    function attr($value)
    {
        return htmlspecialchars($value, ENT_QUOTES | ENT_HTML401, 'UTF-8');
    }
}

if (!function_exists('safe_html')) {
    function safe_html($value, $allowed = '<br><b><strong><i><em><u>')
    {
        return strip_tags($value, $allowed);
    }
}

if (!function_exists('js')) {
    function js($value)
    {
        return json_encode($value, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT);
    }
}
