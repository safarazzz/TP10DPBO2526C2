<?php

class PemainModel
{
    public function __construct(private PDO $db) {}

    public function getAll(): array
    {
        $query = 'SELECT pm.id, pm.id_game_favorit, pm.nama_pemain, pm.username, pm.email,
                         g.judul_game
                  FROM pemain pm
                  JOIN game g ON pm.id_game_favorit = g.id';
        $stmt = $this->db->query($query);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getById(int $id): ?array
    {
        $stmt = $this->db->prepare(
            'SELECT id, id_game_favorit, nama_pemain, username, email
             FROM pemain WHERE id = :id'
        );
        $stmt->execute([':id' => $id]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        return $row !== false ? $row : null;
    }

    public function create(int $idGameFavorit, string $namaPemain, string $username, string $email): bool
    {
        $stmt = $this->db->prepare(
            'INSERT INTO pemain (id_game_favorit, nama_pemain, username, email)
             VALUES (:id_game_favorit, :nama_pemain, :username, :email)'
        );
        return $stmt->execute([
            ':id_game_favorit' => $idGameFavorit,
            ':nama_pemain' => $namaPemain,
            ':username' => $username,
            ':email' => $email,
        ]);
    }

    public function update(int $id, int $idGameFavorit, string $namaPemain, string $username, string $email): bool
    {
        $stmt = $this->db->prepare(
            'UPDATE pemain
             SET id_game_favorit = :id_game_favorit, nama_pemain = :nama_pemain,
                 username = :username, email = :email
             WHERE id = :id'
        );
        return $stmt->execute([
            ':id' => $id,
            ':id_game_favorit' => $idGameFavorit,
            ':nama_pemain' => $namaPemain,
            ':username' => $username,
            ':email' => $email,
        ]);
    }

    public function delete(int $id): bool
    {
        $stmt = $this->db->prepare('DELETE FROM pemain WHERE id = :id');
        return $stmt->execute([':id' => $id]);
    }
}
