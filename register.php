<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Register</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 flex justify-center items-center min-h-screen">

<form action="prosesRegister.php" method="POST"
 class="bg-[#b1b1b1] p-6 rounded-xl shadow-md w-96 max-w-md">

  <h2 class="text-2xl font-bold text-center mb-4 text-[#6e6e6e]">Register</h2>

  <input type="text" name="nama" placeholder="nama"
   class="w-full border-b p-2 mb-4 focus:outline-none " required>

  <input type="text" name="username" placeholder="username"
   class="w-full border-b p-2 mb-4 focus:outline-none" required>

  <input type="password" name="password" placeholder="Password"
   class="w-full border-b p-2 mb-4 focus:outline-none" required>

   <input type="text" name="level" placeholder="Tulis peminjam"
   class="w-full border-b p-2 mb-6 focus:outline-none" required>

  <button type="submit"
   class="w-full bg-[#727272] text-white py-2 rounded-lg hover:bg-white-600">
    Daftar
  </button>

</form>
</body>
</html>