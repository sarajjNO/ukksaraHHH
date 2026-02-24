<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>list produk</title>
</head>
<body>
    <h2 class="text-2xl font-bold mb-4">Daftar Produk</h2>
<a href="?modul=produk&aksi=tambah" style="background-color: #456882;" class="text-white px-4 py-2 rounded mb-4 inline-block hover:opacity-80">Tambah Produk</a>
<table class="min-w-full bg-white border">
    <thead>
        <tr class="bg-gray-200">
            <th class="py-2 px-4 border">No</th>
            <th class="py-2 px-4 border">ID Barang</th>
            <th class="py-2 px-4 border">Nama Barang</th>
            <th class="py-2 px-4 border">Jenis</th>
            <th class="py-2 px-4 border">Harga</th>
            <th class="py-2 px-4 border">Stock</th>
            <th class="py-2 px-4 border">Aksi</th>
        </tr>
    </thead>
    <tbody>
        <?php 
        include 'koneksi.php';
        $no = 1;
        $data = mysqli_query($koneksi,"SELECT * FROM produk");
        while($d = mysqli_fetch_array($data)){
        ?>
        <tr>
            <td class="py-2 px-4 border"><?php echo $no++; ?></td>
            <td class="py-2 px-4 border"><?php echo $d['id_barang']; ?></td>
            <td class="py-2 px-4 border"><?php echo $d['nama_barang']; ?></td>
            <td class="py-2 px-4 border"><?php echo $d['jenis_barang']; ?></td>
            <td class="py-2 px-4 border"><?php echo $d['harga_barang']; ?></td>
            <td class="py-2 px-4 border"><?php echo $d['stock_barang']; ?></td>
            <td class="py-2 px-4 border">
                <a href="?modul=produk&aksi=edit&id=<?php echo $d['id']; ?>" class="text-blue-500">Edit</a> |
                <a href="produk_hapus.php?id=<?php echo $d['id']; ?>" onclick="return confirm('Yakin hapus?')" class="text-red-500">Hapus</a>
            </td>
        </tr>
        <?php } ?>
    </tbody>
</table>

<?php
if (isset($_GET['aksi'])) {
    if ($_GET['aksi'] == 'tambah') {
        include 'produk_tambah.php';
    } elseif ($_GET['aksi'] == 'edit') {
        include 'produk_edit.php';
    }
}
?>
</body>
</html>