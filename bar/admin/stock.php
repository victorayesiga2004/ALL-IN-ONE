<?php 
include "../db.php";
include "header.php";
include "sidebar.php";



// Search
$search = "";
if(isset($_GET['search'])){
    $search = $_GET['search'];
    $query = "SELECT * FROM products 
              WHERE product_name LIKE '%$search%' 
              ORDER BY product_name ASC";
} 
elseif(isset($_GET['low'])){
    $query = "SELECT * FROM products WHERE stock <= 5 ORDER BY product_name ASC";
}
else{
    $query = "SELECT * FROM products ORDER BY product_name ASC";
}

$result = mysqli_query($conn, $query);
$total_value = 0;
?>

<h2 class="mb-4">📦 Stock Management</h2>

<form method="GET" class="mb-3 d-flex">
    <input type="text" name="search" class="form-control me-2" placeholder="Search product..." value="<?= $search ?>">
    <button class="btn btn-primary">Search</button>
    <a href="stock.php?low=1" class="btn btn-warning ms-2">Low Stock</a>
    <a href="stock.php" class="btn btn-secondary ms-2">Reset</a>
</form>

<table class="table table-bordered table-striped">
<thead class="table-dark">
<tr>
<th>ID</th>
<th>Product</th>
<th>Stock</th>
<th>Buying Price</th>
<th>Selling Price</th>
<th>Stock Value</th>
<th>Status</th>
</tr>
</thead>
<tbody>

<?php while($row = mysqli_fetch_assoc($result)):

$stock_value = $row['stock'] * $row['buying_price'];
$total_value += $stock_value;

$status = $row['stock'] <= 5 
    ? "<span class='badge bg-danger'>Low</span>"
    : "<span class='badge bg-success'>OK</span>";
?>

<tr>
<td><?= $row['product_id']; ?></td>
<td><?= $row['product_name']; ?></td>
<td><?= $row['stock']; ?></td>
<td><?= number_format($row['buying_price']); ?></td>
<td><?= number_format($row['selling_price']); ?></td>
<td><?= number_format($stock_value); ?></td>
<td><?= $status; ?></td>
</tr>

<?php endwhile; ?>

</tbody>
</table>

<div class="alert alert-info">
<strong>Total Displayed Stock Value:</strong> UGX <?= number_format($total_value); ?>
</div>

</div>
</div>
</body>
</html>