<?php
session_start();
include "../db.php";

/* CHECK LOGIN */
if(!isset($_SESSION['employee'])){
    header("Location: ../login.php");
    exit();
}

if(isset($_POST['product_id']) && isset($_POST['added_stock'])){

    $product_id = intval($_POST['product_id']);
    $added_stock = intval($_POST['added_stock']);

    // Use the employee session
    $employee_username = $_SESSION['employee'];

    if($added_stock <= 0){
        die("Invalid quantity.");
    }

    // Get current stock
    $get = mysqli_query($conn,"SELECT stock FROM products WHERE product_id='$product_id'");
    if(!$get){
        die("Database Query Error: " . mysqli_error($conn));
    }

    $row = mysqli_fetch_assoc($get);
    if(!$row){
        die("Product not found.");
    }

    $old_stock = $row['stock'];
    $new_stock = $old_stock + $added_stock;

    // Update product stock
    $update = mysqli_query($conn,"UPDATE products SET stock='$new_stock' WHERE product_id='$product_id'");
    if(!$update){
        die("Database Update Error: " . mysqli_error($conn));
    }

    // Insert movement record with correct employee
    $insert = mysqli_query($conn,"INSERT INTO stock_movements
        (product_id, employee_id, old_stock, added_stock, new_stock)
        VALUES
        ('$product_id','$employee_username','$old_stock','$added_stock','$new_stock')
    ");
    if(!$insert){
        die("Insert Error: " . mysqli_error($conn));
    }

    echo "<script>
        alert('Stock increased successfully!');
        window.location='employee_products.php';
    </script>";
}
?>