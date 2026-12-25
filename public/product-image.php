<?php
declare(strict_types=1);
define('APP_NO_SESSION', true);
require_once dirname(__DIR__) . '/core.php';
header('X-Content-Type-Options: nosniff');
$filename = $_GET['file'] ?? '';
if (!is_string($filename) || strlen($filename) > 120) {
    $filename = '';
}
$resolved = (new App\Services\ImageStorage(APP_ROOT . '/storage/products'))->resolve($filename);
header('Content-Type: ' . $resolved['mime']);
header('Content-Length: ' . filesize($resolved['path']));
header('Cache-Control: public, max-age=3600');
readfile($resolved['path']);
