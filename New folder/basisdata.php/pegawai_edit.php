<?php
require 'config.php';

$id = $_GET['id'];
$q  = mysqli_query($conn, "SELECT * FROM pegawai WHERE id_pegawai=$id");
$data = mysqli_fetch_assoc($q);

if (isset($_POST['update'])) {
    $nama   = $_POST['nama_pegawai'];
    $jab    = $_POST['jabatan'];
    $nohp   = $_POST['no_hp'];

    $sql = "UPDATE pegawai SET
                nama_pegawai='$nama',
                jabatan='$jab',
                no_hp='$nohp'
            WHERE id_pegawai=$id";
    mysqli_query($conn, $sql);
    header("Location: pegawai_list.php");
    exit;
}
?>
<!DOCTYPE html>
<html>
<head><title>Edit Pegawai</title></head>
<body>
<h1>Edit Pegawai</h1>
<form method="post">
    Nama Pegawai: <input type="text" name="nama_pegawai"
                         value="<?= $data['nama_pegawai']; ?>" required><br>
    Jabatan: <input type="text" name="jabatan"
                    value="<?= $data['jabatan']; ?>"><br>
    No HP: <input type="text" name="no_hp"
                  value="<?= $data['no_hp']; ?>"><br>
    <button type="submit" name="update">Update</button>
</form>
<a href="pegawai_list.php">Kembali</a>
</body>
</html>
