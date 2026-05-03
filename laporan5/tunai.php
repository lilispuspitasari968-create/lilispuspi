<?php
require_once('interface.php');
require_once('abstractt.php');

class Cash extends Pembayaran implements Transaksi, Struk {
    protected $jumlahbayar;
    protected $belanja;

    public function __construct($nama, $saldo, $nim, $jumlahbayar, $belanja) {
        parent::__construct($nama, $saldo, $nim);
        $this->jumlahbayar = $jumlahbayar;
        $this->belanja = $belanja;
    }

    public function jenis() {
        return "Cash (tunai)";
    }

    public function total($jumlah) {
        return number_format($jumlah, 2, ',', '.');
    }

    public function biaya_transaksi($biaya) {
        // untuk cash, tidak ada biaya tambahan
        return 0;
    }

    public function verifikasi($id, $keterangan) {
        return "Dengan kode nota : ID " . $id . ", " . $keterangan;
    }

    public function kembalian() {
        $kembali = $this->jumlahbayar - $this->belanja;
        if ($kembali > 0) {
            return "Kembalian Uang Rp : " . number_format($kembali, 2, ',', '.');
        } elseif ($kembali == 0) {
            return "Uang pas tidak ada kembalian";
        } else {
            return "Uang anda kurang Rp " . number_format(abs($kembali), 2, ',', '.');
        }
    }

    public function nota() {
        $isi = "Lilis Puspitasari (" . substr($this->nim, -3) . ") Membawa uang sebanyak " . number_format($this->saldo, 2, ',', '.') .
        "<br>Total belanja Rp : " . number_format($this->belanja, 2, ',', '.') .
        "<br>Total Bayar Rp : " . number_format($this->jumlahbayar, 2, ',', '.') .
        "<br>" . $this->verifikasi('8987', 'lunas') .
        "<br>" . $this->kembalian() .
        "<br>Pembayar Berhasil, Cetak Struk!!!" .
        "<br>Sisa uang Lilis Puspitasari Saat ini adalah " . number_format($this->saldo - $this->jumlahbayar, 2, ',', '.');
        return $isi;
    }
}

// Contoh penggunaan (untuk output cash):
$cash1 = new Cash('Lilis Puspitasari', 500000, '60200124114', 100000, 50000);
echo $cash1->nota(); // Output sesuai contoh gambar cash pertama

// Bisa ditambah case lain untuk cash pass & kurang
?>