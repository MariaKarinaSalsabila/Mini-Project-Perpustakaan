<?php
require_once __DIR__ . '/config/session.php';
requireLogin();

$theme = $_GET['theme'] ?? 'light';
if (!in_array($theme, ['light', 'dark'], true)) {
    $theme = 'light';
}
setcookie('theme', $theme, [
    'expires' => time() + (30 * 24 * 60 * 60),
    'path' => '/',
    'secure' => false, // localhost HTTP; ubah true pada HTTPS.
    'httponly' => true,
    'samesite' => 'Lax',
]);
header('Location: index.php');
exit;
