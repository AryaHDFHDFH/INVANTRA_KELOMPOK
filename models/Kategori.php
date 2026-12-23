<?php

declare(strict_types=1);

class Kategori
{
    private PDO $db;

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    // READ: semua kategori, untuk tabel dan dropdown
    public function getAll(): array
    {
        $sql = 'SELECT id, nama_kategori, deskripsi
                FROM kategori
                ORDER BY nama_kategori ASC';

        $stmt = $this->db->prepare($sql);
        $stmt->execute();

        return $stmt->fetchAll();
    }

    // READ: satu kategori, untuk form edit
    public function getById(int $id): array|false
    {
        $sql = 'SELECT id, nama_kategori, deskripsi
                FROM kategori
                WHERE id = :id';

        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetch();
    }

    // CREATE
    public function insert(array $data): bool
    {
        $sql = 'INSERT INTO kategori (nama_kategori, deskripsi)
                VALUES (:nama_kategori, :deskripsi)';

        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(':nama_kategori', $data['nama_kategori'], PDO::PARAM_STR);
        $stmt->bindParam(':deskripsi', $data['deskripsi'], PDO::PARAM_STR);

        return $stmt->execute();
    }

    // UPDATE
    public function update(int $id, array $data): bool
    {
        $sql = 'UPDATE kategori
                SET nama_kategori = :nama_kategori,
                    deskripsi = :deskripsi
                WHERE id = :id';

        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(':nama_kategori', $data['nama_kategori'], PDO::PARAM_STR);
        $stmt->bindParam(':deskripsi', $data['deskripsi'], PDO::PARAM_STR);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);

        return $stmt->execute();
    }

    // DELETE: true hanya jika ada baris yang benar-benar terhapus
    public function delete(int $id): bool
    {
        $sql = 'DELETE FROM kategori WHERE id = :id';

        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->rowCount() > 0;
    }

    // Jumlah kategori, untuk dashboard
    public function countAll(): int
    {
        $stmt = $this->db->prepare('SELECT COUNT(*) FROM kategori');
        $stmt->execute();

        return (int) $stmt->fetchColumn();
    }
}