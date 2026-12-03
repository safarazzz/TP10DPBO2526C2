<?php

// ViewModel ini menjembatani KategoriModel dengan tampilan HTML untuk data kategori game
class KategoriViewModel
{
    // Menyimpan instance KategoriModel ke properti $model
    public function __construct(private KategoriModel $model) {}

    // Menyiapkan baris tabel HTML dari seluruh data kategori lalu menampilkannya ke view list
    public function renderList(string $viewPath): string
    {
        $kategoris = $this->model->getAll();
        $rowsHtml = '';

        foreach ($kategoris as $item) {
            $id = (int) $item['id'];
            $nama = $this->escape((string) $item['nama_kategori']);
            $deskripsi = $this->escape((string) $item['deskripsi']);

            $rowsHtml .= "<tr>
                <td>{$nama}</td>
                <td>{$deskripsi}</td>
                <td>
                    <a class=\"action-link action-edit\" href=\"index.php?entity=kategori&action=edit&id={$id}\">Edit</a>
                    <a class=\"action-link action-delete\" href=\"index.php?entity=kategori&action=delete&id={$id}\" onclick=\"return confirm('Yakin ingin menghapus kategori ini?');\">Hapus</a>
                </td>
            </tr>";
        }

        $pageTitle = 'Daftar Kategori Game';

        return $this->renderView($viewPath, $pageTitle, [
            '{{page_title}}' => $this->escape($pageTitle),
            '{{kategori_rows}}' => $rowsHtml ?: '<tr><td colspan="3">Data kosong</td></tr>',
        ]);
    }

    // Menyiapkan form tambah atau edit kategori (jika $id diberikan, isi form dengan data lama)
    public function renderForm(string $viewPath, ?int $id = null): string
    {
        $kategori = $id !== null ? $this->model->getById($id) : null;
        $isEdit = $kategori !== null;

        $formTitle = $isEdit ? 'Edit Kategori' : 'Tambah Kategori';
        $formAction = $isEdit
            ? 'index.php?entity=kategori&action=update&id=' . (int) $kategori['id']
            : 'index.php?entity=kategori&action=save';
        $namaKategori = $isEdit ? $this->escape((string) $kategori['nama_kategori']) : '';
        $deskripsi = $isEdit ? $this->escape((string) $kategori['deskripsi']) : '';

        return $this->renderView($viewPath, $formTitle, [
            '{{form_title}}' => $this->escape($formTitle),
            '{{form_action}}' => $this->escape($formAction),
            '{{nama_kategori}}' => $namaKategori,
            '{{deskripsi}}' => $deskripsi,
        ]);
    }

    // Meneruskan permintaan tambah kategori ke Model
    public function addKategori(string $namaKategori, string $deskripsi): bool
    {
        return $this->model->create($namaKategori, $deskripsi);
    }

    // Meneruskan permintaan ubah kategori ke Model
    public function updateKategori(int $id, string $namaKategori, string $deskripsi): bool
    {
        return $this->model->update($id, $namaKategori, $deskripsi);
    }

    // Meneruskan permintaan hapus kategori ke Model
    public function deleteKategori(int $id): bool
    {
        return $this->model->delete($id);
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
