<?php
require_once 'db_connect.php';

// Terima id dari POST (index mengirim POST), atau GET jika dipanggil langsung
$id = 0;
if (isset($_POST['id'])) {
    $id = (int)$_POST['id'];
} elseif (isset($_GET['id'])) {
    $id = (int)$_GET['id'];
}

if ($id <= 0) {
    die('❌ ID pelanggan tidak valid.');
}

$error = '';

// Ambil nama pelanggan untuk tampilan konfirmasi
$stmt = $mysqli->prepare("SELECT nama_pelanggan FROM pelanggan WHERE id_pelanggan = ? LIMIT 1");
if (!$stmt) {
    die('❌ Gagal menyiapkan query: ' . $mysqli->error);
}
$stmt->bind_param('i', $id);
if (!$stmt->execute()) {
    die('❌ Gagal menjalankan query: ' . $stmt->error);
}
$stmt->bind_result($nama_pelanggan);
if (!$stmt->fetch()) {
    $stmt->close();
    die('❌ Data pelanggan tidak ditemukan.');
}
$stmt->close();

// Jika form dikirim untuk hapus (POST dengan field action=delete)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'delete') {
    // Karena FK di DB sudah di-set ON DELETE CASCADE, kita cukup hapus pelanggan
    $d = $mysqli->prepare("DELETE FROM pelanggan WHERE id_pelanggan = ?");
    if (!$d) {
        $error = 'Gagal menyiapkan penghapusan: ' . $mysqli->error;
    } else {
        $d->bind_param('i', $id);
        if ($d->execute()) {
            // redirect kembali dengan pesan sukses (session flash)
            session_start();
            $_SESSION['flash'] = 'Pelanggan dan transaksi terkait berhasil dihapus.';
            header('Location: index.php');
            exit;
        } else {
            $error = 'Gagal menghapus: ' . $d->error;
        }
        $d->close();
    }
}
?>
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Hapus Pelanggan</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h1>🗑️ Hapus Pelanggan</h1>
        
        <p>Apakah Anda yakin ingin menghapus pelanggan berikut?</p>
        <p style="font-size: 18px; font-weight: bold; color: #667eea;">
            <?php echo htmlspecialchars($nama_pelanggan); ?>
        </p>

        <?php if (!empty($error)): ?>
            <div class="error-box">❌ <?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>

        <form method="post" action="delete.php">
            <input type="hidden" name="id" value="<?php echo $id; ?>">
            <?php if ($cnt > 0): ?>
                <p style="background: #fff3cd; padding: 12px; border-radius: 6px; border-left: 4px solid #ffc107;">
                    ⚠️ <strong>Ada <?php echo $cnt; ?> transaksi terkait</strong> dengan pelanggan ini. 
                    Pilih opsi untuk melanjutkan.
                </p>
                <button type="submit" name="confirm" value="delete_related" class="btn btn-danger" style="width: 100%;">
                    🗑️ Hapus Pelanggan & Transaksi
                </button>
            <?php else: ?>
                <button type="submit" name="confirm" value="yes" class="btn btn-danger" style="width: 100%;">
                    🗑️ Ya, Hapus Pelanggan
                </button>
            <?php endif; ?>
            
            <button type="submit" name="confirm" value="no" class="btn btn-secondary" style="width: 100%; margin-top: 10px;">
                ❌ Batal
            </button>
        </form>
    </div>
</body>
</html>
