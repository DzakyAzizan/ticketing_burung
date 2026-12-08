<?php

$root = realpath(__DIR__ . '/..');
$uriPath = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH);
$uriPath = '/' . ltrim($uriPath, '/');

// Cegah akses langsung ke folder config
if (strpos($uriPath, '/config/') === 0 || $uriPath === '/config') {
    http_response_code(403);
    exit('Forbidden');
}

$target = $root . $uriPath;

// Jika membuka folder (misal / atau /admin), arahkan ke index.php di dalamnya
if (is_dir($target)) {
    $target = rtrim($target, '/\\') . '/index.php';
}

$realTarget = realpath($target);

if (
    $realTarget === false ||
    strpos($realTarget, $root) !== 0 ||
    pathinfo($realTarget, PATHINFO_EXTENSION) !== 'php' ||
    !is_file($realTarget)
) {
    http_response_code(404);
    exit('404 Not Found');
}

$relativeScript = str_replace('\\', '/', substr($realTarget, strlen($root)));
$_SERVER['SCRIPT_FILENAME'] = $realTarget;
$_SERVER['SCRIPT_NAME']     = $relativeScript;
$_SERVER['PHP_SELF']        = $relativeScript;

chdir(dirname($realTarget));

require $realTarget;