<?php
include "../config/db.php";

$id = intval($_GET['id']);
mysqli_query($conn,"UPDATE leads SET is_spam=1 WHERE id=$id");

header("Location: leads.php");
