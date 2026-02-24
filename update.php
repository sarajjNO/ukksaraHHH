<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Update Produk</title>
</head>
<body>
     <h2>update produk</h2>
    <br/>
    <a href="halaman_admin.php">KEMBALI</a>
    <br/>
    <br/>
    <h3>edit produck</h3>
 
    <?php
    include 'koneksi.php';
    $id_barang = $_GET['id'];
    $data = mysqli_query($koneksi,"select * from produk where id='$id_barang");
    while($d = mysqli_fetch_array($data)){
        ?>
        <form method="post" action="update.php">
            <table>
               <tr>			
					<td>id</td>
					<td>
						<input type="hidden" name="id" value="<?php echo $d['id']; ?>">
						<input type="text" name="nama" value="<?php echo $d['id']; ?>">
					</td>
				</tr>
				<tr>
					<td>Jenis Barang</td>
					<td><input type="text" name="jenis" value="<?php echo $d['jenis_barang']; ?>"></td>
				</tr>
				<tr>
					<td>Nama Barang</td>
					<td><input type="text" name="nama_barang" value="<?php echo $d['nama_barang']; ?>"></td>
				</tr>
                <tr>
					<td>Harga Barang</td>
					<td><input type="number" name="harga_barang" value="<?php echo $d['harga_barang']; ?>"></td>
				</tr>
                <tr>
					<td>Stock Barang</td>
					<td><input type="number" name="stock_barang" value="<?php echo $d['stock_barang']; ?>"></td>
				</tr>
            
				<tr>
					<td></td>
					<td><input type="submit" value="SIMPAN"></td>
            </table>

        </form>
        <?php 
    }
    ?>
</body>
</html>