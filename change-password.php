<?php
session_start();
include('includes/dbconnection.php');
if (strlen($_SESSION['nbid']==0)) {
  header('location:logout.php');
} else {
    if(isset($_POST['submit'])) {
        $adminid = $_SESSION['nbid'];
        $cpassword = md5($_POST['currentpassword']);
        $newpassword = md5($_POST['newpassword']);
        
        $query = mysqli_query($con, "SELECT ID FROM tbladmin WHERE ID='$adminid' AND Password='$cpassword'");
        $row = mysqli_fetch_array($query);
        if($row > 0) {
            $ret = mysqli_query($con, "UPDATE tbladmin SET Password='$newpassword' WHERE ID='$adminid'");
            $msg = "Your password successfully changed"; 
        } else {
            $msg = "Your current password is wrong";
        }
    }
    
    $page_title = "Change Password";
    $breadcrumb = "Home > Change Password";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Change Password - Notice Board System</title>
    <link href="css/admin-style.css" rel="stylesheet">
</head>

<body>
    <div class="page-wrapper">
        <?php include_once('includes/sidebar.php'); ?>
        
        <div class="main-content">
            <?php include_once('includes/header.php'); ?>
            
            <div class="content-wrapper">
                <div class="card">
                    <div class="card-header">
                        Change Password
                    </div>
                    <div class="card-body">
                        <?php if(isset($msg)): ?>
                            <div class="alert <?php echo (strpos($msg, 'successfully') !== false) ? 'alert-success' : 'alert-danger'; ?>">
                                <?php echo $msg; ?>
                            </div>
                        <?php endif; ?>
                        
                        <form action="" method="post" name="submit">
                            <div class="form-group">
                                <label>Current Password</label>
                                <input class="form-control" type="password" name="currentpassword" placeholder="Enter current password" required>
                            </div>
                            
                            <div class="form-group">
                                <label>New Password</label>
                                <input class="form-control" type="password" name="newpassword" placeholder="Enter new password" required>
                            </div>
                            
                            <div class="form-group">
                                <label>Confirm New Password</label>
                                <input class="form-control" type="password" name="confirmpassword" placeholder="Confirm new password" required>
                            </div>
                            
                            <div class="form-group">
                                <button class="btn btn-primary" type="submit" name="submit" onclick="return checkpass();">Change Password</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
    function checkpass() {
        if(document.querySelector('input[name="newpassword"]').value != document.querySelector('input[name="confirmpassword"]').value) {
            alert('New Password and Confirm Password field does not match');
            document.querySelector('input[name="confirmpassword"]').focus();
            return false;
        }
        return true;
    }
    </script>
</body>
</html>
<?php } ?>
