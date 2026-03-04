<?php
session_start();
include "../db.php";
include "admin_layout.php";

/* =========================
   CHECK ADMIN LOGIN
========================= */
if(!isset($_SESSION['admin'])){
    header("Location: ../login.php");
    exit();
}

/* =========================
   FETCH THE LATEST EMPLOYEE STOCK INCREASE
========================= */
// Get the latest record where employee_id is a non-admin user
$query = mysqli_query($conn, "
    SELECT sm.*, p.product_name, u.name AS employee_name
    FROM stock_movements sm
    JOIN products p ON sm.product_id = p.product_id
    JOIN users u ON sm.employee_id = u.username
    WHERE u.role = 'employee'
    ORDER BY sm.created_at DESC
    LIMIT 1
");

if(!$query){
    die("Database Query Error: " . mysqli_error($conn));
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Stock Notification</title>
<meta name="viewport" content="width=device-width, initial-scale=1">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">

<style>
body{ background:#f4f6f9; }
.card{ border-radius:15px; border:none; margin-bottom:15px; }
.card-header{ font-weight:600; background:#f8f9fa; }
.page-title{ font-weight:600; margin-bottom:25px; }
</style>
</head>
<body>

<div class="container mt-4">

<h3 class="mb-4 page-title">
<i class="bi bi-bell-fill me-2"></i>Latest Employee Stock Increase
</h3>

<?php 
if(mysqli_num_rows($query) > 0){ 
    $row = mysqli_fetch_assoc($query); ?>

    <div class="card shadow">
        <div class="card-header">
            Employee: <strong><?= htmlspecialchars($row['employee_name']) ?></strong>
        </div>
        <div class="card-body">
            <p>
                Increased <strong><?= htmlspecialchars($row['product_name']) ?></strong> by 
                <strong><?= $row['added_stock'] ?></strong> units.
            </p>
            <p>
                Old: <?= $row['old_stock'] ?> | New: <?= $row['new_stock'] ?>
            </p>
            <small class="text-muted"><?= $row['created_at'] ?></small>
        </div>
    </div>

<?php } else { ?>
    <div class="text-center text-muted">
        No employee stock increases yet.
    </div>
<?php } ?>

</div>

</body>
</html>