<?php
include "service/database.php";
session_start();

$is_success = false;
$register_message = "";

if(isset($_SESSION["is_login"])){
    if($_SESSION["role"] == "admin"){
        header("location: dashboardadmin.php");
    } else {
        header("location: dashboard.php");
    }
}

if(isset($_POST["register"])){
    $email = $_POST["email"];
    $username = $_POST["username"];
    $alamat = $_POST["alamat"];
    $password = $_POST["password"];
    $hash_password = hash("sha256", $password);
    $role = "user"; // default role user

    $sql_check = "SELECT * FROM kelompok_4 WHERE email='$email' OR username='$username'";
    $result = $db->query($sql_check);

    if ($result->num_rows > 0) {
        $register_message = "Email atau username sudah digunakan.";
    } else {
        $sql = "INSERT INTO kelompok_4 (email, username, alamat, password, role) VALUES 
        ('$email', '$username', '$alamat', '$hash_password', '$role')";

        if($db->query($sql)){
            $register_message = "Daftar akun berhasil, silakan ";
            $is_success = true;
        } else {
            $register_message = "Pendaftaran gagal: " . $db->error;
        }
    }
    $db->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Register</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>
<body class="bg-gray-100 min-h-screen flex items-center justify-center overflow-x-hidden">

<div class="w-full max-w-md bg-white p-6 rounded-lg shadow-md">
    <h2 class="text-center text-2xl font-bold text-gray-900 mb-6">Register your account</h2>

    <?php if ($register_message): ?>
        <h2 class="<?= $is_success ? 'text-green-600' : 'text-red-600' ?> text-center mb-4">
            <?= $register_message ?>
            <?php if ($is_success): ?>
                <a href="login.php" class="text-indigo-600 hover:underline ml-2">Login</a>
            <?php endif; ?>
        </h2>
    <?php endif; ?>

    <form class="space-y-4" action="" method="POST">
        <div>
            <label for="email" class="block text-sm font-medium text-gray-700">Email address</label>
            <input type="email" name="email" id="email" required
                   class="mt-1 block w-full rounded-md border border-gray-300 px-3 py-2 text-gray-900 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
        </div>

        <div>
            <label for="username" class="block text-sm font-medium text-gray-700">Username</label>
            <input type="text" name="username" id="username" required
                   class="mt-1 block w-full rounded-md border border-gray-300 px-3 py-2 text-gray-900 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
        </div>

        <div>
            <label for="alamat" class="block text-sm font-medium text-gray-700">Alamat</label>
            <input type="text" name="alamat" id="alamat" required
                   class="mt-1 block w-full rounded-md border border-gray-300 px-3 py-2 text-gray-900 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
        </div>

        <div>
            <label for="password" class="block text-sm font-medium text-gray-700">Password</label>
            <input type="password" name="password" id="password" required
                   class="mt-1 block w-full rounded-md border border-gray-300 px-3 py-2 text-gray-900 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
        </div>

        <div>
            <button type="submit" name="register"
                    class="w-full flex justify-center bg-indigo-600 text-white py-2 px-4 rounded-md hover:bg-indigo-700 text-sm font-semibold">
                Daftar Sekarang
            </button>
            <p class="mt-10 text-center text-sm text-gray-500">
                sudah punya akun?
                <a href="login.php" class="font-semibold text-indigo-600 hover:text-indigo-500">klik login di sini</a>
            </p>
        </div>
    </form>
</div>

</body>
</html>
