<?php
abstract class Pembayaran {
    protected $nama_pemilik;
    protected $saldo;
    protected $nim;
    public function __construct($nama, $saldo, $nim) {
        $this->nama_pemilik = $nama;
        $this->saldo = $saldo;
        $this->nim = $nim;
    }
    abstract public function jenis();
    abstract public function biaya_transaksi($biaya);
}
?>