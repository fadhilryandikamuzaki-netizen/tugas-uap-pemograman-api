<?php
/**
 * Front Controller REST API Klinik Hewan.
 */

require_once __DIR__ . '/helpers.php';
require_once __DIR__ . '/controllers/AuthController.php';
require_once __DIR__ . '/controllers/PetController.php';
require_once __DIR__ . '/controllers/VisitController.php';
require_once __DIR__ . '/controllers/AiController.php';

try {
    $method = $_SERVER['REQUEST_METHOD'] ?? 'GET';
    $uriPath = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';

    // Ekstrak path setelah '/api' agar kompatibel baik di root maupun di subfolder (misal /UAS/api/...)
    $apiPos = strpos($uriPath, '/api');
    if ($apiPos !== false) {
        $route = substr($uriPath, $apiPos + 4);
    } else {
        $route = $uriPath;
    }

    // Jika diakses via /api/index.php/...
    if (str_starts_with($route, '/index.php')) {
        $route = substr($route, strlen('/index.php'));
    }

    $route = '/' . trim($route, '/');

    // Routing endpoint
    if ($method === 'POST' && $route === '/auth/login') {
        AuthController::login();
    } elseif ($method === 'POST' && $route === '/auth/logout') {
        AuthController::logout();
    } elseif ($method === 'GET' && $route === '/auth/me') {
        AuthController::me();
    } elseif ($method === 'GET' && $route === '/pets') {
        PetController::index();
    } elseif ($method === 'POST' && $route === '/pets') {
        PetController::store();
    } elseif ($method === 'GET' && preg_match('#^/pets/(\d+)/visits$#', $route, $m)) {
        PetController::visits((int)$m[1]);
    } elseif ($method === 'GET' && $route === '/visits/queue') {
        VisitController::queue();
    } elseif ($method === 'POST' && $route === '/visits') {
        VisitController::store();
    } elseif ($method === 'PATCH' && preg_match('#^/visits/(\d+)/status$#', $route, $m)) {
        VisitController::updateStatus((int)$m[1]);
    } elseif ($method === 'POST' && $route === '/ai/triage') {
        AiController::triage();
    } else {
        sendJson(404, [
            'success' => false,
            'message' => 'Endpoint tidak ditemukan.',
        ]);
    }
} catch (PDOException $e) {
    sendJson(500, [
        'success' => false,
        'message' => 'Terjadi kesalahan pada basis data.',
    ]);
} catch (Throwable $e) {
    sendJson(500, [
        'success' => false,
        'message' => 'Terjadi kesalahan pada server.',
    ]);
}
