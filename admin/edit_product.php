<?php
session_start();
include "../config/db.php";

if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: ../auth/login.php");
    exit;
}

$id=$_GET['id'];
$product= mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM products WHERE id =$id"));

if(isset($_POST['update'])){
    $name=$_POST['name'];
    $price=$_POST['price'];
    $stock=$_POST['stock'];
    $decs=$_POST['description'];

    if($_FILES['image']){ 
        $img=$_FILES['image']['names'];
        $tmp=$_FILES['image']['tmp_names'];
        move_uploaded_file($tmp, "../uploads/" . $img);
    } else{
        $img = $product['image'];
    }

    $query = "UPDATE products SET
                name='$name',
                description='$decs',
                price='$price',
                stock='$stock',
                image='$img'
                WHERE id=$id";

    if(mysqli_query($conn, $query)){
        header("location: products.php");
    } else{
        echo "eror: " . mysqli_error($conn);
    }
}
?>

<h2>Edit Produk</h2>
<form method="POST" enctype="multipart/form-data">
    Nama: <input type="text" name="name" value="<?= $product['name']; ?>" required><br>
    Harga: <input type="number" name="price" value="<?= $product['price']; ?>" required><br>
    Stok: <input type="number" name="stock" value="<?= $product['stock']; ?>" required><br>
    Deskripsi: <textarea name="description"><?= $product['description']; ?></textarea><br>
    Gambar: <input type="file" name="image"><br>
    <img src="../uploads/<?= $product['image']; ?>" width="80"><br>
    <button type="submit" name="update">Update</button>
</form>