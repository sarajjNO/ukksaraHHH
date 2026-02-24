<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>peminjaman barang web</title>
  <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>

</head>
<body>
  <!--navbar-->
  <nav>
    <div class="container mx-auto flex items-center justify-between  py-5"  >
      <a href="" class="w-32"><img src="img/Logo.png" alt=""></a>
      <div class="space-x-6 font-semibold">
        <a class="hover:text-gray-400" href="index.php">Beranda</a>
        <a class="hover:text-gray-400" href="produk.php">Produk</a>
        <a class="hover:text-gray-400" href="keranjang.php">Keranjang</a>
        <a class="hover:text-gray-400" href="bantuan.php">Bantuan</a>
        </div>
        <div>
        <a href="login.php" class="button-primary bg-gray-400 text-white px-4 py-3 py-2 rounded-3xl">Login</a>

    </div>
  </nav>

  <!--penutup navbar-->

  <!--hero section-->
  <section class="px-6 container mx-auto flex  justify-between place-items-center my-6 space-x-6">
      <div class="w-3/6">
      <h4 class="text-xl font-bold">Selamat Datang</h4>
      <h3 class="text-5xl font-bold mb-5">Akses layanan peminjaman alat secara mudah dan aman.</h3>
      <P class="text-gray-500 mb-5">Sistem ini membantu kamu melakukan peminjaman alat dengan lebih cepat, aman, dan terstruktur. Untuk mulai menggunakan semua fitur yang tersedia, silakan login atau daftar terlebih dahulu agar bisa mengakses layanan peminjaman.
</P>
     <a href="register.php" class="button-primary bg-gray-400 text-white px-4 py-3 py-2 rounded-3xl">create account</a>

      </div>
      <img class="w3/5" src="img/hero.png"/>
  </section>
  <!--penutup hero section-->


<!--kategori-->
<div class=" mt-6 container mx-auto grid grid-cols-1 grid-cols-4 gap-3">
  <div class="bg-red-400 p-5 rounded-md flex justify-between">
    <div>
      <p class="font-light font-xl text-white">Diskon 10%</p>
      <p class="font-black text-3xl text-white" >Elektronik</p>
      <a href="sewa.php" class="inline-block mt-5 mb4 text-gray-900 bg-white border border-gray-300 focus:outline-none hover:bg-gray-100 focus:ring-4 focus:ring-gray-200 font-medium rounded-lg text-sm px-5 py-2.5 mr-2 dark:bg-gray-800 dark:text-white dark:border-gray-600 dark:hover:bg-gray-700 dark:hover:border-gray-600 dark:focus:ring-gray-700"> Sewa Sekarang</a>
      </div>
      <div>
      <img src="img/tv.png" alt="Elektronik">
    </div>
  </div>

  <div class="bg-yellow-400 p-5 rounded-md flex justify-between">
     <div>
      <p  class="font-light font-xl text-white">Diskon 10%</p>
      <p class="font-black text-3xl text-white">Camera</p>
      <a href="sewa.php" class="inline-block mt-5 mb4 text-gray-900 bg-white border border-gray-300 focus:outline-none hover:bg-gray-100 focus:ring-4 focus:ring-gray-200 font-medium rounded-lg text-sm px-5 py-2.5 mr-2 dark:bg-gray-800 dark:text-white dark:border-gray-600 dark:hover:bg-gray-700 dark:hover:border-gray-600 dark:focus:ring-gray-700">Sewa Sekarang</a>
      </div>
      <div>
      <img src="img/digi.png" alt="kamera" class="w-30 h-30">
    </div>
  </div>

  <div class="bg-blue-400 p-5 rounded-md flex justify-between">
     <div>
      <p class="font-light font-xl text-white">Diskon 10%</p>
      <p class="font-black text-3xl text-white">smartphone</p>
      <a href="sewa.php" class="inline-block mt-5 mb4 text-gray-900 bg-white border border-gray-300 focus:outline-none hover:bg-gray-100 focus:ring-4 focus:ring-gray-200 font-medium rounded-lg text-sm px-5 py-2.5 mr-2 dark:bg-gray-800 dark:text-white dark:border-gray-600 dark:hover:bg-gray-700 dark:hover:border-gray-600 dark:focus:ring-gray-700">Sewa Sekarang</a>
      </div>
      <div>
      <img src="img/ip.png" alt="hp">
    </div>
  </div>

  <div class="bg-green-400 p-5 rounded-md flex justify-between">
     <div>
      <p  class="font-light font-xl text-white">Diskon 10%</p>
      <p class="font-black text-3xl text-white">playstation</p>
      <a href="sewa.php" class="inline-block mt-5 mb4 text-gray-900 bg-white border border-gray-300 focus:outline-none hover:bg-gray-100 focus:ring-4 focus:ring-gray-200 font-medium rounded-lg text-sm px-5 py-2.5 mr-2 dark:bg-gray-800 dark:text-white dark:border-gray-600 dark:hover:bg-gray-700 dark:hover:border-gray-600 dark:focus:ring-gray-700">Sewa Sekarang</a>
      </div>
      <div>
      <img src="img/ps.png" alt="Elektronik">
    </div>
  </div>
