<?php
include "../db.php";
include "header.php";
include "sidebar.php";

if(!isset($_SESSION['admin'])){
    header("Location: ../login.php");
    exit();
}

$result = mysqli_query($conn, "SELECT * FROM sales ORDER BY sale_date DESC");
?>

<h2>Sales Report</h2>

<table class="table table-bordered">
<tr>
<th>ID</th>
<th>Total Amount</th>
<th>Total Profit</th>
<th>Date</th>
</tr>

<?php while($row = mysqli_fetch_assoc($result)): ?>
<tr>
<td><?= $row['sale_id'] ?></td>
<td>UGX <?= number_format($row['total_amount']) ?></td>
<td>UGX <?= number_format($row['total_profit']) ?></td>
<td><?= $row['sale_date'] ?></td>
</tr>
<?php endwhile; ?>

</table>
<?php
if(isset($_GET['export'])){
    header('Content-Type: text/csv');
    header('Content-Disposition: attachment;filename=sales_report.csv');

    $output = fopen("php://output", "w");
    fputcsv($output, ['Sale ID','Total Amount','Profit','Date']);

    $data = mysqli_query($conn, "SELECT * FROM sales");

    while($row = mysqli_fetch_assoc($data)){
        fputcsv($output, $row);
    }

    fclose($output);
    exit();
}
?>
<a href="sales_report.php?export=1" class="btn btn-success">Export CSV</a>