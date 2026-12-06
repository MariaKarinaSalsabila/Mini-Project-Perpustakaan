<?php
declare(strict_types=1);

// Konfigurasi ini harus dijalankan sebelum session_start() dan sebelum output HTML.
ini_set('session.use_strict_mode', '1');
ini_set('session.use_only_cookies', '1');

session_set_cookie_params([
    'lifetime' => 0,
    'path' => '/',
    'secure' => false, // localhost XAMPP memakai HTTP; ubah true jika sudah HTTPS.
    'httponly' => true,
    'samesite' => 'Lax',
]);

session_start();

$idleLimit = 120; // 2 menit tidak aktif, sesuai latihan materi.

// Periksa idle timeout hanya untuk pengguna yang sudah login.
if (isset($_SESSION['user_id'], $_SESSION['last_activity'])) {
    if (time() - (int) $_SESSION['last_activity'] > $idleLimit) {
        $_SESSION = [];
        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();
            setcookie(session_name(), '', [
                'expires' => time() - 42000,
                'path' => $params['path'],
                'domain' => $params['domain'],
                'secure' => $params['secure'],
                'httponly' => $params['httponly'],
                'samesite' => 'Lax',
            ]);
        }
        session_destroy();
        session_start();
        $_SESSION['flash'] = 'Sesi Anda berakhir. Silakan login kembali.';
        header('Location: /mini-project-perpustakaan/auth/login.php');
        exit;
    }

    $_SESSION['last_activity'] = time();
}

function e(mixed $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

function requireLogin(): void
{
    if (!isset($_SESSION['user_id'])) {
        $_SESSION['flash'] = 'Silakan login terlebih dahulu.';
        header('Location: /mini-project-perpustakaan/auth/login.php');
        exit;
    }
}

function requireRole(array $allowedRoles): void
{
    requireLogin();

    if (!in_array($_SESSION['role'] ?? '', $allowedRoles, true)) {
        http_response_code(403);
        exit('403 - Anda tidak memiliki hak akses untuk halaman ini.');
    }
}

function csrfToken(): string
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function verifyCsrf(): void
{
    $token = $_POST['csrf_token'] ?? '';
    if (!is_string($token) || !hash_equals($_SESSION['csrf_token'] ?? '', $token)) {
        http_response_code(419);
        exit('Permintaan tidak valid. Muat ulang halaman dan coba lagi.');
    }
}
