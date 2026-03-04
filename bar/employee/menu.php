<?php
if(session_status() === PHP_SESSION_NONE){
    session_start();
}
?>

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">

<style>
.sidebar{
    width:220px;
    height:100vh;
    position:fixed;
    top:0;
    left:0;
    background:#212529;
    padding-top:20px;
}

.sidebar a{
    display:block;
    color:#ccc;
    padding:12px 20px;
    text-decoration:none;
    font-size:15px;
}

.sidebar a:hover{
    background:#343a40;
    color:#fff;
}

.sidebar-title{
    color:white;
    text-align:center;
    margin-bottom:25px;
    font-weight:600;
}

.content{
    margin-left:220px;
    padding:20px;
}
</style>

<div class="sidebar">

    <div class="sidebar-title">
        <i class="bi bi-person-circle me-2"></i>
        Employee Panel
    </div>

    <a href="employee_dashboard.php">
        <i class="bi bi-speedometer2 me-2"></i>
        Dashboard
    </a>

    <a href="employee_products.php">
        <i class="bi bi-box-seam me-2"></i>
        Products
    </a>

    <a href="employee_daysale.php">
        <i class="bi bi-receipt me-2"></i>
        Day Sales
    </a>

    <hr style="border-color:#444;">

    <a href="logout.php" style="color:#ff6b6b;">
        <i class="bi bi-box-arrow-right me-2"></i>
        Logout
    </a>

</div>