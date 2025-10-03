<?php
session_start();
require_once "config.php"; // koneksi ke DB

$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST["username"]);
    $password = trim($_POST["password"]);

    // cek input kosong
    if (empty($username) && empty($password)) {
        $error = "Username dan Password harus diisi!";
    } elseif (empty($username)) {
        $error = "Username tidak boleh kosong!";
    } elseif (empty($password)) {
        $error = "Password tidak boleh kosong!";
    } elseif (strlen($password) < 6) {
        $error = "Password minimal 6 karakter!";
    } else {
        // cek username ada atau tidak
        $stmt = $conn->prepare("SELECT * FROM users WHERE username = ?");
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows === 0) {
            // username tidak ada
            $error = "Username tidak terdaftar!";
        } else {
            $row = $result->fetch_assoc();

            // cek password dengan MD5
            if (md5($password) === $row['password']) {
                // login sukses
                $_SESSION['username'] = $username;
                header("Location: dashboard.php");
                exit();
            } else {
                $error = "Password salah untuk username yang benar!";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 flex items-center justify-center h-screen">
    <div class="w-full max-w-sm bg-white p-8 rounded-2xl shadow-lg">
        <h2 class="text-2xl font-bold text-center text-indigo-600 mb-6">Login</h2>

        <?php if (!empty($error)) : ?>
            <div class="mb-4 p-2 text-sm text-red-600 bg-red-100 rounded">
                <?= $error; ?>
            </div>
        <?php endif; ?>

        <form action="" method="POST" class="space-y-5">
            <!-- Username -->
            <div>
                <label for="username" class="block text-gray-700 mb-1">Username</label>
                <input type="text" id="username" name="username"
                       class="w-full border px-3 py-2 rounded-lg focus:outline-none focus:ring focus:border-indigo-300"
                       placeholder="Enter your username">
            </div>

            <!-- Password -->
            <div>
                <label for="password" class="block text-gray-700 mb-1">Password</label>
                <input type="password" id="password" name="password"
                       class="w-full border px-3 py-2 rounded-lg focus:outline-none focus:ring focus:border-indigo-300"
                       placeholder="Enter your password">
            </div>

            <!-- Button -->
            <button type="submit"
                    class="w-full bg-indigo-600 text-white py-2 px-4 rounded-lg hover:bg-indigo-700 transition">
                Login
            </button>
        </form>

        <!-- Signup link -->
        <p class="text-center text-sm text-gray-600 mt-4">
            Belum punya akun? 
            <a href="create_user.php" class="text-indigo-600 hover:underline">Sign Up</a>
        </p>
    </div>
</body>
</html>
