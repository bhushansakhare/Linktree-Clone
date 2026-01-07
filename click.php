<?php
include "config/db.php";

if (!isset($_GET['id'])) {
    die("Invalid link");
}

$link_id = (int) $_GET['id'];

/* ===== GET LINK ===== */
$res = mysqli_query($conn, "SELECT url FROM user_links WHERE id='$link_id'");

if (mysqli_num_rows($res) == 0) {
    die("Link not found");
}

$link = mysqli_fetch_assoc($res);

/* ===== UPDATE CLICK DATA ===== */
mysqli_query($conn, "
    UPDATE user_links
    SET click_count = click_count + 1,
        last_clicked = NOW()
    WHERE id = '$link_id'
");

/* ===== REDIRECT ===== */
header("Location: " . $link['url']);
exit;
