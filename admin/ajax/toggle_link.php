<?php
include "../../config/db.php";

$id = intval($_POST['id']);

mysqli_query($conn, "
    UPDATE user_links
    SET is_active = IF(is_active=1,0,1)
    WHERE id='$id'
");

echo "success";
