<?php

class KategoriModel
{
    public function __construct(private PDO $db) {}

    public function getAll(): array
    {
        $stmt = $this->db->query('SELECT id, nama_kategori, deskripsi FROM kategori');
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getById(int $id): ?array
    {
        $stmt = $this->db->prepare('SELECT id, nama_kategori, deskripsi FROM kategori WHERE id = :id');
        $stmt->execute([':id' => $id]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        return $row !== false ? $row : null;
    }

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

    public function delete(int $id): bool
    {
        $stmt = $this->db->prepare('DELETE FROM kategori WHERE id = :id');
        return $stmt->execute([':id' => $id]);
    }
}
