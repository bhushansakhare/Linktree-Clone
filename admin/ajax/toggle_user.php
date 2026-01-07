<?php
session_start();
header('Content-Type: application/json');

if (!isset($_SESSION['admin_id'])) {
    echo json_encode([
        'status' => 'error',
        'message' => 'Unauthorized'
    ]);
    exit;
}

include "../../config/db.php";

if (!isset($_POST['id'])) {
    echo json_encode([
        'status' => 'error',
        'message' => 'User ID missing'
    ]);
    exit;
}

$id = (int)$_POST['id'];

$q = mysqli_query($conn, "
    UPDATE users
    SET status = IF(status=1,0,1)
    WHERE id = '$id'
");

if ($q) {
    echo json_encode([
        'status' => 'success'
    ]);
} else {
    echo json_encode([
        'status' => 'error',
        'message' => mysqli_error($conn)
    ]);
}