</div>
<!--penutup kategori-->

<!--produk diskon-->
<div class="mt-8 container mx-auto">
    <h1 class="font-bold text-2xl">Produk Diskon</h1>
    <div class="mt-4 grid grid-cols-1 md:grid-cols-4 lg:grid-cols-4 gap-3 ">

   <div class="border border-borderColor p-4 rounded-2xl">

    <!-- gambar produk-->

      <div class="bg-gray-300 p-2 flex justify-center rounded-xl">
        <img src="img/tv.png" alt="product" class="h-48">
      </div>
    
    <!--tittle product-->
    <div class="mt-4">
      <p class="font-light text-borderColor text-base">tv</p>
      <p class="font-light text-2xl">tv tabung</p>
    </div>

    <!-- harga  & riview -->
     <div class="mt-3 mb-5">
    <p class="font-light text-l  line-through text-red-600 ">Rp. ̶80.000</p>
    <p class="font-black text-xl">Rp. 20.000</p>
    

    <div class=" mt-1 flex">
      <img src="img/star.png" alt="rating" class="w-6 h-6" >
        <img src="img/star.png" alt="rating" class="w-6 h-6" >
        <img src="img/star.png" alt="rating" class="w-6 h-6" >
        <img src="img/star.png" alt="rating" class="w-6 h-6" >
        <img src="img/star.png" alt="rating" class="w-6 h-6" >
        <img src="img/starbu.png" alt="rating" class="w-6 h-6">
    </div>
    <a href="sewa.php" class="inline-block mt-5 mb4 text-gray-900 bg-white border border-gray-300 focus:outline-none hover:bg-gray-100 focus:ring-4 focus:ring-gray-200 font-medium rounded-lg text-sm px-5 py-2.5 mr-2 dark:bg-gray-800 dark:text-white dark:border-gray-600 dark:hover:bg-gray-700 dark:hover:border-gray-600 dark:focus:ring-gray-700">Sewa Sekarang</a>
     </div>
     
    </div>

    <div class="border border-borderColor p-4 rounded-2xl">

    <!-- gambar produk-->

      <div class="bg-gray-300 p-2 flex justify-center rounded-xl">
        <img src="img/sony.png" alt="product" class="h-48">
      </div>
    
    <!--tittle product-->
    <div class="mt-4">
      <p class="font-light text-borderColor text-base">Camera</p>
      <p class="font-light text-2xl">Sony Cyber-shot DSC-W70</p>
    </div>

    <!-- harga  & riview -->
     <div class="mt-3 mb-5">
    <p class="font-light text-l  line-through text-red-600 ">Rp. ̶65.000</p>
    <p class="font-black text-xl">Rp. 25.000</p>

    <div class=" mt-1 flex">
      <img src="img/star.png" alt="rating" class="w-6 h-6" >
        <img src="img/star.png" alt="rating" class="w-6 h-6" >
        <img src="img/star.png" alt="rating" class="w-6 h-6" >
        <img src="img/star.png" alt="rating" class="w-6 h-6" >
        <img src="img/star.png" alt="rating" class="w-6 h-6" >
        <img src="img/sete.png" alt="rating" class="w-6 h-6">
    </div>
    <a href="sewa.php" class="inline-block mt-5 mb4 text-gray-900 bg-white border border-gray-300 focus:outline-none hover:bg-gray-100 focus:ring-4 focus:ring-gray-200 font-medium rounded-lg text-sm px-5 py-2.5 mr-2 dark:bg-gray-800 dark:text-white dark:border-gray-600 dark:hover:bg-gray-700 dark:hover:border-gray-600 dark:focus:ring-gray-700">Sewa Sekarang</a>
     </div>
     
    </div>

    <div class="border border-borderColor p-4 rounded-2xl">

    <!-- gambar produk-->

      <div class="bg-gray-300 p-2 flex justify-center rounded-xl">
        <img src="img/hp.png" alt="product" class="h-48">
      </div>
    
    <!--tittle product-->
    <div class="mt-4">
      <p class="font-light text-borderColor text-base">smartphone</p>
      <p class="font-light text-2xl"> Samsung Galaxy S24 Ultra</p>
    </div>

    <!-- harga  & riview -->
     <div class="mt-3 mb-5">
    <p class="font-light text-l  line-through text-red-600 ">Rp. ̶110.000</p>
    <p class="font-black text-xl">Rp.60.000</p>

    <div class=" mt-1 flex">
      <img src="img/star.png" alt="rating" class="w-6 h-6" >
        <img src="img/star.png" alt="rating" class="w-6 h-6" >
        <img src="img/star.png" alt="rating" class="w-6 h-6" >
        <img src="img/star.png" alt="rating" class="w-6 h-6" >
        <img src="img/star.png" alt="rating" class="w-6 h-6" >
        <img src="img/star.png" alt="rating" class="w-6 h-6">
    </div>
     <a href="sewa.php" class="inline-block mt-5 mb4 text-gray-900 bg-white border border-gray-300 focus:outline-none hover:bg-gray-100 focus:ring-4 focus:ring-gray-200 font-medium rounded-lg text-sm px-5 py-2.5 mr-2 dark:bg-gray-800 dark:text-white dark:border-gray-600 dark:hover:bg-gray-700 dark:hover:border-gray-600 dark:focus:ring-gray-700">Sewa Sekarang</a>
     </div>
     
    </div>

    <div class="border border-borderColor p-4 rounded-2xl">

    <!-- gambar produk-->

      <div class="bg-gray-300 p-2 flex justify-center rounded-xl">
        <img src="img/vs.png" alt="product" class="h-48">
      </div>
    
    <!--tittle product-->
    <div class="mt-4">
      <p class="font-light text-borderColor text-base">playstation</p>
      <p class="font-light text-2xl"> konsol Sony PlayStation 5</p>
    </div>

    <!-- harga  & riview -->
     <div class="mt-3 mb-5">
    <p class="font-light text-l  line-through text-red-600 ">Rp. ̶95.000</p>
    <p class="font-black text-xl">Rp. 50.000</p>

    <div class=" mt-1 flex">
      <img src="img/star.png" alt="rating" class="w-6 h-6" >
        <img src="img/star.png" alt="rating" class="w-6 h-6" >
        <img src="img/star.png" alt="rating" class="w-6 h-6" >
        <img src="img/star.png" alt="rating" class="w-6 h-6" >
        <img src="img/star.png" alt="rating" class="w-6 h-6" >
        <img src="img/sete.png" alt="rating" class="w-6 h-6">
    </div>
     <a href="sewa.php" class="inline-block mt-5 mb4 text-gray-900 bg-white border border-gray-300 focus:outline-none hover:bg-gray-100 focus:ring-4 focus:ring-gray-200 font-medium rounded-lg text-sm px-5 py-2.5 mr-2 dark:bg-gray-800 dark:text-white dark:border-gray-600 dark:hover:bg-gray-700 dark:hover:border-gray-600 dark:focus:ring-gray-700">Sewa Sekarang</a>
     </div>
     
    </div>
