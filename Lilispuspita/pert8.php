<?php

//komposisi 
class Buku{
    public $Judul;

    public function __construct($Judul){
        $this->Judul = $Judul;
      
    }
}

class Perpustakaan{
    public $DaftarBuku;

    //menambahkan 1 method
    public function tambahbuku(Buku $b){
         $this-> DaftarBuku = new Buku ($b->Judul); //$buku adalah properti baru yang akan mengambil dari judul
    }

}

//membuat objek
$b1 = new Buku ("Laskar Pelangi");
//membuat objek baru dari kelas perpustakaan
$p1 = new Perpustakaan();
$p1->tambahbuku($b1);
//melalakukan pemanggilan
echo "Judul Buku : ". $p1->DaftarBuku->Judul;