<?php 
include 'koneksi.php';

$id = mysqli_real_escape_string($koneksi, $_POST['id']);
$username = mysqli_real_escape_string($koneksi, $_POST['username']);
$nama = mysqli_real_escape_string($koneksi, $_POST['nama']);
$password = mysqli_real_escape_string($koneksi, $_POST['password'] ?? ''); 
$level = mysqli_real_escape_string($koneksi, $_POST['level']);

mysqli_query($koneksi, "UPDATE user SET username='$username', nama='$nama', password='$password', level='$level' WHERE id='$id'");

header("location:halaman_admin.php?modul=user");
?>