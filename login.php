<?php
include "service/database.php";
session_start();

if(isset($_SESSION["is_login"])){
    if($_SESSION["role"] == "admin"){
        header("location: ADMIN.php");
    } else {
        header("location: dashboard.php");
    }
    exit();
}

if(isset($_POST['login'])){
    $username = $_POST['username'];
    $password = $_POST['password'];
    $hash_password = hash('sha256', $password);

    $sql = "SELECT * FROM kelompok_4 WHERE username='$username' AND password='$hash_password'";
    $result = $db->query($sql);

    if($result->num_rows > 0){
        $data = $result->fetch_assoc();
        $_SESSION["username"] = $data["username"];
        $_SESSION["role"] = $data["role"];
        $_SESSION["is_login"] = true;

        if($data["role"] == "admin"){
            header("location: ADMIN.php");
        } else {
            header("location: dashboard.php");
        }
        exit();
    } else {
        echo "<script>alert('Login gagal harap periksa kembali password dan username anda');</script>";
    }
    $db->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Login</title>
  <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>
<body class="bg-gray-100 min-h-screen flex items-center justify-center overflow-x-hidden">

  <div class="w-full max-w-md bg-white p-6 rounded-lg shadow-md">
    <h2 class="text-center text-2xl font-bold text-gray-900 mb-6">Login your account</h2>

    <form class="space-y-4" action="" method="POST">
      <div>
        <label for="username" class="block text-sm font-medium text-gray-700">Username</label>
        <input type="text" name="username" id="username" required
          class="mt-1 block w-full rounded-md border border-gray-300 px-3 py-2 text-gray-900 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
      </div>

      <div>
        <label for="password" class="block text-sm font-medium text-gray-700">Password</label>
        <input type="password" name="password" id="password" required
          class="mt-1 block w-full rounded-md border border-gray-300 px-3 py-2 text-gray-900 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
      </div>

      <div>
        <button type="submit" name="login"
          class="w-full flex justify-center bg-indigo-600 text-white py-2 px-4 rounded-md hover:bg-indigo-700 text-sm font-semibold">
          Masuk Sekarang
        </button>
        <p class="mt-10 text-center text-sm text-gray-500">
          belum punya akun?
          <a href="register.php" class="font-semibold text-indigo-600 hover:text-indigo-500">daftar di sini</a>
        </p>
      </div>
    </form>
  </div>

</body>
</html>
