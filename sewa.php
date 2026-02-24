<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=\, initial-scale=1.0">
        <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <title>Sewa</title>
</head>
<body>
  <section class="px-12 container mx-auto flex items-start my-6 flex-col">
  <form action="aksi_peminjamanuser.php" method="post"
    class="space-y-2">

    <h2 class="text-xl font-bold mb-4 text-[#1C4D8D]">sewa</h2></h2>


    <label class="text-[#9AA6B2] font-semibold">Nama produk:</label><br>
    <input type="text" id="nama_barang" name="nama_barang" placeholder="Nama Produk" required class="w-full border-0 border-b-2 border-[#BFC9D1] bg-transparent focus:outline-none focus:border-blue-500 py-2 placeholder:italic placeholder:text-[#BCCCDC]"><br><br>

    <label class="text-[#9AA6B2] font-semibold">Nama Lengkap:</label><br>
    <input type="text" id="nama" name="nama" placeholder="Nama Lengkap" required class="w-full border-0 border-b-2 border-[#BFC9D1] bg-transparent focus:outline-none py-2 placeholder:italic placeholder:text-[#BCCCDC]"><br><br>

    <label class="text-[#9AA6B2] font-semibold">Alamat:</label><br>
    <input type="text" id="alamat" name="alamat" placeholder="Alamat Lengkap" required class="w-full border-0 border-b-2 border-[#BFC9D1] bg-transparent focus:outline-none focus:border-blue-500 py-2 placeholder:italic placeholder:text-[#BCCCDC]"><br><br>

    <label class="text-[#9AA6B2] font-semibold">Nomor Telepon:</label><br>
    <input type="tel" id="telepon" name="telepon" placeholder="Nomor Telepon" required class="w-full border-0 border-b-2 border-[#BFC9D1] bg-transparent focus:outline-none focus:border-blue-500 py-2 placeholder:italic placeholder:text-[#BCCCDC]"><br><br>

    <label class="text-[#9AA6B2] font-semibold block">Tanggal Sewa</label>
    <span class="text-sm italic text-[#BCCCDC] block mb-1"> Pilih tanggal sewa</span>
    <input type="date" id="tanggal_sewa" name="tanggal_sewa" class="w-full border-0 border-b-2 border-[#BFC9D1] bg-transparent py-2 outline-none"/>

    <label class="text-[#9AA6B2] font-semibold">Lama Sewa (hari):</label><br>
    <input type="number" id="lama_sewa" name="lama_sewa" placeholder="Lama Sewa" required class="w-full border-0 border-b-2 border-[#BFC9D1] bg-transparent focus:outline-none focus:border-blue-500 py-2 placeholder:italic placeholder:text-[#BCCCDC]"><br><br>

      <label>Total Bayar</label><br>
      <input
        type="number"
        id="total_bayar" name="total_bayar" readonly class="w-full border-0 border-b-2 border-[#BFC9D1]
              bg-transparent focus:outline-none py-2"
      ><br>

      <p id="hasil" class="font-bold mt-2"></p>

      <script>
        const lamaSewaInput = document.getElementById('lama_sewa');
        const hargaPerHari = 70000;
        const totalBayarInput = document.getElementById('total_bayar');
        const hasilDisplay = document.getElementById('hasil');

        lamaSewaInput.addEventListener('input', function () {
          const lamaSewa = parseInt(lamaSewaInput.value) || 0;
          const totalBayar = lamaSewa * hargaPerHari;

          totalBayarInput.value = totalBayar;
          hasilDisplay.textContent = 'Total Bayar: Rp ' + totalBayar.toLocaleString('id-ID');
        });
      </script>


    <input type="submit" value="Submit"
      class="mt-4 bg-blue-500 text-white px-6 py-2 rounded-xl">
  </form>
</section>


</body>
</html>
