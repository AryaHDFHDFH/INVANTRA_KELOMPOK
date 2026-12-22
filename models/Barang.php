<?php

declare(strict_types=1);

class Barang
{
    private PDO $db;

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    // READ: semua barang beserta nama kategori dan supplier
    public function getAll(): array
    {
        $sql = 'SELECT barang.*, kategori.nama_kategori, supplier.nama_supplier
                FROM barang
                LEFT JOIN kategori ON barang.kategori_id = kategori.id
                LEFT JOIN supplier ON barang.supplier_id = supplier.id
                ORDER BY barang.id DESC';

        $stmt = $this->db->prepare($sql);
        $stmt->execute();

        return $stmt->fetchAll();
    }

    // READ: satu barang, untuk halaman detail dan form edit
    public function getById(int $id): array|false
    {
        $sql = 'SELECT barang.*, kategori.nama_kategori, supplier.nama_supplier
                FROM barang
                LEFT JOIN kategori ON barang.kategori_id = kategori.id
                LEFT JOIN supplier ON barang.supplier_id = supplier.id
                WHERE barang.id = :id';

        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetch();
    }

    // CREATE
    public function insert(array $data): bool
    {
        $sql = 'INSERT INTO barang
                    (kode_barang, nama_barang, kategori_id, supplier_id, stok, harga, gambar)
                VALUES
                    (:kode_barang, :nama_barang, :kategori_id, :supplier_id, :stok, :harga, :gambar)';

        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(':kode_barang', $data['kode_barang'], PDO::PARAM_STR);
        $stmt->bindParam(':nama_barang', $data['nama_barang'], PDO::PARAM_STR);
        $stmt->bindParam(':kategori_id', $data['kategori_id'], PDO::PARAM_INT);
        $stmt->bindParam(':supplier_id', $data['supplier_id'], PDO::PARAM_INT);
        $stmt->bindParam(':stok', $data['stok'], PDO::PARAM_INT);
        $stmt->bindParam(':harga', $data['harga'], PDO::PARAM_STR); // PDO tidak punya tipe desimal
        $stmt->bindParam(':gambar', $data['gambar'], PDO::PARAM_STR);

        return $stmt->execute();
    }

    // UPDATE
    public function update(int $id, array $data): bool
    {
        $sql = 'UPDATE barang
                SET kode_barang = :kode_barang,
                    nama_barang = :nama_barang,
                    kategori_id = :kategori_id,
                    supplier_id = :supplier_id,
                    stok = :stok,
                    harga = :harga,
                    gambar = :gambar
                WHERE id = :id';

        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(':kode_barang', $data['kode_barang'], PDO::PARAM_STR);
        $stmt->bindParam(':nama_barang', $data['nama_barang'], PDO::PARAM_STR);
        $stmt->bindParam(':kategori_id', $data['kategori_id'], PDO::PARAM_INT);
        $stmt->bindParam(':supplier_id', $data['supplier_id'], PDO::PARAM_INT);
        $stmt->bindParam(':stok', $data['stok'], PDO::PARAM_INT);
        $stmt->bindParam(':harga', $data['harga'], PDO::PARAM_STR);
        $stmt->bindParam(':gambar', $data['gambar'], PDO::PARAM_STR);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);

        return $stmt->execute();
    }

    // DELETE: true hanya jika ada baris yang benar-benar terhapus
    public function delete(int $id): bool
    {
        $sql = 'DELETE FROM barang WHERE id = :id';

        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->rowCount() > 0;
    }

    // Dipanggil Controller untuk memastikan kolom gambar tersedia
    public function hasGambarColumn(): bool
    {
        $sql = "SELECT COUNT(*)
                FROM information_schema.COLUMNS
                WHERE TABLE_SCHEMA = DATABASE()
                  AND TABLE_NAME = 'barang'
                  AND COLUMN_NAME = 'gambar'";

        $stmt = $this->db->prepare($sql);
        $stmt->execute();

        return (int) $stmt->fetchColumn() > 0;
    }

    // Ringkasan stok untuk dashboard
    public function getDashboardMetrics(int $batasMenipis = 10): array
    {
        $sql = 'SELECT
                    COUNT(*) AS total_jenis_barang,
                    COALESCE(SUM(stok), 0) AS total_unit_gudang,
                    COALESCE(SUM(CASE WHEN stok > :batas_aman THEN 1 ELSE 0 END), 0) AS stok_aman,
                    COALESCE(SUM(CASE WHEN stok BETWEEN 1 AND :batas_menipis THEN 1 ELSE 0 END), 0) AS stok_menipis,
                    COALESCE(SUM(CASE WHEN stok = 0 THEN 1 ELSE 0 END), 0) AS stok_habis
                FROM barang';

        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(':batas_aman', $batasMenipis, PDO::PARAM_INT);
        $stmt->bindParam(':batas_menipis', $batasMenipis, PDO::PARAM_INT);
        $stmt->execute();

        $metrics = $stmt->fetch();

        // Tidak dihitung karena tabel hanya menyimpan harga jual, bukan harga beli
        $metrics['total_nilai_inventaris'] = null;

        return $metrics;
    }

    // Kategori dengan jenis barang terbanyak, untuk grafik dashboard
    public function getCategoryBreakdown(int $limit = 5): array
    {
        $sql = 'SELECT kategori.nama_kategori AS nama, COUNT(barang.id) AS jumlah
                FROM kategori
                INNER JOIN barang ON barang.kategori_id = kategori.id
                GROUP BY kategori.id, kategori.nama_kategori
                ORDER BY jumlah DESC, nama ASC
                LIMIT :batas';

        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(':batas', $limit, PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetchAll();
    }

    // Barang yang terakhir ditambahkan
    public function getRecent(int $limit = 5): array
    {
        $sql = 'SELECT barang.*, kategori.nama_kategori, supplier.nama_supplier
                FROM barang
                LEFT JOIN kategori ON barang.kategori_id = kategori.id
                LEFT JOIN supplier ON barang.supplier_id = supplier.id
                ORDER BY barang.id DESC
                LIMIT :batas';

        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(':batas', $limit, PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetchAll();
    }
}