<?php
class mahasiswa {
    public $nama;
    public $umur;
    public $agama;

    public function getInfo() {
        return "Nama: {$this->nama} <br>Umur: {$this->umur} <br>Agama: {$this->agama} <br><br>";
    }
}

class Buku {
    public $judul;
    public $penulis;
    public $tahun;

    public function getInfo() {
        return "Judul: {$this->judul} <br>Penulis: {$this->penulis} <br>diterbitkan: {$this->tahun} <br><br>";
    }
}

$mahasiswa1 = new mahasiswa();
$mahasiswa1->nama = "lilis";
$mahasiswa1->umur = "19";
$mahasiswa1->agama= "islam";

$mahasiswa2 = new mahasiswa();
$mahasiswa2->nama = "mina";
$mahasiswa2->umur= "19";
$mahasiswa2->agama="islam";

$buku1 = new Buku();
$buku1->judul = "Laskar Pelangi";
$buku1->penulis = "Andrea Hirata";
$buku1->tahun = 2005;

$buku2 = new Buku();
$buku2->judul = "Bumi";
$buku2->penulis = "Tere Liye";
$buku2->tahun = 2013;


echo $mahasiswa1->getInfo();
echo $mahasiswa2->getInfo();
echo $buku1->getInfo();
echo $buku2->getInfo();
?>

    

