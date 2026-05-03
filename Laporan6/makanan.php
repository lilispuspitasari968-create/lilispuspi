<?php
include_once "interface.php";
include_once "abstract.php";

class Makanan extends Toko implements kode_produk, tampilan {
    private $kodeunik;
    private $kategori;

    public function __construct($admin, $barang, $kategori, $stok, $harga) {
        $this->nama_admin = $admin;
        $this->nama_barang = $barang;
        $this->kategori = $kategori;
        $this->jumlah_stok = $stok;
        $this->harga = $harga;
    }

    public function kode($jenis_kategori) {
        return $this->kodeunik = "Nov-028";
    }

    public function tampilkan_lokasi($lokasi) {
        return $lokasi;
    }
     public function jumlah_stok()
    {
        return $this->jumlah_stok;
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
?>