<?php
require 'config.php';

$id = $_GET['id'];
$q  = mysqli_query($conn, "SELECT * FROM kamera WHERE id_kamera=$id");
$data = mysqli_fetch_assoc($q);

if (isset($_POST['update'])) {
    $nama  = $_POST['nama_kamera'];
    $jenis = $_POST['jenis'];
    $harga = $_POST['harga_sewa'];

    $sql = "UPDATE kamera SET
                nama_kamera='$nama',
                jenis='$jenis',
                harga_sewa=$harga
            WHERE id_kamera=$id";
    mysqli_query($conn, $sql);
    header("Location: kamera_list.php");
    exit;
}
?>
<!DOCTYPE html>
<html>
<head><title>Edit Kamera</title></head>
<body>
<h1>Edit Kamera</h1>
<form method="post">
    Nama Kamera: <input type="text" name="nama_kamera"
                        value="<?= $data['nama_kamera']; ?>" required><br>
    Jenis: <input type="text" name="jenis"
                  value="<?= $data['jenis']; ?>"><br>
    Harga Sewa: <input type="number" name="harga_sewa"
                       value="<?= $data['harga_sewa']; ?>" required><br>
    <button type="submit" name="update">Update</button>
</form>
<a href="kamera_list.php">Kembali</a>
</body>
</html>
