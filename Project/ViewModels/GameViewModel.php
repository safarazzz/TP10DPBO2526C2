<?php

// ViewModel ini mengelola tampilan, format data, dan upload gambar untuk entitas game
class GameViewModel
{
    // Membutuhkan GameModel serta PembuatModel dan KategoriModel untuk mengisi pilihan dropdown
    public function __construct(
        private GameModel $gameModel,
        private PembuatModel $pembuatModel,
        private KategoriModel $kategoriModel
    ) {}

    // Menyiapkan daftar game lengkap dengan thumbnail gambar dan harga berformat Rupiah
    public function renderList(string $viewPath): string
    {
        $games = $this->gameModel->getAll();
        $rowsHtml = '';

        foreach ($games as $item) {
            $id = (int) $item['id'];
            $judul = $this->escape((string) $item['judul_game']);
            $pembuat = $this->escape((string) $item['nama_pembuat']);
            $kategori = $this->escape((string) $item['nama_kategori']);
            $tahun = (int) $item['tahun_rilis'];
            $hargaInt = (int) $item['harga'];
            // Jika harga 0 tampilkan "Gratis", selain itu format ke Rupiah
            $harga = $hargaInt === 0 ? 'Gratis' : 'Rp ' . number_format($hargaInt, 0, ',', '.');
            $image = $this->escape((string) $item['image']);

            $rowsHtml .= "<tr>
                <td><img class=\"game-thumb\" src=\"{$image}\" alt=\"{$judul}\"></td>
                <td>{$judul}</td>
                <td>{$pembuat}</td>
                <td>{$kategori}</td>
                <td>{$tahun}</td>
                <td>{$harga}</td>
                <td>
                    <a class=\"action-link action-edit\" href=\"index.php?entity=game&action=edit&id={$id}\">Edit</a>
                    <a class=\"action-link action-delete\" href=\"index.php?entity=game&action=delete&id={$id}\" onclick=\"return confirm('Yakin ingin menghapus game ini?');\">Hapus</a>
                </td>
            </tr>";
        }

        $pageTitle = 'Daftar Game';

        return $this->renderView($viewPath, $pageTitle, [
            '{{page_title}}' => $this->escape($pageTitle),
            '{{game_rows}}' => $rowsHtml ?: '<tr><td colspan="7">Data kosong</td></tr>',
        ]);
    }

    // Menyiapkan form tambah atau edit game beserta dropdown pembuat dan kategori
    public function renderForm(string $viewPath, ?int $id = null): string
    {
        $game = $id !== null ? $this->gameModel->getById($id) : null;
        $isEdit = $game !== null;

        $selectedPembuatId = $isEdit ? (int) $game['id_pembuat'] : null;
        $selectedKategoriId = $isEdit ? (int) $game['id_kategori'] : null;

        // Menyusun opsi dropdown pembuat dan menandai yang sedang dipilih saat edit
        $pembuatOptions = '';
        foreach ($this->pembuatModel->getAll() as $pembuat) {
            $pembuatId = (int) $pembuat['id'];
            $selected = $pembuatId === $selectedPembuatId ? ' selected' : '';
            $label = $this->escape((string) $pembuat['nama_pembuat']);
            $pembuatOptions .= "<option value=\"{$pembuatId}\"{$selected}>{$label}</option>";
        }

        // Menyusun opsi dropdown kategori dan menandai yang sedang dipilih saat edit
        $kategoriOptions = '';
        foreach ($this->kategoriModel->getAll() as $kategori) {
            $kategoriId = (int) $kategori['id'];
            $selected = $kategoriId === $selectedKategoriId ? ' selected' : '';
            $label = $this->escape((string) $kategori['nama_kategori']);
            $kategoriOptions .= "<option value=\"{$kategoriId}\"{$selected}>{$label}</option>";
        }

        $formTitle = $isEdit ? 'Edit Game' : 'Tambah Game';
        $formAction = $isEdit
            ? 'index.php?entity=game&action=update&id=' . (int) $game['id']
            : 'index.php?entity=game&action=save';
        $judulGame = $isEdit ? $this->escape((string) $game['judul_game']) : '';
        $tahunRilis = $isEdit ? $this->escape((string) $game['tahun_rilis']) : '';
        $harga = $isEdit ? $this->escape((string) $game['harga']) : '';
        $image = $isEdit ? $this->escape((string) $game['image']) : '';

        // Saat edit cukup tampilkan preview gambar lama; saat tambah sediakan input upload file
        $imageField = $isEdit
            ? "<div>
                <label>Gambar Saat Ini:</label>
                <img class=\"game-thumb\" src=\"{$image}\" alt=\"{$judulGame}\">
                <small style=\"color: var(--muted);\">Path: {$image} (gambar tidak diubah saat edit)</small>
               </div>"
            : '<div>
                <label for="image_file">Upload Gambar (ke folder assets):</label>
                <input id="image_file" type="file" name="image_file" accept="image/*" required>
               </div>';

        return $this->renderView($viewPath, $formTitle, [
            '{{form_title}}' => $this->escape($formTitle),
            '{{form_action}}' => $this->escape($formAction),
            '{{judul_game}}' => $judulGame,
            '{{pembuat_options}}' => $pembuatOptions,
            '{{kategori_options}}' => $kategoriOptions,
            '{{tahun_rilis}}' => $tahunRilis,
            '{{harga}}' => $harga,
            '{{image_field}}' => $imageField,
        ]);
    }

