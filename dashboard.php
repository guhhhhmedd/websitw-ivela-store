<?php 
session_start();
require 'service/database.php';

// Proses Logout kalau tombol logout diklik
if (isset($_POST['logout'])) {
  session_destroy();
  header("Location: home.php");
  exit;
}

// Cek apakah user sudah login
if (!isset($_SESSION["is_login"])) {
    header("location: login.php");
    exit;
}
$query = "SELECT * FROM produk";
$result = mysqli_query($db, $query);
?>

    <!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Ivella Wear</title>
  <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>
<body class="bg-gray-100 text-gray-800">

  <!-- ini bagian Header -->
  <header id="navbar" class="fixed top-0 left-0 right-0 flex items-center justify-between px-6 py-4 bg-white shadow-md z-50 transition-transform duration-300">
    <div class="flex items-center">
        <img src="aset/gambar6.png" alt="logo" class=" w-30 h-30 md:w-30 md:h-30 absolute mr-14">
    </div>

    
    <!-- ini bagian Nav Menu -->
    <nav>
      <ul id="nav-menu" class="hidden md:flex space-x-6 text-sm font-semibold">
        <li><a href="#home" class="hover:text-blue-600">Home</a></li>
        <li><a href="#abt" class="hover:text-blue-600">About</a></li>
        <li><a href="#ftr" class="hover:text-blue-600">Features</a></li>
        <li><a href="#produk" class="hover:text-blue-600">Gallery</a></li>
      </ul>
    </nav>

    <!-- ini bagian Right side & Hamburger -->
    <div class="flex items-center space-x-4">
      <a href="help.php" class="hidden md:inline text-sm hover:text-blue-600">Help</a>
      <a href="contactus.php" class="hidden md:inline text-sm hover:text-blue-600">Contact us</a>
      <a href="#produk" class="hidden md:inline text-xl">🛒</a>
      

      <!-- Hamburger Button -->
      <button id="hamburger" class="md:hidden flex flex-col space-y-1.5 focus:outline-none">
        <span class="block w-6 h-0.5 bg-gray-800"></span>
        <span class="block w-6 h-0.5 bg-gray-800"></span>
        <span class="block w-6 h-0.5 bg-gray-800"></span>
      </button>
    </div>
  </header>

  <!--ini bagian Mobile menu -->
  <nav id="mobile-menu" class="fixed top-16 right-0 w-48 bg-white shadow-md rounded-md p-4 space-y-4 hidden z-40">
    <a href="#home" class="block text-gray-800 font-semibold hover:text-blue-600">Home</a>
    <a href="#abt"     class="block text-gray-800 font-semibold hover:text-blue-600">About</a>
    <a href="#ftr" class="block text-gray-800 font-semibold hover:text-blue-600">Features</a>
    <a href="#produk" class="block text-gray-800 font-semibold hover:text-blue-600">Gallery</a>
    <a href="#" class="block text-gray-800 font-semibold hover:text-blue-600">Help</a>
    <a href="contactus.php" class="block text-gray-800 font-semibold hover:text-blue-600">Contact us</a>
  </nav>

  <!--ini bagian Hero Section -->
  <section id="home" class="hero flex flex-col-reverse md:flex-row items-center justify-between px-6 md:px-20 py-16 bg-gray-200 mt-20">
    <div class="hero-text max-w-lg text-center mx-auto text-center">
      <h1 class="text-4xl md:text-5xl font-bold text-gray-900">Design & Fashion</h1>
      <p class="text-lg text-gray-600 mt-4">Designer Clothes</p>
      <hr class="my-6 w-97 border border-gray-400 mx-auto md:mx-0">
      <h3 class="flex justify-center items-center mx-auto text-center text-black font-bold px-6 py-2 
      rounded :bg-gray-800 transition"> selamat datang <?= $_SESSION["username"] ?></h3>
      <br>
      <form action="dashboard.php" method="POST">
          <button type="submit" name="logout" class="bg-black text-white font-bold px-6 py-2 rounded hover:bg-gray-800 transition">
            logout
          </button>  
      </form>
    </div>
    <div class="hero-image relative w-full max-w-sm h-auto flex justify-center items-center mt-10 md:mt-0">
      <div class="absolute w-92 h-92 md:w-100 md:h-100 bg-gray-400 rounded-full z-0"></div>
      <img src="aset/gambar1.png" alt="Model" class="relative z-10 w-[160%] max-w-[500px] object-cover drop-shadow-lg -mt-10 md:-mt-16">
    </div>
  </section>

  <!-- ini about  -->
  <section id="abt" class="bg-gray-900 py-20 px-6 md:px-20">
  <div class="max-w-6xl mx-auto flex flex-col md:flex-row items-center md:items-start gap-12">
    <div class="relative w-full max-w-sm">
      <div class="absolute -left-6 top-6 w-full h-full bg-gray-400 z-0"></div>
      <div class="absolute w-92 h-120 md:w-90 md:h-80 bg-gray-300 square-full z-0 drop-shadow-lg -mt-0 md:-mt-0"></div>
      <img src="aset/gambar5.png" alt="Model" class="relative z-10 w-full object-cover">
    </div>
    <div class="flex-1 text-center md:text-left">
      <h2 class="text-3xl font-bold text-gray-100 mb-4">About Ivella.Wear</h2>
      <p class="text-gray-100 text-lg leading-relaxed max-w-xl">
        Ivella.Wear is a custom clothing platform that transforms your outfit ideas into reality.
        Whether you're looking for a unique design or fully personalized apparel, we bring your
        vision to life with professional craftsmanship.
      </p>
    </div>
  </div>
