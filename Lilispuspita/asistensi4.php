<?php  
interface Elektronik {  
    public function info($merek, $harga);  
    public function power($status);  
}  

interface Garansi {  
    public function masa_garansi($tahun);  
}  

class Televisi implements Elektronik, Garansi {  
    public $nama_toko;  

    public function __construct($nama_toko = "Toko Elektronik Jaya") {  
        $this->nama_toko = $nama_toko;  
    }  

    public function info($merek, $harga) {  
        return "Televisi merek {$merek} dengan harga Rp{$harga}.<br>";  
    }  

    public function power($status) {  
        return ($status == "on") ? "Televisi dinyalakan.<br>" : "Televisi dimatikan.<br>";  
    }  

    public function masa_garansi($tahun) {  
        return "Garansi selama {$tahun} tahun.<br>";  
    }  
}  

class Kulkas implements Elektronik, Garansi {  
    public $nama_toko;  

    public function __construct($nama_toko = "Toko Dingin Sejahtera") {  
        $this->nama_toko = $nama_toko;  
    }  

    public function info($merek, $harga) {  
        return "Kulkas merek {$merek} dengan harga Rp{$harga}.<br>";  
    }  

    public function power($status) {  
        return ($status == "on") ? "Kulkas dinyalakan.<br>" : "Kulkas dimatikan.<br>";  
    }  

    public function masa_garansi($tahun) {  
        return "Garansi kulkas selama {$tahun} tahun.<br>";  
    }  
}  

class Laptop implements Elektronik, Garansi {  
    public $nama_toko;  

    public function __construct($nama_toko = "Laptop Center Makassar") {  
        $this->nama_toko = $nama_toko;  
    }  

    public function info($merek, $harga) {  
        return "Laptop merek {$merek} dengan harga Rp{$harga}.<br>";  
    }  

    public function power($status) {  
        return ($status == "on") ? "Laptop dinyalakan.<br>" : "Laptop dimatikan.<br>";  
    }  

    public function masa_garansi($tahun) {  
        return "Garansi laptop selama {$tahun} tahun.<br>";  
    }  
}  

class Handphone implements Elektronik, Garansi {  
    public $nama_toko;  

    public function __construct($nama_toko = "Toko Gadget Modern") {  
        $this->nama_toko = $nama_toko;  
    }  

    public function info($merek, $harga) {  
        return "Handphone merek {$merek} dengan harga Rp{$harga}.<br>";  
    }  

    public function power($status) {  
        return ($status == "on") ? "Handphone dinyalakan.<br>" : "Handphone dimatikan.<br>";  
    }  

    public function masa_garansi($tahun) {  
        return "Garansi handphone selama {$tahun} tahun.<br>";  
    }  
}  

class MesinCuci implements Elektronik, Garansi {  
    public $nama_toko;  

    public function __construct($nama_toko = "Toko Bersih Selalu") {  
        $this->nama_toko = $nama_toko;  
    }  

    public function info($merek, $harga) {  
        return "Mesin cuci merek {$merek} dengan harga Rp{$harga}.<br>";  
    }  

    public function power($status) {  
        return ($status == "on") ? "Mesin cuci dinyalakan.<br>" : "Mesin cuci dimatikan.<br>";  
    }  

    public function masa_garansi($tahun) {  
        return "Garansi mesin cuci selama {$tahun} tahun.<br>";  
    }  
}  

$tv = new Televisi();
echo "Toko: " . $tv->nama_toko . "<br>";
echo $tv->info("Samsung", 3500000);
echo $tv->power("on");
echo $tv->masa_garansi(2);

echo "<br>";

$kulkas = new Kulkas();
echo "Toko: " . $kulkas->nama_toko . "<br>";
echo $kulkas->info("LG", 4500000);
echo $kulkas->power("on");
echo $kulkas->masa_garansi(3);

echo "<br>";

$laptop = new Laptop();
echo "Toko: " . $laptop->nama_toko . "<br>";
echo $laptop->info("ASUS", 8500000);
echo $laptop->power("on");
echo $laptop->masa_garansi(1);

echo "<br>";

$hp = new Handphone();
echo "Toko: " . $hp->nama_toko . "<br>";
echo $hp->info("Oppo", 2500000);
echo $hp->power("off");
echo $hp->masa_garansi(1);

echo "<br>";

$mesin = new MesinCuci();
echo "Toko: " . $mesin->nama_toko . "<br>";
echo $mesin->info("Sharp", 3200000);
echo $mesin->power("on");
echo $mesin->masa_garansi(2);
?>