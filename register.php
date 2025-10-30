<?php
session_start();
include 'koneksi.php';

if (isset($_POST['register'])) {
    $username = mysqli_real_escape_string($koneksi, $_POST['username']);
    $password = mysqli_real_escape_string($koneksi, $_POST['password']);
    $nama     = mysqli_real_escape_string($koneksi, $_POST['nama']);
    $level    = mysqli_real_escape_string($koneksi, $_POST['level']);

    // Cek username sudah ada
    $cek = mysqli_query($koneksi, "SELECT * FROM users WHERE username='$username'");
    if (mysqli_num_rows($cek) > 0) {
        $error = "Username sudah terdaftar!";
    } else {
        $q = mysqli_query($koneksi, "INSERT INTO users (username, password, nama, role) VALUES ('$username', '$password', '$nama', '$level')");
        if ($q) {
            echo "<script>alert('Registrasi berhasil! Silakan login.');window.location='login.php';</script>";
            exit;
        } else {
            $error = "Registrasi gagal!";
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Register - SMK HIDAYAH</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
<div class="login-box">
    <h2>Register Akun Baru</h2>
    <?php if (!empty($error)) echo "<p style='color:red;'>$error</p>"; ?>
    <form method="post">
        <input type="text" name="username" placeholder="Username" required><br>
        <input type="password" name="password" placeholder="Password" required><br>
        <input type="text" name="nama" placeholder="Nama Lengkap" required><br>
        <!-- <select name="level" required>
            <option value="">Pilih Level</option>
            <option value="admin">Admin</option>
            <option value="user">User</option>   -->
        </select><br>
        <button type="submit" name="register">Register</button>
    </form>
    <p>Sudah punya akun? <a href="login.php">Login di sini</a></p>
</div>
</body>
</html>
