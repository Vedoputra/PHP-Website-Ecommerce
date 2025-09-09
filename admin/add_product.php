<?php

session_start();
include "../config/db.php";

if(!isset($_SESSION['role'])||$_SESSION['role'] != 'admin'){
    header("location: ../auth/login.php");
    exit;
}

if(isset($_POST['save'])){
    $name=$_POST['name'];
    $price=$_POST['price'];
    $desc=$_POST['description'];
    $stock=$_POST['stock'];

    $img=$_FILES['image']['name'];
    $tmp=$_FILES['image']['tmp_name'];
    move_uploaded_file($tmp, "../uploads/". $img);

    $query = ($conn. "INSERT INTO FROM products (name, description, price, stock, image)
                VALUES ($username, $description, $price, $stock, $img)");
    if(mysqli_query($conn,$query)){
        header("location: products.php");
    }else{
        echo "eror gagal" . mysqli_error($conn);
    }
}
?>


<h2>Tambah Product</h2>
<form method="POST" enctype="multipart/form-data">
    Nama:<input type="text" name="name" required><br>
    Harga: <input type="number" name="price" required><br>
    Stock: <input type="number" name="stock" required><br>
    Deskripsi: <textarea name="description" required></textarea><br>
    Gambar: <input type="file" name="image" required><br>
    <button type="submit" name="save">Simpan</button>
</form>