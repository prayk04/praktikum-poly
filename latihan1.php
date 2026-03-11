<?php
class BangunDatar{
    public function HitungLuas() {
        echo"Rumus luas bangun datar";
    }
}

class persegi extends BangunDatar{
    public function HitungLuas(){
        echo "Rumus Luas Persegi = sisi × sisi";
    }
}

class lingkaran extends BangunDatar{
    public function HitungLuas(){
        echo "Rumus Luas Lingkaran = π × r × r";
    }
}

class segitiga extends BangunDatar{
    public function HitungLuas(){
        echo "Rumus Luas Segitiga = 1/2 × alas × tinggi";
    }
}

$persegi = new segitiga();
$lingkaran = new lingkaran();
$segitiga = new segitiga();

$persegi->HitungLuas();
echo"<br><br>";

$lingkaran->HitungLuas();
echo"<br><br>";

$segitiga->HitungLuas();
?>