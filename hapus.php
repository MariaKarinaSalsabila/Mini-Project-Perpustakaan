<?php
require_once __DIR__ . '/config/session.php';
requireRole(['admin']);
require_once __DIR__ . '/classes/Buku.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit('Metode tidak diizinkan.');
}
verifyCsrf();
$id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
if ($id) {
    (new Buku())->delete((int) $id);
    $_SESSION['flash'] = 'Buku berhasil dihapus.';
}
header('Location: index.php');
exit;
