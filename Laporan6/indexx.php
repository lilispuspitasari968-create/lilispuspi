<?php
abstract class Toko {
    protected $nama_barang, $jumlah_stok, $harga, $nama_admin;

    public function Header() {
        echo "<h3>Data Barang {$this->nama_barang}</h3>";
    }

    public function hitungtotal() {
        return $this->harga * $this->jumlah_stok;
    }

    public function infobarang($lokasi, $tanggal, $jenis_kategori) {
        echo "
        <table class='tabel-pink'>
            <tr><td>Nama Admin</td><td>{$this->nama_admin}</td></tr>
            <tr><td>Nama Produk</td><td>{$this->nama_barang}</td></tr>
            <tr><td>Kategori</td><td>{$jenis_kategori}</td></tr>
            <tr><td>Stok</td><td>{$this->jumlah_stok}</td></tr>
            <tr><td>Harga</td><td>Rp. ".number_format($this->harga,0,',','.')."</td></tr>
            <tr><td>Total Harga</td><td>Rp. ".number_format($this->hitungtotal(),0,',','.')."</td></tr>
            <tr><td>Lokasi penyimpanan</td><td>$lokasi</td></tr>
            <tr><td>Tanggal Masuk Gudang</td><td>$tanggal</td></tr>
        </table>";
    }
}
?> <!DOCTYPE html>
<html>
<head>
    <title>Data Barang Pink Theme</title>

    <style>
    body {
        font-family: Arial, sans-serif;
        padding: 20px;
        background: #dbd5daff; 
    }

    h3 {
        color: #da8db1ff; text-shadow: 1px 1px 2px #ede5eaff;
    }
    .tabel-pink {
        width: 20%;
        border-collapse: collapse;
        background: #ffe6f7;       
        border-radius: 12px;
        overflow: hidden;
        margin-bottom: 10px;
        box-shadow: 0 0 5px #ffb3d9;
    }

    .tabel-pink td {
        padding: 5px;
        border-bottom: 1px solid #ffb6d9;
        color: #7a0055;
    }

    .tabel-pink tr:nth-child(even) {
        background: #ffd3eb;        
    }
    .alert-pink {
        padding: 12px;
        background: #ffd6ea;
        border-left: 5px solid #ff4fa5;
        border-radius: 6px;
        margin-top: 10px;
        font-weight: bold;
        color: #94004a;
        width: 25%;
    }
</style>

    </style>
</head>
<body>

<?php
include_once "makanan.php";
include_once "produk.php";

$admin = "Lilis114";
$lokasi = "Gudang B - Rak 19";
$tanggal = "28 nov 2025";

$paket1 = new Paket_promo($admin, "Paket Individu", "Baju, Celana, Sepatu", "Formal", 7, 299900);
$paket1->kode("Formal");
$paket1->infobarang($lokasi, $tanggal, "Formal");
unset($paket1);
echo "<br>";

$paket2 = new Paket_promo($admin, "Paket Keluarga", "Baju Ayah, Baju Ibu, Baju Anak", "Daily", 0, 349900);
$paket2->kode("Daily");
$paket2->infobarang($lokasi, $tanggal, "Daily");
unset($paket2);
echo "<br>";
$m1 = new Makanan($admin, "Nasi Kuning", "Makanan Berat", 20, 50000);
$m1->kode("Berat");
$m1->infobarang($lokasi, $tanggal, "Makanan Berat");
unset($m1);

echo "<br>";

$m2 = new Makanan($admin, "Minyak Goreng", "Kebutuhan Rumah Tangga", 0, 39600);
$m2->kode("Rumah Tangga");
$m2->infobarang($lokasi, $tanggal, "Rumah Tangga");
unset($m2);
?>

</body>
</html> <?php
interface kode_produkk {
    public function kode($jenis_kategori);
}

interface tampilan {
    public function tampilkan_lokasi($lokasi);
    public function tanggal_masuk($tanggal);
}
?> 
<?php
include_once "interface.php";
include_once "abstract.php";

class Makanan1 extends Toko implements kode_produkk, tampilan {
    private $kodeunik;
    private $kategori;

