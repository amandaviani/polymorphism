<?php
//parents 
class BangunDatar {
    public function hitungLuas() {

    }
}
//child
class Persegi extends BangunDatar {
    public function hitungLuas() {
        $sisi = 4;
        $luas = $sisi * $sisi;
        echo "Luas Persegi: " . $luas;
    }
}
//child
class Lingkaran extends BangunDatar {
    public function hitungLuas() {
        $r = 7;
        $luas = 3.14 * $r * $r;
        echo "Luas Lingkaran: " . $luas;
    }
}
//child
class Segitiga extends BangunDatar {
    public function hitungLuas() {
        $alas = 6;
        $tinggi = 8;
        $luas = 0.5 * $alas * $tinggi;
        echo "Luas Segitiga: " . $luas;
    }
}
//object
$persegi = new Persegi();
$lingkaran = new Lingkaran();
$segitiga = new Segitiga();

$persegi->hitungLuas();
echo "<br>";

$lingkaran->hitungLuas();
echo "<br>";

$segitiga->hitungLuas();

?>