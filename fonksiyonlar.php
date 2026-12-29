<?php
function fiyat_formatla($fiyat) {
    return number_format($fiyat, 0, ',', '.') . " TL";
}

function araba_yasi($yil, $simdikiYil = null) {
    if ($simdikiYil === null) {
        $simdikiYil = date("Y");
    }
    return $simdikiYil - $yil;
}

function kdvli_fiyat($fiyat, $oran = 20) {
    return $fiyat + ($fiyat * $oran / 100);
}