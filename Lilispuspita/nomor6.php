<?php
// Superclass Profesi dengan tiga method deskripsi(), gaji(), dan jamKerja()
class Profesi {
    // Method deskripsi - memberikan deskripsi umum profesi
    public function deskripsi() {
        return "Ini adalah profesi umum.";
    }
    // Method gaji - memberikan informasi gaji default
    public function gaji() {
        return 0;
    }
    // Method jamKerja - memberikan informasi jam kerja default
    public function jamKerja() {
        return 0;
    }
}

// Subclass Polisi yang mewarisi Profesi
class Polisi extends Profesi {
    private $nama;
    private $jabatan;

    public function __construct($nama, $jabatan) {
        $this->nama = $nama;
        $this->jabatan = $jabatan;
    }

    // Override method deskripsi
    public function deskripsi() {
        return "Polisi bernama $this->nama dengan jabatan $this->jabatan.";
    }

    // Override method gaji
    public function gaji() {
        return 7000000; // gaji contoh
    }

    // Override method jamKerja
    public function jamKerja() {
        return 0;
    }
}

// Subclass Dokter yang mewarisi Profesi
class Dokter extends Profesi {
    private $rumah_sakit;
    private $spesialis;

    public function __construct($rumah_sakit, $spesialis) {
        $this->rumah_sakit = $rumah_sakit;
        $this->spesialis = $spesialis;
    }

    // Override method deskripsi
    public function deskripsi() {
        return "Dokter spesialis $this->spesialis bekerja di $this->rumah_sakit.";
    }

    // Override method gaji
    public function gaji() {
        return 15000000; // gaji contoh
    }

    // Override method jamKerja
    public function jamKerja() {
        return 10;
    }
}

// Subclass Guru yang mewarisi Profesi
class Guru extends Profesi {
    private $sekolah;
    private $mapel; 

    public function __construct($sekolah, $mapel) {
        $this->sekolah = $sekolah;
        $this->mapel = $mapel;
    }

    // Override method deskripsi
    public function deskripsi() {
        return "Guru mata pelajaran $this->mapel di sekolah $this->sekolah.";
    }

    // Override method gaji
    public function gaji() {
        return 5000000; // gaji contoh
    }

    // Override method jamKerja
    public function jamKerja() {
        return 7;
    }
}


// Contoh menggunakan static polymorphism
function infoProfesi(Profesi $profesi) {
    echo $profesi->deskripsi() . "<br>";
    echo "Gaji: Rp " . $profesi->gaji() . "<br>";
    echo "Jam Kerja: " . $profesi->jamKerja() . " jam<br><br>";
}

// Membuat objek masing-masing subclass
$polisi = new Polisi("Awal", "Kepala Satpam");
$dokter = new Dokter("RS Sultan dg Radja", "Bedah");
$guru = new Guru("MAN 2", "Matematika");

// Menampilkan info dari masing-masing objek
infoProfesi($polisi);
infoProfesi($dokter);
infoProfesi($guru);
?>
