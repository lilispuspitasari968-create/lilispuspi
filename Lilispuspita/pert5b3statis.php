<?php
//static polimerfisme  sebuah method sudah ditentukan jika methodnya idak ditentukan maka tidak akan terpanggil
//nmembuatklas hewa
class hewan{
    //membuat method yang memiliki properti callstatic hanya bisa memuat dua properti
    public static function __callStatic($jenis, $argumen) { //melakukan static pilimorfisme
        //membuat variabel baru
        $nama = $argumen [0] ?? 'tidak diketahui';
        $umur = $argumen [1] ?? 'tidak diketahui';

        //membuat sebuah kondisi
        if($jenis == 'kucing'){
            echo "hewan saya bernama " . $nama . 
            " dan dia berumur " . $umur . " Bulan serta suka mengeong <br>";
        }elseif ($jenis == 'anjing'){
            echo "hewan saya bernama " . $nama . 
            " dan dia berumur " . $umur . " Bulan serta suka menggong-gong <br>";
        }else {
            "tidak valid!!!!! <br>";
        }
    }
}
// ()::) cara pemanggilan
hewan::kucing("pikyy", 3);
hewan::anjing("brodi", 5);
hewan::kucing("",5);
?>