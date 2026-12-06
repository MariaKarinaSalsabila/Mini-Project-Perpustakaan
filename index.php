<?php
require_once __DIR__ . '/config/session.php';
requireLogin();
require_once __DIR__ . '/classes/Buku.php';

$bukuModel = new Buku();
$keyword = trim($_GET['q'] ?? '');
$daftarBuku = $bukuModel->all($keyword);
$flash = $_SESSION['flash'] ?? '';
unset($_SESSION['flash']);

$theme = $_COOKIE['theme'] ?? 'light';
if (!in_array($theme, ['light', 'dark'], true)) {
    $theme = 'light';
}
$canEdit = in_array($_SESSION['role'], ['admin', 'editor'], true);
$canDelete = $_SESSION['role'] === 'admin';
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Perpustakaan</title>
<link rel="stylesheet" href="style.css">
</head>
<body data-theme="<?= e($theme) ?>">
<header class="topbar">
    <div>
        <strong>Perpustakaan</strong>
        <span class="muted">Halo, <?= e($_SESSION['username']) ?> (<?= e($_SESSION['role']) ?>)</span>
    </div>
    <nav>
        <a href="theme.php?theme=<?= $theme === 'dark' ? 'light' : 'dark' ?>">Ganti tema</a>
        <a href="auth/logout.php">Logout</a>
    </nav>
</header>

<main class="container">
    <h1>Daftar Buku</h1>
    <?php if ($flash): ?><p class="notice"><?= e($flash) ?></p><?php endif; ?>

    <section class="toolbar">
        <form method="get" class="search-form">
            <input type="search" name="q" placeholder="Cari judul buku..." value="<?= e($keyword) ?>">
            <button type="submit">Cari</button>
            <a class="button secondary" href="index.php">Reset</a>
        </form>
        <?php if ($canEdit): ?><a class="button" href="tambah.php">+ Tambah Buku</a><?php endif; ?>
    </section>

    <p class="muted">Jumlah login pada browser ini (berdasarkan cookie): <?= e($_COOKIE['login_count'] ?? '0') ?></p>

    <div class="table-wrap">
    <table>
        <thead><tr><th>No.</th><th>Judul</th><th>Penulis</th><th>Stok</th><th>Aksi</th></tr></thead>
        <tbody>
        <?php if (!$daftarBuku): ?>
            <tr><td colspan="5">Belum ada data buku.</td></tr>
        <?php else: ?>
            <?php foreach ($daftarBuku as $i => $b): ?>
            <tr>
                <td><?= $i + 1 ?></td>
                <td><?= e($b['judul']) ?></td>
                <td><?= e($b['penulis']) ?></td>
                <td><?= e($b['stok']) ?></td>
                <td class="actions">
                    <?php if ($canEdit): ?><a href="edit.php?id=<?= (int) $b['id'] ?>">Edit</a><?php endif; ?>
                    <?php if ($canDelete): ?>
                    <form method="post" action="hapus.php" onsubmit="return confirm('Hapus buku ini?')">
                        <input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>">
                        <input type="hidden" name="id" value="<?= (int) $b['id'] ?>">
                        <button class="link-danger" type="submit">Hapus</button>
                    </form>
                    <?php endif; ?>
                    <?php if (!$canEdit): ?><span class="muted">Hanya lihat</span><?php endif; ?>
                </td>
            </tr>
            <?php endforeach; ?>
        <?php endif; ?>
        </tbody>
    </table>
    </div>
</main>
</body>
</html>
