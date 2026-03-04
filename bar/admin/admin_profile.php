<?php
session_start();
include "../db.php";

if(!isset($_SESSION['admin'])){
    header("Location: ../login.php");
    exit();
}

$admin_username = $_SESSION['admin'];
$success = "";
$error = "";
$allow_edit = false;

// Get admin data
$result = mysqli_query($conn,"SELECT * FROM users WHERE username='$admin_username' AND role='admin'");
$admin = mysqli_fetch_assoc($result);

/* =========================
   VERIFY CURRENT PASSWORD
========================= */
if(isset($_POST['verify_password'])){

    $current_password = md5($_POST['current_password']);

    if($current_password === $admin['password']){
        $allow_edit = true;
    } else {
        $error = "Incorrect current password!";
    }
}

/* =========================
   UPDATE PROFILE
========================= */
if(isset($_POST['update_profile'])){

    $name = mysqli_real_escape_string($conn,$_POST['name']);
    $email = mysqli_real_escape_string($conn,$_POST['email']);
    $new_password = $_POST['new_password'];
    $confirm_password = $_POST['confirm_password'];

    if(!empty($new_password)){

        if($new_password !== $confirm_password){
            $error = "New passwords do not match!";
            $allow_edit = true;
        } else {

            $hashed_password = md5($new_password);

            mysqli_query($conn,"
                UPDATE users 
                SET name='$name',
                    email='$email',
                    password='$hashed_password'
                WHERE username='$admin_username'
            ");

            $success = "Profile and password updated successfully!";
        }

    } else {

        mysqli_query($conn,"
            UPDATE users 
            SET name='$name',
                email='$email'
            WHERE username='$admin_username'
        ");

        $success = "Profile updated successfully!";
    }

    // Refresh data
    $result = mysqli_query($conn,"SELECT * FROM users WHERE username='$admin_username'");
    $admin = mysqli_fetch_assoc($result);
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Admin Profile</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">

<style>
.sidebar a {
    text-decoration: none;
    padding: 10px;
    border-radius: 6px;
    transition: 0.3s;
}
.sidebar a:hover { background-color: rgba(255,255,255,0.15); }
.topbar {
    height:60px;
    background:#fff;
    display:flex;
    justify-content:flex-end;
    align-items:center;
    padding:0 20px;
    box-shadow:0 2px 4px rgba(0,0,0,0.1);
}
.profile-card {
    max-width:600px;
    margin:auto;
}
</style>
</head>
<body>

<!-- Topbar -->
<div class="topbar">
    <strong><?= htmlspecialchars($admin['name']) ?></strong>
    <a href="index.php" class="ms-4"><i class="bi bi-speedometer2"></i> Dashboard</a>
    <a href="logout.php" class="ms-3"><i class="bi bi-box-arrow-right"></i> Logout</a>
</div>

<div class="d-flex">

<!-- Sidebar -->
<div class="bg-dark text-white p-3" style="width:250px; min-height:100vh;">
    <h4>All In One</h4>
    <hr>
    <div class="sidebar">
        <a href="index.php" class="text-white d-block mb-3"><i class="bi bi-speedometer2 me-2"></i> Dashboard</a>
        <a href="products.php" class="text-white d-block mb-3"><i class="bi bi-box-seam me-2"></i> Products</a>
        <a href="daysale.php" class="text-white d-block mb-3"><i class="bi bi-calendar-day me-2"></i> Day Sales</a>
        <a href="sales.php" class="text-white d-block mb-3"><i class="bi bi-receipt-cutoff me-2"></i> Sales</a>
        <a href="monthly_profits.php" class="text-white d-block mb-3"><i class="bi bi-graph-up-arrow me-2"></i> Monthly Profits</a>
        <a href="stock_notifications.php" class="text-white d-block mb-3"><i class="bi bi-bell-fill me-2"></i> Stock Notifications</a>
    </div>
</div>

<!-- Main Content -->
<div class="p-5 w-100">

<div class="card shadow profile-card p-4">

<h4 class="mb-4"><i class="bi bi-person-circle me-2"></i>Admin Profile</h4>

<?php if($error): ?>
<div class="alert alert-danger"><?= $error ?></div>
<?php endif; ?>

<?php if($success): ?>
<div class="alert alert-success"><?= $success ?></div>
<?php endif; ?>

<!-- CURRENT INFO -->
<div class="mb-4">
    <p><strong>Full Name:</strong> <?= htmlspecialchars($admin['name']) ?></p>
    <p><strong>Username:</strong> <?= htmlspecialchars($admin['username']) ?></p>
    <p><strong>Email:</strong> <?= htmlspecialchars($admin['email']) ?></p>
</div>

<hr>

<?php if(!$allow_edit && !isset($_POST['update_profile'])): ?>

<form method="POST">
    <label class="form-label"><strong>Enter Current Password to Edit Profile</strong></label>
    <input type="password" name="current_password" class="form-control mb-3" required>
    <button type="submit" name="verify_password" class="btn btn-primary">
        <i class="bi bi-unlock"></i> Verify
    </button>
</form>

<?php else: ?>

<form method="POST">

    <div class="mb-3">
        <label class="form-label">Full Name</label>
        <input type="text" name="name" value="<?= htmlspecialchars($admin['name']) ?>" class="form-control" required>
    </div>

    <div class="mb-3">
        <label class="form-label">Email</label>
        <input type="email" name="email" value="<?= htmlspecialchars($admin['email']) ?>" class="form-control" required>
    </div>

    <hr>

    <div class="mb-3">
        <label class="form-label">New Password (Optional)</label>
        <input type="password" name="new_password" class="form-control">
    </div>

    <div class="mb-3">
        <label class="form-label">Confirm New Password</label>
        <input type="password" name="confirm_password" class="form-control">
    </div>

    <button type="submit" name="update_profile" class="btn btn-success">
        <i class="bi bi-check-circle"></i> Update Profile
    </button>

</form>

<?php endif; ?>

</div>
</div>
</div>

</body>
</html>