<?php include 'baglanti.php';
$id=$_GET['id'];
$row=$conn->query("SELECT * FROM arabalar WHERE id=$id")->fetch_assoc();
if(isset($_POST['guncelle'])){
  $renk=$_POST['renk']; $foto_name=$row['foto'];
  if(!empty($_FILES['foto']['name'])){
    $foto_name=time().'_'.$_FILES['foto']['name'];
    move_uploaded_file($_FILES['foto']['tmp_name'],"uploads/".$foto_name);
  }
  $conn->query("UPDATE arabalar SET renk='$renk', foto='$foto_name' WHERE id=$id");
  header("Location: index.php"); exit;
}
?>
<h3>Düzenle - <?=$row['marka']?> <?=$row['model']?></h3>
<form method="POST" enctype="multipart/form-data">
Renk: <select name="renk">
<option>Gemlik Mavisi</option><option>Anadolu Kırmızısı</option><option>Oltu Siyahı</option>
<option>Kula Grisi</option><option>Kapadokya Beji</option><option>Pamukkale Beyazı</option>
</select><br><br>
Foto: <input type="file" name="foto"><br><br>
<button name="guncelle">Güncelle</button>
</form>