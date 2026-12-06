<?php
// Jalankan sekali melalui browser: http://localhost/mini-project-perpustakaan/seed_users.php
// Setelah akun berhasil dibuat, hapus file ini demi keamanan.
require_once __DIR__ . '/config/Database.php';

$db = new Database();
$users = [
    ['admin', 'admin123', 'admin'],
    ['editor', 'editor123', 'editor'],
    ['viewer', 'viewer123', 'viewer'],
];

$stmt = $db->getConnection()->prepare(
    'INSERT INTO users (username, password, role) VALUES (:username, :password, :role)
     ON DUPLICATE KEY UPDATE password = VALUES(password), role = VALUES(role)'
);

foreach ($users as [$username, $password, $role]) {
    $stmt->execute([
        'username' => $username,
        'password' => password_hash($password, PASSWORD_DEFAULT),
        'role' => $role,
    ]);
}

echo 'Akun awal berhasil dibuat. Hapus file seed_users.php sekarang.';
