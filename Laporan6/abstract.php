<?php
abstract class Tokoo {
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
?>