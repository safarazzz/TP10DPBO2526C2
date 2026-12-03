<?php

class PemainViewModel
{
    public function __construct(
        private PemainModel $pemainModel,
        private GameModel $gameModel
    ) {}

    public function renderList(string $viewPath): string
    {
        $pemains = $this->pemainModel->getAll();
        $rowsHtml = '';

        foreach ($pemains as $item) {
            $id = (int) $item['id'];
            $nama = $this->escape((string) $item['nama_pemain']);
            $username = $this->escape((string) $item['username']);
            $email = $this->escape((string) $item['email']);
            $gameFavorit = $this->escape((string) $item['judul_game']);

            $rowsHtml .= "<tr>
                <td>{$nama}</td>
                <td>{$username}</td>
                <td>{$email}</td>
                <td>{$gameFavorit}</td>
                <td>
                    <a class=\"action-link action-edit\" href=\"index.php?entity=pemain&action=edit&id={$id}\">Edit</a>
                    <a class=\"action-link action-delete\" href=\"index.php?entity=pemain&action=delete&id={$id}\" onclick=\"return confirm('Yakin ingin menghapus pemain ini?');\">Hapus</a>
                </td>
            </tr>";
        }

        $pageTitle = 'Daftar Pemain';

        return $this->renderView($viewPath, $pageTitle, [
            '{{page_title}}' => $this->escape($pageTitle),
            '{{pemain_rows}}' => $rowsHtml ?: '<tr><td colspan="5">Data kosong</td></tr>',
        ]);
    }

    public function renderForm(string $viewPath, ?int $id = null): string
    {
        $pemain = $id !== null ? $this->pemainModel->getById($id) : null;
        $isEdit = $pemain !== null;

        $selectedGameId = $isEdit ? (int) $pemain['id_game_favorit'] : null;

        $gameOptions = '';
        foreach ($this->gameModel->getAll() as $game) {
            $gameId = (int) $game['id'];
            $selected = $gameId === $selectedGameId ? ' selected' : '';
            $label = $this->escape((string) $game['judul_game']);
            $gameOptions .= "<option value=\"{$gameId}\"{$selected}>{$label}</option>";
        }

        $formTitle = $isEdit ? 'Edit Pemain' : 'Tambah Pemain';
        $formAction = $isEdit
            ? 'index.php?entity=pemain&action=update&id=' . (int) $pemain['id']
            : 'index.php?entity=pemain&action=save';
        $namaPemain = $isEdit ? $this->escape((string) $pemain['nama_pemain']) : '';
        $username = $isEdit ? $this->escape((string) $pemain['username']) : '';
        $email = $isEdit ? $this->escape((string) $pemain['email']) : '';

        return $this->renderView($viewPath, $formTitle, [
            '{{form_title}}' => $this->escape($formTitle),
            '{{form_action}}' => $this->escape($formAction),
            '{{nama_pemain}}' => $namaPemain,
            '{{username}}' => $username,
            '{{email}}' => $email,
            '{{game_options}}' => $gameOptions,
        ]);
    }

    public function addPemain(int $idGameFavorit, string $namaPemain, string $username, string $email): bool
    {
        return $this->pemainModel->create($idGameFavorit, $namaPemain, $username, $email);
    }

    public function updatePemain(int $id, int $idGameFavorit, string $namaPemain, string $username, string $email): bool
    {
        return $this->pemainModel->update($id, $idGameFavorit, $namaPemain, $username, $email);
    }

    public function deletePemain(int $id): bool
    {
        return $this->pemainModel->delete($id);
    }

    private function renderView(string $viewPath, string $pageTitle, array $bindings): string
    {
        $content = str_replace(array_keys($bindings), array_values($bindings), (string) file_get_contents($viewPath));
        $layoutPath = dirname($viewPath) . '/layout.html';

        return str_replace(
            ['{{page_title}}', '{{content}}'],
            [$this->escape($pageTitle), $content],
            (string) file_get_contents($layoutPath)
        );
    }

    private function escape(string $value): string
    {
        return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
    }
}
