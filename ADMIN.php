<?php
session_start();
require 'service/database.php';

// Proteksi admin
if (!isset($_SESSION['is_login']) || $_SESSION['role'] != 'admin') {
    header("Location: login.php");
    exit;
}

// Hapus produk
if (isset($_POST['hapus'])) {
    $id = $_POST['id'];
    $query = $db->query("SELECT gambar FROM produk WHERE id = $id");
    $data = $query->fetch_assoc();
    if ($data) {
        $gambar = $data['gambar'];
        if (file_exists("upload/$gambar")) {
            unlink("upload/$gambar");
        }
    }
    $db->query("DELETE FROM produk WHERE id = $id");
    header("Location: ADMIN.php");
    exit;
}

// Tambah produk
if (isset($_POST['tambah'])) {
    $nama = $_POST['nama'];
    $deskripsi = $_POST['deskripsi'];
    $harga = $_POST['harga'];
    $kategori = $_POST['kategori'];
    $target_dir = "upload/";
    $gambar = basename($_FILES["gambar"]["name"]);
    $target_file = $target_dir . $gambar;
    $uploadOk = 1;
    $imageFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));

    $check = getimagesize($_FILES["gambar"]["tmp_name"]);
    if ($check === false) {
        echo "File bukan gambar.";
        $uploadOk = 0;
    }

    if ($_FILES["gambar"]["size"] > 2000000) {
        echo "Ukuran file terlalu besar (max 2MB).";
        $uploadOk = 0;
    }

    if ($imageFileType != "jpg" && $imageFileType != "png" && $imageFileType != "jpeg") {
        echo "Hanya file JPG, JPEG & PNG yang diizinkan.";
        $uploadOk = 0;
    }

    if ($uploadOk == 1) {
        if (move_uploaded_file($_FILES["gambar"]["tmp_name"], $target_file)) {
            $sql = "INSERT INTO produk (nama_produk, deskripsi, harga, gambar, kategori) VALUES 
                    ('$nama', '$deskripsi', '$harga', '$gambar', '$kategori')";
            if ($db->query($sql)) {
                header("Location: ADMIN.php");
                exit;
            } else {
                echo "Gagal menambahkan produk: " . $db->error;
            }
        } else {
            echo "Gagal upload gambar.";
        }
    }
}

// ini untuk Edit Produk
$editMode = false;
$editData = null;

if (isset($_GET['edit'])) {
    $editMode = true;
    $idEdit = intval($_GET['edit']);
    $queryEdit = $db->query("SELECT * FROM produk WHERE id = $idEdit");
    $editData = $queryEdit->fetch_assoc();
}

if (isset($_POST['update'])) {
    $idUpdate = $_POST['id'];
    $nama = $_POST['nama'];
    $deskripsi = $_POST['deskripsi'];
    $harga = $_POST['harga'];
    $kategori = $_POST['kategori'];

    $db->query("UPDATE produk SET nama_produk='$nama', deskripsi='$deskripsi', harga='$harga', kategori='$kategori' WHERE id = $idUpdate");
    header("Location: ADMIN.php");
    exit;
}

$produk = $db->query("SELECT * FROM produk");

// Logout
if (isset($_POST["logout"])) {
    session_unset();
    session_destroy();
    header("location:login.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard - Kelola Produk</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen">

    <div class="max-w-6xl mx-auto py-8">
        <div class="flex justify-between items-center mb-8">
            <h1 class="text-3xl font-bold text-gray-700">Dashboard Admin</h1>
            <form method="post">
                <button name="logout" type="submit" class="px-4 py-2 bg-red-500 text-white rounded hover:bg-red-600">Logout</button>
            </form>
        </div>

        <div class="bg-white p-6 rounded shadow mb-10">
            <h2 class="text-xl font-semibold mb-4"><?= $editMode ? 'Edit Produk' : 'Tambah Produk'; ?></h2>
            <form method="post" enctype="multipart/form-data" class="space-y-4">
                <?php if ($editMode): ?>
                    <input type="hidden" name="id" value="<?= $editData['id']; ?>">
                <?php endif; ?>
                <div>
                    <label>Nama Produk:</label>
                    <input type="text" name="nama" required class="w-full p-2 border rounded" value="<?= $editMode ? $editData['nama_produk'] : ''; ?>">
                </div>
                <div>
                    <label>Deskripsi:</label>
                    <textarea name="deskripsi" required class="w-full p-2 border rounded"><?= $editMode ? $editData['deskripsi'] : ''; ?></textarea>
                </div>
                <div>
                    <label>Harga:</label>
                    <input type="number" name="harga" required class="w-full p-2 border rounded" value="<?= $editMode ? $editData['harga'] : ''; ?>">
                </div>
                <?php if (!$editMode): ?>
                <div>
                    <label>Gambar:</label>
                    <input type="file" name="gambar" required class="w-full p-2 border rounded">
                </div>
                <?php endif; ?>
                <div>
                    <label>Kategori:</label>
                    <input type="text" name="kategori" required class="w-full p-2 border rounded" value="<?= $editMode ? $editData['kategori'] : ''; ?>">
                </div>

                <?php if ($editMode): ?>
                    <button type="submit" name="update" class="px-4 py-2 bg-green-500 text-white rounded hover:bg-green-600">Update Produk</button>
                    <a href="ADMIN.php" class="px-4 py-2 bg-gray-500 text-white rounded hover:bg-gray-600 ml-2">Batal</a>
                <?php else: ?>
                    <button type="submit" name="tambah" class="px-4 py-2 bg-blue-500 text-white rounded hover:bg-blue-600">Tambah Produk</button>
                <?php endif; ?>
            </form>
        </div>

        <div class="bg-white p-6 rounded shadow">
            <h2 class="text-xl font-semibold mb-4">Daftar Produk</h2>
            <div class="overflow-x-auto">
                <table class="min-w-full border">
                    <thead class="bg-gray-200">
                        <tr>
                            <th class="p-2 border">No</th>
                            <th class="p-2 border">Nama</th>
                            <th class="p-2 border">Deskripsi</th>
                            <th class="p-2 border">Harga</th>
                            <th class="p-2 border">Gambar</th>
                            <th class="p-2 border">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        $no = 1;
                        while ($row = $produk->fetch_assoc()) :
                        ?>
                        <tr class="text-center">
                            <td class="p-2 border"><?= $no++; ?></td>
                            <td class="p-2 border"><?= $row['nama_produk']; ?></td>
                            <td class="p-2 border"><?= $row['deskripsi']; ?></td>
                            <td class="p-2 border">Rp<?= number_format($row['harga'], 0, ',', '.'); ?></td>
                            <td class="p-2 border">
                                <img src="upload/<?= $row['gambar']; ?>" width="80" class="mx-auto rounded">
                            </td>
                            <td class="p-2 border">
                                <form method="post" onsubmit="return confirm('Yakin ingin menghapus produk ini?');" style="display:inline;">
                                    <input type="hidden" name="id" value="<?= $row['id']; ?>">
                                    <button type="submit" name="hapus" class="px-3 py-1 bg-red-500 text-white rounded hover:bg-red-600">Hapus</button>
                                </form>
                                <a href="ADMIN.php?edit=<?= $row['id']; ?>" class="px-3 py-1 bg-yellow-500 text-white rounded hover:bg-yellow-600 ml-2">Edit</a>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>

    </div>

</body>
</html>
