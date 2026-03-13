/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;
/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;

CREATE TABLE `kelas` (
  `id` int NOT NULL AUTO_INCREMENT,
  `nama` varchar(50) NOT NULL,
  `kompetensi_keahlian` varchar(50) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=latin1;

CREATE TABLE `pembayaran` (
  `id` int NOT NULL AUTO_INCREMENT,
  `tahun_ajaran` varchar(9) NOT NULL,
  `nominal` int NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=latin1;

CREATE TABLE `pengguna` (
  `id` int NOT NULL AUTO_INCREMENT,
  `username` varchar(25) NOT NULL,
  `password` varchar(128) NOT NULL,
  `role` enum('0','1','2') NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=latin1;

CREATE TABLE `petugas` (
  `id` int NOT NULL AUTO_INCREMENT,
  `nama` varchar(50) NOT NULL,
  `pengguna_id` int NOT NULL,
  PRIMARY KEY (`id`),
  KEY `pengguna_id` (`pengguna_id`),
  KEY `pengguna_id_2` (`pengguna_id`),
  CONSTRAINT `petugas_ibfk_1` FOREIGN KEY (`pengguna_id`) REFERENCES `pengguna` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=latin1;

CREATE TABLE `siswa` (
  `id` int NOT NULL AUTO_INCREMENT,
  `nisn` varchar(10) NOT NULL,
  `nis` varchar(5) NOT NULL,
  `nama` varchar(50) NOT NULL,
  `alamat` text NOT NULL,
  `telepon` varchar(14) NOT NULL,
  `kelas_id` int NOT NULL,
  `pengguna_id` int NOT NULL,
  `pembayaran_id` int NOT NULL,
  PRIMARY KEY (`id`),
  KEY `kelas_id` (`kelas_id`,`pengguna_id`,`pembayaran_id`),
  KEY `pengguna_id` (`pengguna_id`),
  KEY `pembayaran_id` (`pembayaran_id`),
  CONSTRAINT `siswa_ibfk_1` FOREIGN KEY (`pengguna_id`) REFERENCES `pengguna` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `siswa_ibfk_2` FOREIGN KEY (`kelas_id`) REFERENCES `kelas` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `siswa_ibfk_3` FOREIGN KEY (`pembayaran_id`) REFERENCES `pembayaran` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=latin1;

CREATE TABLE `transaksi` (
  `id` int NOT NULL AUTO_INCREMENT,
  `tanggal_bayar` datetime NOT NULL,
  `bulan_dibayar` int NOT NULL,
  `tahun_dibayar` int NOT NULL,
  `siswa_id` int NOT NULL,
  `petugas_id` int NOT NULL,
  `pembayaran_id` int NOT NULL,
  PRIMARY KEY (`id`),
  KEY `siswa_id` (`siswa_id`,`petugas_id`,`pembayaran_id`),
  KEY `petugas_id` (`petugas_id`),
  KEY `pembayaran_id` (`pembayaran_id`),
  CONSTRAINT `transaksi_ibfk_1` FOREIGN KEY (`petugas_id`) REFERENCES `petugas` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `transaksi_ibfk_2` FOREIGN KEY (`siswa_id`) REFERENCES `siswa` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `transaksi_ibfk_3` FOREIGN KEY (`pembayaran_id`) REFERENCES `pembayaran` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=18 DEFAULT CHARSET=latin1;

INSERT INTO `kelas` (`id`, `nama`, `kompetensi_keahlian`) VALUES
(1, 'RPL', 'Rekayasa Perangkat Lunak');
INSERT INTO `kelas` (`id`, `nama`, `kompetensi_keahlian`) VALUES
(2, 'TKJ', 'Teknik Komputer dan Jaringan');
INSERT INTO `kelas` (`id`, `nama`, `kompetensi_keahlian`) VALUES
(3, 'MM', 'Multimedia');

INSERT INTO `pembayaran` (`id`, `tahun_ajaran`, `nominal`) VALUES
(1, '2020/2021', 1000000);
INSERT INTO `pembayaran` (`id`, `tahun_ajaran`, `nominal`) VALUES
(2, '2021/2022', 1500000);
INSERT INTO `pembayaran` (`id`, `tahun_ajaran`, `nominal`) VALUES
(3, '2022/2023', 2000000);

INSERT INTO `pengguna` (`id`, `username`, `password`, `role`) VALUES
(1, 'admin', '$2y$10$Fke4hoMUGSNDPZqM9f8jn.OJtEQpgIuBalHATgWIAaRK2hRjRtooe', '0');
INSERT INTO `pengguna` (`id`, `username`, `password`, `role`) VALUES
(2, 'petugas', '$2y$10$Fke4hoMUGSNDPZqM9f8jn.OJtEQpgIuBalHATgWIAaRK2hRjRtooe', '1');
INSERT INTO `pengguna` (`id`, `username`, `password`, `role`) VALUES
(3, 'tio', '$2y$10$Fke4hoMUGSNDPZqM9f8jn.OJtEQpgIuBalHATgWIAaRK2hRjRtooe', '2');
INSERT INTO `pengguna` (`id`, `username`, `password`, `role`) VALUES
(6, 'petugas2', '$2y$10$Fke4hoMUGSNDPZqM9f8jn.OJtEQpgIuBalHATgWIAaRK2hRjRtooe', '1'),
(7, 'petugas3', '$2y$10$uNKz6qUud3ZzVGdq84fsmeC8Fcka84F0XmHJynVZpcyCfJBmQl1yG', '1'),
(8, 'adam', '$2y$10$3MsNl.Mn69OHSObuOUlAyeoQyviYkpBXFTc/DKeafaBj5EkJk/moq', '2');

INSERT INTO `petugas` (`id`, `nama`, `pengguna_id`) VALUES
(1, 'ADMIN SPP', 1);
INSERT INTO `petugas` (`id`, `nama`, `pengguna_id`) VALUES
(2, 'MAS BROO', 2);
INSERT INTO `petugas` (`id`, `nama`, `pengguna_id`) VALUES
(4, 'Mas Boby', 6);
INSERT INTO `petugas` (`id`, `nama`, `pengguna_id`) VALUES
(5, 'petugas 3', 7);

INSERT INTO `siswa` (`id`, `nisn`, `nis`, `nama`, `alamat`, `telepon`, `kelas_id`, `pengguna_id`, `pembayaran_id`) VALUES
(2, '000123', '28880', 'I GEDE TIO MAHESA DIPUTRA', 'perum', '081261782182', 1, 3, 1);
INSERT INTO `siswa` (`id`, `nisn`, `nis`, `nama`, `alamat`, `telepon`, `kelas_id`, `pengguna_id`, `pembayaran_id`) VALUES
(5, '123456', '20001', 'Adam Denys', 'ruumah', '0812245432', 2, 8, 1);


INSERT INTO `transaksi` (`id`, `tanggal_bayar`, `bulan_dibayar`, `tahun_dibayar`, `siswa_id`, `petugas_id`, `pembayaran_id`) VALUES
(1, '2023-02-15 13:43:56', 1, 2023, 2, 2, 1);
INSERT INTO `transaksi` (`id`, `tanggal_bayar`, `bulan_dibayar`, `tahun_dibayar`, `siswa_id`, `petugas_id`, `pembayaran_id`) VALUES
(2, '2023-02-21 14:45:33', 2, 2023, 2, 2, 1);
INSERT INTO `transaksi` (`id`, `tanggal_bayar`, `bulan_dibayar`, `tahun_dibayar`, `siswa_id`, `petugas_id`, `pembayaran_id`) VALUES
(3, '2023-02-21 14:45:34', 3, 2023, 2, 4, 1);
INSERT INTO `transaksi` (`id`, `tanggal_bayar`, `bulan_dibayar`, `tahun_dibayar`, `siswa_id`, `petugas_id`, `pembayaran_id`) VALUES
(4, '2023-02-22 00:05:59', 5, 2023, 2, 1, 1),
(5, '2023-02-22 02:20:50', 6, 2023, 2, 1, 1),
(6, '2023-02-22 02:44:15', 9, 2023, 2, 1, 1),
(8, '2023-02-22 07:16:46', 1, 2023, 2, 1, 1),
(11, '2023-02-23 00:35:48', 7, 2023, 2, 4, 1),
(12, '2023-02-23 00:54:11', 8, 2023, 2, 4, 1),
(13, '2023-02-23 00:54:11', 11, 2023, 2, 4, 1);


/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;