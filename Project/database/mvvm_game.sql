CREATE DATABASE IF NOT EXISTS MVVM_Game;
USE MVVM_Game;

CREATE TABLE IF NOT EXISTS `pembuat` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nama_pembuat` varchar(100) NOT NULL,
  `negara` varchar(50) NOT NULL,
  `tahun_berdiri` int(11) NOT NULL,
  `pendiri` varchar(100) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `kategori` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nama_kategori` varchar(100) NOT NULL,
  `deskripsi` varchar(255) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `game` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `id_pembuat` int(11) NOT NULL,
  `id_kategori` int(11) NOT NULL,
  `judul_game` varchar(150) NOT NULL,
  `tahun_rilis` int(11) NOT NULL,
  `harga` int(11) NOT NULL,
  `image` varchar(255) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `fk_game_pembuat` (`id_pembuat`),
  KEY `fk_game_kategori` (`id_kategori`),
  CONSTRAINT `fk_game_pembuat` FOREIGN KEY (`id_pembuat`) REFERENCES `pembuat` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_game_kategori` FOREIGN KEY (`id_kategori`) REFERENCES `kategori` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `pemain` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `id_game_favorit` int(11) NOT NULL,
  `nama_pemain` varchar(100) NOT NULL,
  `username` varchar(50) NOT NULL,
  `email` varchar(100) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `fk_pemain_game` (`id_game_favorit`),
  CONSTRAINT `fk_pemain_game` FOREIGN KEY (`id_game_favorit`) REFERENCES `game` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `pembuat` (`id`, `nama_pembuat`, `negara`, `tahun_berdiri`, `pendiri`) VALUES
(1, 'CD Projekt Red', 'Polandia', 2002, 'Marcin Iwinski'),
(2, 'Electronic Arts', 'Amerika Serikat', 1982, 'Trip Hawkins'),
(3, 'Rockstar Games', 'Amerika Serikat', 1998, 'Sam Houser'),
(4, 'Mojang Studios', 'Swedia', 2009, 'Markus Persson'),
(5, 'FromSoftware', 'Jepang', 1986, 'Naotoshi Zin');

INSERT INTO `kategori` (`id`, `nama_kategori`, `deskripsi`) VALUES
(1, 'Action RPG', 'Game peran dengan sistem pertarungan aksi real-time dan pengembangan karakter'),
(2, 'Sports', 'Game simulasi olahraga kompetitif seperti sepak bola dan basket'),
(3, 'Open World Action', 'Game aksi dengan dunia terbuka luas untuk dieksplorasi secara bebas'),
(4, 'Sandbox', 'Game kreatif yang memberi kebebasan membangun dan bertahan hidup'),
(5, 'Action Adventure', 'Game petualangan aksi dengan tantangan pertarungan dan eksplorasi');

INSERT INTO `game` (`id`, `id_pembuat`, `id_kategori`, `judul_game`, `tahun_rilis`, `harga`, `image`) VALUES
(1, 1, 1, 'Cyberpunk 2077', 2020, 699000, 'assets/cyberpunk2077.jpg'),
(2, 2, 2, 'EA Sports FC 27', 2026, 899000, 'assets/FC27.jpg'),
(3, 3, 3, 'Grand Theft Auto VI', 2026, 1050000, 'assets/gta6.jpg'),
(4, 4, 4, 'Minecraft', 2011, 419000, 'assets/minecraft.jpg'),
(5, 5, 5, 'Sekiro: Shadows Die Twice', 2019, 891000, 'assets/sekiro.jpg');

INSERT INTO `pemain` (`id`, `id_game_favorit`, `nama_pemain`, `username`, `email`) VALUES
(1, 1, 'Andi Pratama', 'andipratama', 'andi.pratama@example.com'),
(2, 2, 'Budi Santoso', 'budisantoso', 'budi.santoso@example.com'),
(3, 3, 'Citra Lestari', 'citralestari', 'citra.lestari@example.com'),
(4, 4, 'Dimas Wijaya', 'dimaswijaya', 'dimas.wijaya@example.com'),
(5, 5, 'Eka Putri', 'ekaputri', 'eka.putri@example.com');
