<?php
session_start();
include "../config/db.php";

$id = $_POST['id'];
mysqli_query($conn,"DELETE FROM user_links WHERE id='$id'");
