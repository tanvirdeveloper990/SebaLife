<?php

// Router script for PHP's built-in server: serve static files directly, everything else via Laravel.
$path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

if ($path !== '/' && file_exists(__DIR__.'/public'.$path)) {
    return false;
}

require_once __DIR__.'/public/index.php';
