<?php
session_start();
include "../db.php";
include "menu.php";

/* =========================
   CHECK EMPLOYEE LOGIN
========================= */
// (keep your login check here if you have one)
/* CHECK LOGIN */
if(!isset($_SESSION['employee'])){
    header("Location: ../login.php");
    exit();
}

/* =========================
   FETCH ACTIVE PRODUCTS
========================= */
$products = mysqli_query($conn,"
    SELECT product_id, product_name, stock
    FROM products
    ORDER BY product_name ASC
");

// If query fails, show error safely
if(!$products){
    die("Database Error: " . mysqli_error($conn));
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Available Products</title>
<meta name="viewport" content="width=device-width, initial-scale=1">

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">

<style>
body{ background:#f4f6f9; }
.card{ border-radius:15px; border:none; }
.table th{ background:#212529; color:white; }
.stock-badge{ font-size:13px; padding:6px 12px; border-radius:20px; }
.page-title{ font-weight:600; }
</style>

</head>
<body>

<?php include "menu.php"; ?>

<div class="content">
<div class="container">

<h3 class="mb-4 page-title">
<i class="bi bi-box-seam me-2"></i>Products In Stock
</h3>

<div class="card shadow">
<div class="card-body table-responsive">

<table class="table table-bordered table-hover align-middle">
<thead>
<tr>
<th>#</th>
<th>Product Name</th>
<th>Available Quantity</th>
<th>Increase Stock</th> <!-- NEW COLUMN -->
</tr>
</thead>

<tbody>

<?php
$count = 1;

if(mysqli_num_rows($products) > 0){
    while($row = mysqli_fetch_assoc($products)){
?>

<tr>
<td><?= $count++ ?></td>

<td><strong><?= htmlspecialchars($row['product_name']) ?></strong></td>

<td>
<?php if($row['stock'] <= 5){ ?>
<span class="badge bg-danger stock-badge">
<i class="bi bi-exclamation-triangle me-1"></i>
<?= $row['stock'] ?> 
</span>
<?php } else { ?>
<span class="badge bg-success stock-badge">
<?= $row['stock'] ?> 
</span>
<?php } ?>
</td>

<!-- NEW COLUMN -->
<td>
<form method="POST" action="increase_stock.php" class="d-flex gap-2">

<input type="hidden" name="product_id" value="<?= $row['product_id'] ?>">

<input type="number" name="added_stock" 
class="form-control form-control-sm" 
placeholder="Qty" min="1" required>

<button type="submit" class="btn btn-sm btn-primary">
<i class="bi bi-plus-circle"></i>
</button>

</form>
</td>

</tr>

<?php
    }
}else{
?>

<tr>
<td colspan="4" class="text-center text-muted">
No Products Available
</td>
</tr>

<?php } ?>

</tbody>
</table>

</div>
</div>

</div>
</div>

</body>
</html>