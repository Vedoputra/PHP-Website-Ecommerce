<?php

$host = "localhost";
$user = "root";
$password = "";
$db= "mini_ecommerce";

$conn = mysqli_connect($host,$user, $password, $db);

if(!$conn){
    die("eror". mysqli_connect_error());
}
?>