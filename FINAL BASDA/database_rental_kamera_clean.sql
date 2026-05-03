-- ===================================================================
-- Database Rental Kamera - Script Import Bersih
-- ===================================================================
-- Script ini dirancang untuk import ulang yang bersih tanpa error duplikat
-- Pastikan backup database Anda sebelum menjalankan script ini

SET FOREIGN_KEY_CHECKS = 0;
DROP DATABASE IF EXISTS rental_kamera;
CREATE DATABASE rental_kamera;
USE rental_kamera;
SET FOREIGN_KEY_CHECKS = 1;

-- ===================================================================
-- Tabel: pelanggan
-- ===================================================================
CREATE TABLE pelanggan (
    id_pelanggan INT PRIMARY KEY AUTO_INCREMENT,
    nama_pelanggan VARCHAR(100) NOT NULL,
    no_hp VARCHAR(20),
    kota VARCHAR(50)
);

INSERT INTO pelanggan (id_pelanggan, nama_pelanggan, no_hp, kota) VALUES
(1,'Andi Pratama','0812000001','Jakarta'),
(2,'Budi Santoso','0812000002','Bekasi'),
(3,'Citra Ayu','0812000003','Depok'),
(4,'Dedi Surya','0812000004','Bogor'),
(5,'Eka Lestari','0812000005','Tangerang'),
(6,'Fajar Nugraha','0812000006','Bandung'),
(7,'Gina Marlina','0812000007','Jakarta'),
(8,'Hadi Prasetyo','0812000008','Bekasi'),
(9,'Intan Permata','0812000009','Depok'),
(10,'Joko Widodo','0812000010','Bogor'),
(11,'Kiki Saputra','0812000011','Jakarta'),
(12,'Lina Hartati','0812000012','Bekasi'),
(13,'Mahmud Ramadhan','0812000013','Depok'),
(14,'Nadia Lestari','0812000014','Bogor'),
(15,'Oki Wijaya','0812000015','Tangerang'),
(16,'Putri Syifa','0812000016','Bandung'),
(17,'Qori Annisa','0812000017','Bekasi'),
(18,'Rudi Hidayat','0812000018','Depok'),
(19,'Siti Aisyah','0812000019','Bogor'),
(20,'Taufik Akbar','0812000020','Jakarta'),
(21,'Umar Zain','0812000021','Tangerang'),
(22,'Vina Agustin','0812000022','Bandung'),
(23,'Wahyu Adi','0812000023','Bekasi'),
(24,'Xenia Putra','0812000024','Depok'),
(25,'Yudi Pranata','0812000025','Bogor'),
(26,'Zahra Rahma','0812000026','Jakarta'),
(27,'Aisyah Hasan','0812000027','Bandung'),
(28,'Bagas Setia','0812000028','Bekasi'),
(29,'Cindy Laras','0812000029','Depok'),
(30,'Dimas Kurnia','0812000030','Bogor'),
(31,'Evan Maulana','0812000031','Jakarta'),
(32,'Farah Nabilah','0812000032','Bekasi'),
(33,'Galang Pratama','0812000033','Depok'),
(34,'Hana Lestari','0812000034','Bogor'),
(35,'Indra Wijaya','0812000035','Jakarta'),
(36,'Jihan Ayu','0812000036','Tangerang'),
(37,'Kevin Surya','0812000037','Bandung'),
(38,'Lusi Pertiwi','0812000038','Bekasi'),
(39,'Miko Nugroho','0812000039','Depok'),
(40,'Nina Kusuma','0812000040','Bogor'),
(41,'Omar Fadillah','0812000041','Jakarta'),
(42,'Prita Sari','0812000042','Bekasi'),
(43,'Qamaludin','0812000043','Depok'),
(44,'Rahmat Wahid','0812000044','Bogor'),
(45,'Syafira Dewi','0812000045','Jakarta'),
(46,'Tomi Saputra','0812000046','Bandung'),
(47,'Umay Aziz','0812000047','Bekasi'),
(48,'Vera Andini','0812000048','Depok'),
(49,'Wildan Hadi','0812000049','Bogor'),
(50,'Yasmin Putri','0812000050','Jakarta');

-- ===================================================================
-- Tabel: kamera
-- ===================================================================
CREATE TABLE kamera (
    id_kamera INT PRIMARY KEY AUTO_INCREMENT,
    nama_kamera VARCHAR(100) NOT NULL,
    jenis VARCHAR(50),
    harga_sewa INT NOT NULL
);

