<?php
require_once 'db_connect.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($id <= 0) { header('Location: index.php'); exit; }

$error = '';
// ambil data
$stmt = $mysqli->prepare("SELECT nama_pelanggan,no_hp,kota FROM pelanggan WHERE id_pelanggan = ? LIMIT 1");
$stmt->bind_param('i', $id);
$stmt->execute();
$stmt->bind_result($nama,$no_hp,$kota);
if (!$stmt->fetch()) { $stmt->close(); $_SESSION['flash']='Pelanggan tidak ditemukan.'; header('Location:index.php'); exit; }
$stmt->close();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama_n = trim($_POST['nama'] ?? '');
    $no_hp_n = trim($_POST['no_hp'] ?? '');
    $kota_n = trim($_POST['kota'] ?? '');
    if ($nama_n === '') { $error='Nama wajib diisi.'; }
    else {
        $u = $mysqli->prepare("UPDATE pelanggan SET nama_pelanggan=?, no_hp=?, kota=? WHERE id_pelanggan=?");
        $u->bind_param('sssi',$nama_n,$no_hp_n,$kota_n,$id);
        if ($u->execute()) { $_SESSION['flash']='Pelanggan berhasil diupdate.'; header('Location:index.php'); exit; }
        else { $error = 'Gagal update: '.$u->error; }
        $u->close();
    }
}
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Edit Pelanggan</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
  <div class="card">
    <h2>Edit Pelanggan</h2>
    <?php if ($error): ?><div class="error-box"><?php echo htmlspecialchars($error); ?></div><?php endif; ?>
    <form method="post">
      <div class="form-row">
        <input type="text" name="nama" value="<?php echo htmlspecialchars($nama); ?>" required>
        <input type="text" name="no_hp" value="<?php echo htmlspecialchars($no_hp); ?>">
        <input type="text" name="kota" value="<?php echo htmlspecialchars($kota); ?>">
      </div>
      <p style="margin-top:12px">
        <button class="btn btn-success" type="submit">Simpan</button>
        <a class="btn" href="index.php">Batal</a>
      </p>
    </form>
  </div>
</div>
</body>
</html>
<?php
require_once 'db_connect.php';

$errors = [];
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($id <= 0) {
    die('❌ ID pelanggan tidak valid.');
}

// Ambil data pelanggan
$stmt = $mysqli->prepare("SELECT nama_pelanggan, no_hp, kota FROM pelanggan WHERE id_pelanggan = ? LIMIT 1");
if (!$stmt) {
    die('❌ Gagal menyiapkan query: ' . $mysqli->error);
}
$stmt->bind_param('i', $id);
$stmt->execute();
$res = $stmt->get_result();
if ($res->num_rows === 0) {
    die('❌ Data pelanggan tidak ditemukan.');
}
$data = $res->fetch_assoc();
$stmt->close();

// Jika form disubmit
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = isset($_POST['nama_pelanggan']) ? trim($_POST['nama_pelanggan']) : '';
    $nohp = isset($_POST['no_hp']) ? trim($_POST['no_hp']) : '';
    $kota = isset($_POST['kota']) ? trim($_POST['kota']) : '';

    if (empty($nama)) {
        $errors[] = 'Nama pelanggan wajib diisi.';
    }

    if (empty($errors)) {
        $stmt = $mysqli->prepare("UPDATE pelanggan SET nama_pelanggan=?, no_hp=?, kota=? WHERE id_pelanggan=?");
        if ($stmt) {
            $stmt->bind_param('sssi', $nama, $nohp, $kota, $id);
            if ($stmt->execute()) {
                header('Location: index.php');
                exit;
            } else {
                $errors[] = 'Gagal mengupdate: ' . $stmt->error;
            }
            $stmt->close();
        } else {
            $errors[] = 'Gagal menyiapkan query: ' . $mysqli->error;
        }
    }
} else {
    $nama = $data['nama_pelanggan'];
    $nohp = $data['no_hp'];
    $kota = $data['kota'];
}
?>
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Edit Pelanggan</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h1>✏️ Edit Pelanggan</h1>
        <p><a class="btn btn-secondary" href="index.php">← Kembali ke Daftar</a></p>

        <?php if (!empty($errors)): ?>
            <div class="error-box">
                <strong>❌ Terjadi kesalahan:</strong>
                <ul>
                    <?php foreach ($errors as $e): ?>
                        <li><?php echo htmlspecialchars($e); ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <form method="post" action="edit.php?id=<?php echo $id; ?>">
            <label for="nama_pelanggan">Nama Pelanggan *</label>
            <input id="nama_pelanggan" name="nama_pelanggan" type="text" required value="<?php echo htmlspecialchars($nama); ?>">

            <label for="no_hp">Nomor HP</label>
            <input id="no_hp" name="no_hp" type="tel" value="<?php echo htmlspecialchars($nohp); ?>">

            <label for="kota">Kota</label>
            <input id="kota" name="kota" type="text" value="<?php echo htmlspecialchars($kota); ?>">

            <button type="submit">💾 Update</button>
        </form>
    </div>
</body>
</html>
