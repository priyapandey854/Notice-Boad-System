<?php
session_start();
error_reporting(0);
include('includes/dbconnection.php');

if(isset($_POST['login']))
  {
    $adminuser=$_POST['username'];
    $password=md5($_POST['password']);
    $query=mysqli_query($con,"select ID from tbladmin where  UserName='$adminuser' && Password='$password' ");
    $ret=mysqli_fetch_array($query);
    if($ret>0){
      $_SESSION['nbid']=$ret['ID'];
     header('location:dashboard.php');
    }
    else{
    $msg="Invalid Details.";
    }
  }
  ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Notice Board System - Admin Login</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: #f5f5f5;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        .login-container {
            background: white;
            padding: 40px;
            border: 1px solid #ddd;
            border-radius: 4px;
            width: 100%;
            max-width: 400px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }

        .logo {
            text-align: center;
            margin-bottom: 30px;
        }

        .logo h1 {
            color: #2c3e50;
            font-size: 24px;
            margin-bottom: 5px;
        }

        .logo p {
            color: #7f8c8d;
            font-size: 14px;
            margin-bottom: 10px;
        }

        .subtitle {
            color: #2c3e50;
            font-size: 16px;
            margin-bottom: 20px;
            font-weight: bold;
        }

        .alert {
            background: #f8d7da;
            color: #721c24;
            padding: 10px;
            border: 1px solid #f5c6cb;
            border-radius: 4px;
            margin-bottom: 20px;
            text-align: center;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            margin-bottom: 5px;
            color: #2c3e50;
            font-weight: bold;
        }

        .form-control {
            width: 100%;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 4px;
            font-size: 14px;
        }

        .form-control:focus {
            outline: none;
            border-color: #3498db;
        }

        .btn {
            width: 100%;
            padding: 12px;
            background: #3498db;
            color: white;
            border: none;
            border-radius: 4px;
            font-size: 16px;
            cursor: pointer;
            margin-bottom: 15px;
        }

        .btn:hover {
            background: #2980b9;
        }

        .login-links {
            text-align: center;
            margin-top: 20px;
        }

        .login-links a {
            color: #3498db;
            text-decoration: none;
            font-size: 14px;
            margin: 0 10px;
        }

        .login-links a:hover {
            text-decoration: underline;
        }

        .home-link {
            color: #7f8c8d !important;
            border-top: 1px solid #eee;
            margin-top: 15px;
            padding-top: 15px;
            display: block;
        }
    </style>
</head>

<body>
    <div class="login-container">
        <div class="logo">
            <h1>Notice Board System</h1>
            <p>Simple Notice Management</p>
            <div class="subtitle">Administrator Login</div>
        </div>
            
        <?php if(isset($msg)): ?>
            <div class="alert">
                <?php echo $msg; ?>
            </div>
        <?php endif; ?>
        
        <form action="" method="post" name="login">
            <div class="form-group">
                <label>Username</label>
                <input class="form-control" type="text" name="username" placeholder="Enter username" required="true">
            </div>
            
            <div class="form-group">
                <label>Password</label>
                <input class="form-control" type="password" name="password" placeholder="Enter password" required="true">
            </div>
            
            <button class="btn" type="submit" name="login">Sign In</button>
        </form>
        
        <div class="login-links">
            <a href="forgot-password.php">Forgot Password?</a>
            <br>
            <a href="index.php" class="home-link">← Back to Home</a>
        </div>
    </div>
</body>
</html>
