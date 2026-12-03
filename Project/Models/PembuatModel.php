<?php

class PembuatModel
{
    public function __construct(private PDO $db) {}

    public function getAll(): array
    {
        $stmt = $this->db->query('SELECT id, nama_pembuat, negara, tahun_berdiri, pendiri FROM pembuat');
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getById(int $id): ?array
    {
        $stmt = $this->db->prepare('SELECT id, nama_pembuat, negara, tahun_berdiri, pendiri FROM pembuat WHERE id = :id');
        $stmt->execute([':id' => $id]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        return $row !== false ? $row : null;
    }

    public function create(string $namaPembuat, string $negara, int $tahunBerdiri, string $pendiri): bool
    {
        $stmt = $this->db->prepare(
            'INSERT INTO pembuat (nama_pembuat, negara, tahun_berdiri, pendiri)
             VALUES (:nama_pembuat, :negara, :tahun_berdiri, :pendiri)'
        );
        return $stmt->execute([
            ':nama_pembuat' => $namaPembuat,
            ':negara' => $negara,
            ':tahun_berdiri' => $tahunBerdiri,
            ':pendiri' => $pendiri,
        ]);
    }

    public function update(int $id, string $namaPembuat, string $negara, int $tahunBerdiri, string $pendiri): bool
    {
        $stmt = $this->db->prepare(
            'UPDATE pembuat
             SET nama_pembuat = :nama_pembuat, negara = :negara, tahun_berdiri = :tahun_berdiri, pendiri = :pendiri
             WHERE id = :id'
        );
        return $stmt->execute([
            ':id' => $id,
            ':nama_pembuat' => $namaPembuat,
            ':negara' => $negara,
            ':tahun_berdiri' => $tahunBerdiri,
            ':pendiri' => $pendiri,
        ]);
    }

    public function delete(int $id): bool
    {
        $stmt = $this->db->prepare('DELETE FROM pembuat WHERE id = :id');
        return $stmt->execute([':id' => $id]);
    }
}
