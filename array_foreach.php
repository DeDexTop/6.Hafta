<?php
$meyveler = ["Elma", "Armut", "Muz", "Çilek"];
echo "İlk meyve: " . $meyveler[0] . "<br>";

$kisi = [
    "ad" => "Ahmet",
    "soyad" => "Yılmaz",
    "yas" => 30,
    "meslek" => "Mühendis"
];

foreach ($meyveler as $meyve) {
    echo "$meyve<br>";
}

foreach ($kisi as $anahtar => $deger) {
    echo "$anahtar : $deger <br>";
}
?>
