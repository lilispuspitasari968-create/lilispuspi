<?php
class mahasiswa {
    private $nama;
    private $nilai;

    public function __construct($nama){
        $this->nama = $nama;
        $this->nilai = null;
    }

    public function setnilai($nilaimhs){
        if ($nilaimhs >= 0 && $nilaimhs <= 100){
            $this->nilai = $nilaimhs;
        } else{
            echo "Nilai tidak terbaca!<br>";
            $this->nilai = null;
        }
    }

    public function getketerangan(){
        if ($this->nilai === null ){
            return $this->nama . " dinyatakan tidak lulus.";
        } else if ($this->nilai >= 75){
            return $this->nama . " dinyatakan lulus dengan nilai " . $this->nilai;
        } else {
            return $this->nama . " dinyatakan tidak lulus dengan nilai " . $this->nilai;
        }
    }
}

$mahasiswa1 = new mahasiswa("lilis");
$mahasiswa1->setnilai(98);
echo $mahasiswa1->getketerangan() . "<br>";

$mahasiswa2 = new mahasiswa("lutfi");
$mahasiswa2->setnilai(71);
echo $mahasiswa2->getketerangan() . "<br>";

$mahasiswa3 = new mahasiswa("lis");
$mahasiswa3->setnilai(198);
echo $mahasiswa3->getketerangan() . "<br>";
?>
