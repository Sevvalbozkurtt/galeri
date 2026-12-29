<?php
include 'db.php';
$id = $_GET['id'];
$baglanti->query("DELETE FROM arabalar WHERE id=$id");
header("Location: index.php");
?>