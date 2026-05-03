<?php
interface kode_produk {
    public function kode($jenis_kategori);
}

interface tampilan {
    public function tampilkan_lokasi($lokasi);
    public function tanggal_masuk($tanggal);
}
?>