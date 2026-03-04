<?php
if(!isset($_SESSION)){ session_start(); }
$currentPage = basename($_SERVER['PHP_SELF']);
?>

<!DOCTYPE html>
<html>
<head>
<meta name="viewport" content="width=device-width, initial-scale=1">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">

<style>
body{
    background:#f4f6f9;
    overflow-x:hidden;
}

/* SIDEBAR */
.sidebar{
    width:240px;
    height:100vh;
    position:fixed;
    background:#212529;
    padding-top:20px;
}

.sidebar h4{
    color:white;
    text-align:center;
    margin-bottom:30px;
}

.sidebar a{
    display:block;
    color:#adb5bd;
    padding:12px 20px;
    text-decoration:none;
    transition:0.3s;
    font-size:15px;
}

.sidebar a:hover,
.sidebar a.active{
    background:#343a40;
    color:white;
    border-left:4px solid #0d6efd;
}

/* MAIN CONTENT */
.main-content{
    margin-left:240px;
    padding:20px;
}

/* TOP NAVBAR */
.topbar{
    background:white;
    padding:15px;
    border-radius:10px;
    margin-bottom:20px;
    box-shadow:0 2px 10px rgba(0,0,0,0.05);
}
</style>
</head>

<body>

<!-- SIDEBAR -->
<div class="sidebar">
    <h4><i class="bi bi-cup-straw"></i> All In One</h4>

    <a href="index.php" class="<?= ($currentPage=='index.php')?'active':'' ?>">
        <i class="bi bi-speedometer2 me-2"></i> Dashboard
    </a>

    <a href="products.php" class="<?= ($currentPage=='products.php')?'active':'' ?>">
        <i class="bi bi-box-seam me-2"></i> Products
    </a>

    <a href="sales.php" class="<?= ($currentPage=='sales.php')?'active':'' ?>">
        <i class="bi bi-receipt-cutoff me-2"></i> Sales
    </a>

    <a href="daysale.php" class="<?= ($currentPage=='daysale.php')?'active':'' ?>">
        <i class="bi bi-calendar-day me-2"></i> Day Sales
    </a>

    <a href="monthly_profits.php" class="<?= ($currentPage=='monthly_profits.php')?'active':'' ?>">
        <i class="bi bi-graph-up-arrow me-2"></i> Monthly Profits
    </a>

    <li class="nav-item">
<a href="stock_notifications.php" class="nav-link">
<i class="bi bi-bell-fill"></i> Stock Notifications
</a>
</li>

    <a href="logout.php" class="mt-4 text-danger">
        <i class="bi bi-box-arrow-right me-2"></i> Logout
    </a>
</div>

<!-- MAIN CONTENT -->
<div class="main-content">

    <!-- TOP NAVBAR WITH SEARCH -->
    <div class="topbar d-flex justify-content-between align-items-center">

        <h5 class="mb-0">
            <?php echo ucfirst(str_replace(".php","",$currentPage)); ?>
        </h5>

        <!-- SEARCH FORM -->
        <form method="GET" class="d-flex" style="max-width:300px;">
            <input type="text" name="search" class="form-control me-2"
                   placeholder="Search..."
                   value="<?= isset($_GET['search']) ? $_GET['search'] : '' ?>">
            <button class="btn btn-dark">
                <i class="bi bi-search"></i>
            </button>
        </form>

    </div>