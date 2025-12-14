<?php
require_once  __DIR__ . "/src/core/middlewares/SessionMiddleware.php";
require_once  __DIR__ . "/src/core/middlewares/CSRFMiddlware.php";
require_once  __DIR__ . "/src/core/middlewares/RateLimitMiddleware.php";

$is_production = false;

// leave this value empty when deploying in real domain.
// this value is just for those who run in local computer with 
// xamp apache server. It is required if you located this project in 
// htdocs subfolder like this C:\xamp\htdocs\foodfusion.
$xamp_project_folder_name = $is_production ? "/" : "/foodfusion";

return [
    'app' => [
        'name' => 'Food Fusion',
        'description' => 'Food Fusion is a space where people share, discover, and connect through delicious recipes.',
        'site_address' => '123 Tech Street, Yangon, Myanmar',
        'site_phone_1' => '959111222333',
        'site_phone_2' => '959444555666',
        'site_support_email' => 'support@foodfusion.com',
        'site_map_location_link' => 'https://maps.app.goo.gl/JcKJNjNfRj3Vwfrs7',
        'version' => '1.0.0',
        'base_url' => 'http://localhost' . $xamp_project_folder_name,
        'base_uri' => $xamp_project_folder_name,
    ],
    'database' => [
        'host' => 'localhost',
        'username' => 'root',
        'password' => '',
        'dbname' => 'foodfusion',
    ],
    'middlewares' => [
        SessionMiddleware::class,
        CSRFValidator::class,
        RateLimitMiddleware::class
    ],
    'upload' => [
        'allowed_types' => ['image/jpeg', 'image/png', 'application/pdf'],
        'max_size' => 5000000, // 5 MB
        'upload_path' =>  $xamp_project_folder_name .  '/public/media/',
    ],
];
