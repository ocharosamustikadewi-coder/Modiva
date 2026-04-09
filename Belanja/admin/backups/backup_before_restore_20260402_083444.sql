DROP TABLE IF EXISTS detail_transaksi;
CREATE TABLE `detail_transaksi` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `transaksi_id` int(11) NOT NULL,
  `produk_id` int(11) NOT NULL,
  `jumlah` int(11) NOT NULL,
  `harga` int(11) NOT NULL,
  `subtotal` int(11) NOT NULL,
  `created_at` datetime DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `transaksi_id` (`transaksi_id`),
  KEY `produk_id` (`produk_id`),
  CONSTRAINT `detail_transaksi_ibfk_1` FOREIGN KEY (`transaksi_id`) REFERENCES `transaksi` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `detail_transaksi_ibfk_2` FOREIGN KEY (`produk_id`) REFERENCES `produk` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=12 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO detail_transaksi VALUES("1","2","2","1","159","159","2026-02-18 11:35:01");
INSERT INTO detail_transaksi VALUES("2","3","2","1","159","159","2026-02-18 11:35:57");
INSERT INTO detail_transaksi VALUES("3","4","2","1","159","159","2026-02-18 11:39:08");
INSERT INTO detail_transaksi VALUES("4","5","3","1","49","49","2026-02-18 13:01:13");
INSERT INTO detail_transaksi VALUES("5","5","2","2","159","318","2026-02-18 13:01:13");
INSERT INTO detail_transaksi VALUES("6","6","3","1","49","49","2026-02-19 04:24:49");
INSERT INTO detail_transaksi VALUES("7","7","3","1","49","49","2026-02-20 14:42:11");
INSERT INTO detail_transaksi VALUES("8","7","2","1","159","159","2026-02-20 14:42:11");
INSERT INTO detail_transaksi VALUES("9","18","3","3","49000","0","2026-03-31 08:03:15");
INSERT INTO detail_transaksi VALUES("10","19","3","1","49000","0","2026-04-01 09:20:04");
INSERT INTO detail_transaksi VALUES("11","20","2","1","159000","0","2026-04-02 13:23:28");


