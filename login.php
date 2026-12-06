<?php
require_once __DIR__ . '/../config/session.php';
require_once __DIR__ . '/../config/Database.php';

if (isset($_SESSION['user_id'])) {
    header('Location: ../index.php');
    exit;
}

$error = '';
$flash = $_SESSION['flash'] ?? '';
unset($_SESSION['flash']);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verifyCsrf();
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($username === '' || $password === '') {
        $error = 'Username dan password wajib diisi.';
    } else {
        $db = new Database();
        $stmt = $db->getConnection()->prepare('SELECT id, username, password, role FROM users WHERE username = :username LIMIT 1');
        $stmt->execute(['username' => $username]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password'])) {
            session_regenerate_id(true);
            $_SESSION['user_id'] = (int) $user['id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['role'] = $user['role'];
            $_SESSION['last_activity'] = time();

            // Cookie counter hanya contoh pembelajaran, bukan sumber data keamanan.
            $count = isset($_COOKIE['login_count']) ? (int) $_COOKIE['login_count'] : 0;
            setcookie('login_count', (string) ($count + 1), [
                'expires' => time() + (30 * 24 * 60 * 60),
                'path' => '/',
                'secure' => false, // localhost HTTP; ubah true pada HTTPS.
                'httponly' => true,
                'samesite' => 'Lax',
            ]);

            header('Location: ../index.php');
            exit;
        }
        $error = 'Username atau password salah.';
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Login - Perpustakaan</title>
<link rel="stylesheet" href="../style.css">
</head>
<body class="auth-page">
<main class="auth-card">
    <h1>Login Perpustakaan</h1>
    <?php if ($flash): ?><p class="notice"><?= e($flash) ?></p><?php endif; ?>
    <?php if ($error): ?><p class="error"><?= e($error) ?></p><?php endif; ?>
    <form method="post">
        <input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>">
        <label>Username</label>
        <input type="text" name="username" required autocomplete="username">
        <label>Password</label>
        <input type="password" name="password" required autocomplete="current-password">
        <button type="submit">Login</button>
    </form>
    <p class="muted">Akun awal dibuat melalui seed_users.php.</p>
</main>
</body>
</html>
