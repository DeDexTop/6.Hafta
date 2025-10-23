<?php
class Araba {
    public $marka;
    public $renk;
    private $hiz = 0;

    public function __construct($marka, $renk) {
        $this->marka = $marka;
        $this->renk = $renk;
        echo "$marka ($renk) oluşturuldu.<br>";
    }

    public function hizlan($artis) {
        $this->hiz += $artis;
        echo "$this->marka hızlandı. Yeni hız: $this->hiz<br>";
    }

    public function yavasla($azalis) {
        $this->hiz = max(0, $this->hiz - $azalis);
        echo "$this->marka yavaşladı. Yeni hız: $this->hiz<br>";
    }

    public function mevcutHiz() { return $this->hiz; }
}

$araba1 = new Araba("BMW", "Siyah");
$araba2 = new Araba("Mercedes", "Beyaz");
$araba1->hizlan(50);
$araba2->hizlan(80);
?>
