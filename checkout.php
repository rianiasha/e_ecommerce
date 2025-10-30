<?php
session_start();
include 'db.php';

if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit;
}

if (empty($_SESSION['cart'])) {
    echo "Keranjang kosong. <a href='index.php'>Belanja dulu</a>";
    exit;
}

$total = 0;
foreach ($_SESSION['cart'] as $item) {
    $total += $item['price'] * $item['quantity'];
}

// Simulasi: simpan transaksi ke database jika perlu (tidak dibuat di sini)
$_SESSION['cart'] = []; // Kosongkan keranjang

echo "<h2>Checkout Berhasil</h2>";
echo "<p>Terima kasih, " . htmlspecialchars($_SESSION['user']['name']) . "!</p>";
echo "<p>Total pembayaran: Rp " . number_format($total, 0, ',', '.') . "</p>";
echo "<a href='index.php'>Kembali ke Toko</a>";
