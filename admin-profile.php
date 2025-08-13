<?php
session_start();
include('includes/dbconnection.php');
if (strlen($_SESSION['nbid']==0)) {
  header('location:logout.php');
} else {
    if(isset($_POST['submit'])) {
        $adminid = $_SESSION['nbid'];
        $AName = $_POST['adminname'];
        $mobno = $_POST['mobilenumber'];
        $email = $_POST['email'];
      
        $query = mysqli_query($con, "UPDATE tbladmin SET AdminName='$AName', MobileNumber='$mobno', Email='$email' WHERE ID='$adminid'");
        if ($query) {
            $msg = "Admin profile has been updated.";
        } else {
            $msg = "Something went wrong. Please try again.";
        }
    }
    
    $page_title = "Admin Profile";
    $breadcrumb = "Home > Admin Profile";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Admin Profile - Notice Board System</title>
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
                        Admin Profile
                    </div>
                    <div class="card-body">
                        <?php if(isset($msg)): ?>
                            <div class="alert <?php echo (strpos($msg, 'updated') !== false) ? 'alert-success' : 'alert-danger'; ?>">
                                <?php echo $msg; ?>
                            </div>
                        <?php endif; ?>
                        
                        <?php
                        $adminid = $_SESSION['nbid'];
                        $ret = mysqli_query($con, "SELECT * FROM tbladmin WHERE ID='$adminid'");
                        $row = mysqli_fetch_array($ret);
                        ?>
                        
                        <form action="" method="post" name="submit">
                            <div class="form-group">
                                <label>Admin Name</label>
                                <input class="form-control" type="text" name="adminname" value="<?php echo $row['AdminName']; ?>" required>
                            </div>
                            
                            <div class="form-group">
                                <label>User Name</label>
                                <input class="form-control" type="text" value="<?php echo $row['UserName']; ?>" readonly>
                            </div>
                            
                            <div class="form-group">
                                <label>Email</label>
                                <input class="form-control" type="email" name="email" value="<?php echo $row['Email']; ?>" required>
                            </div>
                            
                            <div class="form-group">
                                <label>Mobile Number</label>
                                <input class="form-control" type="text" name="mobilenumber" value="<?php echo $row['MobileNumber']; ?>" required>
                            </div>
                            
                            <div class="form-group">
                                <label>Registration Date</label>
                                <input class="form-control" type="text" value="<?php echo $row['AdminRegdate']; ?>" readonly>
                            </div>
                            
                            <div class="form-group">
                                <button class="btn btn-primary" type="submit" name="submit">Update Profile</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
<?php } ?>
