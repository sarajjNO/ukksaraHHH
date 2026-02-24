<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>tambah</title>
</head>
<body>
    <h2>tambah</h2>
	<br/>
	<a href="index.php">KEMBALI</a>
	<br/>
	<br/>
	<h3>tambah data barang</h3>
	<form method="post" action="tambah_aksi.php">
		<table>
			<tr>			
				<td>ID Barang</td>
				<td><input type="text" name="id"></td>
			</tr>
			<tr>
				<td>Jenis Barang</td>
				<td><input type="text" name="jenis"></td>
			</tr>
			<tr>
				<td>Nama Barang</td>
				<td><input type="text" name="nama"></td>
			</tr>
			<tr>
				<td>Harga Barang</td>
				<td><input type="number" name="harga"></td>
			</tr>
			<tr>
				<td>Stock Barang</td>
				<td><input type="number" name="stock"></td>
			</tr>
			<tr>
				<td></td>
				<td><input type="submit" value="SIMPAN"></td>
			</tr>		
		</table>
	</form>
</body>
</html>