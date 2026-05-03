<?php
interface kode_produk {
    public function kode($jenis_kategori);
    public function jumlah_stok();
}

interface tampiilan {
    public function tampilkan_lokasi($lokasi);
    public function tanggal_masuk($tanggal);
}
?>