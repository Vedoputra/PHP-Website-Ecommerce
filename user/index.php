<?php
session_start();
include "../config/db.php";

if(!isset($_SESSION['role'])|| $_SESSION['role'] !='user'){
    header("location: ../auth/login.php");
    exit;
}

$result = mysqli_query($conn, "SELECT * FROM products");
?>

<h2>KATALOG PRODUK</h2>
<a href="../logout.php">LOG OUT</a>

<div style="display: flex; flex-wrap:wrap; gap: 20px;">
    <?php while($row = mysqli_fetch_assoc($result)):?>
    <div style="border: 1px solid #ccc; padding: 10px; width: 200px; text-align:center; ">
        <img src="../uploads/ <?= $row['image'];?>" width="150"><br>
        <h3><?=$row['name']; ?></h3>
        <p><?=$row['description'] ?></p>
        <p><b>Rp <?=number_format($row['price']); ?></b></p>
        <p>Stock: <?=$row['stock'] ?></p>
        <a href="add_to_cart.php?id=<?=$row['id']; ?>"?>>Tambah ke Keranjang</a>
    </div>
    <?php endwhile; ?>
</div>