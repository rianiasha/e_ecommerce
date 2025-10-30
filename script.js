const products = [
  { id: 1, name: "Produk A", price: 100000, image: "https://via.placeholder.com/150?text=Produk+A" },
  { id: 2, name: "Produk B", price: 150000, image: "https://via.placeholder.com/150?text=Produk+B" },
  { id: 3, name: "Produk C", price: 200000, image: "https://via.placeholder.com/150?text=Produk+C" }
];

let cart = [];

function showRegister() {
  document.getElementById("login-section").classList.add("hidden");
  document.getElementById("register-section").classList.remove("hidden");
}

function showLogin() {
  document.getElementById("register-section").classList.add("hidden");
  document.getElementById("login-section").classList.remove("hidden");
}

function register() {
  const user = document.getElementById("register-username").value.trim();
  const pass = document.getElementById("register-password").value.trim();
  const error = document.getElementById("register-error");

  if (!user || !pass) {
    error.textContent = "Username dan password tidak boleh kosong.";
    return;
  }

  if (localStorage.getItem(`user_${user}`)) {
    error.textContent = "Username sudah digunakan.";
    return;
  }

  localStorage.setItem(`user_${user}`, pass);
  error.textContent = "Registrasi berhasil! Silakan login.";
  showLogin();
}

function login() {
  const user = document.getElementById("login-username").value.trim();
  const pass = document.getElementById("login-password").value.trim();
  const error = document.getElementById("login-error");

  const storedPass = localStorage.getItem(`user_${user}`);

  if (storedPass && storedPass === pass) {
    document.getElementById("login-section").classList.add("hidden");
    document.getElementById("shop-section").classList.remove("hidden");
    error.textContent = "";
    loadProducts();
    updateCart();
  } else {
    error.textContent = "Username atau password salah!";
  }
}

function loadProducts() {
  const list = document.getElementById("product-list");
  list.innerHTML = "";

  products.forEach(p => {
    const div = document.createElement("div");
    div.className = "product";
    div.innerHTML = `
      <img src="${p.image}" alt="${p.name}">
      <h3>${p.name}</h3>
      <p>Rp ${p.price.toLocaleString()}</p>
      <button onclick="addToCart(${p.id})">Tambah</button>
    `;
    list.appendChild(div);
  });
}

function addToCart(id) {
  const product = products.find(p => p.id === id);
  if (product) {
    cart.push(product);
    updateCart();
  }
}

function updateCart() {
  const cartEl = document.getElementById("cart");
  cartEl.innerHTML = "";

  if (cart.length === 0) {
    cartEl.innerHTML = "<p>Keranjang kosong.</p>";
    return;
  }

  let total = 0;
  cart.forEach(item => {
    total += item.price;
    cartEl.innerHTML += `<p>${item.name} - Rp ${item.price.toLocaleString()}</p>`;
  });

  cartEl.innerHTML += `<hr><strong>Total: Rp ${total.toLocaleString()}</strong>`;
}

function checkout() {
  if (cart.length === 0) {
    alert("Keranjang kosong. Tambahkan produk terlebih dahulu.");
    return;
  }
  cart = [];
  updateCart();
  document.getElementById("shop-section").classList.add("hidden");
  document.getElementById("thankyou-section").classList.remove("hidden");
}

function goBack() {
  document.getElementById("thankyou-section").classList.add("hidden");
  document.getElementById("login-section").classList.remove("hidden");
  document.getElementById("login-username").value = "";
  document.getElementById("login-password").value = "";
}
