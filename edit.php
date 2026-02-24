<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>edit</title>
</head>
<body>
	<?php
include 'koneksi.php';
$id = $_GET['id'];
$data = mysqli_query($koneksi,"SELECT * FROM produk WHERE id='$id'");
$d = mysqli_fetch_array($data);
?>
<h3 class="text-xl font-bold mb-4">Edit Produk</h3>
<form method="post" action="produk_update.php" class="bg-white p-6 rounded shadow">
    <input type="hidden" name="id" value="<?php echo $d['id']; ?>">
    <div class="mb-4">
        <label class="block text-gray-700">ID Barang</label>
        <input type="text" name="id_barang" value="<?php echo $d['id_barang']; ?>" class="w-full px-3 py-2 border rounded" required>
    </div>
    <div class="mb-4">
        <label class="block text-gray-700">Jenis Barang</label>
        <input type="text" name="jenis" value="<?php echo $d['jenis_barang']; ?>" class="w-full px-3 py-2 border rounded" required>
    </div>
    <div class="mb-4">
        <label class="block text-gray-700">Nama Barang</label>
        <input type="text" name="nama" value="<?php echo $d['nama_barang']; ?>" class="w-full px-3 py-2 border rounded" required>
    </div>
    <div class="mb-4">
        <label class="block text-gray-700">Harga Barang</label>
        <input type="number" name="harga" value="<?php echo $d['harga_barang']; ?>" class="w-full px-3 py-2 border rounded" required>
    </div>
    <div class="mb-4">
        <label class="block text-gray-700">Stock Barang</label>
        <input type="number" name="stock" value="<?php echo $d['stock_barang']; ?>" class="w-full px-3 py-2 border rounded" required>
    </div>
    <button type="submit" class="bg-green-500 text-white px-4 py-2 rounded">Update</button>
</form>
</body>
</html>