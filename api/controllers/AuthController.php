<?php
/**
 * Controller autentikasi petugas klinik.
 */

require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../helpers.php';

class AuthController
{
    public static function login(): never
    {
        $body = getJsonBody();
        $username = cleanString($body['username'] ?? '');
        $password = (string)($body['password'] ?? '');

        if ($username === '' || $password === '') {
            sendJson(422, [
                'success' => false,
                'message' => 'Nama pengguna dan kata sandi wajib diisi.',
            ]);
        }

        $pdo = getDbConnection();
        $stmt = $pdo->prepare('SELECT id, username, password_hash, full_name, role FROM users WHERE username = :username LIMIT 1');
        $stmt->execute(['username' => $username]);
        $user = $stmt->fetch();

        if (!$user || !password_verify($password, $user['password_hash'])) {
            sendJson(401, [
                'success' => false,
                'message' => 'Nama pengguna atau kata sandi salah.',
            ]);
        }

        startAppSession();
        session_regenerate_id(true);

        $sessionUser = [
            'id'        => (int)$user['id'],
            'username'  => $user['username'],
            'full_name' => $user['full_name'],
            'role'      => $user['role'],
        ];
        $_SESSION['user'] = $sessionUser;

        sendJson(200, [
            'success' => true,
            'message' => 'Login berhasil.',
            'data'    => $sessionUser,
        ]);
    }

    public static function logout(): never
    {
        startAppSession();
        $_SESSION = [];
        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();
            setcookie(
                session_name(),
                '',
                time() - 42000,
                $params['path'],
                $params['domain'],
                $params['secure'],
                $params['httponly']
            );
        }
        session_destroy();

        sendJson(200, [
            'success' => true,
            'message' => 'Logout berhasil.',
        ]);
    }

    public static function me(): never
    {
        $user = requireAuth();
        sendJson(200, [
            'success' => true,
            'data'    => $user,
        ]);
    }
}
