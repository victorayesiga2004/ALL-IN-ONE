<?php
session_start();
include "db.php";

if($_SERVER["REQUEST_METHOD"]=="POST"){
    $username=$_POST['username'];
    $password=md5($_POST['password']);

    $res=mysqli_query($conn,"SELECT * FROM users 
        WHERE username='$username' AND password='$password'");

    if(mysqli_num_rows($res)==1){

        $user = mysqli_fetch_assoc($res);

        // 🔹 ADMIN ACCESS
        if($user['role'] == 'admin'){
            $_SESSION['admin'] = $username;
            header("Location: admin/index.php");
            exit();
        }

        // 🔹 EMPLOYEE ACCESS
        elseif($user['role'] == 'employee'){
            $_SESSION['employee'] = $username;
            header("Location: employee/employee_dashboard.php");
            exit();
        }

    } else {
        $error="Invalid login!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Admin Login</title>
<meta name="viewport" content="width=device-width, initial-scale=1">

<!-- Bootstrap -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<!-- Icons -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">

<style>
body{
    height:100vh;
    background: linear-gradient(135deg,#1e3c72,#2a5298);
    display:flex;
    justify-content:center;
    align-items:center;
}

.login-box{
    width:380px;
    padding:35px;
    border-radius:15px;
    background:rgba(255,255,255,0.1);
    backdrop-filter:blur(10px);
    box-shadow:0 15px 35px rgba(0,0,0,0.4);
    color:white;
}

.login-box h2{
    font-weight:bold;
    margin-bottom:25px;
}

.form-control{
    background:rgba(255,255,255,0.2);
    border:none;
    color:white;
}

.form-control:focus{
    background:rgba(255,255,255,0.3);
    box-shadow:none;
    color:white;
}

.btn-login{
    background:#00c6ff;
    border:none;
    font-weight:bold;
}

.btn-login:hover{
    background:#0072ff;
}

.error{
    color:#ffb3b3;
    margin-bottom:15px;
}
</style>

</head>
<body>

<div class="login-box text-center">

    <h2><i class="bi bi-shield-lock me-2"></i> All In One</h2>

    <?php if(isset($error)) echo "<div class='error'>$error</div>"; ?>

    <form method="POST">

        <div class="mb-3 text-start">
            <label>Username</label>
            <div class="input-group">
                <span class="input-group-text bg-transparent text-white border-0">
                    <i class="bi bi-person"></i>
                </span>
                <input type="text" name="username" class="form-control" placeholder="Enter Username" required>
            </div>
        </div>

        <div class="mb-4 text-start">
            <label>Password</label>
            <div class="input-group">
                <span class="input-group-text bg-transparent text-white border-0">
                    <i class="bi bi-lock"></i>
                </span>
                <input type="password" name="password" class="form-control" placeholder="Enter Password" required>
            </div>
        </div>

        <button type="submit" class="btn btn-login w-100 text-white">
            <i class="bi bi-box-arrow-in-right me-2"></i> Login
        </button>

    </form>

</div>

</body>
</html>
