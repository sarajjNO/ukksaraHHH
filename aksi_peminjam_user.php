<?php 
include 'koneksi.php';
 

$id = $_POST['id'];
$nama_barang = $_POST['nama_barang'];
$nama = $_POST['nama'];
$alamat = $_POST['alamat'];
$telepon = $_POST['telepon'];
$tanggal_sewa = $_POST['tanggal_sewa'];
$lama_sewa = $_POST['lama_sewa'];
$total_bayar = $_POST['total_bayar'];

mysqli_query($conn,"insert into peminjaman_user values('','$nama_barang','$nama','$alamat','$telepon','$tanggal_sewa','$lama_sewa','$total_bayar')");
 
header("location:berhasil.php");
 
?>