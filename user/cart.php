<?php

session_start();
include "../config/db.php";

if(!isset($_SESSION['role']) || $_SESSION['role'] != 'user'){
    header("location: ../auth/login.php");
    exit;
}

$user_id= $_SESSION['user_id'];
$result= mysqli_query($conn, "SELECT cart.*, products.name, products.price, products.image
                        from cart JOIN products ON cart.product_id = products.id 
                        WHERE cart.user_id='$user_id'");

?>

<h2>Keranjang Belanja</h2>
<a href="katalog.php">Kembali ke Katalog</a>
<hr>

<table border="1" cellpadding="10" cellspacing="0">
    <tr>
        <th>Gambar</th>
        <th>Nama Produk</th>
        <th>Harga</th>
        <th>Jumlah</th>
        <th>SubTotall</th>
        <th>Aksi</th>
    </tr>

    <?php
    $total = 0;
    while($row=mysqli_fetch_assoc($result)):
        $subtotal = $row['price'] * $row['quantity'];
        $total += $subtotal;
    ?>

    <tr>
        <td><img src="../uploads/<?= $row['image'];?>" width="60"></td>
        <td><?=$row['name'];?></td>
        <td>Rp <?= number_format($row['price']); ?></td>
        <td><?=$row['quantity']; ?></td>
        <td>Rp <?=number_format($subtotal); ?></td>
        <td><a href="remove_from_cart.php?id=<?= $row['id'];?>">Hapus</a></td>
    </tr>

    <?php endwhile; ?>
    <tr>
        <td colspan="4"><b>Total</b></td>
        <td colspan="2"><b>Rp <?=number_format($total); ?></b></td>
    </tr>
</table>


<a href="checkout.php"> Checkout</a>