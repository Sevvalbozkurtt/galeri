<?php
include 'fonksiyonlar.php';

function test($ad, $sonuc, $beklenen) {
    if ($sonuc == $beklenen) {
        echo "✓ $ad<br>";
    } else {
        echo "✗ $ad (beklenen: $beklenen, gelen: $sonuc)<br>";
    }
}
?>
<!DOCTYPE html>
<html lang="tr">
<head><meta charset="UTF-8"><title>Testler</title></head>
<body>
<h1>Test Sonuçları</h1>
<?php
test("fiyat_formatla 1500000", fiyat_formatla(1500000), "1.500.000 TL");
test("fiyat_formatla 850000", fiyat_formatla(850000), "850.000 TL");
test("araba_yasi 2020 model", araba_yasi(2020, 2026), 6);
test("araba_yasi 2026 model", araba_yasi(2026, 2026), 0);
test("kdvli_fiyat 100 TL", kdvli_fiyat(100), 120);
test("kdvli_fiyat 1000 TL %10", kdvli_fiyat(1000, 10), 1100);
?>
</body>
</html>