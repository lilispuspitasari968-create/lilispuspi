<?php
require 'config.php';

$id = $_GET['id'];
mysqli_query($conn, "DELETE FROM transaksi WHERE id_kamera=$id");
mysqli_query($conn, "DELETE FROM kamera WHERE id_kamera=$id");

header("Location: kamera_list.php");
exit;
?>
