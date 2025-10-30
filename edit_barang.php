<?php
session_start();
if(!isset($_SESSION['status']) || $_SESSION['status']!="login"){ header('location:login.php'); exit; }
include 'koneksi.php';
if(!isset($_GET['id'])){ header('location:barang.php'); exit; }
$id = intval($_GET['id']);
$q = mysqli_query($koneksi, "SELECT * FROM barang WHERE id_barang=$id");
if(mysqli_num_rows($q)==0){ header('location:barang.php'); exit; }
$row = mysqli_fetch_assoc($q);
$cat = mysqli_query($koneksi, "SELECT * FROM kategori");
if(isset($_POST['update'])){
    $nama = mysqli_real_escape_string($koneksi, $_POST['nama_barang']);
    $id_kat = intval($_POST['id_kategori']);
    $jumlah = intval($_POST['jumlah']);
    $kondisi = mysqli_real_escape_string($koneksi, $_POST['kondisi']);
    mysqli_query($koneksi, "UPDATE barang SET nama_barang='$nama', id_kategori=$id_kat, jumlah=$jumlah, kondisi='$kondisi' WHERE id_barang=$id");
    header('Location: barang.php');
}
?>
<!DOCTYPE html>
<html><head><meta charset="utf-8"><title>Edit Barang - SMK HIDAYAH</title><link rel="stylesheet" href="css/style.css"></head>
<body>
<div class="container">
    <h2>Edit Barang</h2>
    <form method="post">
        <input type="text" name="nama_barang" value="<?php echo htmlspecialchars($row['nama_barang']); ?>" required><br>
        <select name="id_kategori" required>
            <?php while($k=mysqli_fetch_assoc($cat)){ $sel = ($k['id_kategori']==$row['id_kategori'])? 'selected':''; echo '<option value="'.intval($k['id_kategori']).'" '.$sel.'>'.htmlspecialchars($k['nama_kategori']).'</option>'; } ?>
        </select><br>
        <input type="number" name="jumlah" value="<?php echo htmlspecialchars($row['jumlah']); ?>" required><br>
        <input type="text" name="kondisi" value="<?php echo htmlspecialchars($row['kondisi']); ?>" required><br>
        <button type="submit" name="update">Update</button>
    </form>
    <p><a href="barang.php">Kembali</a></p>
</div>
</body></html>
