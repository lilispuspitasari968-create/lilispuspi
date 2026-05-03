<?php
class Kampus{
    protected $nama;
    protected $umur;
    
    public function __construct($n, $u){
       $this->nama = $n;
       $this->umur = $u; 
    }
    public function getnama(){
        $this->nama;
    }
    public function getumur(){
        $this->umur;
    }
    public function getinfo(){
        return " ini adalah info";
    }
}
class Dosen extends Kampus{
    protected $ruangan;

    public function __construct($n, $u, $r){
        parent::__construct($n, $u);
        $this->ruangan =  $r;
    }
    public function getroom(){
        $this->ruangan;
    }
     public function getinfo(){
        return "dosen Berada diruangan " . $this->ruangan;
    }
}
Class Mahasiswa extends Kampus{
    protected $ruangan;
    
    public function __construct($n, $u, $r){
        parent::__construct($n, $u);
        $this->ruangan =  $r;
    }
     public function getroom(){
        $this->ruangan;
    }
     public function getinfo(){
        return "dosen Berada diruangan " . $this->ruangan;
    }

}
class belajar extends Mahasiswa{
    protected $jadwal;

    public function __construct($n, $u, $r, $j){
       parent:: __construct($n, $u, $r);
       $this->jadwal = $j; 
    }
    public function getjadwal(){
        $this->jadwal;
    }
    public function getinfo2(){
        return " ini adalah Jadwal";
    }

}
class Mengajar extends Mahasiswa{
    protected $jadwal;
    public function __construct($n, $u, $r, $j){
       parent:: __construct($n, $u, $r);
       $this->jadwal = $j; 
    }
    public function getjadwal(){
        $this->jadwal;
    }
    public function getinfo2(){
        return " ini adalah Jadwal";
    }
}

$dns = new Mengajar("pak sapar", 50, "403", "12.30");
echo "dosen " . $dns->getnama(). " dengan umur " . $dns->getumur() . " berada di ruangan : " . $dns->getroom() . " di jam " . $dns->getinfo2();