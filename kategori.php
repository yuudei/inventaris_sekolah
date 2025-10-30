<?php
session_start();
if(!isset($_SESSION['status']) || $_SESSION['status']!="login"){ header('location:login.php'); exit; }
include 'koneksi.php';
if(isset($_POST['tambah'])){
    $nama = mysqli_real_escape_string($koneksi, $_POST['nama_kategori']);
    mysqli_query($koneksi, "INSERT INTO kategori(nama_kategori) VALUES('$nama')");
    header('Location: kategori.php');
}
if(isset($_GET['hapus'])){
    $id = intval($_GET['hapus']);
    mysqli_query($koneksi, "DELETE FROM kategori WHERE id_kategori=$id");
    header('Location: kategori.php');
}
$res = mysqli_query($koneksi, "SELECT * FROM kategori");
?>
<!DOCTYPE html>
<html>
<head><meta charset="utf-8"><title>Kategori - SMK HIDAYAH</title><link rel="stylesheet" href="css/style.css"></head>
<body>
<div class="container">
    <h2>Kategori</h2>
    <form method="post">
        <input type="text" name="nama_kategori" placeholder="Nama kategori" required>
        <button type="submit" name="tambah">Tambah</button>
    </form>
    <table>
        <tr><th>No</th><th>Nama Kategori</th><th>Aksi</th></tr>
        <?php $no=1; while($d=mysqli_fetch_assoc($res)){ ?>
        <tr>
            <td><?php echo $no++; ?></td>
            <td><?php echo htmlspecialchars($d['nama_kategori']); ?></td>
            <td>
                <?php if ($_SESSION['level'] !== 'siswa') { ?>
                    <a href="edit_kategori.php?id=<?php echo $d['id_kategori']; ?>" class="table-action edit">Edit</a>
                    <a href="?hapus=<?php echo $d['id_kategori']; ?>" class="table-action delete" onclick="return confirm('Hapus kategori?')">Hapus</a>
                <?php } ?>
            </td>
        </tr>
        <?php } ?>
    </table>
    <p><a href="dashboard.php">Kembali</a></p>
</div>
</body>
</html>
