<?php
if(session_status() === PHP_SESSION_NONE){
    session_start();
}

include "../db.php";
include "admin_layout.php";

if(!isset($_SESSION['admin'])){
    header("Location: ../login.php");
    exit();
}

$date = $_GET['date'] ?? date('Y-m-d');

/* DELETE SALE */
if(isset($_GET['delete_sale'])){
    $sale_id = intval($_GET['delete_sale']);

    // Delete sale items first
    mysqli_query($conn,"DELETE FROM sale_items WHERE sale_id = $sale_id");

    // Delete sale
    mysqli_query($conn,"DELETE FROM sales WHERE sale_id = $sale_id");

    header("Location: daysale.php?date=$date");
    exit();
}

/* FETCH SALES */
/* FETCH SALES FOR THE SELECTED DATE */
$sales = mysqli_query($conn,"
    SELECT * 
    FROM sales 
    WHERE DATE(sale_date) = '$date'
    ORDER BY sale_date DESC
");

if(!$sales){
    die("Sales Query Error: " . mysqli_error($conn));
}

if(!$sales){
    die(mysqli_error($conn));
}

if(!$sales){
    die("Sales Query Error: " . mysqli_error($conn));
}

/* DAILY SUMMARY */
$summary = mysqli_fetch_assoc(mysqli_query($conn,"
SELECT 
    IFNULL(SUM(si.total),0) as day_total,
    IFNULL(SUM(si.profit),0) as day_profit,
    COUNT(DISTINCT s.sale_id) as total_sales
FROM sales s
LEFT JOIN sale_items si ON s.sale_id = si.sale_id
WHERE DATE(s.sale_date)='$date'
"));
?>

<!DOCTYPE html>
<html>
<head>
<title>Day Sales</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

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
    border-left:5px solid #dc3545;
}
</style>

</head>
<body class="p-4">

<h2 class="mb-3">Sales for <?= $date ?></h2>

<form method="GET" class="mb-4">
    <div class="d-flex gap-2">
        <input type="date" name="date" value="<?= $date ?>" class="form-control" style="max-width:200px;">
        <button class="btn btn-primary">Filter</button>
    </div>
</form>

<!-- DAILY SUMMARY (LEFT UNTOUCHED) -->
<div class="row mb-4">
    <div class="col-md-4">
        <div class="card summary-card bg-dark shadow p-3">
            <h6>Total Sales Amount</h6>
            <h4>UGX <?= number_format($summary['day_total']) ?></h4>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card summary-card bg-success shadow p-3">
            <h6>Total Profit</h6>
            <h4>UGX <?= number_format($summary['day_profit']) ?></h4>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card summary-card bg-primary shadow p-3">
            <h6>Number of Sales</h6>
            <h4><?= $summary['total_sales'] ?></h4>
        </div>
    </div>
</div>

<hr>

<?php while($sale=mysqli_fetch_assoc($sales)){ ?>

<div class="card mb-4 shadow">

    <div class="card-header bg-dark text-white d-flex justify-content-between align-items-center">
        <div>
            <strong>Sale #<?= $sale['sale_id'] ?></strong><br>
            <?php if(isset($sale['username'])): ?>
Employee: <?= $sale['username'] ?><br>
<?php endif; ?>
            Time: <?= $sale['sale_date'] ?>
        </div>

        <a href="?date=<?= $date ?>&delete_sale=<?= $sale['sale_id'] ?>"
           onclick="return confirm('Are you sure you want to delete this sale?')"
           class="btn btn-danger btn-sm">
           Delete Sale
        </a>
    </div>

    <div class="card-body">

        <table class="table table-bordered">
            <tr>
                <th>Product</th>
                <th>Qty</th>
                <th>Selling Price</th>
                <th>Total</th>
                <th>Profit</th>
            </tr>

            <?php
            $sale_total = 0;
            $sale_profit = 0;

            $items = mysqli_query($conn,"
            SELECT si.*, p.product_name
            FROM sale_items si
            LEFT JOIN products p ON si.product_id = p.product_id
            WHERE si.sale_id=".$sale['sale_id']);


            while($item=mysqli_fetch_assoc($items)){

                $sale_total += $item['total'];
                $sale_profit += $item['profit'];
            ?>
            <tr>
                <td><?= $item['product_name'] ?></td>
                <td><?= $item['quantity'] ?></td>
                <td><?= number_format($item['selling_price']) ?></td>
                <td><?= number_format($item['total']) ?></td>
                <td><?= number_format($item['profit']) ?></td>
            </tr>
            <?php } ?>
        </table>

        <!-- ✅ WORKING TOTAL SECTION (NOW CALCULATED LIVE) -->
        <div class="sale-summary-box text-end">
            <strong>Total Amount:</strong> 
            UGX <?= number_format($sale_total) ?><br>

            <strong>Total Profit:</strong> 
            UGX <?= number_format($sale_profit) ?>
        </div>

    </div>
</div>

<?php } ?>

</body>
</html>