<?php

// Model ini bertugas mengurus semua transaksi data untuk tabel kategori game
class KategoriModel
{
    // Menyimpan koneksi database PDO ke properti $db secara otomatis
    public function __construct(private PDO $db) {}

    // Mengambil seluruh data kategori dari database
    public function getAll(): array
    {
        $stmt = $this->db->query('SELECT id, nama_kategori, deskripsi FROM kategori');
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Mengambil satu data kategori berdasarkan ID, atau null jika tidak ditemukan
    public function getById(int $id): ?array
    {
        $stmt = $this->db->prepare('SELECT id, nama_kategori, deskripsi FROM kategori WHERE id = :id');
        $stmt->execute([':id' => $id]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        return $row !== false ? $row : null;
    }

    // Menambahkan kategori baru ke tabel kategori
    public function create(string $namaKategori, string $deskripsi): bool
    {
        $stmt = $this->db->prepare(
            'INSERT INTO kategori (nama_kategori, deskripsi) VALUES (:nama_kategori, :deskripsi)'
        );
        return $stmt->execute([
            ':nama_kategori' => $namaKategori,
            ':deskripsi' => $deskripsi,
        ]);
    }

    // Memperbarui nama dan deskripsi kategori berdasarkan ID
    public function update(int $id, string $namaKategori, string $deskripsi): bool
    {
        $stmt = $this->db->prepare(
            'UPDATE kategori SET nama_kategori = :nama_kategori, deskripsi = :deskripsi WHERE id = :id'
        );
        return $stmt->execute([
            ':id' => $id,
            ':nama_kategori' => $namaKategori,
            ':deskripsi' => $deskripsi,
        ]);
    }

    // Menghapus kategori berdasarkan ID
    public function delete(int $id): bool
    {
        $stmt = $this->db->prepare('DELETE FROM kategori WHERE id = :id');
        return $stmt->execute([':id' => $id]);
    }
}
