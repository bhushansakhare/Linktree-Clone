<?php
session_start();
include "../../config/db.php";

if(!isset($_SESSION['user_id'])) exit;
$user_id = $_SESSION['user_id'];

$id = intval($_POST['id'] ?? 0);
$title = $_POST['title'] ?? '';
$description = $_POST['description'] ?? '';
$action_link = $_POST['action_link'] ?? '';

if($id <= 0 || empty($title)){
    echo "Invalid data";
    exit;
}

// ===== Handle Image Upload =====
$image_sql = '';
if(isset($_FILES['image']) && $_FILES['image']['tmp_name']){
    $uploadDir = "../uploads/promotions/";
    $filename = time() . "_" . basename($_FILES['image']['name']);
    $targetFile = $uploadDir . $filename;

    if(move_uploaded_file($_FILES['image']['tmp_name'], $targetFile)){
        // Delete old image
        $resOld = mysqli_query($conn, "SELECT image FROM user_promotions WHERE id='$id' AND user_id='$user_id'");
        if($resOld && mysqli_num_rows($resOld)){
            $rowOld = mysqli_fetch_assoc($resOld);
            $oldPath = $uploadDir . $rowOld['image'];
            if(file_exists($oldPath)) unlink($oldPath);
        }
        $image_sql = ", image='" . mysqli_real_escape_string($conn, $filename) . "'";
    }
}

// ===== Update DB =====
$res = mysqli_query($conn, "
    UPDATE user_promotions
    SET title='".mysqli_real_escape_string($conn,$title)."',
        description='".mysqli_real_escape_string($conn,$description)."',
        action_link='".mysqli_real_escape_string($conn,$action_link)."'
        $image_sql
    WHERE id='$id' AND user_id='$user_id'
");

if($res){
    echo "OK";
} else {
    echo "DB Error: ".mysqli_error($conn);
}
?>
