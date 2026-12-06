<?php
require_once __DIR__ . '/config/session.php';
requireRole(['admin', 'editor']);
require_once __DIR__ . '/classes/Buku.php';

$model = new Buku();
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$id || !($buku = $model->find((int) $id))) {
    http_response_code(404);
    exit('Buku tidak ditemukan.');
}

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
        $model->update((int) $id, $judul, $penulis, (int) $stokRaw);
        $_SESSION['flash'] = 'Buku berhasil diperbarui.';
        header('Location: index.php');
        exit;
    }
}
$judulValue = $_POST['judul'] ?? $buku['judul'];
$penulisValue = $_POST['penulis'] ?? $buku['penulis'];
$stokValue = $_POST['stok'] ?? $buku['stok'];
?>
<!DOCTYPE html><html lang="id"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Edit Buku</title><link rel="stylesheet" href="style.css"></head>
<body><main class="container narrow">
<h1>Edit Buku</h1>
<?php if ($error): ?><p class="error"><?= e($error) ?></p><?php endif; ?>
<form method="post" class="panel">
<input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>">
<label>Judul Buku</label><input name="judul" value="<?= e($judulValue) ?>" required>
<label>Penulis</label><input name="penulis" value="<?= e($penulisValue) ?>">
<label>Stok</label><input type="number" name="stok" min="0" step="1" value="<?= e($stokValue) ?>" required>
<button type="submit">Perbarui</button> <a class="button secondary" href="index.php">Kembali</a>
</form></main></body></html>
