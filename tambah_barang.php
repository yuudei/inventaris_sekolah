<?php
session_start();
if(!isset($_SESSION['status']) || $_SESSION['status']!="login"){ header('location:login.php'); exit; }
include 'koneksi.php';
$cat = mysqli_query($koneksi, "SELECT * FROM kategori");
if(isset($_POST['simpan'])){
    $nama = mysqli_real_escape_string($koneksi, $_POST['nama_barang']);
    $id_kat = intval($_POST['id_kategori']);
    $jumlah = intval($_POST['jumlah']);
    $kondisi = mysqli_real_escape_string($koneksi, $_POST['kondisi']);
    mysqli_query($koneksi, "INSERT INTO barang(nama_barang,id_kategori,jumlah,kondisi) VALUES('$nama',$id_kat,$jumlah,'$kondisi')");
    header('Location: barang.php');
}
?>
<!DOCTYPE html>
<html><head><meta charset="utf-8"><title>Tambah Barang - SMK HIDAYAH</title><link rel="stylesheet" href="css/style.css"></head>
<body>
<div class="container">
    <h2>Tambah Barang</h2>
    <form method="post">
        <input type="text" name="nama_barang" placeholder="Nama barang" required><br>
        <select name="id_kategori" required>
            <option value="">Pilih kategori</option>
            <?php while($k=mysqli_fetch_assoc($cat)){ echo '<option value="'.intval($k['id_kategori']).'">'.htmlspecialchars($k['nama_kategori']).'</option>'; } ?>
        </select><br>
        <input type="number" name="jumlah" placeholder="Jumlah" required><br>
        <input type="text" name="kondisi" placeholder="Kondisi (Baik/Rusak)" required><br>
        <button type="submit" name="simpan">Simpan</button>
    </form>
    <p><a href="barang.php">Kembali</a></p>
</div>
</body></html>
