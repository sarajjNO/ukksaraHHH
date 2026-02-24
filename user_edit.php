<?php
include 'koneksi.php';
$id = $_GET['id'];
$data = mysqli_query($koneksi,"SELECT * FROM user WHERE id='$id'");
$d = mysqli_fetch_array($data);

if (!$d) {
    echo "<p class='text-red-500'>Data user tidak ditemukan. Pastikan ID valid.</p>";
    exit; 
}
?>

<h3 class="text-xl font-bold mb-4">Edit user</h3>
<form method="post" action="user_update.php" class="bg-white p-6 rounded shadow">
    <input type="hidden" name="id" value="<?php echo $d['id']; ?>">
    <div class="mb-4">
        <label class="block text-gray-700">id</label>
        <input type="text" name="id" value="<?php echo $d['id']; ?>" class="w-full px-3 py-2 border rounded" required>
    </div>
    <div class="mb-4">
        <label class="block text-gray-700">Username</label>
        <input type="text" name="username" value="<?php echo $d['username']; ?>" class="w-full px-3 py-2 border rounded" required>
    </div>
    <div class="mb-4">
        <label class="block text-gray-700">Nama User</label>
        <input type="text" name="nama" value="<?php echo $d['nama']; ?>" class="w-full px-3 py-2 border rounded" required>
    </div>
    <div class="mb-4">
    <label class="block text-gray-700">Password</label>
    <input type="password" name="password" value="<?php echo htmlspecialchars($d['password'] ?? ''); ?>" class="w-full px-3 py-2 border rounded" required>
    </div>
    <div class="mb-4">
        <label class="block text-gray-700">Level</label>
        <input type="text" name="level" value="<?php echo $d['level']; ?>" class="w-full px-3 py-2 border rounded" required>
    </div>
    <button type="submit" class="bg-green-500 text-white px-4 py-2 rounded">Update</button>
</form>