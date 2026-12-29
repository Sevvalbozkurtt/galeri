<?php
session_start();
if (!isset($_SESSION['kullanici'])) {
    header("Location: giris.php");
    exit;
}
include 'db.php';

if (isset($_POST['ekle'])) {
    $marka = $_POST['marka'];
    $model = $_POST['model'];
    $yil   = $_POST['yil'];
    $renk  = $_POST['renk'];
    $fiyat = $_POST['fiyat'];
    $foto  = $_FILES['foto']['name'];

    move_uploaded_file($_FILES['foto']['tmp_name'], "uploads/" . $foto);

    $baglanti->query("INSERT INTO arabalar (marka, model, yil, renk, fiyat, foto)
                      VALUES ('$marka', '$model', '$yil', '$renk', '$fiyat', '$foto')");

    header("Location: index.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title>Araba Ekle</title>
</head>
<body>

<h1>Araba Ekle</h1>
<p>Merhaba <?php echo $_SESSION['kullanici']; ?></p>
<a href="index.php">Ana Sayfa</a> |
<a href="cikis.php">Çıkış</a>
<br><br>

<form method="post" enctype="multipart/form-data">
    Marka: <input type="text" name="marka"><br>
    Model: <input type="text" name="model"><br>
    Yıl: <input type="number" name="yil"><br>
    Renk: <input type="text" name="renk"><br>
    Fiyat: <input type="number" name="fiyat"><br>
    Fotoğraf: <input type="file" name="foto"><br>
    <button type="submit" name="ekle">Ekle</button>
</form>

</body>
</html>