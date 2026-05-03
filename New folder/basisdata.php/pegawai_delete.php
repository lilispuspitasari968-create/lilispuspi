<?php
require 'config.php';

$id = $_GET['id'];
mysqli_query($conn, "DELETE FROM transaksi WHERE id_pegawai=$id");
mysqli_query($conn, "DELETE FROM pegawai WHERE id_pegawai=$id");

header("Location: pegawai_list.php");
exit;
?>
