<?php
session_start();
if (!isset($_SESSION['admin_id'])) exit;

include "../../config/db.php";

$id = (int)$_GET['id'];

// delete user links
mysqli_query($conn,"DELETE FROM user_links WHERE user_id='$id'");

// delete profile
mysqli_query($conn,"DELETE FROM user_profiles WHERE user_id='$id'");

// delete user
mysqli_query($conn,"DELETE FROM users WHERE id='$id'");
