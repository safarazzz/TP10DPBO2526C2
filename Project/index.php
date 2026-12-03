<?php

// Memuat koneksi database, semua Model, dan semua ViewModel
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/Models/PembuatModel.php';
require_once __DIR__ . '/Models/KategoriModel.php';
require_once __DIR__ . '/Models/GameModel.php';
require_once __DIR__ . '/Models/PemainModel.php';
require_once __DIR__ . '/ViewModels/PembuatViewModel.php';
require_once __DIR__ . '/ViewModels/KategoriViewModel.php';
require_once __DIR__ . '/ViewModels/GameViewModel.php';
require_once __DIR__ . '/ViewModels/PemainViewModel.php';

// Menentukan halaman (entity) dan aksi (action) dari URL, default-nya menampilkan daftar game
$entity = $_GET['entity'] ?? 'game';
$action = $_GET['action'] ?? 'list';

// Routing untuk entitas Game
if ($entity === 'game') {
    $gameModel = new GameModel($pdo);
    $pembuatModel = new PembuatModel($pdo);
    $kategoriModel = new KategoriModel($pdo);
    $vm = new GameViewModel($gameModel, $pembuatModel, $kategoriModel);

    switch ($action) {
        case 'list':
            echo $vm->renderList(__DIR__ . '/Views/game_list.html');
            break;
        case 'add':
            echo $vm->renderForm(__DIR__ . '/Views/game_form.html');
            break;
        case 'edit':
            $id = (int) ($_GET['id'] ?? 0);
            echo $vm->renderForm(__DIR__ . '/Views/game_form.html', $id);
            break;
        case 'save':
            $idPembuat = (int) ($_POST['id_pembuat'] ?? 0);
            $idKategori = (int) ($_POST['id_kategori'] ?? 0);
            $judulGame = trim((string) ($_POST['judul_game'] ?? ''));
            $tahunRilis = (int) ($_POST['tahun_rilis'] ?? 0);
            $harga = (int) ($_POST['harga'] ?? 0);
            $imageFile = $_FILES['image_file'] ?? [];
            $vm->addGame($idPembuat, $idKategori, $judulGame, $tahunRilis, $harga, $imageFile);
            header('Location: index.php?entity=game&action=list');
            exit;
        case 'update':
            $id = (int) ($_GET['id'] ?? 0);
            $idPembuat = (int) ($_POST['id_pembuat'] ?? 0);
            $idKategori = (int) ($_POST['id_kategori'] ?? 0);
            $judulGame = trim((string) ($_POST['judul_game'] ?? ''));
            $tahunRilis = (int) ($_POST['tahun_rilis'] ?? 0);
            $harga = (int) ($_POST['harga'] ?? 0);
            $vm->updateGame($id, $idPembuat, $idKategori, $judulGame, $tahunRilis, $harga);
            header('Location: index.php?entity=game&action=list');
            exit;
        case 'delete':
            $id = (int) ($_GET['id'] ?? 0);
            $vm->deleteGame($id);
            header('Location: index.php?entity=game&action=list');
            exit;
        default:
            echo 'Invalid action.';
            break;
    }
// Routing untuk entitas Pembuat Game
} elseif ($entity === 'pembuat') {
    $model = new PembuatModel($pdo);
    $vm = new PembuatViewModel($model);

    switch ($action) {
        case 'list':
            echo $vm->renderList(__DIR__ . '/Views/pembuat_list.html');
            break;
        case 'add':
            echo $vm->renderForm(__DIR__ . '/Views/pembuat_form.html');
            break;
        case 'edit':
            $id = (int) ($_GET['id'] ?? 0);
            echo $vm->renderForm(__DIR__ . '/Views/pembuat_form.html', $id);
            break;
        case 'save':
            $namaPembuat = trim((string) ($_POST['nama_pembuat'] ?? ''));
            $negara = trim((string) ($_POST['negara'] ?? ''));
            $tahunBerdiri = (int) ($_POST['tahun_berdiri'] ?? 0);
            $pendiri = trim((string) ($_POST['pendiri'] ?? ''));
            $vm->addPembuat($namaPembuat, $negara, $tahunBerdiri, $pendiri);
            header('Location: index.php?entity=pembuat&action=list');
            exit;
        case 'update':
            $id = (int) ($_GET['id'] ?? 0);
            $namaPembuat = trim((string) ($_POST['nama_pembuat'] ?? ''));
            $negara = trim((string) ($_POST['negara'] ?? ''));
            $tahunBerdiri = (int) ($_POST['tahun_berdiri'] ?? 0);
            $pendiri = trim((string) ($_POST['pendiri'] ?? ''));
            $vm->updatePembuat($id, $namaPembuat, $negara, $tahunBerdiri, $pendiri);
            header('Location: index.php?entity=pembuat&action=list');
            exit;
        case 'delete':
            $id = (int) ($_GET['id'] ?? 0);
            $vm->deletePembuat($id);
            header('Location: index.php?entity=pembuat&action=list');
            exit;
        default:
            echo 'Invalid action.';
            break;
    }
// Routing untuk entitas Kategori Game
} elseif ($entity === 'kategori') {
    $model = new KategoriModel($pdo);
    $vm = new KategoriViewModel($model);

    switch ($action) {
        case 'list':
            echo $vm->renderList(__DIR__ . '/Views/kategori_list.html');
            break;
        case 'add':
            echo $vm->renderForm(__DIR__ . '/Views/kategori_form.html');
            break;
        case 'edit':
            $id = (int) ($_GET['id'] ?? 0);
            echo $vm->renderForm(__DIR__ . '/Views/kategori_form.html', $id);
            break;
        case 'save':
            $namaKategori = trim((string) ($_POST['nama_kategori'] ?? ''));
            $deskripsi = trim((string) ($_POST['deskripsi'] ?? ''));
            $vm->addKategori($namaKategori, $deskripsi);
            header('Location: index.php?entity=kategori&action=list');
            exit;
        case 'update':
            $id = (int) ($_GET['id'] ?? 0);
            $namaKategori = trim((string) ($_POST['nama_kategori'] ?? ''));
            $deskripsi = trim((string) ($_POST['deskripsi'] ?? ''));
            $vm->updateKategori($id, $namaKategori, $deskripsi);
            header('Location: index.php?entity=kategori&action=list');
            exit;
        case 'delete':
            $id = (int) ($_GET['id'] ?? 0);
            $vm->deleteKategori($id);
            header('Location: index.php?entity=kategori&action=list');
            exit;
        default:
            echo 'Invalid action.';
            break;
    }
// Routing untuk entitas Pemain
} elseif ($entity === 'pemain') {
    $pemainModel = new PemainModel($pdo);
    $gameModel = new GameModel($pdo);
    $vm = new PemainViewModel($pemainModel, $gameModel);

    switch ($action) {
        case 'list':
            echo $vm->renderList(__DIR__ . '/Views/pemain_list.html');
            break;
        case 'add':
            echo $vm->renderForm(__DIR__ . '/Views/pemain_form.html');
            break;
        case 'edit':
            $id = (int) ($_GET['id'] ?? 0);
            echo $vm->renderForm(__DIR__ . '/Views/pemain_form.html', $id);
            break;
        case 'save':
            $idGameFavorit = (int) ($_POST['id_game_favorit'] ?? 0);
            $namaPemain = trim((string) ($_POST['nama_pemain'] ?? ''));
            $username = trim((string) ($_POST['username'] ?? ''));
            $email = trim((string) ($_POST['email'] ?? ''));
            $vm->addPemain($idGameFavorit, $namaPemain, $username, $email);
            header('Location: index.php?entity=pemain&action=list');
            exit;
        case 'update':
            $id = (int) ($_GET['id'] ?? 0);
            $idGameFavorit = (int) ($_POST['id_game_favorit'] ?? 0);
            $namaPemain = trim((string) ($_POST['nama_pemain'] ?? ''));
            $username = trim((string) ($_POST['username'] ?? ''));
            $email = trim((string) ($_POST['email'] ?? ''));
            $vm->updatePemain($id, $idGameFavorit, $namaPemain, $username, $email);
            header('Location: index.php?entity=pemain&action=list');
            exit;
        case 'delete':
            $id = (int) ($_GET['id'] ?? 0);
            $vm->deletePemain($id);
            header('Location: index.php?entity=pemain&action=list');
            exit;
        default:
            echo 'Invalid action.';
            break;
    }
} else {
    echo 'Invalid entity.';
}
