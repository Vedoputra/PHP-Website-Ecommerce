<?php

include "../config/db.php";

if(isset($_POST['register'])){
    $username = $_POST['username'];
    $password = $_POST['password'];
    $role = "user";

    $hassedpassword = password_hash($password, PASSWORD_DEFAULT);

    $check = mysqli_query($conn, "SELECT * FROM users WHERE username = '$username'");
    if(mysqli_num_rows($check)> 0){
        echo "username sudah dipakai";
    } else {
        $query = mysqli_query($conn, "INSERT INTO users(username, password, role) 
        VALUES ('$username', '$hassedpassword', '$role')");
    }

    if($query){
        echo "Registrasi Berhasil <a href='login.php'>Login Sekarang</a>";
    } else {
        echo "gagal registrasi" . mysqli_error($conn);
    }
}


?>

<h2>REGISTRASI USER</h2>
<form method="POST">
    <input type="text" name="username" placeholder="username">
    <input type="text" name="password" placeholder="password">
    <button type="submit" name="register">Registrasi</button>
</form>