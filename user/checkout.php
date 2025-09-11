<?php

include "../config/db.php";
session_start();

if(!isset($_SESSION['role']) || $_SESSION['role'] != 'user'){
    header("location: ../auth/login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

$result =mysqli_query($conn, "SELECT cart.*, products.price FROM cart JOIN products
                         ON cart.product_id = products.id WHERE cart.user_id = '$user_id'");

$total = 0;

while($row = mysqli_fetch_assoc($result)){
    $total += $row['price'] * $row['quantity'];
}


mysqli_query($conn, "INSERT INTO orders (user_id, total, status, created_at)
                        VALUES ('$user_id', '$total', 'pending', NOW())");

$order_id = mysqli_insert_id($conn);

$result = mysqli_query($conn, "SELECT cart.*, products.price FROM cart
                                JOIN products on cart.product_id = products.id WHERE cart.user_id = '$user_id'");


while($row = mysqli_fetch_assoc($result)){
    $product_id = $row['product_id'];
    $quantity = $row['quantity'];
    $price = $row['price'];
    mysqli_query($conn, "INSERT INTO order_items (order_id,product_id, quantity, price) VALUES
                            ('$order_id', '$product_id', '$quantity', '$price')");
}

mysqli_query($conn, "DELETE FROM  cart WHERE user_id = '$user_id'");


echo "Checkout berhasil! Pesanan kamu sudah masuk dengan status <b>pending</b>.";

echo "<br><a href='katalog.php'>Kembali ke katalog</a>";

?>