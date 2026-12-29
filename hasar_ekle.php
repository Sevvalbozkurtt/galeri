<?php include 'db.php';
if(isset($baglanti) && !isset($conn)){ $conn = $baglanti; }
$araba_id = (int)$_GET['araba_id'];
$araba = $conn->query("SELECT * FROM arabalar WHERE id=$araba_id")->fetch_assoc();
if($_POST){
  $tarih = $_POST['hasar_tarihi'];
  $aciklama = $_POST['hasar_aciklama'];
  $tutar = $_POST['hasar_tutari'];
  $conn->query("INSERT INTO hasar_kayitlari (araba_id, hasar_tarihi, hasar_aciklama, hasar_tutari) VALUES ('$araba_id', '$tarih', '$aciklama', '$tutar')");
  header("Location: galeri_kart.php");
  exit;
}
?>
<h2><?php echo $araba['marka']." ".$araba['model']; ?> için Hasar Ekle</h2>
<form method="POST">
 Tarih: <input type="date" name="hasar_tarihi" required><br><br>
 Açıklama:<br><textarea name="hasar_aciklama" required></textarea><br><br>
 Tutar: <input type="number" name="hasar_tutari" required> TL<br><br>
 <button style="background:red;color:white;padding:10px">Kaydet</button>
</form>