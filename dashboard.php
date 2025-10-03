<?php
// dashboard.php
session_start();
if (!isset($_SESSION['username'])) {
    header('Location: login.php?error=Silakan login dulu');
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>Dashboard</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50 flex items-center justify-center min-h-screen">
  <div class="bg-white p-8 rounded-2xl shadow-lg text-center max-w-lg">
    <h1 class="text-2xl font-bold text-green-600">Selamat Datang, <?php echo htmlspecialchars($_SESSION['username']); ?> 🎉</h1>
    <p class="mt-2 text-gray-600">Ini adalah dashboard sederhana.</p>
    <div class="mt-6">
      <a href="logout.php" class="inline-block px-4 py-2 bg-red-500 text-white rounded hover:bg-red-600">Logout</a>
    </div>
  </div>
</body>
</html>
