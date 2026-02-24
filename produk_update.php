<?php 
include 'koneksi.php';

$id = $_POST['id'];
$id_barang = $_POST['id_barang'];
$jenis_barang = $_POST['jenis'];
$nama_barang = $_POST['nama'];
$harga_barang = $_POST['harga'];
$stock_barang = $_POST['stock'];

mysqli_query($koneksi,"UPDATE produk SET id_barang='$id_barang', jenis_barang='$jenis_barang', nama_barang='$nama_barang', harga_barang='$harga_barang', stock_barang='$stock_barang' WHERE id='$id'");

header("location:halaman_admin.php?modul=produk");
?>