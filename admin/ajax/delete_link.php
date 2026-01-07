<?php
include "../../config/db.php";

$id = intval($_POST['id']);
mysqli_query($conn,"DELETE FROM user_links WHERE id='$id'");
echo "deleted";
