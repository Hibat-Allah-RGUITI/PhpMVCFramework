<?php

define('DS', DIRECTORY_SEPARATOR);
define('ROOT', dirname(dirname(__FILE__)));

$url=$_GET['url'] ?? '';
if ($url === '') {
    $requestPath = $_SERVER['REQUEST_URI'] ?? '';
    $parsedPath = parse_url($requestPath, PHP_URL_PATH);
    $url = is_string($parsedPath) ? trim($parsedPath, '/') : '';
    // If someone hits /index.php/... keep only the routed part.
    if (str_starts_with($url, 'index.php/')) {
        $url = substr($url, strlen('index.php/'));
    } elseif ($url === 'index.php') {
        $url = '';
    }
}

require_once(ROOT.DS.'library'.DS.'bootstrap.php');