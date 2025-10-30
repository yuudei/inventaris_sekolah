<?php

session_start();
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}
include 'koneksi.php';
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Siswa - Inventaris SMK HIDAYAH</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
    <header>
        <h2>Inventaris SMK HIDAYAH</h2>
        <div class="user-info">
            <p>Halo, <strong><?php echo $_SESSION['nama']; ?></strong> (<?php echo $_SESSION['level']; ?>)</p>
            <a href="logout.php" class="logout-btn">Logout</a>
        </div>
    </header>

    <nav>
        <ul>
            <li><a href="dashboard.php">Dashboard</a></li>
            <li><a href="barang.php">Data Barang</a></li>
            <li><a href="kategori.php">Kategori</a></li>
            <li><a href="peminjaman.php">Peminjaman</a></li>
            <li><a href="siswa.php" class="active">Data Siswa</a></li>
            <li><a href="laporan.php">Laporan</a></li>
        </ul>
    </nav>

    <main>
        <h3>Data Siswa</h3>
        <p>Berikut daftar siswa yang terdaftar di SMK HIDAYAH (contoh data statis tanpa mengubah database).</p>

        <table border="1" cellspacing="0" cellpadding="8">
            <tr>
                <th>No</th>
                <th>NIS</th>
                <th>Nama Siswa</th>
                <th>Kelas</th>
                <th>Jurusan</th>
                <th>Aksi</th>
            </tr>
            <?php

            $no = 1;
            foreach ($siswa as $s) {
                echo "<tr>
                    <td>{$no}</td>
                    <td>{$s[0]}</td>
                    <td>{$s[1]}</td>
                    <td>{$s[2]}</td>
                    <td>{$s[3]}</td>
                    <td><button>Detail</button></td>
                </tr>";
                $no++;
            }
            ?>
        </table>
    </main>

    <footer>
        <p>&copy; <?php echo date('Y'); ?> SMK HIDAYAH. All rights reserved.</p>
    </footer>
</body>
</html>