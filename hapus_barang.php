<?php
session_start();
if(!isset($_SESSION['status']) || $_SESSION['status']!="login"){ header('location:login.php'); exit; }
include 'koneksi.php';
if(isset($_GET['id'])){
    $id = intval($_GET['id']);
    mysqli_query($koneksi, "DELETE FROM barang WHERE id_barang=$id");
}
header('Location: barang.php');
exit;
?>