</section>

 <!-- ini feature -->
 <section id="ftr" class="bg-gray-100 py-20 px-6 md:px-10">
  <div class="max-w-6xl mx-auto text-center">
    <h2 class="text-3xl font-bold text-gray-800 mb-12">Why Choose Us</h2>
    
    <div class="grid grid-cols-2 md:grid-cols-2 gap-10">
      <!-- Card 1: Custom Design -->
      <div class="relative bg-stone-700 p-20 rounded-lg shadow-md text-center">
        <div class="absolute -top-5 -left-5 bg-white rounded-full shadow">
        </div>
      <a href="https://wa.me/6281360325181?text=Halo%2C%20saya%20tertarik%20dengan%20produk%20Anda" target="_blank">
        <h3 class="flex justify-center items-center text-center md:text-5xl font-semibold text-gray-100 mb-2">Custom Design</h3>
        <hr class="w-26 border-gray-500 mx-auto mb-4">
        <p class="text-gray-100">Every detail has meaning. Design clothes that truly reflect you.</p>
      </a>
      </div>
      
      <!-- Card 2: Premium Quality -->
      <div class="relative bg-amber-500 p-20 rounded-lg shadow-md text-center">
        <div class="absolute -top-5 -left-5 bg-white rounded-full shadow">
        </div>
        <a href="https://wa.me/6281360325181?text=Halo%2C%20saya%20tertarik%20dengan%20produk%20Anda" target="_blank">
          <h3 class="flex justify-center items-center text-center md:text-5xl font-semibold text-black-100 mb-2">Premium Quality</h3>
          <hr class="w-26 border-gray-500 mx-auto mb-4">
          <p class="text-black-100">Because every detail counts — we choose the best materials for long-term comfort and durability.</p>
        </a>
      </div>
      
    </div>
  </div>
