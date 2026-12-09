<?php

header('Content-Type: text/html; charset=UTF-8');
ini_set('display_errors', '1');
error_reporting(E_ALL);

$appRoot = realpath(__DIR__ . '/../app');
$uriPath = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH);
$uriPath = '/' . ltrim($uriPath, '/');

// Blokir akses langsung ke folder config
if (strpos($uriPath, '/config/') === 0 || $uriPath === '/config') {
    http_response_code(403);
    exit('Forbidden');
}

$target = $appRoot . $uriPath;

// Jika mengakses folder (misalnya /admin), pastikan diakhiri '/' lalu arahkan ke index.php
if (is_dir($target)) {
    if (substr($uriPath, -1) !== '/') {
        $qs = !empty($_SERVER['QUERY_STRING']) ? '?' . $_SERVER['QUERY_STRING'] : '';
        header('Location: ' . $uriPath . '/' . $qs, true, 302);
        exit;
    }
    $target .= 'index.php';
}

$realTarget = realpath($target);

// Pastikan file valid, berekstensi .php, dan berada di dalam folder app
if (
    $realTarget === false ||
    strpos($realTarget, $appRoot) !== 0 ||
    pathinfo($realTarget, PATHINFO_EXTENSION) !== 'php' ||
    !is_file($realTarget)
) {
    http_response_code(404);
    exit('404 Not Found');
}

// Sesuaikan variabel server dan direktori kerja agar include relatif tetap normal
$relativeScript = str_replace('\\', '/', substr($realTarget, strlen($appRoot)));
$_SERVER['SCRIPT_FILENAME'] = $realTarget;
$_SERVER['SCRIPT_NAME']     = $relativeScript;
$_SERVER['PHP_SELF']        = $relativeScript;

chdir(dirname($realTarget));

require $realTarget;