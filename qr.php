<?php
include "config/db.php";
include "config/base_url.php";

if(!isset($_GET['u'])){
    die("Invalid QR");
}

$username = mysqli_real_escape_string($conn, $_GET['u']);

$res = mysqli_query($conn,
    "SELECT id, username FROM users WHERE username='$username'"
);

if(mysqli_num_rows($res) == 0){
    die("User not found");
}

$user = mysqli_fetch_assoc($res);

/* ===== LOG SCAN ===== */
$ip = $_SERVER['REMOTE_ADDR'] ?? '';
$ua = $_SERVER['HTTP_USER_AGENT'] ?? '';

mysqli_query($conn, "
    INSERT INTO qr_scans (user_id, scanned_url, ip_address, user_agent)
    VALUES (
        '{$user['id']}',
        '@{$user['username']}',
        '$ip',
        '$ua'
    )
");

/* ===== REDIRECT ===== */
header("Location: ".BASE_URL.'/@'.$user['username']);
exit;
