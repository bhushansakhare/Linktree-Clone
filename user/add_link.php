<?php
session_start();
include "../config/db.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$title   = $_POST['title'];
$url     = $_POST['url'];
$icon    = $_POST['icon'];   // ⭐ NEW

// get next position
$getPos = mysqli_query($conn,
    "SELECT MAX(position) AS pos FROM user_links WHERE user_id='$user_id'"
);

$row = mysqli_fetch_assoc($getPos);
$position = ($row['pos'] ?? 0) + 1;

mysqli_query($conn,
    "INSERT INTO user_links
    (user_id, title, url, icon, position)
    VALUES
    ('$user_id', '$title', '$url', '$icon', '$position')"
);

header("Location: dashboard.php");
exit;
