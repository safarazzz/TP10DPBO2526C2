<?php

// ViewModel ini menjembatani PemainModel dan GameModel dengan tampilan HTML untuk data pemain
class PemainViewModel
{
    // Membutuhkan PemainModel untuk data pemain dan GameModel untuk daftar pilihan game favorit
    public function __construct(
        private PemainModel $pemainModel,
        private GameModel $gameModel
    ) {}

    // Menyiapkan baris tabel HTML dari seluruh data pemain beserta game favoritnya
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

    // Menyiapkan form tambah atau edit pemain lengkap dengan dropdown game favorit
    public function renderForm(string $viewPath, ?int $id = null): string
    {
        $pemain = $id !== null ? $this->pemainModel->getById($id) : null;
        $isEdit = $pemain !== null;

        $selectedGameId = $isEdit ? (int) $pemain['id_game_favorit'] : null;

        // Menyusun opsi dropdown game dan menandai game favorit yang sedang dipilih saat edit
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

    // Meneruskan permintaan tambah data pemain ke Model
    public function addPemain(int $idGameFavorit, string $namaPemain, string $username, string $email): bool
    {
        return $this->pemainModel->create($idGameFavorit, $namaPemain, $username, $email);
    }

    // Meneruskan permintaan ubah data pemain ke Model
    public function updatePemain(int $id, int $idGameFavorit, string $namaPemain, string $username, string $email): bool
    {
        return $this->pemainModel->update($id, $idGameFavorit, $namaPemain, $username, $email);
    }

    // Meneruskan permintaan hapus data pemain ke Model
    public function deletePemain(int $id): bool
    {
        return $this->pemainModel->delete($id);
    }

    // Mengisi placeholder {{...}} di template HTML lalu membungkusnya ke dalam layout.html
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

    // Mengamankan teks agar karakter khusus HTML tidak dieksekusi sebagai script (mencegah XSS)
    private function escape(string $value): string
    {
        return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
    }
}
