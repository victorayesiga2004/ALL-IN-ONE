<?php
include "db.php";

$result = mysqli_query($conn, "SELECT * FROM products");

if (!$result) {
    die("Query failed: " . mysqli_error($conn));
}

echo "Database working perfectly!";
?>