</div>

<br>
<br>
<!--tutup produk diskon-->




<!--footer-->
<section class="px-6 container mx-auto flex justify-between bg-top bg-no-repeat pb-10 text-gray-800"  style="background-image: url('img/footer.png')">
  <div>
    <img src="img/star.png" alt="logo" class="w-30">
    <p class="mt-5">starboX@.primebox.com <br/>(021) 12345678</p>
  </div>
  <div>
    <h4 class="font-bold text-xl mb-4">About Us</h4>
    <ul>
      <li><a href="">Support  Center</a></li>
      <li><a href="">Customer Support</a></li>
      <li><a href="">About Us</a></li>
      <li><a href="">History</a></li>
</ul>
  </div>
   <div>
    <h4 class="font-bold text-xl mb-4">Resource</h4>
    <ul>
      <li><a href="">Support  Center</a></li>
      <li><a href="">Customer Support</a></li>
      <li><a href="">About Us</a></li>
      <li><a href="">History</a></li>
</ul>
  </div>
   <div>
    <h4 class="font-bold text-xl mb-4">Company</h4>
    <ul>
      <li><a href="">Support  Center</a></li>
      <li><a href="">Customer Support</a></li>
      <li><a href="">About Us</a></li>
      <li><a href="">History</a></li>
</ul>
  </div>
   <div>
    <h4 class="font-bold text-xl mb-4">Privacy Policy</h4>
    <ul>
      <li><a href="">Support  Center</a></li>
      <li><a href="">Customer Support</a></li>
      <li><a href="">About Us</a></li>
      <li><a href="">History</a></li>
  </div>
</section>
<!-- tutup footer-->


</body>
</html>
