<?php
session_start();
include '../config/db.php';

// pastikan hanya admin yang bisa masuk
if ($_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit;
}

// Hitung jumlah produk
$result_products = mysqli_query($conn, "SELECT COUNT(*) AS total FROM products") or die(mysqli_error($conn));
$row_products = mysqli_fetch_assoc($result_products);
$total_products = $row_products['total'] ?? 0;

// Hitung jumlah user (cek apakah tabel punya kolom role)
$result_check = mysqli_query($conn, "SHOW COLUMNS FROM users LIKE 'role'");
if (mysqli_num_rows($result_check) > 0) {
    // kalau ada kolom role
    $result_users = mysqli_query($conn, "SELECT COUNT(*) AS total FROM users WHERE role='user'") or die(mysqli_error($conn));
} else {
    // kalau tidak ada kolom role
    $result_users = mysqli_query($conn, "SELECT COUNT(*) AS total FROM users") or die(mysqli_error($conn));
}
$row_users = mysqli_fetch_assoc($result_users);
$total_users = $row_users['total'] ?? 0;
?>
<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard</title>
</head>
<body>
    <h1>Dashboard Admin</h1>
    <div>
        <h3>Total Produk: <?php echo $total_products; ?></h3>
        <a href="products.php">Kelola Produk</a>
    </div>
    <div>
        <h3>Total User: <?php echo $total_users; ?></h3>
    </div>
    <div>
        <a href="../logout.php">Logout</a>
    </div>
</body>
</html>
