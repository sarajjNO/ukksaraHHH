<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah User</title>
</head>
<body>
    <h3 class="text-xl font-bold mb-4">Tambah User</h3>
<form method="post" action="user_tambah_aksi.php" class="bg-white p-6 rounded shadow">
    <div class="mb-4">
        <label class="block text-gray-700">Username</label>
        <input type="text" name="username" class="w-full px-3 py-2 border rounded" required>
    </div>
    <div class="mb-4">
        <label class="block text-gray-700">nama</label>
        <input type="text" name="nama" class="w-full px-3 py-2 border rounded" required>
    </div>
    <div class="mb-4">
        <label class="block text-gray-700">Password</label>
        <input type="password" name="password" class="w-full px-3 py-2 border rounded" required>
    </div>
    <div class="mb-4">
        <label class="block text-gray-700">Level</label>
        <select name="level" class="w-full px-3 py-2 border rounded">
            <option value="petugas">petugas</option>
            <option value="admin">admin</option>
        </select>
    </div>
    <button type="submit" class="bg-green-500 text-white px-4 py-2 rounded">Simpan</button>
</form>
</body>
</html>