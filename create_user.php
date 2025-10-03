<?php
// create_user.php
require_once 'config.php';

$message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = isset($_POST['username']) ? trim($_POST['username']) : '';
    $password = isset($_POST['password']) ? trim($_POST['password']) : '';

    if ($username === '' || $password === '') {
        $message = 'Username & password wajib diisi.';
    } elseif (strlen($password) < 6) {
        $message = 'Password minimal 6 karakter.';
    } else {
        // hash password
        $hash = password_hash($password, PASSWORD_DEFAULT);

        $stmt = $conn->prepare("INSERT INTO users (username, password) VALUES (?, ?)");
        $stmt->bind_param('ss', $username, $hash);
        if ($stmt->execute()) {
            $message = "User '{$username}' berhasil dibuat.";
        } else {
            // kemungkinan duplicate username
            $message = "Gagal membuat user: " . $stmt->error;
        }
        $stmt->close();
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>Create User</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 flex items-center justify-center min-h-screen">
  <div class="w-full max-w-md bg-white p-8 rounded-2xl shadow-lg">
    <h2 class="text-2xl font-bold text-center text-indigo-600 mb-6">Create Test User</h2>

    <?php if ($message): ?>
      <div class="mb-4 p-3 text-sm rounded text-white <?php echo (strpos($message,'berhasil')!==false)?'bg-green-600':'bg-red-600'; ?>">
        <?php echo htmlspecialchars($message); ?>
      </div>
    <?php endif; ?>

    <form method="POST" action="" class="space-y-4">
      <div>
        <label class="block text-gray-700 mb-1">Username</label>
        <input name="username" type="text" class="w-full border px-3 py-2 rounded" placeholder="e.g. admin">
      </div>
      <div>
        <label class="block text-gray-700 mb-1">Password</label>
        <input name="password" type="password" class="w-full border px-3 py-2 rounded" placeholder="min 6 chars">
      </div>
      <button type="submit" class="w-full bg-green-600 text-white py-2 rounded hover:bg-green-700">Create User</button>
    </form>

    <div class="mt-4 text-sm text-center">
      <a href="login.php" class="text-indigo-600 hover:underline">Go to Login</a>
    </div>
  </div>
</body>
</html>
