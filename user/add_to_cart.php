<?php

session_start();
include "../config/db.php";

if(!isset($_SESSION['role']) || $_SESSION['role'] != 'user'){
    header("location: ../auth/login.php");
}

$user_id= $_SESSION['user_id'];
$product_id= $_SESSION['product_id'];

$check = mysqli_query($conn, "SELECT * FROM cart where user_id='$user_id', AND product_id='$product_id'");
if(mysqli_num_rows($check)> 0){
    mysqli_query($conn, "UPDATE cart SET quantity = quantity + 1 
    WHERE user_id='$user_id' AND product_id='$product_id'");
}else {
    mysqli_query($conn, "INSERT INTO cart (user_id, product_id, quantity) 
    VALUES ('$user_id','$product_id', 1 )");
}

header("location: cart.php");
?>