</section>

  <!-- ini Product Section -->
  <section id="produk" class="bg-white py-12">
  <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
    <h2 class="text-2xl font-bold text-gray-800 mb-8 text-center">Produk Kami</h2>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
      <?php while ($row = mysqli_fetch_assoc($result)): 
        $nomorWA = "6281360325181"; 
        // URL Encode untuk pesan otomatis
        $pesan = urlencode("Halo, saya tertarik dengan produk: " . $row['nama_produk']);
      ?>
      <a href="https://wa.me/<?= $nomorWA ?>?text=<?= $pesan ?>" target="_blank" class="block">
        <div class="bg-white rounded-lg shadow-lg overflow-hidden transform transition-transform duration-300 hover:scale-105 hover:shadow-2xl">
          <img src="upload/<?= htmlspecialchars($row['gambar']) ?>" alt="<?= htmlspecialchars($row['nama_produk']) ?>" class="w-full h-48 object-cover">
          <div class="p-4">
            <h3 class="text-lg font-semibold text-gray-900 mb-2"><?= htmlspecialchars($row['nama_produk']) ?></h3>
            <p class="text-sm text-gray-600 mb-2"><?= htmlspecialchars($row['deskripsi']) ?></p>
            <p class="text-base font-bold text-blue-600 mb-2">Rp <?= number_format($row['harga'], 0, ',', '.') ?></p>
          </div>
        </div>
      </a>
      <?php endwhile; ?>
    </div>

  </div>
  </section>



  <!-- ini bagian Footer -->
  <footer class="bg-gray-800 text-white py-8">
    <div class="max-w-4xl mx-auto text-center">
      <h1 class=" text-lg font-semibold">SELAMAT DATANG <?= $_SESSION["username"] ?> DI IVELLA STORE</h1><br>
    
    <div class="flex flex-col md:flex-row justify-between gap-10">
    
    <!-- Logo & Social -->
    <div class="flex flex-col md:flex-row items-center md:items-start gap-6">
      <div class="flex items-center">
        <img src="aset/gambar6.png" alt="logo" class="mb-3 w-30 h-30 md:w-30 md:h-30 object-contain">
      </div>
    <div>
      <p class="mb-3 font-medium">Find us in social media</p>
        <div class="flex flex-wrap justify-center md:justify-start gap-3">
          <a href="#" class="border border-gray-300 p-3 rounded-full hover:bg-gray-100 transition">
            <i class="fab fa-instagram"></i>
          </a>
          <a href="#" class="border border-gray-300 p-3 rounded-full hover:bg-gray-100 transition">
            <i class="fab fa-facebook-f"></i>
          </a>
          <a href="#" class="border border-gray-300 p-3 rounded-full hover:bg-gray-100 transition">
            <i class="fab fa-twitter"></i>
          </a>
          <a href="#" class="border border-gray-300 p-3 rounded-full hover:bg-gray-100 transition">
            <i class="fab fa-linkedin-in"></i>
          </a>
        </div>
      </div>
    </div>

    <!-- Footer Columns -->
    <div class="grid grid-cols-2 md:grid-cols-3 gap-8 text-sm">
      <!-- COMMUNITY -->
      <div>
        <h4 class="font-semibold mb-2 text-left">COMMUNITY</h4>
        <ul class="space-y-1 text-left">
          <li><a href="#" class="hover:underline">Blog</a></li>
          <li><a href="#" class="hover:underline">Community</a></li>
          <li><a href="#" class="hover:underline">Ideas</a></li>
          <li><a href="#" class="hover:underline">Developers</a></li>
        </ul>
      </div>

      <!-- COMPANY -->
      <div>
        <h4 class="font-semibold mb-2 text-left">COMPANY</h4>
        <ul class="space-y-1 text-left">
          <li><a href="#" class="hover:underline">About us</a></li>
          <li><a href="#" class="hover:underline">Team</a></li>
          <li><a href="#" class="hover:underline">Where to Buy</a></li>
          <li><a href="#" class="hover:underline">Resellers</a></li>
          <li><a href="#" class="hover:underline">Influencers</a></li>
          <li><a href="#" class="hover:underline">Affiliates</a></li>
          <li><a href="#" class="hover:underline">Media</a></li>
          <li><a href="#" class="hover:underline">Contacts & Imprint</a></li>
        </ul>
      </div>

      <!-- USEFUL LINKS -->
      <div>
        <h4 class="font-semibold mb-2 text-left">USEFUL LINKS</h4>
        <ul class="space-y-1 text-left">
          <li><a href="#" class="hover:underline">Warranty</a></li>
          <li><a href="#" class="hover:underline">Product Declarations</a></li>
          <li><a href="#" class="hover:underline">Terms of Use</a></li>
          <li><a href="#" class="hover:underline">Privacy Policy</a></li>
          <li><a href="#" class="hover:underline">Cookie Policy</a></li>
          <li><a href="#" class="hover:underline">Cookie Settings</a></li>
        </ul>
      </div>
    </div>
  </div>
  </div>
  </footer>

  <script>
    // Navbar hide on scroll down, show on scroll up
    let lastScrollTop = 0;
    const navbar = document.getElementById('navbar');
    const mobileMenu = document.getElementById('mobile-menu');
    const hamburger = document.getElementById('hamburger');

    window.addEventListener('scroll', () => {
      let scrollTop = window.pageYOffset || document.documentElement.scrollTop;

      if (scrollTop > lastScrollTop) {
        // scroll down → hide navbar
        navbar.style.transform = 'translateY(-100%)';
        mobileMenu.classList.remove('block');
        mobileMenu.classList.add('hidden');
      } else {
        // scroll up → show navbar
        navbar.style.transform = 'translateY(0)';
      }

      lastScrollTop = scrollTop <= 0 ? 0 : scrollTop;
    });

    // Toggle mobile menu on hamburger click
    hamburger.addEventListener('click', () => {
      if (mobileMenu.classList.contains('hidden')) {
        mobileMenu.classList.remove('hidden');
        mobileMenu.classList.add('block');
      } else {
        mobileMenu.classList.remove('block');
        mobileMenu.classList.add('hidden');
      }
    });

    // Optional: Close mobile menu when clicking outside
    window.addEventListener('click', (e) => {
      if (!hamburger.contains(e.target) && !mobileMenu.contains(e.target)) {
        mobileMenu.classList.remove('block');
        mobileMenu.classList.add('hidden');
      }
    });
  </script>

</body>
</html>
    