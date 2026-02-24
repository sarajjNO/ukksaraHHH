<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Halaman Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">
    <div class="flex">
       
	
        <div class="w-64 bg-gray-400 text-white min-h-screen">
            <div class="p-4">
                <h2 class="text-xl font-bold">Admin Panel</h2>
            </div>
            <nav class="mt-4">
                 <a href="?modul=produk" class="block py-2 px-4 hover:bg-[#ACBAC4]">Produk/Alat</a>
                 <a href="?modul=user" class="block py-2 px-4 hover:bg-[#ACBAC4]">User</a>
                 <a href="?modul=kategori" class="block py-2 px-4 hover:bg-[#ACBAC4]">Kategori</a>
                 <a href="?modul=peminjaman" class="block py-2 px-4 hover:bg-[#ACBAC4]">Peminjaman</a>
                 <a href="?modul=log" class="block py-2 px-4 hover:bg-[#ACBAC4]">Log Aktivitas</a>
                 <a href="?modul=pemasukan" class="block py-2 px-4 hover:bg-[#ACBAC4]">Pemasukan</a>
                 <a href="?modul=Masukan" class="block py-2 px-4 hover:bg-[#ACBAC4]">Masukan</a>
            </nav>
        </div>
        

        <div class="flex-1 p-6">
            <?php
            $modul = isset($_GET['modul']) ? $_GET['modul'] : 'produk';
            switch ($modul) {
                case 'produk':
                    include 'produk_list.php';
                    break;
                case 'user':
                    include 'user_list.php';
                    break;
                case 'kategori':
                    include 'kategori_list.php';
                    break;
                case 'peminjaman':
                    include 'peminjaman_list.php';
                    break;
                case 'log':
                    include 'log_list.php';
                    break;
                default:
                    include 'produk_list.php';
            }
            ?>
        </div>
    </div>
</body>
</html>