DROP TABLE IF EXISTS produk;
CREATE TABLE `produk` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nama_produk` varchar(100) DEFAULT NULL,
  `harga` int(11) DEFAULT NULL,
  `stok` int(11) DEFAULT NULL,
  `kategori` varchar(100) DEFAULT NULL,
  `deskripsi` text DEFAULT NULL,
  `foto` varchar(255) DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `terjual` int(11) DEFAULT 0,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO produk VALUES("2","Selly Bag","159","0","Tas","Dengan bahan Kulit Sintetis grade A serta dengan warna-wana yang menawan dan keindahan yang memukau! Sally bag sempurna untuk kamu yang selalu mencari yang terbaik. Bisa untuk acara formal maupun non formal, tas serba bisa ini akan memancarkan keanggunan bagi penggunanya😍","1770870278_df6a7f159b48b9f7f3139f78a1e34cce.jpg","2026-02-12 11:24:38","2026-04-02 13:23:52","0");
INSERT INTO produk VALUES("3","Anya Wallet","49","8","Dompet","Dompet cantik dengan sentuhan croco look yang classy dan berkarakter! ANYA WALLET hadir dengan desain elegan yang simple tapi tetap standout—cocok buat kamu yang suka tampil rapi dan stylish dari ujung kepala sampai detail terkecil.","1771389747_f653940795697071c4abd1ff8bf0d3d0.jpg","2026-02-18 11:42:27","2026-04-02 13:22:02","0");
INSERT INTO produk VALUES("4","Rachel Bag","100","12","Tas","tas terbaru bagus dan elegan","1772074949_96a79fd540fd03357e11ebd1bd7277fa.jpg","2026-02-26 10:02:29","2026-02-26 12:00:15","0");


DROP TABLE IF EXISTS transaksi;
CREATE TABLE `transaksi` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) DEFAULT NULL,
  `total` int(11) DEFAULT NULL,
  `status` enum('menunggu','terverifikasi','ditolak') DEFAULT NULL,
  `tanggal` datetime DEFAULT current_timestamp(),
  `bukti_pembayaran` varchar(255) DEFAULT NULL,
  `nama_penerima` varchar(100) DEFAULT NULL,
  `telepon` varchar(20) DEFAULT NULL,
  `alamat` text DEFAULT NULL,
  `pengiriman` varchar(20) DEFAULT NULL,
  `pembayaran` varchar(20) DEFAULT NULL,
  `kode_unik` varchar(50) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=21 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO transaksi VALUES("1","8","159","","2026-02-18 11:23:41","","","","","","","0");
INSERT INTO transaksi VALUES("2","8","0","","2026-02-18 11:35:01","","","","","","","0");
INSERT INTO transaksi VALUES("3","8","0","","2026-02-18 11:35:57","","","","","","","0");
INSERT INTO transaksi VALUES("4","8","0","","2026-02-18 11:39:08","","","","","","","0");
INSERT INTO transaksi VALUES("5","8","0","","2026-02-18 13:01:13","","","","","","","0");
INSERT INTO transaksi VALUES("6","8","0","","2026-02-19 04:24:49","","","","","","","0");
INSERT INTO transaksi VALUES("7","8","0","","2026-02-20 14:42:10","","","","","","","0");
INSERT INTO transaksi VALUES("9","8","74000","","2026-02-24 11:59:08","","Jaya Wijaya","0813-2564-7892","Jalan Mekar Sari No.78","express","tf","TRX202602240558445199");
INSERT INTO transaksi VALUES("10","8","169000","ditolak","2026-02-24 12:37:07","","Jaya Wijaya","0813-2564-7892","Jalan Mekar Sari No.78","reguler","tf","TRX202602240636467768");
INSERT INTO transaksi VALUES("11","8","59000","","2026-02-25 07:31:36","1771979496_4797aa7d70d8fe1e141935acd811b027.jpg","Jaya Wijaya","0813-2564-7892","Jalan Mekar Sari No.78","reguler","tf","TRX202602250125062020");
INSERT INTO transaksi VALUES("12","8","59000","","2026-02-26 09:08:34","1772071714_34d178712bbd44acfc3daf0f1141603a.jpg","Jaya Wijaya","0813-2564-7892","Jalan Mekar Sari No.78","reguler","tf","TRX202602260308092618");
INSERT INTO transaksi VALUES("13","8","169000","terverifikasi","2026-02-26 09:19:07","","Jaya Wijaya","0813-2564-7892","Jalan Mekar Sari No.78","reguler","cod","");
INSERT INTO transaksi VALUES("14","8","233000","ditolak","2026-02-26 09:32:09","","Jaya Wijaya","0813-2564-7892","Jalan Mekar Sari No.78","express","cod","");
INSERT INTO transaksi VALUES("15","8","169000","terverifikasi","2026-02-26 11:31:39","","Jaya Wijaya","0813-2564-7892","Jalan Mekar Sari No.78","reguler","cod","");
INSERT INTO transaksi VALUES("16","8","110000","terverifikasi","2026-02-26 12:00:45","","Jaya Wijaya","0813-2564-7892","Jalan Mekar Sari No.78","reguler","cod","");
INSERT INTO transaksi VALUES("17","8","225000","terverifikasi","2026-03-31 07:41:31","","Jaya Wijaya","0813-2564-7892","Jalan Mekar Sari No.78","express","cod","");
INSERT INTO transaksi VALUES("18","8","172000","terverifikasi","2026-03-31 08:03:15","","Jaya Wijaya","0813-2564-7892","Jalan Mekar Sari No.78","express","cod","");
INSERT INTO transaksi VALUES("19","8","59000","terverifikasi","2026-04-01 09:20:04","1775010004_34d178712bbd44acfc3daf0f1141603a.jpg","Jaya Wijaya","0813-2564-7892","Jalan Mekar Sari No.78","reguler","tf","TRX202604010419261218");
INSERT INTO transaksi VALUES("20","8","169000","terverifikasi","2026-04-02 13:23:28","","Jaya Wijaya","0813-2564-7892","Jalan Mekar Sari No.78","reguler","cod","");


DROP TABLE IF EXISTS users;
CREATE TABLE `users` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nama` varchar(100) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL,
  `role` enum('admin','petugas','user') DEFAULT NULL,
  `no_hp` varchar(20) DEFAULT NULL,
  `status` enum('aktif','nonaktif') DEFAULT 'aktif',
  `created_at` datetime DEFAULT current_timestamp(),
  `telepon` varchar(20) DEFAULT NULL,
  `alamat` text DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO users VALUES("1","Admin","admin@gmail.com","admin123","admin","081234567891","aktif","2026-02-12 11:57:11","","");
INSERT INTO users VALUES("2","Maya Sari","mayasari@gmail.com","$2y$10$5wzXka/jyW/O5pSCnBqdI.2uxA5DvCQw/4u199HlWg/WWnCl4SLP6","petugas","089721436587","aktif","2026-02-12 13:22:29","","");
INSERT INTO users VALUES("6","Chaca","chaca@gmail.com","2ffaec6939cdae6194f2d70c40c81c4d","","","aktif","2026-02-18 06:46:20","","");
INSERT INTO users VALUES("7","Ocha","ocha@gmail.com","ba27fc58c4dea315e26f2cf8a5fa52f2","","","aktif","2026-02-18 07:16:55","","");
INSERT INTO users VALUES("8","Jaya Wijaya","jaya@gmail.com","jaya123","user","0813-2564-7892","aktif","2026-02-18 07:38:07","","Jalan Mekar Sari No.78");


