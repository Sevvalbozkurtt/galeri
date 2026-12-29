<?php
session_start();
$hata = "";
if (isset($_POST['giris'])) {
    if ($_POST['kullanici'] == "admin" && $_POST['sifre'] == "1234") {
        $_SESSION['kullanici'] = $_POST['kullanici'];
        header("Location: araba_ekle.php");
        exit;
    } else {
        $hata = "Kullanıcı adı veya şifre yanlış";
    }
}
?>
<!DOCTYPE html>
<html lang="tr">
<head><meta charset="UTF-8"><title>Giriş</title></head>
<body>
<h1>Giriş Yap</h1>
<?php if ($hata != "") { echo "<p style='color:red'>$hata</p>"; } ?>
<form method="post">
    Kullanıcı Adı: <input type="text" name="kullanici"><br>
    Şifre: <input type="password" name="sifre"><br>
    <button type="submit" name="giris">Giriş</button>
</form>
</body>
</html>