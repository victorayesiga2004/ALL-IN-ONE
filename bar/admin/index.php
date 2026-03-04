<?php
session_start();
include "../db.php";
include "../functions.php";
include "../auto_process.php";

process_sales_csv();
send_low_stock_alert();

if(!isset($_SESSION['admin'])){
    header("Location: ../login.php");
    exit();
}

// Fetch admin details for profile
$admin_username = $_SESSION['admin'];
$admin_res = mysqli_query($conn, "SELECT * FROM users WHERE username='$admin_username' AND role='admin'");
$admin = mysqli_fetch_assoc($admin_res);

/* =========================
   TOTAL SALES & PROFIT
========================= */
$totalStats = mysqli_fetch_assoc(mysqli_query($conn,"
SELECT 
IFNULL(SUM(si.total),0) as total_sales,
IFNULL(SUM(si.profit),0) as total_profit
FROM sale_items si
"));

$totalSales = $totalStats['total_sales'];
$totalProfit = $totalStats['total_profit'];

/* =========================
   MONTHLY COMPARISON
========================= */
$currentMonth = date('Y-m');
$previousMonth = date('Y-m', strtotime('-1 month'));

$currentSales = mysqli_fetch_assoc(mysqli_query($conn,"
SELECT IFNULL(SUM(si.total),0) as total
FROM sales s
LEFT JOIN sale_items si ON s.sale_id = si.sale_id
WHERE DATE_FORMAT(s.sale_date,'%Y-%m')='$currentMonth'
"))['total'];

$previousSales = mysqli_fetch_assoc(mysqli_query($conn,"
SELECT IFNULL(SUM(si.total),0) as total
FROM sales s
LEFT JOIN sale_items si ON s.sale_id = si.sale_id
WHERE DATE_FORMAT(s.sale_date,'%Y-%m')='$previousMonth'
"))['total'];

$growth = 0;
if($previousSales > 0){
    $growth = (($currentSales - $previousSales) / $previousSales) * 100;
}

/* =========================
   LOW STOCK
========================= */
$lowStock = mysqli_query($conn,"SELECT * FROM products WHERE stock <= 5 ORDER BY product_id ASC");

/* =========================
   RECENT SALES
========================= */
$recentSales = mysqli_query($conn,"
SELECT s.sale_id, s.sale_date,
IFNULL(SUM(si.total),0) as total_amount,
IFNULL(SUM(si.profit),0) as total_profit
FROM sales s
LEFT JOIN sale_items si ON s.sale_id = si.sale_id
GROUP BY s.sale_id
ORDER BY s.sale_date DESC
LIMIT 5
");

?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
<style>
.sidebar a {
    text-decoration: none;
    padding: 10px;
    border-radius: 6px;
    transition: 0.3s;
}
.sidebar a:hover { background-color: rgba(255,255,255,0.15); }
.card-hover { transition: 0.3s; cursor: pointer; }
.card-hover:hover { transform: translateY(-5px); box-shadow: 0 8px 20px rgba(0,0,0,0.2); }
.topbar { height:60px; background:#fff; display:flex; justify-content:flex-end; align-items:center; padding:0 20px; box-shadow:0 2px 4px rgba(0,0,0,0.1); position:sticky; top:0; z-index:1000; }
.topbar a { margin-left:15px; text-decoration:none; color:#333; }
.profile-card { display:inline-block; margin-right:15px; }
</style>
</head>
<body>

<!-- Topbar with Profile & Logout -->
<div class="topbar">
    <div class="profile-card">
        <strong><?= htmlspecialchars($admin['name']) ?></strong>
    </div>
    <a href="admin_profile.php"><i class="bi bi-person-circle"></i> View Profile</a>
    <a href="logout.php"><i class="bi bi-box-arrow-right"></i> Logout</a>
</div>

<div class="d-flex">

    <!-- Sidebar -->
    <div class="bg-dark text-white p-3" style="width:250px; min-height:100vh;">
        <h4>All In One</h4>
        <hr>
        <div class="sidebar">
            <a href="index.php" class="text-white d-block mb-3"><i class="bi bi-speedometer2 me-2"></i> Dashboard</a>
            <a href="products.php" class="text-white d-block mb-3"><i class="bi bi-box-seam me-2"></i> Products</a>
            <a href="daysale.php" class="text-white d-block mb-3"><i class="bi bi-calendar-day me-2"></i> Day Sales</a>
            <a href="sales.php" class="text-white d-block mb-3"><i class="bi bi-receipt-cutoff me-2"></i> Sales</a>
            <a href="monthly_profits.php" class="text-white d-block mb-3"><i class="bi bi-graph-up-arrow me-2"></i> Monthly Profits</a>
            <a href="stock_notifications.php" class="text-white d-block mb-3"><i class="bi bi-bell-fill me-2"></i> Stock Notifications</a>
        </div>
    </div>

    <!-- Main Content -->
    <div class="p-4 w-100">
        <h2>All In One</h2>
        <hr>

        <!-- Stats -->
        <div class="row">
            <div class="col-md-6">
                <div class="card p-3 shadow">
                    <h5>Total Sales</h5>
                    <h3>UGX <?= number_format($totalSales); ?></h3>
                </div>
            </div>
            <div class="col-md-6">
                <div class="card p-3 shadow">
                    <h5>Total Profit</h5>
                    <h3>UGX <?= number_format($totalProfit); ?></h3>
                </div>
            </div>
        </div>

        <br>

        <!-- Low Stock -->
        <h4 class="text-danger">Low Stock (<=5)</h4>
        <table class="table table-bordered">
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Stock</th>
            </tr>
            <?php
            if(mysqli_num_rows($lowStock) > 0){
                while($row = mysqli_fetch_assoc($lowStock)){
                    echo "<tr class='table-danger'>";
                    echo "<td>".htmlspecialchars($row['product_id'])."</td>";
                    echo "<td>".htmlspecialchars($row['product_name'])."</td>";
                    echo "<td>".htmlspecialchars($row['stock'])."</td>";
                    echo "</tr>";
                }
            } else {
                echo "<tr><td colspan='3' class='text-center'>No products are low in stock</td></tr>";
            }
            ?>
        </table>

        <br>

        <!-- Recent Sales -->
        <h4>Recent Sales</h4>
        <table class="table table-striped">
            <tr>
                <th>Sale ID</th>
                <th>Total</th>
                <th>Profit</th>
                <th>Date</th>
            </tr>
            <?php while($row=mysqli_fetch_assoc($recentSales)){ ?>
            <tr>
                <td><?= $row['sale_id'] ?></td>
                <td>UGX <?= number_format($row['total_amount']) ?></td>
                <td>UGX <?= number_format($row['total_profit']) ?></td>
                <td><?= $row['sale_date'] ?></td>
            </tr>
            <?php } ?>
        </table>

    </div>
</div>

</body>
</html>