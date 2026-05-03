<?php 
class buah { //kelas induk
    //agar bisa mengakses di kelas turunannya 
protected $namabuah; //atribut 
protected $warna;

//membuat method 
public function __construct($name, $color) { // ini adalah setdown
    $this-> namabuah = $name;
    $this-> warna = $color;
}
 //Get untuk mengambil nilai 
 public function getname(){
    return $this->namabuah;
 }
 public function getwarna(){
    return $this->warna;
}

}

class people{
   protected $umur;
   protected $nama;
   protected $gender; 

   public function __construct($age, $name, $jk ){
    $this->nama = $name;
    $this->umur = $age;
    $this ->gender = $jk;
   }
   public function info(){
    return $this->nama.
    $this-> umur.
    $this->gender;
   }
}

class orang extends buah {//ini adalah subclass
    private $namaorang;

    public function __construct($namaorg, $color, $name){
        parent::__construct($name,$color);
        $this->namaorang = $namaorg;
    }
    public function info(){
        //melakukan overread
        echo "{$this->namaorang} suka makan  {$this->namabuah} dengan warna buah $this->warna";
    }
}

//membuat objek
$manusia = new orang ("apel", "merah", "lilis");
//melakukan pemanggilan
echo $manusia->info();
