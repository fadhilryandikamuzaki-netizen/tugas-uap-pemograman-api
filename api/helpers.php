<?php
/**
 * Helper umum untuk REST API (JSON response, session auth, validasi).
 */

function startAppSession(): void
{
    if (session_status() === PHP_SESSION_NONE) {
        session_set_cookie_params([
            'lifetime' => 0,
            'path'     => '/',
            'httponly' => true,
            'samesite' => 'Lax',
        ]);
        session_start();
    }
}

function sendJson(int $statusCode, array $payload): never
{
    http_response_code($statusCode);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($payload, JSON_UNESCAPED_UNICODE);
    exit;
}

function getJsonBody(): array
{
    $raw = file_get_contents('php://input');
    if ($raw === false || trim($raw) === '') {
        return [];
    }
    $decoded = json_decode($raw, true);
    if (!is_array($decoded)) {
        sendJson(400, [
            'success' => false,
            'message' => 'Format JSON tidak valid.',
        ]);
    }
    return $decoded;
}

function requireAuth(): array
{
    startAppSession();
    if (empty($_SESSION['user']) || !is_array($_SESSION['user'])) {
        sendJson(401, [
            'success' => false,
            'message' => 'Silakan login terlebih dahulu.',
        ]);
    }
    return $_SESSION['user'];
}

function cleanString(?string $value): string
{
    return trim((string)$value);
}
