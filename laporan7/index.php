<?php
require_once 'komposisi.php';
require_once 'agregasi.php';

// Data gedung (komposisi)
$gedungData = [
    new Gedung("Fakultas Saitek", "Jl. Contoh Alamat 1", "nama1_12345678, nama2_87654321", "081234567890"),
    new Gedung("Fakultas Ekonomi dan bisnis islam", "Jl. Contoh Alamat 2", "nama3_12345678, nama4_87654321", "081298765432"),
    new Gedung("Fakultas Syariah dan hukum", "Jl. Contoh Alamat 3", "nama5_12345678, nama6_87654321", "081267890123"),
    new Gedung("Fakultas Dakwah", "Jl. Contoh Alamat 4", "nama7_12345678, nama8_87654321", "081234098765"),
    new Gedung("Fakultas Ushuluddin", "Jl. Contoh Alamat 5", "nama9_12345678, nama10_87654321", "081298712345"),
    new Gedung("Fakultas Adab", "Jl. Contoh Alamat 6", "nama11_12345678, nama12_87654321", "081234567321"),
    new Gedung("Fakultas Tarbiyah", "Jl. Contoh Alamat 7", "nama13_12345678, nama14_87654321", "081254367890"),
    new Gedung("Fakultas FKIK", "Jl. Contoh Alamat 8", "nama15_12345678, nama16_87654321", "081233344455"),
    new Gedung("Pascasarjana", "Jl. Contoh Alamat 9", "nama17_12345678, nama18_87654321", "081244455566")
];

// Menyimpan data ke pengelola
$pengelola = new Pengelola();
foreach ($gedungData as $gedung) {
    $pengelola->setPengelola($gedung);
}

// Data aggregasi ruangan
$jenisRuang = new JenisRuang();
$ruanganData = [
    new DetailRuang(50, 25, 50, 70, "401", 4),
    new DetailRuang(40, 20, 40, 60, "402", 4),
    new DetailRuang(45, 22, 45, 65, "403", 4),
    new DetailRuang(30, 15, 30, 50, "404", 4),
    new DetailRuang(35, 18, 35, 55, "405", 4),
    new DetailRuang(25, 12, 25, 40, "406", 4),
    new DetailRuang(60, 30, 60, 80, "Jurusan TI", 3),
    new DetailRuang(55, 28, 55, 75, "Jurusan SI", 3),
    new DetailRuang(70, 35, 70, 90, "R. Seminar", 2),
    new DetailRuang(20, 10, 20, 35, "R. Arsip Skripsi", 1),
    new DetailRuang(15, 8, 15, 30, "Perpustakaan E", 1)
];

foreach ($ruanganData as $ruang) {
    $jenisRuang->tambahdetail($ruang);
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8" />
<title>Data Komposisi dan Aggregasi</title>
<style>
    body {
        font-family: Arial, sans-serif;
        margin: 20px;
        background: #f4f6f8;
        color: #333;
    }
    table {
        border-collapse: collapse;
        width: 100%;
        margin-bottom: 40px;
        box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        background: white;
    }
    th, td {
        border: 1px solid #ddd;
        padding: 10px 15px;
        text-align: left;
    }
    th {
        background-color: #2980b9;
        color: white;
    }
    tr:nth-child(even) {
        background-color: #f2f2f2;
    }
    h2 {
        color: #2980b9;
    }
</style>
</head>
<body>

<h2>Data Gedung dan Pengelola (Komposisi)</h2>
<table>
    <thead>
        <tr>
            <th>Nama Gedung</th>
            <th>Alamat Pengelola</th>
            <th>Nama Pengelola</th>
            <th>Nomor HP</th>
        </tr>
    </thead>
    <tbody>
    <?php foreach ($pengelola->getPengelola() as $dataGedung): ?>
        <tr>
            <td><?= htmlspecialchars($dataGedung->getNamagedung()); ?></td>
            <td><?= htmlspecialchars($dataGedung->getAlamatpengelola()); ?></td>
            <td><?= htmlspecialchars($dataGedung->getNamapengelola()); ?></td>
            <td><?= htmlspecialchars($dataGedung->getNomorhp()); ?></td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>

<h2>Data Detail Ruang (Aggregasi)</h2>
<table>
    <thead>
        <tr>
            <th>Nama Ruang</th>
            <th>Nomor Lantai</th>
            <th>Kapasitas</th>
            <th>Jumlah Meja</th>
            <th>Jumlah Kursi</th>
            <th>Luas Ruangan (m2)</th>
        </tr>
    </thead>
    <tbody>
    <?php foreach ($jenisRuang->getRuangan() as $detail): ?>
        <tr>
            <td><?= htmlspecialchars($detail->getNamaruang()); ?></td>
            <td><?= htmlspecialchars($detail->getNomorlantai()); ?></td>
            <td><?= htmlspecialchars($detail->getKapasitas()); ?></td>
            <td><?= htmlspecialchars($detail->getJumlahmeja()); ?></td>
            <td><?= htmlspecialchars($detail->getJumlahkursi()); ?></td>
            <td><?= htmlspecialchars($detail->getLuasruangan()); ?></td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>

</body>
</html>