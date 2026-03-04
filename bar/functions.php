<?php
include "db.php";

function send_low_stock_alert() {

    $lowStock = mysqli_query($GLOBALS['conn'],
        "SELECT * FROM products WHERE stock <= 5");

    if(mysqli_num_rows($lowStock) == 0) return;

    $message = "Low Stock Alert:\n\n";

    while($row = mysqli_fetch_assoc($lowStock)){
        $message .= $row['product_name']." - Stock: ".$row['stock']."\n";
    }

    $to = "your_email@gmail.com";   // CHANGE THIS
    $subject = "Bar System Low Stock Alert";
    $headers = "From: noreply@yourbar.com";

    //mail($to, $subject, $message, $headers);
}
    // rest of your logic...


function process_sales_csv($saleFile = "sales.csv", $productsFile = "products.csv") {
    if (!file_exists($saleFile)) return false; // Nothing to process

    $handle = fopen($saleFile, "r");
    $total_amount = 0;
    $total_profit = 0;

    // Insert new sale record
    mysqli_query($GLOBALS['conn'], "INSERT INTO sales (total_amount,total_profit) VALUES (0,0)");
    $sale_id = mysqli_insert_id($GLOBALS['conn']);

    // Skip header
    fgetcsv($handle);

    while (($data = fgetcsv($handle, 1000, ",")) !== FALSE) {
        $product_id    = intval(trim($data[0]));
        $buying_price  = floatval(trim($data[3]));
        $selling_price = floatval(trim($data[4]));
        $qty           = intval(trim($data[5]));
        $total         = floatval(trim($data[6]));
        if ($qty <= 0) continue;

        $check = mysqli_query($GLOBALS['conn'], "SELECT stock FROM products WHERE product_id=$product_id");
        if (mysqli_num_rows($check) == 0) continue;

        $row = mysqli_fetch_assoc($check);
        $stock = intval($row['stock']);
        if ($qty > $stock) $qty = $stock; // adjust to max stock

        $profit = ($selling_price - $buying_price) * $qty;
        $total_amount += $total;
        $total_profit += $profit;

        mysqli_query($GLOBALS['conn'], "INSERT INTO sale_items (sale_id,product_id,quantity,selling_price,buying_price,total,profit)
            VALUES ($sale_id,$product_id,$qty,$selling_price,$buying_price,$total,$profit)");

        mysqli_query($GLOBALS['conn'], "UPDATE products SET stock = stock - $qty WHERE product_id=$product_id");
    }

    fclose($handle);
    unlink($saleFile);

    mysqli_query($GLOBALS['conn'], "UPDATE sales SET total_amount=$total_amount, total_profit=$total_profit WHERE sale_id=$sale_id");

    // Update products.csv
    $res = mysqli_query($GLOBALS['conn'], "SELECT * FROM products ORDER BY product_id ASC");
    $fp = fopen($productsFile,"w");
    fputcsv($fp,['product_id','product_name','stock','buying_price','selling_price','qty','total']);
    while($row=mysqli_fetch_assoc($res)){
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

    return true;
}
