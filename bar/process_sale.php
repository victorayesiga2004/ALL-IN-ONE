<?php

if(session_status() === PHP_SESSION_NONE){
    session_start();
}

include "db.php";

date_default_timezone_set('Africa/Kampala');

$saleFile = __DIR__ . "/sales.csv";
$productsFile = __DIR__ . "/products.csv";

/* If no sales file, stop silently */
if (!file_exists($saleFile)) {
    return;
}

$handle = fopen($saleFile, "r");

if (!$handle) {
    return;
}

/* Skip header */
fgetcsv($handle);

$total_amount = 0;
$total_profit = 0;
$has_items = false;

/* Create empty sale first */
mysqli_query($conn, "INSERT INTO sales (total_amount, total_profit) VALUES (0,0)");
$sale_id = mysqli_insert_id($conn);

while (($data = fgetcsv($handle, 1000, ",")) !== FALSE) {

    if(count($data) < 7) continue;

    $product_id    = intval(trim($data[0]));
    $buying_price  = floatval(trim($data[3]));
    $selling_price = floatval(trim($data[4]));
    $qty           = intval(trim($data[5]));
    $total         = floatval(trim($data[6]));

    if ($qty <= 0) continue;

    $check = mysqli_query($conn, "SELECT stock FROM products WHERE product_id = $product_id");

    if (!$check || mysqli_num_rows($check) == 0) continue;

    $row = mysqli_fetch_assoc($check);
    $stock = intval($row['stock']);

    if ($qty > $stock) continue;

    $profit = ($selling_price - $buying_price) * $qty;

    $total_amount += $total;
    $total_profit += $profit;

    $has_items = true;

    mysqli_query($conn, "INSERT INTO sale_items
        (sale_id, product_id, quantity, selling_price, buying_price, total, profit)
        VALUES
        ($sale_id, $product_id, $qty, $selling_price, $buying_price, $total, $profit)");

    mysqli_query($conn, "UPDATE products 
        SET stock = stock - $qty 
        WHERE product_id = $product_id");
}

fclose($handle);

/* If no valid items, delete empty sale */
if(!$has_items){
    mysqli_query($conn, "DELETE FROM sales WHERE sale_id = $sale_id");
    unlink($saleFile);
    return;
}

/* Update sale totals */
mysqli_query($conn, "UPDATE sales 
    SET total_amount=$total_amount, total_profit=$total_profit 
    WHERE sale_id=$sale_id");

/* Delete sales CSV after processing */
unlink($saleFile);

/* Rebuild products CSV */

$res = mysqli_query($conn, "SELECT * FROM products ORDER BY product_id ASC");

$fp = fopen($productsFile, "w");

if (!$fp) {
    return;
}

/* Write header ONCE */
fputcsv($fp, ['product_id','product_name','stock','buying_price','selling_price','qty','total']);

while ($row = mysqli_fetch_assoc($res)) {

    fputcsv($fp, [
        $row['product_id'],
        $row['product_name'],
        $row['stock'],
        $row['buying_price'],
        $row['selling_price'],
        0,
        0
    ]);
}

fclose($fp);

?>