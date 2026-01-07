<?php
session_start();
include "../config/db.php";

if (!isset($_SESSION['user_id'])) exit;

$id = (int)$_POST['id'];

mysqli_query($conn,
    "UPDATE user_links
     SET is_active = IF(is_active=1,0,1)
     WHERE id='$id' AND user_id='{$_SESSION['user_id']}'"
);

$res = mysqli_query($conn,"SELECT is_active FROM user_links WHERE id='$id'");
$row = mysqli_fetch_assoc($res);

echo $row['is_active'];
