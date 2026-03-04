<?php
session_start();
include "../db.php";

include "admin_layout.php";

if(!isset($_SESSION['admin'])){
    header("Location: ../login.php");
    exit();
}

if(!isset($_SESSION['admin'])){
    header("Location: ../login.php");
    exit();
}

// Get monthly profit totals
$monthly = mysqli_query($conn,"
SELECT 
DATE_FORMAT(sale_date,'%Y-%m') as month_key,
DATE_FORMAT(sale_date,'%Y') as year,
DATE_FORMAT(sale_date,'%m') as month_num,
DATE_FORMAT(sale_date,'%M') as month_name,
SUM(total_profit) as total_profit
FROM sales
GROUP BY month_key
ORDER BY month_key DESC
");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Monthly Profits</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body class="bg-light p-4">

<h2 class="mb-4">Monthly Profit Report</h2>

<div class="row">

<?php 
$chartIndex = 0;
while($row=mysqli_fetch_assoc($monthly)){ 

    $monthKey = $row['month_key'];

    // Get daily profit for this month
    $daily = mysqli_query($conn,"
    SELECT DATE(sale_date) as day,
    SUM(total_profit) as daily_profit
    FROM sales
    WHERE DATE_FORMAT(sale_date,'%Y-%m')='$monthKey'
    GROUP BY day
    ORDER BY day ASC
    ");

    $labels = [];
    $data = [];

    while($d=mysqli_fetch_assoc($daily)){
        $labels[] = date("d", strtotime($d['day']));
        $data[] = $d['daily_profit'];
    }
?>

    <div class="col-md-4 mb-4">
        <div class="card shadow h-100">
            <div class="card-header bg-dark text-white">
                <?= $row['month_name'] ?> <?= $row['year'] ?>
            </div>

            <div class="card-body text-center">
                <h4 class="text-success">
                    UGX <?= number_format($row['total_profit']) ?>
                </h4>
                <p>Total Profit</p>

                <canvas id="chart<?= $chartIndex ?>" height="100"></canvas>
            </div>
        </div>
    </div>

<script>
new Chart(document.getElementById("chart<?= $chartIndex ?>"), {
    type: 'line',
    data: {
        labels: <?= json_encode($labels) ?>,
        datasets: [{
            data: <?= json_encode($data) ?>,
            borderWidth: 2,
            tension: 0.4,
            fill: false
        }]
    },
    options: {
        plugins: { legend: { display: false } },
        scales: {
            x: { display: false },
            y: { display: false }
        }
    }
});
</script>

<?php 
$chartIndex++;
} 
?>

</div>

</body>
</html>