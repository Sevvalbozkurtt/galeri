<?php
session_start();
include 'db.php';

$sorgu = $baglanti->query("SELECT * FROM arabalar");
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title>Galeri</title>
</head>
<body>

<h1>Arabalar</h1>

<?php if (isset($_SESSION['kullanici'])) { ?>
    <a href="araba_ekle.php">Araba Ekle</a> |
    <a href="cikis.php">Çıkış</a>
<?php } else { ?>
    <a href="giris.php">Giriş</a>
<?php } ?>

<br><br>

<?php while ($araba = $sorgu->fetch_assoc()) { ?>
    <?php include 'galeri_kart.php'; ?>
    <a href="hasar_ekle.php?id=<?php echo $araba['id']; ?>">Hasar Ekle</a>
    <br><br>
<?php } ?>

</body>
</html>