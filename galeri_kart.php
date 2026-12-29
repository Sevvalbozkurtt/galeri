<?php include_once 'fonksiyonlar.php'; ?>
<div>
    <img src="uploads/<?php echo $araba['foto']; ?>" width="300">
    <h3><?php echo $araba['marka'] . " " . $araba['model']; ?></h3>
    <p><?php echo $araba['yil']; ?> - <?php echo $araba['renk']; ?></p>
    <p><?php echo fiyat_formatla($araba['fiyat']); ?></p>
    <a href="duzenle.php?id=<?php echo $araba['id']; ?>">Düzenle</a> |
    <a href="sil.php?id=<?php echo $araba['id']; ?>">Sil</a>
</div>