<?php
require 'config.php';

if (isset($_POST['simpan'])) {
    $nama   = $_POST['nama_pegawai'];
    $jab    = $_POST['jabatan'];
    $nohp   = $_POST['no_hp'];

    $sql = "INSERT INTO pegawai (nama_pegawai, jabatan, no_hp)
            VALUES ('$nama', '$jab', '$nohp')";
    mysqli_query($conn, $sql);
    header("Location: pegawai_list.php");
    exit;
}
?>
<!DOCTYPE html>
<html>
<head><title>Tambah Pegawai</title></head>
<body>
<h1>Tambah Pegawai</h1>
<form method="post">
    Nama Pegawai: <input type="text" name="nama_pegawai" required><br>
    Jabatan: <input type="text" name="jabatan"><br>
    No HP: <input type="text" name="no_hp"><br>
    <button type="submit" name="simpan">Simpan</button>
</form>
<a href="pegawai_list.php">Kembali</a>
</body>
</html>
