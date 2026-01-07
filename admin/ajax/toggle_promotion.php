<?php
session_start();
include "../../config/db.php";

if(!isset($_SESSION['user_id'])){
    exit;
}

$user_id = $_SESSION['user_id'];
$id = intval($_POST['id'] ?? 0);

/* ===== GET CURRENT STATUS ===== */
$res = mysqli_query($conn,"
    SELECT is_active
    FROM user_promotions
    WHERE id='$id' AND user_id='$user_id'
");

if(mysqli_num_rows($res)==0){
    exit;
}

$row = mysqli_fetch_assoc($res);
$new = $row['is_active'] ? 0 : 1;

/* ===== UPDATE STATUS ===== */
mysqli_query($conn,"
    UPDATE user_promotions
    SET is_active='$new'
    WHERE id='$id' AND user_id='$user_id'
");

/* ===== RETURN NEW STATUS ===== */
echo $new;
