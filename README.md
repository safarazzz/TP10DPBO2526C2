# Janji

Saya Faridchi Trianda Safaraz dengan NIM 2506827 mengerjakan Tugas Praktikum 10 pada Mata Kuliah Desain dan Pemrograman Berorientasi Objek (DPBO) untuk keberkahan-Nya maka saya tidak melakukan kecurangan seperti yang telah dispesifikasikan. Aamiin

# Katalog Game

## Gambaran Umum

Katalog Game adalah aplikasi web untuk mengelola data koleksi game secara digital. Aplikasi ini ditulis dengan PHP Native dan menerapkan pola arsitektur **MVVM (Model-View-ViewModel)**, sehingga akses data, logika penyajian, dan tampilan berada pada lapisan yang terpisah. Melalui aplikasi ini, pengguna dapat mengelola data pembuat (developer/publisher), kategori, game, serta pemain beserta game favoritnya.

## Arsitektur Sistem

Pola MVVM pada proyek ini dibagi menjadi beberapa peran berikut:

- **Model**: berisi kelas yang berhubungan langsung dengan basis data lewat PDO. Setiap model menyediakan operasi CRUD (Create, Read, Update, Delete) menggunakan *prepared statement*.
- **View**: berkas HTML yang hanya bertugas menampilkan antarmuka. View memakai *placeholder* (misalnya `{{game_rows}}`) dan tidak pernah berinteraksi dengan basis data.
- **ViewModel**: penghubung antara Model dan View. ViewModel mengambil data dari Model, membentuknya menjadi potongan HTML, lalu menyuntikkannya ke View atau biasa disebut *data binding*. ViewModel juga menangani proses unggah gambar dan melakukan *escape* output untuk mencegah XSS.
- **Router (`index.php`)**: titik masuk aplikasi. Berkas ini membaca parameter `entity` dan `action` dari URL, kemudian meneruskan permintaan ke ViewModel yang sesuai.

## Diagram

Diagram di bawah menggambarkan relasi antartabel pada basis data (ERD):

![Diagram](Documentation/Diagram.png)

## Rancangan Basis Data

Basis data bernama `MVVM_Game` dan terdiri atas empat tabel yang saling berelasi:

1. **Tabel `pembuat`**
   - Menyimpan data studio atau perusahaan pembuat game.
   - Kolom: `id` (PK), `nama_pembuat`, `negara`, `tahun_berdiri`, `pendiri`.
2. **Tabel `kategori`**
   - Menyimpan genre atau jenis game.
   - Kolom: `id` (PK), `nama_kategori`, `deskripsi`.
3. **Tabel `game`**
   - Tabel utama yang menyimpan informasi game.
   - Relasi *Many-to-One* ke tabel `pembuat` dan tabel `kategori`.
   - Kolom: `id` (PK), `id_pembuat` (FK), `id_kategori` (FK), `judul_game`, `tahun_rilis`, `harga`, `image`.
4. **Tabel `pemain`**
   - Menyimpan data pemain beserta game favoritnya.
   - Relasi *Many-to-One* ke tabel `game`.
   - Kolom: `id` (PK), `id_game_favorit` (FK), `nama_pemain`, `username`, `email`.

Seluruh *foreign key* memakai aturan `ON DELETE CASCADE`, sehingga menghapus sebuah data induk akan ikut menghapus data turunannya.

## Struktur Folder

```
TP10DPBO2526C2/
├── Documentation/
│   ├── Diagram.png
│   └── tp10documentation.mp4
│
├── Project/
│   ├── assets/
│   │   ├── ui/
│   │   │   ├── grass.png
│   │   │   ├── sword.png
│   │   │   └── totem.png
│   │   ├── cyberpunk2077.jpg
│   │   ├── FC27.jpg
│   │   ├── gta6.jpg
│   │   ├── minecraft.jpg
│   │   └── sekiro.jpg
│   │
│   ├── config/
│   │   └── database.php
│   │
│   ├── database/
│   │   └── mvvm_game.sql
│   │
│   ├── Models/
│   │   ├── GameModel.php
│   │   ├── KategoriModel.php
│   │   ├── PembuatModel.php
│   │   └── PemainModel.php
│   │
│   ├── ViewModels/
│   │   ├── GameViewModel.php
│   │   ├── KategoriViewModel.php
│   │   ├── PembuatViewModel.php
│   │   └── PemainViewModel.php
│   │
│   ├── Views/
│   │   ├── layout.html
│   │   ├── game_form.html
│   │   ├── game_list.html
│   │   ├── kategori_form.html
│   │   ├── kategori_list.html
│   │   ├── pembuat_form.html
│   │   ├── pembuat_list.html
│   │   ├── pemain_form.html
│   │   └── pemain_list.html
│   │
│   └── index.php
│
└── README.md
```

## Fitur Utama

- **Kelola Game**: menambah, mengubah, dan menghapus game lengkap dengan gambar sampul. Gambar diunggah ke folder `assets` dan hanya menerima format `jpg`, `jpeg`, `png`, `webp`, atau `gif`. Harga ditampilkan dalam format rupiah, dan game berharga 0 ditampilkan sebagai "Gratis".
- **Kelola Pembuat**: mencatat studio atau perusahaan pembuat game beserta negara asal, tahun berdiri, dan pendirinya.
- **Kelola Kategori**: mengatur genre game beserta deskripsinya.
- **Kelola Pemain**: mendaftarkan pemain dan menautkannya dengan game favorit.
- **Dropdown relasional**: formulir game dan pemain menyediakan pilihan pembuat, kategori, maupun game yang diambil langsung dari basis data.
- **Konfirmasi hapus**: setiap penghapusan data meminta konfirmasi terlebih dahulu.

## Alur Program

Setiap permintaan melewati `index.php` dengan parameter `entity` dan `action`:

| Parameter | Nilai |
|-----------|-------|
| `entity`  | `game` (default), `pembuat`, `kategori`, `pemain` |
| `action`  | `list` (default), `add`, `edit`, `save`, `update`, `delete` |

Contoh: `index.php?entity=game&action=edit&id=1` akan menampilkan formulir ubah untuk game dengan id 1.

Alur singkatnya:

1. Pengguna membuka sebuah URL, lalu `index.php` membaca `entity` dan `action`.
2. Router membuat Model dan ViewModel yang sesuai.
3. ViewModel mengambil data dari Model, merakitnya menjadi HTML, lalu mengisikannya ke template View.
4. Hasilnya dibungkus oleh `layout.html` dan dikirim ke browser.
5. Untuk aksi `save`, `update`, dan `delete`, data diproses lalu pengguna dialihkan kembali ke halaman daftar.

## Dokumentasi

https://github.com/user-attachments/assets/42ea2426-368f-4953-a3c7-0c43e145108a