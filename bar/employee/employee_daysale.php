<?php
if(session_status() === PHP_SESSION_NONE){
    session_start();
}

include "../db.php";
include "menu.php";

/* CHECK EMPLOYEE LOGIN */
/* CHECK LOGIN */
if(!isset($_SESSION['employee'])){
    header("Location: ../login.php");
    exit();
}


$date = $_GET['date'] ?? date('Y-m-d');

/* FETCH SALES FOR SELECTED DATE */
$sales = mysqli_query($conn,"
    SELECT * 
    FROM sales 
    WHERE DATE(sale_date) = '$date'
    ORDER BY sale_date DESC
");

if(!$sales){
    die("Sales Query Error: " . mysqli_error($conn));
}

/* DAILY SUMMARY (WITHOUT PROFIT) */
$summary = mysqli_fetch_assoc(mysqli_query($conn,"
SELECT 
    IFNULL(SUM(si.total),0) as day_total,
    COUNT(DISTINCT s.sale_id) as total_sales
FROM sales s
LEFT JOIN sale_items si ON s.sale_id = si.sale_id
WHERE DATE(s.sale_date)='$date'
"));
?>

<!DOCTYPE html>
<html>
<head>
<title>My Day Sales</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">

<style>
.summary-card{
    border-radius:12px;
    color:white;
}

.sale-summary-box{
    background:#f8f9fa;
    padding:15px;
    border-radius:10px;
    margin-top:10px;
    border-left:5px solid #0d6efd;
}
</style>
</head>

<div class="content">
    <!-- your existing page content here -->

<body class="p-4">

<h2 class="mb-3">Sales for <?= $date ?></h2>

<form method="GET" class="mb-4">
    <div class="d-flex gap-2">
        <input type="date" name="date" value="<?= $date ?>" class="form-control" style="max-width:200px;">
        <button class="btn btn-primary">Filter</button>
    </div>
</form>

<!-- DAILY SUMMARY -->
<div class="row mb-4">
    <div class="col-md-6">
        <div class="card summary-card bg-dark shadow p-3">
            <h6>Total Sales Amount</h6>
            <h4>UGX <?= number_format($summary['day_total']) ?></h4>
        </div>
    </div>

    <div class="col-md-6">
        <div class="card summary-card bg-primary shadow p-3">
            <h6>Number of Sales</h6>
            <h4><?= $summary['total_sales'] ?></h4>
        </div>
    </div>
</div>

<hr>

<?php while($sale=mysqli_fetch_assoc($sales)){ ?>

<div class="card mb-4 shadow">

    <div class="card-header bg-dark text-white">
        <strong>Sale #<?= $sale['sale_id'] ?></strong><br>
        Time: <?= $sale['sale_date'] ?>
    </div>

    <div class="card-body">

        <table class="table table-bordered">
            <tr>
                <th>Product</th>
                <th>Qty</th>
                <th>Selling Price</th>
                <th>Total</th>
            </tr>

            <?php
            $sale_total = 0;

            $items = mysqli_query($conn,"
            SELECT si.*, p.product_name
            FROM sale_items si
            LEFT JOIN products p ON si.product_id = p.product_id
            WHERE si.sale_id=".$sale['sale_id']);

            while($item=mysqli_fetch_assoc($items)){

                $sale_total += $item['total'];
            ?>
            <tr>
                <td><?= $item['product_name'] ?></td>
                <td><?= $item['quantity'] ?></td>
                <td><?= number_format($item['selling_price']) ?></td>
                <td><?= number_format($item['total']) ?></td>
            </tr>
            <?php } ?>
        </table>

        <!-- TOTAL SECTION -->
        <div class="sale-summary-box text-end">
            <strong>Total Amount:</strong> 
            UGX <?= number_format($sale_total) ?>
        </div>

    </div>
</div>

</div>
<?php } ?>

</body>
</html>