INSERT INTO kamera VALUES
(1,'Canon EOS 700D','DSLR',120000),
(2,'Canon EOS 600D','DSLR',110000),
(3,'Canon EOS 80D','DSLR',180000),
(4,'Canon EOS 5D Mark III','DSLR',250000),
(5,'Canon EOS R6','Mirrorless',350000),
(6,'Canon EOS R','Mirrorless',300000),
(7,'Canon M50','Mirrorless',150000),
(8,'Canon M100','Mirrorless',100000),
(9,'Nikon D3200','DSLR',110000),
(10,'Nikon D5200','DSLR',130000),
(11,'Nikon D750','DSLR',200000),
(12,'Nikon Z6','Mirrorless',330000),
(13,'Nikon Z50','Mirrorless',180000),
(14,'Sony A6000','Mirrorless',160000),
(15,'Sony A6100','Mirrorless',170000),
(16,'Sony A6400','Mirrorless',220000),
(17,'Sony A7 II','Mirrorless',300000),
(18,'Sony A7 III','Mirrorless',350000),
(19,'Sony A7 IV','Mirrorless',400000),
(20,'Fujifilm X-A5','Mirrorless',130000),
(21,'Fujifilm X-A10','Mirrorless',120000),
(22,'Fujifilm X-T20','Mirrorless',200000),
(23,'Fujifilm X-T30','Mirrorless',230000),
(24,'GoPro Hero 7','Action Cam',90000),
(25,'GoPro Hero 8','Action Cam',110000),
(26,'GoPro Hero 9','Action Cam',130000),
(27,'DJI Osmo Pocket','Gimbal Cam',150000),
(28,'DJI Pocket 2','Gimbal Cam',170000),
(29,'Canon 50mm f/1.8','Lensa',60000),
(30,'Canon 24mm f/2.8','Lensa',70000),
(31,'Canon 18-55mm','Lensa',50000),
(32,'Nikon 35mm f/1.8','Lensa',70000),
(33,'Nikon 18-140mm','Lensa',80000),
(34,'Sony 50mm f/1.8','Lensa',75000),
(35,'Sony 16-50mm','Lensa',60000),
(36,'Fujifilm 35mm f/1.4','Lensa',90000),
(37,'Fujifilm 16-50mm','Lensa',55000),
(38,'Drone DJI Mini 2','Drone',250000),
(39,'Drone DJI Mavic Air','Drone',300000),
(40,'Drone DJI Phantom 4','Drone',350000),
(41,'Canon XA11','Camcorder',400000),
(42,'Sony PXW-X70','Camcorder',450000),
(43,'Blackmagic Pocket Cinema Camera','Cinema',500000),
(44,'BMPCC 4K','Cinema',550000),
(45,'Panasonic GH5','Mirrorless',350000),
(46,'Panasonic G7','Mirrorless',180000),
(47,'Nikon D7000','DSLR',150000),
(48,'Canon EOS 90D','DSLR',220000),
(49,'Sony FX3','Cinema',700000),
(50,'Sony A7R V','Mirrorless',750000);

-- ===================================================================
-- Tabel: pegawai
-- ===================================================================
CREATE TABLE pegawai (
    id_pegawai INT PRIMARY KEY AUTO_INCREMENT,
    nama_pegawai VARCHAR(100) NOT NULL,
    jabatan VARCHAR(50),
    no_hp VARCHAR(20)
);

