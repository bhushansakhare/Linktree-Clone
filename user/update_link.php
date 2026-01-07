<?php
session_start();
include "../config/db.php";

$id    = $_POST['id'];
$title = $_POST['title'];
$url   = $_POST['url'];
$icon  = $_POST['icon'];

mysqli_query($conn,"
    UPDATE user_links 
    SET title='$title', url='$url', icon='$icon'
    WHERE id='$id'
");
