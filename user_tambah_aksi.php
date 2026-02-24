<?php 
include 'koneksi.php';

$username = $_POST['username'];
$nama = $_POST['nama'];
$password = password_hash($_POST['password'], PASSWORD_DEFAULT);
$level = $_POST['level'];

mysqli_query($koneksi,"INSERT INTO user (username, nama, password, level) 
VALUES('$username','$nama','$password','$level')");


header("location:halaman_admin.php?modul=user");
?>