INSERT INTO pegawai VALUES
(1,'Aldi Saputra','Admin','0813000001'),
(2,'Bella Pratiwi','Kasir','0813000002'),
(3,'Cahyo Nugroho','Staff Gudang','0813000003'),
(4,'Dina Lestari','Customer Service','0813000004'),
(5,'Eko Harianto','Teknisi','0813000005'),
(6,'Fani Maharani','Admin','0813000006'),
(7,'Gilang Ramadhan','Kurir','0813000007'),
(8,'Hana Nurjana','Kasir','0813000008'),
(9,'Ilham Satria','Staff Gudang','0813000009'),
(10,'Jihan Aprilia','Customer Service','0813000010'),
(11,'Kevin Wijaya','Teknisi','0813000011'),
(12,'Lala Pertiwi','Admin','0813000012'),
(13,'Miko Hidayat','Kurir','0813000013'),
(14,'Nina Safitri','Kasir','0813000014'),
(15,'Omar Lutfi','Staff Gudang','0813000015'),
(16,'Putri Amelia','Customer Service','0813000016'),
(17,'Qomarudin','Teknisi','0813000017'),
(18,'Rina Kurnia','Admin','0813000018'),
(19,'Satria Pramudya','Kurir','0813000019'),
(20,'Tasya Anggraini','Kasir','0813000020'),
(21,'Udin Maulana','Staff Gudang','0813000021'),
(22,'Vina Deswita','Customer Service','0813000022'),
(23,'Wawan Saputro','Teknisi','0813000023'),
(24,'Xenia Oktaviani','Admin','0813000024'),
(25,'Yoga Permana','Kurir','0813000025'),
(26,'Zahra Nabila','Kasir','0813000026'),
(27,'Ali Mahmudi','Staff Gudang','0813000027'),
(28,'Bunga Juliarti','Customer Service','0813000028'),
(29,'Cipto Andika','Teknisi','0813000029'),
(30,'Daffa Ramadhan','Admin','0813000030'),
(31,'Elysa Prameswari','Kurir','0813000031'),
(32,'Fadhil Akbar','Kasir','0813000032'),
(33,'Gita Wulandari','Staff Gudang','0813000033'),
(34,'Hafidz Maulana','Customer Service','0813000034'),
(35,'Intan Rosdiana','Teknisi','0813000035'),
(36,'Joko Santoso','Admin','0813000036'),
(37,'Kamelia Putri','Kurir','0813000037'),
(38,'Lutfi Rohman','Kasir','0813000038'),
(39,'Mega Wijayanti','Staff Gudang','0813000039'),
(40,'Nazaruddin Idris','Customer Service','0813000040'),
(41,'Ovi Yuliani','Teknisi','0813000041'),
(42,'Pandu Wirawan','Admin','0813000042'),
(43,'Qinara Puspa','Kurir','0813000043'),
(44,'Rendi Saputra','Kasir','0813000044'),
(45,'Sisi Pangestu','Staff Gudang','0813000045'),
(46,'Tomi Kurniawan','Customer Service','0813000046'),
(47,'Umi Fadilah','Teknisi','0813000047'),
(48,'Vito Prasetyo','Admin','0813000048'),
(49,'Widi Yuliana','Kurir','0813000049'),
(50,'Yusuf Hamdani','Kasir','0813000050');

-- ===================================================================
-- Tabel: transaksi
-- ===================================================================
CREATE TABLE transaksi (
    id_transaksi INT PRIMARY KEY AUTO_INCREMENT,
    id_pelanggan INT NOT NULL,
    id_kamera INT NOT NULL,
    id_pegawai INT NOT NULL,
    CONSTRAINT fk_tr_pelanggan
        FOREIGN KEY (id_pelanggan) REFERENCES pelanggan(id_pelanggan) ON DELETE CASCADE,
    CONSTRAINT fk_tr_kamera
        FOREIGN KEY (id_kamera) REFERENCES kamera(id_kamera) ON DELETE CASCADE,
    CONSTRAINT fk_tr_pegawai
        FOREIGN KEY (id_pegawai) REFERENCES pegawai(id_pegawai) ON DELETE CASCADE
);

INSERT INTO transaksi VALUES
(1,1,1,1),
(2,2,2,2),
(3,3,3,3),
(4,4,4,4),
(5,5,5,5),
(6,6,6,6),
(7,7,7,7),
(8,8,8,8),
(9,9,9,9),
(10,10,10,10),
(11,11,11,11),
(12,12,12,12),
(13,13,13,13),
(14,14,14,14),
(15,15,15,15),
(16,16,16,16),
(17,17,17,17),
(18,18,18,18),
(19,19,19,19),
(20,20,20,20),
(21,21,21,21),
(22,22,22,22),
(23,23,23,23),
(24,24,24,24),
(25,25,25,25),
(26,26,26,26),
(27,27,27,27),
(28,28,28,28),
(29,29,29,29),
(30,30,30,30),
(31,31,31,31),
(32,32,32,32),
(33,33,33,33),
(34,34,34,34),
(35,35,35,35),
(36,36,36,36),
(37,37,37,37),
(38,38,38,38),
(39,39,39,39),
(40,40,40,40),
(41,41,41,41),
(42,42,42,42),
(43,43,43,43),
(44,44,44,44),
(45,45,45,45),
(46,46,46,46),
(47,47,47,47),
(48,48,48,48),
(49,49,49,49),
(50,50,50,50);

-- ===================================================================
-- Script selesai. Database rental_kamera siap digunakan dengan aplikasi PHP.
-- ===================================================================
