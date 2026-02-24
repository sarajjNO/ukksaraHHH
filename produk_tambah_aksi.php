<?php 
include 'koneksi.php';

$id_barang = $_POST['id'];
$jenis_barang = $_POST['jenis'];
$nama_barang = $_POST['nama'];
$harga_barang = $_POST['harga'];
$stock_barang = $_POST['stock'];

mysqli_query($koneksi,"INSERT INTO produk VALUES('','$id_barang','$jenis_barang','$nama_barang','$harga_barang','$stock_barang')");

header("location:halaman_admin.php?modul=produk");
?>