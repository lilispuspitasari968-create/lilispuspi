<?php
require_once('interface.php');
require_once('abstractt.php');

class Debit extends Pembayaran implements Transaksi, Struk {
    protected $jumlahbayar;
    protected $belanja;
    protected $bank;

    public function __construct($nama, $saldo, $nim, $jumlahbayar, $belanja, $bank) {
        parent::__construct($nama, $saldo, $nim);
        $this->jumlahbayar = $jumlahbayar;
        $this->belanja = $belanja;
        $this->bank = $bank;
    }

    public function jenis() {
        return "Kartu Debit " . $this->bank;
    }

    public function total($jumlah) {
        return number_format($jumlah, 2, ',', '.');
    }

    public function biaya_transaksi($biaya) {
        // pajak 2% dari biaya
        return $biaya * 0.02;
    }

    public function verifikasi($id, $keterangan) {
        return "Dengan kode transaksi : ID " . $id . ", " . $keterangan;
    }

    public function nota() {
        $totalbayar = $this->jumlahbayar + $this->biaya_transaksi($this->jumlahbayar);
        $sisabalance = $this->saldo - $totalbayar;
        $isi = "Lilis Puspitasari(" . substr($this->nim, -3) . ") Mempunyai saldo sebanyak " . number_format($this->saldo, 2, ',', '.') .
        "<br>Total belanja Rp : " . number_format($this->belanja, 2, ',', '.') .
        "<br>Total Bayar Rp : " . number_format($this->jumlahbayar, 2, ',', '.') .
        "<br>" . $this->verifikasi('2811', 'lunas') .
        "<br>Pin Yang Dimasukkan Benar, Pembayar Sukses" .
        "<br>Sisa saldo Lilis Puspitasari Saat ini adalah " . number_format($sisabalance, 2, ',', '.');
        return $isi;
    }
}

// Contoh penggunaan (untuk output debit):
$debit1 = new Debit('Lilis Puspitasari', 500000, '60200124114', 100000, 51000, 'BRI');
echo $debit1->nota();
?>