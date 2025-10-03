<?php
// index.php
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>Welcome</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 flex items-center justify-center min-h-screen">
  <div class="bg-white p-8 rounded-2xl shadow-lg text-center max-w-md">
    <h1 class="text-2xl font-bold text-indigo-600 mb-4">Selamat Datang</h1>
    <p class="text-gray-600 mb-6">Aplikasi demo login untuk keperluan QA.</p>
    <div class="space-y-3">
      <a href="login.php" class="block w-full bg-indigo-600 text-white py-2 rounded hover:bg-indigo-700">Login</a>
      <a href="create_user.php" class="block w-full bg-green-600 text-white py-2 rounded hover:bg-green-700">Create Test User</a>
      <a href="dashboard.php" class="block w-full bg-gray-200 text-gray-700 py-2 rounded hover:bg-gray-300">Dashboard (requires login)</a>
    </div>
  </div>
</body>
</html>
