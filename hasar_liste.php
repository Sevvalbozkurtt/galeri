<?php include 'db.php';
if(isset($baglanti) && !isset($conn)){ $conn = $baglanti; }
$araba_id = (int)$_GET['araba_id'];
$araba = $conn->query("SELECT * FROM arabalar WHERE id=$araba_id")->fetch_assoc();
echo "<h2>".$araba['marka']." ".$araba['model']." Hasar Geçmişi</h2>";
$sonuc = $conn->query("SELECT * FROM hasar_kayitlari WHERE araba_id=$araba_id ORDER BY hasar_tarihi DESC");
if($sonuc->num_rows==0) echo "Kayıt yok";
while($h=$sonuc->fetch_assoc()){
 echo $h['hasar_tarihi']." - ".$h['hasar_aciklama']." - ".$h['hasar_tutari']." TL<hr>";
}
echo "<br><a href='galeri_kart.php'>Galeriye Dön</a>";
?>