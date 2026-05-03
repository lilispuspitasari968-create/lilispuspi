<?php
include_once "interface.php";
include_once "abstract.php";

class Paket_promo extends Toko implements kode_produk, tampilan {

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