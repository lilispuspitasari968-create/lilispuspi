<?php
require 'config.php';

if (isset($_POST['simpan'])) {
    $nama  = $_POST['nama_kamera'];
    $jenis = $_POST['jenis'];
    $harga = $_POST['harga_sewa'];

    $sql = "INSERT INTO kamera (nama_kamera, jenis, harga_sewa)
            VALUES ('$nama', '$jenis', $harga)";
    mysqli_query($conn, $sql);
    header("Location: kamera_list.php");
    exit;
}
?>
<!DOCTYPE html>
<html>
<head><title>Tambah Kamera</title></head>
<body>
<h1>Tambah Kamera</h1>
<form method="post">
    Nama Kamera: <input type="text" name="nama_kamera" required><br>
    Jenis: <input type="text" name="jenis"><br>
    Harga Sewa: <input type="number" name="harga_sewa" required><br>
    <button type="submit" name="simpan">Simpan</button>
</form>
<a href="kamera_list.php">Kembali</a>
</body>
</html>
