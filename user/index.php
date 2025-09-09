<?php
session_start();
include '../config/db.php';

if (!isset($_SESSION['username'])) {
    header("Location: ../auth/login.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard User</title>
    <style>
        body { font-family: Arial, sans-serif; }
        .container { width: 80%; margin: auto; padding: 20px; }
        a { display: block; margin: 10px 0; text-decoration: none; color: blue; }
    </style>
</head>
<body>
<div class="container">
    <h1>Selamat datang, <?php echo $_SESSION['username']; ?>!</h1>
    <a href="catalog.php">Lihat Katalog Produk</a>
    <a href="cart.php">Keranjang Belanja</a>
    <a href="../logout.php">Logout</a>
</div>
</body>
</html>
