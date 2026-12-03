<?php

class PembuatViewModel
{
    public function __construct(private PembuatModel $model) {}

    public function renderList(string $viewPath): string
    {
        $pembuats = $this->model->getAll();
        $rowsHtml = '';

        foreach ($pembuats as $item) {
            $id = (int) $item['id'];
            $nama = $this->escape((string) $item['nama_pembuat']);
            $negara = $this->escape((string) $item['negara']);
            $tahun = (int) $item['tahun_berdiri'];
            $pendiri = $this->escape((string) $item['pendiri']);

            $rowsHtml .= "<tr>
                <td>{$nama}</td>
                <td>{$negara}</td>
                <td>{$tahun}</td>
                <td>{$pendiri}</td>
                <td>
                    <a class=\"action-link action-edit\" href=\"index.php?entity=pembuat&action=edit&id={$id}\">Edit</a>
                    <a class=\"action-link action-delete\" href=\"index.php?entity=pembuat&action=delete&id={$id}\" onclick=\"return confirm('Yakin ingin menghapus pembuat ini?');\">Hapus</a>
                </td>
            </tr>";
        }

        $pageTitle = 'Daftar Pembuat Game';

        return $this->renderView($viewPath, $pageTitle, [
            '{{page_title}}' => $this->escape($pageTitle),
            '{{pembuat_rows}}' => $rowsHtml ?: '<tr><td colspan="5">Data kosong</td></tr>',
        ]);
    }

    public function renderForm(string $viewPath, ?int $id = null): string
    {
        $pembuat = $id !== null ? $this->model->getById($id) : null;
        $isEdit = $pembuat !== null;

        $formTitle = $isEdit ? 'Edit Pembuat' : 'Tambah Pembuat';
        $formAction = $isEdit
            ? 'index.php?entity=pembuat&action=update&id=' . (int) $pembuat['id']
            : 'index.php?entity=pembuat&action=save';
        $namaPembuat = $isEdit ? $this->escape((string) $pembuat['nama_pembuat']) : '';
        $negara = $isEdit ? $this->escape((string) $pembuat['negara']) : '';
        $tahunBerdiri = $isEdit ? $this->escape((string) $pembuat['tahun_berdiri']) : '';
        $pendiri = $isEdit ? $this->escape((string) $pembuat['pendiri']) : '';

        return $this->renderView($viewPath, $formTitle, [
            '{{form_title}}' => $this->escape($formTitle),
            '{{form_action}}' => $this->escape($formAction),
            '{{nama_pembuat}}' => $namaPembuat,
            '{{negara}}' => $negara,
            '{{tahun_berdiri}}' => $tahunBerdiri,
            '{{pendiri}}' => $pendiri,
        ]);
    }

    public function addPembuat(string $namaPembuat, string $negara, int $tahunBerdiri, string $pendiri): bool
    {
        return $this->model->create($namaPembuat, $negara, $tahunBerdiri, $pendiri);
    }

    public function updatePembuat(int $id, string $namaPembuat, string $negara, int $tahunBerdiri, string $pendiri): bool
    {
        return $this->model->update($id, $namaPembuat, $negara, $tahunBerdiri, $pendiri);
    }

    public function deletePembuat(int $id): bool
    {
        return $this->model->delete($id);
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
