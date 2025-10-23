<?php
function selamVer() { echo "Merhaba! <br>"; }
selamVer();

function selamIsimle($isim) { echo "Merhaba, $isim! <br>"; }
selamIsimle("Ayşe");

function topla($a, $b) { return $a + $b; }
echo "10 + 15 = " . topla(10, 15);
?>
