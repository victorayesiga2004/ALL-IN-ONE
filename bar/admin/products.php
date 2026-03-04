<?php
session_start();
include "../db.php";
include "admin_layout.php";

/* ADD PRODUCT */
if(isset($_POST['add'])){
    mysqli_query($conn,"
    INSERT INTO products(product_name,stock,buying_price,selling_price)
    VALUES('{$_POST['name']}',
           '{$_POST['stock']}',
           '{$_POST['buying']}',
           '{$_POST['selling']}')");
}

/* INCREASE STOCK */
if(isset($_POST['increase'])){
    mysqli_query($conn,"
    UPDATE products 
    SET stock = stock + {$_POST['qty']}
    WHERE product_id = {$_POST['product_id']}");
}

/* EDIT PRODUCT */
if(isset($_POST['edit'])){
    mysqli_query($conn,"
        UPDATE products SET
        product_name = '{$_POST['edit_name']}',
        stock = '{$_POST['edit_stock']}',
        buying_price = '{$_POST['edit_buying']}',
        selling_price = '{$_POST['edit_selling']}'
        WHERE product_id = {$_POST['edit_id']}
    ");
}

/* DELETE PRODUCT */
if(isset($_GET['delete'])){
    mysqli_query($conn,"
        DELETE FROM products 
        WHERE product_id = {$_GET['delete']}
    ");
}

/* FETCH PRODUCTS */
$products = mysqli_query($conn,"SELECT * FROM products ORDER BY product_id ASC");
?>

<!DOCTYPE html>
<html>
<head>
<title>Products Management</title>
<meta name="viewport" content="width=device-width, initial-scale=1">

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">

<style>
body{
    background:#f4f6f9;
}

.card{
    border-radius:15px;
    border:none;
}

.table th{
    background:#212529;
    color:white;
}

.btn-custom{
    border-radius:8px;
}

.stock-badge{
    font-size:13px;
    padding:6px 12px;
    border-radius:20px;
}

.page-title{
    font-weight:600;
}
</style>
</head>

<body class="p-4">

<div class="container">

    <h3 class="mb-4 page-title">
        <i class="bi bi-box-seam me-2"></i>Products Management
    </h3>

    <!-- ADD PRODUCT -->
    <div class="card shadow mb-4">
        <div class="card-header bg-dark text-white">
            <i class="bi bi-plus-circle me-2"></i>Add Product
        </div>

        <div class="card-body">
            <form method="POST" class="row g-3">
                <div class="col-md-3">
                    <input name="name" class="form-control" placeholder="Product Name" required>
                </div>

                <div class="col-md-2">
                    <input name="stock" type="number" class="form-control" placeholder="Stock" required>
                </div>

                <div class="col-md-2">
                    <input name="buying" type="number" class="form-control" placeholder="Buying Price" required>
                </div>

                <div class="col-md-2">
                    <input name="selling" type="number" class="form-control" placeholder="Selling Price" required>
                </div>

                <div class="col-md-3">
                    <button name="add" class="btn btn-success w-100 btn-custom">
                        <i class="bi bi-check-circle me-2"></i>Add Product
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- PRODUCTS TABLE -->
    <div class="card shadow">
        <div class="card-header bg-dark text-white">
            <i class="bi bi-list-ul me-2"></i>Products List
        </div>

        <div class="card-body table-responsive">
            <table class="table table-bordered table-hover align-middle">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Stock</th>
                        <th>Buying</th>
                        <th>Selling</th>
                        <th>Increase</th>
                        <th>Actions</th>
                    </tr>
                </thead>

                <tbody>
                <?php while($row=mysqli_fetch_assoc($products)){ ?>
                    <tr>
                        <td><?= $row['product_id'] ?></td>

                        <td><strong><?= $row['product_name'] ?></strong></td>

                        <td>
                            <?php if($row['stock'] <= 5){ ?>
                                <span class="badge bg-danger stock-badge">
                                    <?= $row['stock'] ?>
                                </span>
                            <?php } else { ?>
                                <span class="badge bg-success stock-badge">
                                    <?= $row['stock'] ?>
                                </span>
                            <?php } ?>
                        </td>

                        <td><?= number_format($row['buying_price']) ?></td>
                        <td><?= number_format($row['selling_price']) ?></td>

                        <!-- INCREASE STOCK -->
                        <td>
                            <form method="POST" class="d-flex gap-2">
                                <input type="hidden" name="product_id" value="<?= $row['product_id'] ?>">
                                <input type="number" name="qty" class="form-control" placeholder="Qty" required>
                                <button name="increase" class="btn btn-primary btn-sm">
                                    <i class="bi bi-plus-lg"></i>
                                </button>
                            </form>
                        </td>

                        <!-- ACTION BUTTONS -->
                        <td>
                            <button class="btn btn-warning btn-sm"
                                data-bs-toggle="modal"
                                data-bs-target="#editModal<?= $row['product_id'] ?>">
                                <i class="bi bi-pencil-square"></i>
                            </button>

                            <button class="btn btn-danger btn-sm"
                                data-bs-toggle="modal"
                                data-bs-target="#deleteModal<?= $row['product_id'] ?>">
                                <i class="bi bi-trash"></i>
                            </button>
                        </td>
                    </tr>

<!-- EDIT MODAL -->
<div class="modal fade" id="editModal<?= $row['product_id'] ?>">
  <div class="modal-dialog">
    <div class="modal-content">

      <div class="modal-header bg-warning">
        <h5 class="modal-title">Edit Product</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>

      <form method="POST">
        <div class="modal-body">

            <input type="hidden" name="edit_id" value="<?= $row['product_id'] ?>">

            <div class="mb-3">
                <label>Product Name</label>
                <input type="text" name="edit_name" class="form-control"
                       value="<?= $row['product_name'] ?>" required>
            </div>

            <div class="mb-3">
                <label>Stock</label>
                <input type="number" name="edit_stock" class="form-control"
                       value="<?= $row['stock'] ?>" required>
            </div>

            <div class="mb-3">
                <label>Buying Price</label>
                <input type="number" name="edit_buying" class="form-control"
                       value="<?= $row['buying_price'] ?>" required>
            </div>

            <div class="mb-3">
                <label>Selling Price</label>
                <input type="number" name="edit_selling" class="form-control"
                       value="<?= $row['selling_price'] ?>" required>
            </div>

        </div>

        <div class="modal-footer">
            <button type="submit" name="edit" class="btn btn-warning">
                Update Product
            </button>
        </div>
      </form>

    </div>
  </div>
</div>

<!-- DELETE MODAL -->
<div class="modal fade" id="deleteModal<?= $row['product_id'] ?>">
  <div class="modal-dialog modal-sm">
    <div class="modal-content">

      <div class="modal-header bg-danger text-white">
        <h6 class="modal-title">Confirm Delete</h6>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
      </div>

      <div class="modal-body text-center">
        Are you sure you want to delete <br>
        <strong><?= $row['product_name'] ?></strong> ?
      </div>

      <div class="modal-footer">
        <a href="?delete=<?= $row['product_id'] ?>" class="btn btn-danger">
            Delete
        </a>
      </div>

    </div>
  </div>
</div>

                <?php } ?>
                </tbody>
            </table>
        </div>
    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>