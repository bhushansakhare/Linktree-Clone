<?php
session_start();
include "../config/db.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$display_name = $_POST['display_name'];
$bio = $_POST['bio'];

$profile_image = "";
$cover_image   = "";

/* ===== PROFILE IMAGE ===== */
if (!empty($_FILES['profile_image']['name'])) {
    $profile_image = time() . "_" . basename($_FILES['profile_image']['name']);
    move_uploaded_file(
        $_FILES['profile_image']['tmp_name'],
        "../uploads/" . $profile_image
    );
}

/* ===== COVER IMAGE ===== */
if (!empty($_FILES['cover_image']['name'])) {
    $cover_image = time() . "_cover_" . basename($_FILES['cover_image']['name']);
    move_uploaded_file(
        $_FILES['cover_image']['tmp_name'],
        "../uploads/" . $cover_image
    );
}

/* ===== CHECK PROFILE ===== */
$check = mysqli_query($conn,
    "SELECT id FROM user_profiles WHERE user_id='$user_id'"
);

if (mysqli_num_rows($check) > 0) {

    // UPDATE (safe)
    mysqli_query($conn,
        "UPDATE user_profiles SET
        display_name='$display_name',
        bio='$bio',
        profile_image = IF('$profile_image'='', profile_image, '$profile_image'),
        cover_image   = IF('$cover_image'='', cover_image, '$cover_image')
        WHERE user_id='$user_id'"
    );

} else {

    // INSERT
    mysqli_query($conn,
        "INSERT INTO user_profiles
        (user_id, display_name, bio, profile_image, cover_image)
        VALUES
        ('$user_id', '$display_name', '$bio', '$profile_image', '$cover_image')"
    );
}

header("Location: dashboard.php");
exit;
