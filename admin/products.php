<?php

session_start();
include "../config/db.php";

if(!isset($_SESSION['role'])||$_SESSION['role'] != 'admin'){
    header("location: ../auth/login.php");
    exit;
}

$result = mysqli_query($conn, "SELECT * FROM products");
?>

<h2>DAFTAR PRODUCT</h2>
<a href="add_product.php">Tambah Product</a>

<table border="1" cellpadding="10" cellspacing="0">
    <tr>
        <th>ID</th>
        <th>NAMA</th>
        <th>HARGA</th>
        <th>STOK</th>
        <th>GAMBAR</th>
        <th>AKSI</th>
    </tr>
    <?php while($row = mysqli_fetch_assoc($result)):
    ?>

    <tr>
        <td><?= $row['id'];?></td>
        <td><?= $row['name'];?></td>
        <td><? number_format($row["price"]); ?></td>
        <td><?=$row['stock']; ?></td>
        <td><img src="../uploads/<?= $row['image']; ?>" width="60"></td>
        <td>
            <a href="edit_product.php?id=<?= $row['id'];?>">Edit Product</a>
            <a href="delete_product.php?id=<?= $row['id']?>" onclick="return confirm('yakin hapus?')">Delete</a>
        </td>
    </tr>
    <?php endwhile;?>
</table>

