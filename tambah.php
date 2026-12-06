<?php
require_once __DIR__ . '/config/session.php';
requireRole(['admin', 'editor']);
require_once __DIR__ . '/classes/Buku.php';

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verifyCsrf();
    $judul = trim($_POST['judul'] ?? '');
    $penulis = trim($_POST['penulis'] ?? '');
    $stokRaw = trim($_POST['stok'] ?? '');

    if ($judul === '') {
        $error = 'Judul buku tidak boleh kosong.';
    } elseif ($stokRaw === '' || filter_var($stokRaw, FILTER_VALIDATE_INT) === false || (int) $stokRaw < 0) {
        $error = 'Stok harus berupa bilangan bulat dan tidak boleh negatif.';
    } else {
        (new Buku())->create($judul, $penulis, (int) $stokRaw);
        $_SESSION['flash'] = 'Buku berhasil ditambahkan.';
        header('Location: index.php');
        exit;
    }
}
?>
<!DOCTYPE html><html lang="id"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Tambah Buku</title><link rel="stylesheet" href="style.css"></head>
<body><main class="container narrow">
<h1>Tambah Buku</h1>
<?php if ($error): ?><p class="error"><?= e($error) ?></p><?php endif; ?>
<form method="post" class="panel">
<input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>">
<label>Judul Buku</label><input name="judul" value="<?= e($_POST['judul'] ?? '') ?>" required>
<label>Penulis</label><input name="penulis" value="<?= e($_POST['penulis'] ?? '') ?>">
<label>Stok</label><input type="number" name="stok" min="0" step="1" value="<?= e($_POST['stok'] ?? '0') ?>" required>
<button type="submit">Simpan</button> <a class="button secondary" href="index.php">Kembali</a>
</form></main></body></html>
