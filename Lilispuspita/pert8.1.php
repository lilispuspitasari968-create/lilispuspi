<?php
//komposisi
class buku{
    public $judul;
    public $penerbit;

    public function __construct($judul, $penerbit){
        $this->judul = $judul;
        $this->penerbit = $penerbit;
    }
}

class perpustakaan{
    public $daftarbuku = [];
    public function tambahbuku(buku $buku){
        $this->daftarbuku[] = new buku($buku->judul, $buku->penerbit);
    }
}

$buku1 = new buku("judul aja", " saya aja");
$buku2 = new buku("oooo", " iiiiii");
$perpus = new perpustakaan();
$perpus->tambahbuku($buku1);
$perpus->tambahbuku($buku2);

//cara1
echo "judul buku : ". $perpus->daftarbuku [0]->judul." penerbitnya: ".$perpus->daftarbuku [0]->penerbit. "<br>";
echo "judul buku : ". $perpus->daftarbuku [1]->judul." penerbitnya : ".$perpus->daftarbuku [1]->penerbit. "<br>";

//cara2


//cara3
echo "<table>
    <tr>
        <th>Nomor </th>
        <th>Judul</th>
        <th>penenrbit</th>
    </tr>
    $no = 1;
    foreach($p1->daftarbuku as $data){
        echo "
        <tr>
        <td>$no</td>
        <td>$data</td>
        <td>$data</td>
    </tr>";"

    }
</table>

//agregasi
class novel{
    public $judul, $penulis;
    public function __construct($judul, $penulis){
        $this->judul = $judul;
         $this->penulis = $penulis;
    }
}

class perpusaja{
    public $daftar = [];
    public function tambah($add){
        $this->daftar []= $add;
    }

}
$n1 = new novel("senja"," the");
$n2 = new novel("matahari", "pp");
$perpus1 = new perpusaja();
$perpus1->tambah($n1);
$perpus1->tambah($n2);
echo "judul novel : ".$perpus1->daftar[0]->judul." penerbitnya: ".$perpus1->daftar[0]->penulis. "<br>";
echo "judul novel : ".$perpus1->daftar[1]->judul." penerbitnya: ".$perpus1->daftar[1]->penulis. "<br>";

?>