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
   FETCH EMPLOYEE DETAILS
========================= */
$employee_username = $_SESSION['employee'];
$query = mysqli_query($conn, "SELECT * FROM users WHERE username='$employee_username' AND role='employee'");
if(!$query){
    die("Database Query Error: " . mysqli_error($conn));
}

if(mysqli_num_rows($query) == 1){
    $employee = mysqli_fetch_assoc($query);
} else {
    die("Employee not found.");
}

/* =========================
   HANDLE PASSWORD CONFIRMATION BEFORE EDIT
========================= */
$password_error = "";
$show_edit_form = false;

if(isset($_POST['confirm_password_submit'])){
    $current_password = $_POST['current_password'];
    if(md5($current_password) === $employee['password']){
        $show_edit_form = true; // allow editing
    } else {
        $password_error = "Incorrect current password. You cannot edit your profile.";
    }
}

/* =========================
   HANDLE PROFILE UPDATE
========================= */
$update_error = "";
$update_success = "";

if(isset($_POST['update_profile'])){
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];

    if($password !== $confirm_password){
        $update_error = "Passwords do not match!";
        $show_edit_form = true; // keep form open
    } else {
        if(!empty($password)){
            $password_hashed = md5($password);
            $update_query = "
                UPDATE users 
                SET name='$name', username='$username', email='$email', password='$password_hashed'
                WHERE username='$employee_username' AND role='employee'
            ";
        } else {
            $update_query = "
                UPDATE users 
                SET name='$name', username='$username', email='$email'
                WHERE username='$employee_username' AND role='employee'
            ";
        }

        if(mysqli_query($conn, $update_query)){
            $_SESSION['employee'] = $username; // update session
            $update_success = "Profile updated successfully!";
            $query = mysqli_query($conn, "SELECT * FROM users WHERE username='$username' AND role='employee'");
            $employee = mysqli_fetch_assoc($query);
        } else {
            $update_error = "Update failed: " . mysqli_error($conn);
        }
        $show_edit_form = true; // keep form visible after update
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Employee Profile</title>
<meta name="viewport" content="width=device-width, initial-scale=1">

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
.profile-header{ font-weight:600; font-size:22px; margin-bottom:15px; }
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

<div class="content">
    <div class="card shadow p-4 mb-4">
        <div class="profile-header"><i class="bi bi-person-circle me-2"></i> Employee Information</div>
        <div class="profile-item"><strong>Name:</strong> <?= htmlspecialchars($employee['name']) ?></div>
        <div class="profile-item"><strong>Username:</strong> <?= htmlspecialchars($employee['username']) ?></div>
        <div class="profile-item"><strong>Email:</strong> <?= htmlspecialchars($employee['email']) ?></div>
        <div class="mt-3">
            <a class="btn btn-primary btn-sm" data-bs-toggle="collapse" href="#passwordConfirm" role="button" aria-expanded="false" aria-controls="passwordConfirm">
                <i class="bi bi-pencil-square me-1"></i> Edit Profile
            </a>
        </div>
    </div>

    <!-- PASSWORD CONFIRMATION COLLAPSE -->
    <div class="collapse <?= $show_edit_form ? 'show' : '' ?>" id="passwordConfirm">
        <div class="card shadow p-4">

            <?php if(!$show_edit_form): ?>
                <?php if($password_error): ?>
                    <div class="alert alert-danger"><?= htmlspecialchars($password_error) ?></div>
                <?php endif; ?>
                <form method="POST">
                    <div class="mb-3">
                        <label class="form-label">Current Password</label>
                        <input type="password" name="current_password" class="form-control" required>
                    </div>
                    <button type="submit" name="confirm_password_submit" class="btn btn-warning">
                        <i class="bi bi-unlock me-1"></i> Confirm
                    </button>
                </form>
            <?php else: ?>
                <div class="profile-header"><i class="bi bi-pencil-square me-2"></i> Edit Profile</div>

                <?php if($update_error): ?>
                    <div class="alert alert-danger"><?= htmlspecialchars($update_error) ?></div>
                <?php elseif($update_success): ?>
                    <div class="alert alert-success"><?= htmlspecialchars($update_success) ?></div>
                <?php endif; ?>

                <form method="POST">
                    <div class="mb-3">
                        <label class="form-label">Full Name</label>
                        <input type="text" name="name" class="form-control" value="<?= htmlspecialchars($employee['name']) ?>" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Username</label>
                        <input type="text" name="username" class="form-control" value="<?= htmlspecialchars($employee['username']) ?>" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Email</label>
                        <input type="email" name="email" class="form-control" value="<?= htmlspecialchars($employee['email']) ?>" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">New Password (leave blank to keep current)</label>
                        <input type="password" name="password" class="form-control">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Confirm New Password</label>
                        <input type="password" name="confirm_password" class="form-control">
                    </div>

                    <button type="submit" name="update_profile" class="btn btn-success">
                        <i class="bi bi-save me-1"></i> Save Changes
                    </button>
                </form>
            <?php endif; ?>

        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>