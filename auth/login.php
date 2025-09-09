<?php

session_start();
include "../config/db.php";

if(isset($_POST['login'])){
    $username = $_POST['username'];
    $password = $_POST['password'];

    $query = mysqli_query($conn, "SELECT * FROM users WHERE username='$username'");
    $user = mysqli_fetch_assoc($query);

    if ($user && password_verify($password, $user['password'])){
        $_SESSION['user_id']= $user['id'];
        $_SESSION['username']= $user['username'];
        $_SESSION['role']= $user['role'];

        if($user['role'] == 'admin'){
            header("location: ../admin/index.php");
        } else {
            header("location: ../user/index.php");
        }
    }
else{
    echo "password dan akun salah";
}
}
?>



<form method="POST">
    <input type="text" placeholder="username" name="username" required><br>
    <input type="text" placeholder="password" name="password" required><br>
    <button type="submit" name="login">LOGIN</button>
</form>