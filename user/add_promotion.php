<?php
session_start();
include "../config/db.php";
if(!isset($_SESSION['user_id'])) exit;

$user_id = $_SESSION['user_id'];
?>

<h3>Add Promotion</h3>

<form action="save_promotion.php" method="post" enctype="multipart/form-data">

    <input type="text" name="title" placeholder="Product / Video Title" required>

    <textarea name="description" placeholder="Short description"></textarea>

    <select name="type">
        <option value="product">Product</option>
        <option value="video">Video</option>
        <option value="service">Service</option>
        <option value="offer">Offer</option>
    </select>

    <input type="file" name="image" accept="image/*" required>

    <input type="url" name="action_link" placeholder="Action Link (YouTube / Buy / Website)">

    <input type="text" name="button_text" placeholder="Button Text (Buy Now / Watch / Visit)">

    <button>Add Promotion</button>
</form>
