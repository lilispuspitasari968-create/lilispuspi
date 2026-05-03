<?php
require_once('interface.php');
require_once('abstractt.php');

class Ewallet extends Pembayaran implements Transaksi, Struk {
    protected $jumlahbayar;
    protected $belanja;

    public function __construct($nama, $saldo, $nim, $jumlahbayar, $belanja) {
        parent::__construct($nama, $saldo, $nim);
        $this->jumlahbayar = $jumlahbayar;
        $this->belanja = $belanja;
    }

    public function jenis() {
        return "Ewallet";
    }

    public function total($jumlah) {
        return number_format($jumlah, 2, ',', '.');
    }

    public function biaya_transaksi($biaya) {
        // biaya tambahan fixed Rp500 tiap transaksi
        return 500;
    }

    public function verifikasi($id, $keterangan) {
        return "Dengan kode transaksi : ID " . $id . ", " . $keterangan;
    }

    public function nota() {
        $totalbayar = $this->jumlahbayar + $this->biaya_transaksi($this->jumlahbayar);
        $sisabalance = $this->saldo - $totalbayar;
        $isi = "LIlis Puspitasari(" . substr($this->nim, -3) . ") Mempunyai saldo sebanyak " . number_format($this->saldo, 2, ',', '.') .
        "<br>Total belanja Rp : " . number_format($this->belanja, 2, ',', '.') .
        "<br>Total Bayar Rp : " . number_format($this->jumlahbayar, 2, ',', '.') .
        "<br>" . $this->verifikasi('9789', 'lunas') .
        "<br>Pembayaran Ewallet Sukses, Biaya transaksi Rp " . number_format($this->biaya_transaksi($this->jumlahbayar), 2, ',', '.') .
        "<br>Sisa saldo Lilis Puspitasari Saat ini adalah " . number_format($sisabalance, 2, ',', '.');
        return $isi;
    }
}

// Contoh penggunaan:
$ewallet1 = new Ewallet('Lilis Puspitasari', 100000, '60200124114', 50000, 49000);
echo $ewallet1->nota();
?>