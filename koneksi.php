<?php
$koneksi = mysqli_connect("localhost", "root", "", "inventaris_sekolah");
if(!$koneksi){
    die("Koneksi gagal: " . mysqli_connect_error());
}
?>
