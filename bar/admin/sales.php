<?php
session_start();
include "../db.php";
include "admin_layout.php";

if(!isset($_SESSION['admin'])){
    header("Location: ../login.php");
    exit();
}

$from = $_GET['from'] ?? '';
$to   = $_GET['to'] ?? '';

$query = "SELECT * FROM sales";
$params = [];

if(!empty($from) && !empty($to)){
    $query .= " WHERE DATE(sale_date) BETWEEN ? AND ?";
    $stmt = mysqli_prepare($conn, $query);
    mysqli_stmt_bind_param($stmt, "ss", $from, $to);
} else {
    $stmt = mysqli_prepare($conn, $query);
}

mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
?>

<div class="container mt-4">

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3>Sales Management</h3>
    </div>

    <!-- Filter Card -->
    <div class="card shadow-sm mb-4">
        <div class="card-body">
            <form method="GET" class="row g-3">
                <div class="col-md-4">
                    <label class="form-label">From Date</label>
                    <input type="date" name="from" value="<?= htmlspecialchars($from) ?>" class="form-control">
                </div>

                <div class="col-md-4">
                    <label class="form-label">To Date</label>
                    <input type="date" name="to" value="<?= htmlspecialchars($to) ?>" class="form-control">
                </div>

                <div class="col-md-4 d-flex align-items-end">
                    <button type="submit" class="btn btn-dark w-100">
                        <i class="bi bi-funnel-fill"></i> Filter Sales
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Sales Table -->
    <div class="card shadow-sm">
        <div class="card-body">
            <table class="table table-striped table-hover table-bordered">
                <thead class="table-dark">
                    <tr>
                        <th>Sale ID</th>
                        <th>Total Amount (UGX)</th>
                        <th>Total Profit (UGX)</th>
                        <th>Sale Date</th>
                    </tr>
                </thead>
                <tbody>
                <?php 
                $grandTotal = 0;
                $grandProfit = 0;

                while($row = mysqli_fetch_assoc($result)){ 
                    $grandTotal += $row['total_amount'];
                    $grandProfit += $row['total_profit'];
                ?>
                    <tr>
                        <td><?= $row['sale_id'] ?></td>
                        <td><?= number_format($row['total_amount']) ?></td>
                        <td><?= number_format($row['total_profit']) ?></td>
                        <td><?= $row['sale_date'] ?></td>
                    </tr>
                <?php } ?>
                </tbody>

                <tfoot class="table-light fw-bold">
                    <tr>
                        <td>Total</td>
                        <td><?= number_format($grandTotal) ?></td>
                        <td><?= number_format($grandProfit) ?></td>
                        <td>-</td>
                    </tr>
                </tfoot>

            </table>
        </div>
    </div>

</div>

<!-- Floating Dashboard Button -->
<a href="index.php" class="floating-dashboard">
    <i class="bi bi-speedometer2"></i>
</a>

<style>
.floating-dashboard{
    position:fixed;
    bottom:20px;
    right:20px;
    background:#212529;
    color:white;
    width:55px;
    height:55px;
    border-radius:50%;
    display:flex;
    justify-content:center;
    align-items:center;
    font-size:22px;
    box-shadow:0 5px 15px rgba(0,0,0,0.3);
    text-decoration:none;
    transition:0.3s;
    z-index:999;
}

.floating-dashboard:hover{
    background:#000;
    transform:scale(1.1);
}
</style>