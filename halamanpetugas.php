<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Halaman petugas</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">
    <div class="flex">
       
	
        <div class="w-64 bg-gray-400 text-white min-h-screen">
            <div class="p-4">
                <h2 class="text-xl font-bold">petugas panel</h2>
            </div>
            <nav class="mt-4">
                 <a href="?modul=produk" class="block py-2 px-4 hover:bg-[#ACBAC4]">page</a>
                 <a href="?modul=user" class="block py-2 px-4 hover:bg-[#ACBAC4]">alat/barang</a>
                 <a href="?modul=kategori" class="block py-2 px-4 hover:bg-[#ACBAC4]">Kategori</a>
                 <a href="?modul=peminjaman" class="block py-2 px-4 hover:bg-[#ACBAC4]">persetujuan</a>
                 <a href="?modul=log" class="block py-2 px-4 hover:bg-[#ACBAC4]">Log Aktivitas</a>
            </nav>
        </div>
        

        <div class="flex-1 p-6">
            <?php
            $modul = isset($_GET['modul']) ? $_GET['modul'] : 'page';
            switch ($modul) {
                case 'page':
                    include 'page_list.php';
                    break;
                case 'alat/barang':
                    include 'alat_list.php';
                    break;
                case 'kategori':
                    include 'kategori_list_p.php';
                    break;
                case 'persetujuan':
                    include 'persetujuan_list.php';
                    break;
                case 'log aktivitas':
                    include 'log_aktivitas_P.php';
                default:
                    include 'page_list.php';
            }
            ?>
        </div>
    </div>
</body>
</html>