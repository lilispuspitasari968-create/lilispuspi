<?php
require 'config.php';

if (isset($_POST['simpan'])) {
    $nama = $_POST['nama_pelanggan'];
    $nohp = $_POST['no_hp'];
    $kota = $_POST['kota'];

    $sql = "INSERT INTO pelanggan (nama_pelanggan, no_hp, kota)
            VALUES ('$nama', '$nohp', '$kota')";
    mysqli_query($conn, $sql);
    header("Location: pelanggan_list.php");
    exit;
}
?>
<!DOCTYPE html>
<html>
<head><title>Tambah Pelanggan</title></head>
<body>
<h1>Tambah Pelanggan</h1>
<form method="post">
    Nama: <input type="text" name="nama_pelanggan" required><br>
    No HP: <input type="text" name="no_hp"><br>
    Kota: <input type="text" name="kota"><br>
    <button type="submit" name="simpan">Simpan</button>
</form>
<a href="pelanggan_list.php">Kembali</a>
</body>
</html>
