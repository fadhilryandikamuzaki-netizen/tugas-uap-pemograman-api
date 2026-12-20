<?php
/**
 * Router untuk PHP Built-in Server:
 * Jalankan dengan: php -S localhost:8000 router.php
 */

$uriPath = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';

// Layani file statis langsung jika ada
$filePath = __DIR__ . $uriPath;
if ($uriPath !== '/' && is_file($filePath)) {
    return false;
}

// Arahkan request API ke api/index.php
if ($uriPath === '/api' || str_starts_with($uriPath, '/api/')) {
    require __DIR__ . '/api/index.php';
    exit;
}

// Default: arahkan ke halaman aplikasi di public/
if ($uriPath === '/' || $uriPath === '/index.php') {
    require __DIR__ . '/public/index.php';
    exit;
}

if ($uriPath === '/login' || $uriPath === '/login.php') {
    require __DIR__ . '/public/login.php';
    exit;
}

// Layani aset statis di folder public/
$publicFile = __DIR__ . '/public' . $uriPath;
if (is_file($publicFile)) {
    $ext = pathinfo($publicFile, PATHINFO_EXTENSION);
    $mimeTypes = [
        'css'  => 'text/css; charset=utf-8',
        'js'   => 'application/javascript; charset=utf-8',
        'png'  => 'image/png',
        'jpg'  => 'image/jpeg',
        'svg'  => 'image/svg+xml',
        'ico'  => 'image/x-icon',
    ];
    if (isset($mimeTypes[$ext])) {
        header('Content-Type: ' . $mimeTypes[$ext]);
    }
    readfile($publicFile);
    exit;
}

http_response_code(404);
echo '404 Not Found';
