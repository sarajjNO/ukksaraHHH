
<?php
include 'config.php';
$order_id = $_GET['order_id'] ?? 0;
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Pembayaran Berhasil</title>
  <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>
<body class="bg-gray-100">
  <div class="container mx-auto mt-8 px-6 text-center">
    <h1 class="text-3xl font-bold text-green-600">Pembayaran Berhasil!</h1>
    <p>ID Pesanan: <?php echo $order_id; ?></p>
    <a href="index.php" class="bg-blue-500 text-white px-4 py-2 rounded mt-4 inline-block">Kembali ke Beranda</a>
  </div>
</body>
</html>