<?php
require_once "makanan.php";
require_once "produk.php";
?>
<!DOCTYPE html>
<html>
<head>
<title>Laporan6</title>

<style>
    body {
        font-family: Poppins, Arial;
        background: linear-gradient(100deg, #ed10d4ff, #e2fc20ff);
        padding: 30px 0;
    }

    .wrapper {
        width: 1000px;
        margin: auto;
        background: rgba(255,255,255,0.8);
        padding: 28px;
        border-radius: 20px;
    }

    .card {
        background: linear-gradient(100deg, #e0f7fa, #fce4ec);
        padding: 18px;
        margin-bottom: 20px;
        border-radius: 15px;
    }

    .tb {
        width: 100%;
        border-collapse: collapse;
        margin-top: 12px;
    }

    .tb td {
        border: 1px solid #f0a7bfff;
        padding: 7px;
        background: rgba(255,255,255,0.7);
    }

    .alert {
        margin-top: 10px;
        padding: 10px;
        background:#ffd4d4;
        border-left: 5px solid red;
    }
</style>

</head>
<body>

<div class="wrapper">
<h1>DATA STOK BARANG</h1>

<?php
include_once "makanan.php";
include_once "produk.php";

$admin = "Minacc124";
$lokasi = "Gudang B - Rak 19";
$tanggal = "7 Maret 2025";

$paket1 = new Paket_promo($admin, "Paket Individu", "Baju, Celana, Sepatu", "Formal", 7, 299900);
$paket1->kode("Formal");
$paket1->infobarang($lokasi, $tanggal, "Formal");
unset($paket1);
echo "<br>";

$paket2 = new Paket_promo($admin, "Paket Keluarga", "Baju Ayah, Baju Ibu, Baju Anak", "Daily", 0, 349900);
$paket2->kode("Daily");
$paket2->infobarang($lokasi, $tanggal, "Daily");
unset($paket2);
echo "<br>";

$m1 = new Makanan($admin, "Nasi Kuning", "Makanan Berat", 20, 50000);
$m1->kode("Berat");
$m1->infobarang($lokasi, $tanggal, "Makanan Berat");
unset($m1);
echo "<br>";

$m2 = new Makanan($admin, "Minyak Goreng", "Kebutuhan Rumah Tangga", 0, 39600);
$m2->kode("Rumah Tangga");
$m2->infobarang($lokasi, $tanggal, "Rumah Tangga");
unset($m2);
?>

</body>
</html>