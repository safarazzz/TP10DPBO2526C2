<?php

class GameModel
{
    public function __construct(private PDO $db) {}

    public function getAll(): array
    {
        $query = 'SELECT g.id, g.id_pembuat, g.id_kategori, g.judul_game, g.tahun_rilis, g.harga, g.image,
                         p.nama_pembuat, k.nama_kategori
                  FROM game g
                  JOIN pembuat p ON g.id_pembuat = p.id
                  JOIN kategori k ON g.id_kategori = k.id';
        $stmt = $this->db->query($query);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getById(int $id): ?array
    {
        $stmt = $this->db->prepare(
            'SELECT id, id_pembuat, id_kategori, judul_game, tahun_rilis, harga, image
             FROM game WHERE id = :id'
        );
        $stmt->execute([':id' => $id]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        return $row !== false ? $row : null;
    }

    public function create(
        int $idPembuat,
        int $idKategori,
        string $judulGame,
        int $tahunRilis,
        int $harga,
        string $image
    ): bool {
        $stmt = $this->db->prepare(
            'INSERT INTO game (id_pembuat, id_kategori, judul_game, tahun_rilis, harga, image)
             VALUES (:id_pembuat, :id_kategori, :judul_game, :tahun_rilis, :harga, :image)'
        );
        return $stmt->execute([
            ':id_pembuat' => $idPembuat,
            ':id_kategori' => $idKategori,
            ':judul_game' => $judulGame,
            ':tahun_rilis' => $tahunRilis,
            ':harga' => $harga,
            ':image' => $image,
        ]);
    }

    public function update(
        int $id,
        int $idPembuat,
        int $idKategori,
        string $judulGame,
        int $tahunRilis,
        int $harga
    ): bool {
        $stmt = $this->db->prepare(
            'UPDATE game
             SET id_pembuat = :id_pembuat, id_kategori = :id_kategori, judul_game = :judul_game,
                 tahun_rilis = :tahun_rilis, harga = :harga
             WHERE id = :id'
        );
        return $stmt->execute([
            ':id' => $id,
            ':id_pembuat' => $idPembuat,
            ':id_kategori' => $idKategori,
            ':judul_game' => $judulGame,
            ':tahun_rilis' => $tahunRilis,
            ':harga' => $harga,
        ]);
    }

    public function delete(int $id): bool
    {
        $stmt = $this->db->prepare('DELETE FROM game WHERE id = :id');
        return $stmt->execute([':id' => $id]);
    }
}
