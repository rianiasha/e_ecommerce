<?php
session_start();

// Simulasi database user dengan array (ganti dengan database nyata nanti)
$users = [
    'user1' => '123', // username => password
];

// Handle logout
if (isset($_GET['action']) && $_GET['action'] === 'logout') {
    session_destroy();
    header('Location: index.php');
    exit;
}

// Handle login
$loginError = '';
if (isset($_POST['login'])) {
    $username = trim($_POST['login-username']);
    $password = $_POST['login-password'];

    if (!$username || !$password) {
        $loginError = "Silakan isi username dan password.";
    } elseif (!isset($users[$username]) || $users[$username] !== $password) {
        $loginError = "Username atau password salah.";
    } else {
        $_SESSION['username'] = $username;
        header('Location: index.php');
        exit;
    }
}

// Handle register
$registerError = '';
if (isset($_POST['register'])) {
    $regUsername = trim($_POST['register-username']);
    $regPassword = $_POST['register-password'];

    if (!$regUsername || !$regPassword) {
        $registerError = "Silakan isi username dan password.";
    } elseif (isset($users[$regUsername])) {
        $registerError = "Username sudah terdaftar.";
    } else {
        // Di sini kamu harus simpan user baru ke database
        // Karena ini contoh sederhana, kita simpan di session sebagai simulasi
        $_SESSION['users'][$regUsername] = $regPassword;
        $_SESSION['username'] = $regUsername;
        header('Location: index.php');
        exit;
    }
}

// Cek apakah user sudah login
$isLoggedIn = isset($_SESSION['username']);
$username = $_SESSION['username'] ?? '';

?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <title>Aplikasi E-Commerce</title>
  <link rel="stylesheet" href="style.css" />
</head>
<body>
  <div class="container">

    <?php if (!$isLoggedIn): ?>
      <!-- Login Section -->
      <?php if (!isset($_POST['register'])): ?>
      <div id="login-section">
        <h1>Login</h1>
        <form method="post" action="">
          <input type="text" name="login-username" placeholder="Username" value="<?= htmlspecialchars($_POST['login-username'] ?? '') ?>" />
          <input type="password" name="login-password" placeholder="Password" />
          <button type="submit" name="login">Login</button>
        </form>
        <p id="login-error" class="error"><?= $loginError ?></p>
        <p>Belum punya akun? <a href="?register=1">Daftar</a></p>
      </div>
      <?php endif; ?>

      <!-- Register Section -->
      <?php if (isset($_GET['register']) || isset($_POST['register'])): ?>
      <div id="register-section">
        <h1>Register</h1>
        <form method="post" action="">
          <input type="text" name="register-username" placeholder="Username Baru" value="<?= htmlspecialchars($_POST['register-username'] ?? '') ?>" />
          <input type="password" name="register-password" placeholder="Password Baru" />
          <button type="submit" name="register">Daftar</button>
        </form>
        <p id="register-error" class="error"><?= $registerError ?></p>
        <p>Sudah punya akun? <a href="index.php">Login</a></p>
      </div>
      <?php endif; ?>

    <?php else: ?>
      <!-- Shop Section -->
      <div id="shop-section">
        <h1>Selamat Datang, <?= htmlspecialchars($username) ?>!</h1>
        <p><a href="index.php?action=logout">Logout</a></p>

        <div class="product-list" id="product-list">
          <!-- Produk bisa di-generate pakai PHP atau JavaScript -->
          <p>Daftar produk akan muncul di sini...</p>
        </div>

        <h2>Keranjang</h2>
        <div id="cart" class="cart">
          <!-- Keranjang kosong untuk contoh -->
          <p>Keranjang kosong.</p>
        </div>

        <button onclick="alert('Fitur checkout belum dibuat!')">Checkout</button>
      </div>
    <?php endif; ?>

  </div>
</body>
</html>
