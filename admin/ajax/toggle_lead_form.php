<?php
session_start();
include "../../config/db.php";

if(!isset($_SESSION['user_id'])){
    exit;
}

$user_id = $_SESSION['user_id'];
$status = $_POST['status'] == 'true' ? 1 : 0;

mysqli_query($conn,"
    UPDATE user_profiles
    SET lead_form_enabled='$status'
    WHERE user_id='$user_id'
");
