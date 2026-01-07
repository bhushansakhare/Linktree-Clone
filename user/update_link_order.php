<?php
session_start();
include "../config/db.php";

$data = json_decode(file_get_contents("php://input"), true);

foreach ($data as $item) {
    $id = (int)$item['id'];
    $pos = (int)$item['position'];

    mysqli_query($conn,
        "UPDATE user_links SET position='$pos' WHERE id='$id'"
    );
}

echo "success";
