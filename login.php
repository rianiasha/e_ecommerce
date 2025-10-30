<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Login E-Commerce</title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet" />
  <link rel="stylesheet" href="style.css" />
</head>
<body>
  <div class="container">
    <h2>Login</h2>
    <input type="text" id="username" placeholder="Username" autofocus />
    <input type="password" id="password" placeholder="Password" />
    <button type="button" onclick="login()">Masuk</button>
    <p class="error" id="loginError"></p>
  </div>

  <script>
    function login() {
      const username = document.getElementById('username').value.trim();
      const password = document.getElementById('password').value;
      const error = document.getElementById('loginError');

      // Bersihkan pesan error sebelumnya
      error.textContent = "";

      if (!username || !password) {
        error.textContent = "Silakan isi username dan password.";
        return;
      }
      if (password !== "123") {
        error.textContent = "Password salah. Gunakan '123'.";
        return;
      }

      // Simpan info login di sessionStorage
      sessionStorage.setItem('username', username);

      // Redirect ke halaman shop
      window.location.href = "shop.html";
    }
  </script>
</body>
</html>
