<?php
$conn = mysqli_connect("localhost", "root", "", "linktree_db");

if (!$conn) {
    die("Database connection failed");
}
