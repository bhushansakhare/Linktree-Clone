<?php
session_start();
include "../config/db.php";
if(!isset($_SESSION['user_id'])) exit;

$user_id = $_SESSION['user_id'];

$title = $_POST['title'];
$desc  = $_POST['description'];
$type  = $_POST['type'];
$link  = $_POST['action_link'];
$btn   = $_POST['button_text'] ?: 'View';

/* IMAGE UPLOAD */
$imgName = '';
if(!empty($_FILES['image']['name'])){
    $ext = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
    $imgName = time()."_".$user_id.".".$ext;
    move_uploaded_file(
        $_FILES['image']['tmp_name'],
        "../uploads/promotions/".$imgName
    );
}

mysqli_query($conn,"
INSERT INTO user_promotions
(user_id,title,description,image,action_link,button_text,type)
VALUES
('$user_id','$title','$desc','$imgName','$link','$btn','$type')
");

header("Location: dashboard.php");
exit;
