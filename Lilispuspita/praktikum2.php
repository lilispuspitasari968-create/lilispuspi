<?php

class bank {
    private $saldo;
     
    public function setsaldo($saldo):void
    {
        $this->saldo = $saldo;
    }

    public function getsaldo():mixed
    {
        return $this->saldo;
    }
}

$bank1 = new Bank();
$bank1->setsaldo(saldo: 200000);
echo "saldo saya : ",$bank1->getsaldo();

class Mahasiswa{
    protected $nama;
    private $nim;

    public function setNim($nim): void
    {
        $this->nim = $nim;
    }

    public function getNim(): mixed
    {
        return $this->nim;
    }

    public function setNama($nama): void
    {
        $this->nama = $nama;
    }
}


class lilis extends Mahasiswa
{
    public function printNama(): mixed
    {
        return $this->nama;
    }
}

echo "<br>";
$mhs1 = new lilis ();
$mhs1->setNama(nama: "lilis");
$mhs1->setNim(nim: 1234);
$mhs1->getNim();
echo "nama saya : " . $mhs1->printnama();

class informasipendaftaran{
    public $namaPendaftar;

    public function __construct($namaPendaftar)
    {
        $this->namaPendaftar = $namaPendaftar;
    }

    public function printInfo()
    {
        return "Nama Pendaftar : " . $this->namaPendaftar;
    }
}

$pdft = new informasipendaftaran("Lilis Puspitasari");
echo "<br>";
echo $pdft->printInfo();



 







