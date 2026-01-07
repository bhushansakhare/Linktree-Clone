<?php
include "config/db.php";

if($_SERVER['REQUEST_METHOD'] !== 'POST'){
    die("Invalid Request");
}

$user_id = (int)$_POST['user_id'];
$name = mysqli_real_escape_string($conn,$_POST['name']);
$email = mysqli_real_escape_string($conn,$_POST['email']);
$phone = mysqli_real_escape_string($conn,$_POST['phone']);
$message = mysqli_real_escape_string($conn,$_POST['message']);
$ip = $_SERVER['REMOTE_ADDR'];

mysqli_query($conn,"
    INSERT INTO leads (user_id,name,email,phone,message,ip_address)
    VALUES ('$user_id','$name','$email','$phone','$message','$ip')
");

header("Location: ".$_SERVER['HTTP_REFERER']."?sent=1");
exit;
