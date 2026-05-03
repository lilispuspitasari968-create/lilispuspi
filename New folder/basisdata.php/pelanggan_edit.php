<?php
require 'config.php';

$id = $_GET['id'];
$q  = mysqli_query($conn, "SELECT * FROM pelanggan WHERE id_pelanggan=$id");
$data = mysqli_fetch_assoc($q);

if (!$data) {
    die("Data tidak ditemukan");
}

if (isset($_POST['update'])) {
    $nama = $_POST['nama_pelanggan'];
    $nohp = $_POST['no_hp'];
    $kota = $_POST['kota'];

    $sql = "UPDATE pelanggan SET
                nama_pelanggan='$nama',
                no_hp='$nohp',
                kota='$kota'
            WHERE id_pelanggan=$id";
    mysqli_query($conn, $sql);
    header("Location: pelanggan_list.php");
    exit;
}
?>
<!DOCTYPE html>
<html>
<head><title>Edit Pelanggan</title></head>
<body>
<h1>Edit Pelanggan</h1>
<form method="post">
    Nama: <input type="text" name="nama_pelanggan"
                 value="<?= $data['nama_pelanggan']; ?>" required><br>
    No HP: <input type="text" name="no_hp"
                  value="<?= $data['no_hp']; ?>"><br>
    Kota: <input type="text" name="kota"
                 value="<?= $data['kota']; ?>"><br>
    <button type="submit" name="update">Update</button>
</form>
<a href="pelanggan_list.php">Kembali</a>
</body>
</html>
