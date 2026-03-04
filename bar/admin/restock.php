<?php
include "../db.php";
include "header.php";
include "sidebar.php";

if(isset($_POST['restock'])){
    $id = $_POST['product_id'];
    $qty = $_POST['qty'];

    mysqli_query($conn, "UPDATE products 
                         SET stock = stock + $qty 
                         WHERE product_id = $id");

    echo "<div class='alert alert-success'>Stock Updated!</div>";
}

$user_id = $_SESSION['user_id'];
$action = "Restocked product ID $id by $qty units";

mysqli_query($conn, "INSERT INTO audit_log (user_id, action) 
                     VALUES ($user_id, '$action')");

$result = mysqli_query($conn, "SELECT * FROM products");
?>

<h2>Restock Products</h2>

<table class="table table-bordered">
<tr><th>Product</th><th>Stock</th><th>Add Qty</th><th>Action</th></tr>

<?php while($row = mysqli_fetch_assoc($result)): ?>
<tr>
<form method="POST">
<td><?= $row['product_name'] ?></td>
<td><?= $row['stock'] ?></td>
<td>
<input type="number" name="qty" class="form-control" required>
<input type="hidden" name="product_id" value="<?= $row['product_id'] ?>">
</td>
<td>
<button name="restock" class="btn btn-success">Add</button>
</td>
</form>
</tr>
<?php endwhile; ?>
</table>