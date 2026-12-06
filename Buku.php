<?php
declare(strict_types=1);

require_once __DIR__ . '/../config/Database.php';

class Buku extends Database
{
    public function all(string $keyword = ''): array
    {
        if ($keyword !== '') {
            $stmt = $this->conn->prepare(
                'SELECT * FROM buku WHERE judul LIKE :keyword ORDER BY id DESC'
            );
            $stmt->execute(['keyword' => '%' . $keyword . '%']);
            return $stmt->fetchAll();
        }

        $stmt = $this->conn->prepare('SELECT * FROM buku ORDER BY id DESC');
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function find(int $id): array|false
    {
        $stmt = $this->conn->prepare('SELECT * FROM buku WHERE id = :id');
        $stmt->execute(['id' => $id]);
        return $stmt->fetch();
    }

    public function create(string $judul, string $penulis, int $stok): bool
    {
        $stmt = $this->conn->prepare(
            'INSERT INTO buku (judul, penulis, stok) VALUES (:judul, :penulis, :stok)'
        );
        return $stmt->execute([
            'judul' => $judul,
            'penulis' => $penulis,
            'stok' => $stok,
        ]);
    }

    public function update(int $id, string $judul, string $penulis, int $stok): bool
    {
        $stmt = $this->conn->prepare(
            'UPDATE buku SET judul = :judul, penulis = :penulis, stok = :stok WHERE id = :id'
        );
        return $stmt->execute([
            'id' => $id,
            'judul' => $judul,
            'penulis' => $penulis,
            'stok' => $stok,
        ]);
    }

    public function delete(int $id): bool
    {
        $stmt = $this->conn->prepare('DELETE FROM buku WHERE id = :id');
        return $stmt->execute(['id' => $id]);
    }
}