    public function __construct($admin, $barang, $kategori, $stok, $harga) {
        $this->nama_admin = $admin;
        $this->nama_barang = $barang;
        $this->kategori = $kategori;
        $this->jumlah_stok = $stok;
        $this->harga = $harga;
    }
     public function jumlah_stok()
    {
        return $this->jumlah_stok;
    }
    public function kode($jenis_kategori) {
        return $this->kodeunik = "Nov-028";
    }

    public function tampilkan_lokasi($lokasi) {
        return $lokasi;
    }

    public function tanggal_masuk($tanggal) {
        return $tanggal;
    }

    public function infobarang($lokasi, $tanggal, $kategori) {
        $this->Header();
        echo "
        <table class='tabel-pink'>
            <tr><td>Nama Admin</td><td>{$this->nama_admin}</td></tr>
            <tr><td>Nama Produk</td><td>{$this->nama_barang}</td></tr>
            <tr><td>Kategori</td><td>{$this->kategori}</td></tr>
            <tr><td>Kode Barang</td><td>{$this->kodeunik}</td></tr>
            <tr><td>Stok</td><td>{$this->jumlah_stok}</td></tr>
            <tr><td>Harga</td><td>Rp. ".number_format($this->harga, 0, ',', '.')."</td></tr>
            <tr><td>Total Harga</td><td>Rp. ".number_format($this->hitungtotal(), 0, ',', '.')."</td></tr>
            <tr><td>Lokasi penyimpanan</td><td>$lokasi</td></tr>
            <tr><td>Tanggal Masuk Gudang</td><td>$tanggal</td></tr>
        </table>";
    }

    public function __destruct() {
        if ($this->jumlah_stok <= 0) {
            echo "<div class='alert-pink'>
                Stok habis! Menghentikan penjualan <b>{$this->nama_barang}</b>.
            </div>";
        }
    }
}
?> <?php
include_once "interface.php";
include_once "abstract.php";

class Paket_promo1 extends Toko implements kode_produk, tampilan {

    private $kodepromo, $daftar_barang;
    private $kategori;

    public function __construct($admin, $paket, $list_barang, $kategori, $stok, $harga) {
        $this->nama_admin = $admin;
        $this->nama_barang = $paket;
        $this->daftar_barang = $list_barang;
        $this->kategori = $kategori;
        $this->jumlah_stok = $stok;
        $this->harga = $harga;
    }

    public function kode($jenis) {
        return $this->kodepromo = "Nov-028";
    }
     public function jumlah_stok()
    {
        return $this->jumlah_stok;
    }  
    public function tampilkan_lokasi($lokasi) {
        return $lokasi;
    }

    public function tanggal_masuk($tanggal) {
        return $tanggal;
    }

    public function infobarang($lokasi, $tanggal, $kategori) {
        echo "<h3>Data Barang <b>{$this->nama_barang}</b></h3>";

        echo "
        <table class='tabel-pink'>
            <tr><td>Nama Admin</td><td>{$this->nama_admin}</td></tr>
            <tr><td>Paket Promo</td><td>{$this->nama_barang}</td></tr>
            <tr><td>Barang Yang Diperoleh</td><td>{$this->daftar_barang}</td></tr>
            <tr><td>Kategori</td><td>{$this->kategori}</td></tr>
            <tr><td>Kode Promo</td><td>{$this->kodepromo}</td></tr>
            <tr><td>Stok</td><td>{$this->jumlah_stok}</td></tr>
            <tr><td>Harga Promo</td><td>Rp. ".number_format($this->harga,0,',','.')."</td></tr>
            <tr><td>Total Harga</td><td>Rp. ".number_format($this->hitungtotal(),0,',','.')."</td></tr>
            <tr><td>Lokasi penyimpanan</td><td>$lokasi</td></tr>
            <tr><td>Tanggal Masuk Gudang</td><td>$tanggal</td></tr>
        </table>";
    }

    public function __destruct() {
        if ($this->jumlah_stok <= 0) {
            echo "<div class='alert-pink'>
                Stok promo <b>{$this->nama_barang}</b> habis. Promo dihentikan.
            </div>";
        }
    }
}
?>