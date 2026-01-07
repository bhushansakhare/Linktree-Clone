<?php
session_start();

// Fix include path
include "../../config/db.php";

if(!isset($_SESSION['user_id'])){
    echo "Unauthorized";
    exit;
}

$user_id = $_SESSION['user_id'];
$id = intval($_POST['id'] ?? 0);

if($id <= 0){
    echo "Invalid ID";
    exit;
}

/* ===== GET IMAGE ===== */
$res = mysqli_query($conn,"
    SELECT image
    FROM user_promotions
    WHERE id='$id' AND user_id='$user_id'
");

if(mysqli_num_rows($res)==0){
    echo "Promotion not found";
    exit;
}

$row = mysqli_fetch_assoc($res);

/* ===== DELETE IMAGE FILE ===== */
$path = "../../uploads/promotions/".$row['image'];
if(file_exists($path)){
    if(!unlink($path)){
        echo "Failed to delete image file";
        exit;
    }
}

/* ===== DELETE ROW ===== */
if(mysqli_query($conn,"
    DELETE FROM user_promotions
    WHERE id='$id' AND user_id='$user_id'
")){
    echo "OK";
} else {
    echo "Database error";
}
