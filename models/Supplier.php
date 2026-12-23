<?php

declare(strict_types=1);

class Supplier
{
    private PDO $db;

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    // READ: semua supplier, untuk tabel dan dropdown
    public function getAll(): array
    {
        $sql = 'SELECT id, nama_supplier, alamat, telepon
                FROM supplier
                ORDER BY nama_supplier ASC';

        $stmt = $this->db->prepare($sql);
        $stmt->execute();

        return $stmt->fetchAll();
    }

    // READ: satu supplier, untuk form edit
    public function getById(int $id): array|false
    {
        $sql = 'SELECT id, nama_supplier, alamat, telepon
                FROM supplier
                WHERE id = :id';

        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetch();
    }

    //create
    public function insert(array $data): bool
    {
        $sql = 'INSERT INTO supplier (nama_supplier, alamat, telepon)
                VALUES (:nama_supplier, :alamat, :telepon)';

        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(':nama_supplier', $data['nama_supplier'], PDO::PARAM_STR);
        $stmt->bindParam(':alamat', $data['alamat'], PDO::PARAM_STR);
        $stmt->bindParam(':telepon', $data['telepon'], PDO::PARAM_STR);

        return $stmt->execute();
    }

    //update
    public function update(int $id, array $data): bool
    {
        $sql = 'UPDATE supplier
                SET nama_supplier = :nama_supplier,
                    alamat = :alamat,
                    telepon = :telepon
                WHERE id = :id';

        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $stmt->bindParam(':nama_supplier', $data['nama_supplier'], PDO::PARAM_STR);
        $stmt->bindParam(':alamat', $data['alamat'], PDO::PARAM_STR);
        $stmt->bindParam(':telepon', $data['telepon'], PDO::PARAM_STR);

        return $stmt->execute();
    }

    //delete
    public function delete(int $id): bool
    {
        $sql = 'DELETE FROM supplier WHERE id = :id';

        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->rowCount() > 0;
    }

    // Jumlah supplier, untuk dashboard
    public function countAll(): int
    {
        $stmt = $this->db->prepare('SELECT COUNT(*) FROM supplier');
        $stmt->execute();

        return (int) $stmt->fetchColumn();
    }
}

