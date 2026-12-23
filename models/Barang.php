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
                    (kode_barang, nama_barang, kategori_id, supplier_id, stok, harga, harga_jual, gambar)
                VALUES
                    (:kode_barang, :nama_barang, :kategori_id, :supplier_id, :stok, :harga, :harga_jual, :gambar)';

        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(':kode_barang', $data['kode_barang'], PDO::PARAM_STR);
        $stmt->bindParam(':nama_barang', $data['nama_barang'], PDO::PARAM_STR);
        $stmt->bindParam(':kategori_id', $data['kategori_id'], PDO::PARAM_INT);
        $stmt->bindParam(':supplier_id', $data['supplier_id'], PDO::PARAM_INT);
        $stmt->bindParam(':stok', $data['stok'], PDO::PARAM_INT);
        $stmt->bindParam(':harga', $data['harga'], PDO::PARAM_STR); // PDO tidak punya tipe desimal
        $stmt->bindParam(':harga_jual', $data['harga_jual'], PDO::PARAM_STR); // Jika ada kolom harga_jual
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
                    harga_jual = :harga_jual,
                    gambar = :gambar
                WHERE id = :id';

        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(':kode_barang', $data['kode_barang'], PDO::PARAM_STR);
        $stmt->bindParam(':nama_barang', $data['nama_barang'], PDO::PARAM_STR);
        $stmt->bindParam(':kategori_id', $data['kategori_id'], PDO::PARAM_INT);
        $stmt->bindParam(':supplier_id', $data['supplier_id'], PDO::PARAM_INT);
        $stmt->bindParam(':stok', $data['stok'], PDO::PARAM_INT);
        $stmt->bindParam(':harga', $data['harga'], PDO::PARAM_STR);
        $stmt->bindParam(':harga_jual', $data['harga_jual'], PDO::PARAM_STR); // Jika ada kolom harga_jual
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

    // Daftar barang dengan pencarian, filter, urutan, dan pagination
    public function searchPaginated(array $filters, int $page = 1, int $perPage = 10): array
    {
        $tabel = 'FROM barang
                  LEFT JOIN kategori ON barang.kategori_id = kategori.id
                  LEFT JOIN supplier ON barang.supplier_id = supplier.id';

        // 1. Kumpulkan syarat WHERE dan nilai parameternya
        $where = ['1 = 1'];
        $params = [];

        if ($filters['q'] !== '') {
            $where[] = '(barang.kode_barang LIKE :q1
                         OR barang.nama_barang LIKE :q2
                         OR kategori.nama_kategori LIKE :q3
                         OR supplier.nama_supplier LIKE :q4)';

            // Tanda % dan _ dari pengguna dianggap teks biasa
            $kataKunci = '%' . addcslashes($filters['q'], '\\%_') . '%';
            $params[':q1'] = $kataKunci;
            $params[':q2'] = $kataKunci;
            $params[':q3'] = $kataKunci;
            $params[':q4'] = $kataKunci;
        }

        if ($filters['kategori_id'] !== '') {
            $where[] = 'barang.kategori_id = :kategori_id';
            $params[':kategori_id'] = $filters['kategori_id'];
        }

        if ($filters['supplier_id'] !== '') {
            $where[] = 'barang.supplier_id = :supplier_id';
            $params[':supplier_id'] = $filters['supplier_id'];
        }

        // 2. Hitung ringkasan sebelum filter status stok diterapkan
        $sql = 'SELECT
                    COUNT(*) AS total_all,
                    COALESCE(SUM(CASE WHEN barang.stok > 10 THEN 1 ELSE 0 END), 0) AS aman,
                    COALESCE(SUM(CASE WHEN barang.stok BETWEEN 1 AND 10 THEN 1 ELSE 0 END), 0) AS menipis,
                    COALESCE(SUM(CASE WHEN barang.stok = 0 THEN 1 ELSE 0 END), 0) AS habis
                ' . $tabel . '
                WHERE ' . implode(' AND ', $where);

        $stmt = $this->db->prepare($sql);
        $this->bindSemua($stmt, $params);
        $stmt->execute();
        $summary = $stmt->fetch();

        // 3. Terapkan filter status stok
        $syaratStatus = [
            'aman' => 'barang.stok > 10',
            'menipis' => 'barang.stok BETWEEN 1 AND 10',
            'habis' => 'barang.stok = 0',
        ];
        $status = $filters['status_stok'];
        $total = (int) $summary['total_all'];

        if (isset($syaratStatus[$status])) {
            $where[] = $syaratStatus[$status];
            $total = (int) $summary[$status];
        }

        // 4. Hitung halaman
        $totalPages = max(1, (int) ceil($total / $perPage));
        $page = min(max(1, $page), $totalPages);
        $offset = ($page - 1) * $perPage;

        // 5. Urutan hanya boleh dari daftar ini, karena ORDER BY tidak bisa memakai bindParam
        $daftarUrutan = [
            'terbaru' => 'barang.id DESC',
            'terlama' => 'barang.id ASC',
            'nama_asc' => 'barang.nama_barang ASC, barang.id ASC',
            'nama_desc' => 'barang.nama_barang DESC, barang.id DESC',
            'stok_asc' => 'barang.stok ASC, barang.id ASC',
            'stok_desc' => 'barang.stok DESC, barang.id DESC',
            'harga_asc' => 'barang.harga ASC, barang.id ASC',
            'harga_desc' => 'barang.harga DESC, barang.id DESC',
        ];
        $urutan = $daftarUrutan[$filters['sort']] ?? $daftarUrutan['terbaru'];

        // 6. Ambil data untuk halaman ini saja
        $sql = 'SELECT barang.*, kategori.nama_kategori, supplier.nama_supplier
                ' . $tabel . '
                WHERE ' . implode(' AND ', $where) . '
                ORDER BY ' . $urutan . '
                LIMIT :batas OFFSET :mulai';

        $stmt = $this->db->prepare($sql);
        $this->bindSemua($stmt, $params);
        $stmt->bindParam(':batas', $perPage, PDO::PARAM_INT);
        $stmt->bindParam(':mulai', $offset, PDO::PARAM_INT);
        $stmt->execute();

        return [
            'items' => $stmt->fetchAll(),
            'summary' => $summary,
            'total' => $total,
            'page' => $page,
            'per_page' => $perPage,
            'total_pages' => $totalPages,
        ];
    }

    // Memakai $params[$nama], bukan variabel loop, karena bindParam mengikat variabelnya
    private function bindSemua(PDOStatement $stmt, array &$params): void
    {
        foreach (array_keys($params) as $nama) {
            $stmt->bindParam($nama, $params[$nama], PDO::PARAM_STR);
        }
    }
}