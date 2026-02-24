<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

include 'koneksi.php';


$nama     = $_POST['nama'];
$username = $_POST['username'];
$password =$_POST['password'];
$level    = $_POST['level'];

$query = "INSERT INTO user (nama, username, password, level)
          VALUES ('$nama', '$username', '$password', '$level')";

if (mysqli_query($koneksi, $query)) {
    echo "<script>
            alert('Register berhasil!');
            window.location='halamanpeminjam.php';
          </script>";
} else {
    echo "Error: " . mysqli_error($koneksi);
}
?>

