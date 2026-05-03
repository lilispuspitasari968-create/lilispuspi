<?php
class Buku {
    public $judul;
    public $penulis;
    public $tahun;

    // Method untuk mengembalikan info buku dengan baris baru <br>
    public function getInfo() {
        return "Judul: {$this->judul} <br>Penulis: {$this->penulis} <br>diterbitkan: {$this->tahun} <br><br>";
    }
}

// Membuat objek buku pertama
$buku1 = new Buku();
$buku1->judul = "Laskar Pelangi";
$buku1->penulis = "Andrea Hirata";
$buku1->tahun = 2005;

// Membuat objek buku kedua
$buku2 = new Buku();
$buku2->judul = "Bumi";
$buku2->penulis = "Tere Liye";
$buku2->tahun = 2013;

// Membuat objek buku ketiga
$buku3 = new Buku();
$buku3->judul = "Negeri 5 Menara";
$buku3->penulis = "Ahmad Fuadi";
$buku3->tahun = 2009;

// Menampilkan info dari tiap buku dengan baris baru <br>
echo $buku1->getInfo();
echo $buku2->getInfo();
echo $buku3->getInfo();
?>