    // Mengunggah gambar ke folder assets terlebih dahulu, lalu menyimpan data game baru ke database
    public function addGame(
        int $idPembuat,
        int $idKategori,
        string $judulGame,
        int $tahunRilis,
        int $harga,
        array $imageFile
    ): bool {
        $imagePath = $this->uploadImage($imageFile);
        if ($imagePath === null) {
            return false;
        }

        return $this->gameModel->create($idPembuat, $idKategori, $judulGame, $tahunRilis, $harga, $imagePath);
    }

    // Memperbarui data game lewat Model tanpa menyentuh file gambar
    public function updateGame(
        int $id,
        int $idPembuat,
        int $idKategori,
        string $judulGame,
        int $tahunRilis,
        int $harga
    ): bool {
        return $this->gameModel->update($id, $idPembuat, $idKategori, $judulGame, $tahunRilis, $harga);
    }

    // Memvalidasi ekstensi file gambar dan memindahkannya ke folder Project/assets/
    private function uploadImage(array $imageFile): ?string
    {
        if (!isset($imageFile['error'], $imageFile['tmp_name'], $imageFile['name']) || $imageFile['error'] !== UPLOAD_ERR_OK) {
            return null;
        }

        $ext = strtolower(pathinfo((string) $imageFile['name'], PATHINFO_EXTENSION));
        $allowedExtensions = ['jpg', 'jpeg', 'png', 'webp', 'gif'];
        if (!in_array($ext, $allowedExtensions, true)) {
            return null;
        }

        $assetsDir = dirname(__DIR__) . '/assets';
        if (!is_dir($assetsDir)) {
            mkdir($assetsDir, 0777, true);
        }

        // Memberi akhiran unik agar file upload baru tidak menimpa file yang sudah ada
        $baseName = preg_replace('/[^a-zA-Z0-9_-]/', '_', pathinfo((string) $imageFile['name'], PATHINFO_FILENAME));
        $fileName = ($baseName !== '' ? $baseName : 'game') . '_' . uniqid() . '.' . $ext;
        $targetPath = $assetsDir . '/' . $fileName;

        if (!move_uploaded_file((string) $imageFile['tmp_name'], $targetPath)) {
            return null;
        }

        return 'assets/' . $fileName;
    }

    // Menghapus data game lewat Model
    public function deleteGame(int $id): bool
    {
        return $this->gameModel->delete($id);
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
