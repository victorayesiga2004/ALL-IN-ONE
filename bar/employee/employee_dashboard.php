<?php
session_start();
include "../db.php";

/* =========================
   CHECK EMPLOYEE LOGIN
========================= */
if(!isset($_SESSION['employee'])){
    header("Location: ../login.php");
    exit();
}

/* =========================
   FETCH EMPLOYEE NAME
========================= */
$employee_username = $_SESSION['employee'];
$emp_query = mysqli_query($conn, "SELECT name FROM users WHERE username='$employee_username' AND role='employee'");
if($emp_query && mysqli_num_rows($emp_query) == 1){
    $emp_row = mysqli_fetch_assoc($emp_query);
    $employee_name = $emp_row['name'];
} else {
    $employee_name = $employee_username;
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Employee Dashboard</title>
<meta name="viewport" content="width=device-width, initial-scale=1">

<!-- Bootstrap CSS -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">

<style>
body{ background:#f4f6f9; }
.sidebar{
    height:100vh;
    background:#212529;
    color:white;
    padding-top:20px;
}
.sidebar a{
    color:white;
    display:block;
    padding:12px 20px;
    text-decoration:none;
    border-radius:8px;
    margin:5px 10px;
}
.sidebar a:hover{
    background:#0072ff;
    color:white;
    text-decoration:none;
}
.content{
    margin-left:220px;
    padding:20px;
}
.card{ border-radius:15px; border:none; }
.page-title{ font-weight:600; }
</style>
</head>
<body>

<!-- Sidebar -->
<div class="sidebar position-fixed">
    <h4 class="text-center mb-4">Employee Panel</h4>
    <a href="employee_dashboard.php"><i class="bi bi-house-door me-2"></i> Dashboard</a>
    <a href="employee_products.php"><i class="bi bi-box-seam me-2"></i> Products</a>
    <a href="employee_daysale.php"><i class="bi bi-receipt me-2"></i> Day Sales</a>
    <a href="employee_profile.php"><i class="bi bi-person-lines-fill me-2"></i> Profile</a>
    <a href="logout.php"><i class="bi bi-box-arrow-right me-2"></i> Logout</a>
</div>

<!-- Main Content -->
<div class="content">
    <h3 class="mb-4 page-title">
        <i class="bi bi-speedometer2 me-2"></i> Welcome, <strong><?= htmlspecialchars($employee_name) ?></strong>
    </h3>

    <div class="row">
        <div class="col-md-4">
            <div class="card shadow p-3">
                <h5><i class="bi bi-box-seam me-2"></i> Products</h5>
                <p>View and manage available products.</p>
                <a href="employee_products.php" class="btn btn-primary btn-sm">Go to Products</a>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card shadow p-3">
                <h5><i class="bi bi-bell-fill me-2"></i> Notifications</h5>
                <p>See any updates or alerts.</p>
                <a href="#" class="btn btn-primary btn-sm disabled">View Notifications</a>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card shadow p-3">
                <h5><i class="bi bi-person-lines-fill me-2"></i> Profile</h5>
                <p>View your account details.</p>
                <a href="employee_profile.php" class="btn btn-primary btn-sm">View Profile</a>
            </div>
        </div>
    </div>
</div>

</body>
</html>