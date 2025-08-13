<?php
session_start();
error_reporting(0);
include('includes/dbconnection.php');
if (strlen($_SESSION['nbid']==0)) {
  header('location:logout.php');
} else {
    $page_title = "Between Dates Reports";
    $breadcrumb = "Home > Reports";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Between Dates Reports - Notice Board System</title>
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
                        <h3>Between Dates Reports</h3>
                    </div>
                    <div class="card-body">
                        <form method="post" action="bwdates-reports-details.php" class="form">
                            <?php if(isset($msg)) { ?>
                                <div class="alert alert-danger"><?php echo $msg; ?></div>
                            <?php } ?>
                            
                            <div class="form-group">
                                <label for="fromdate">From Date:</label>
                                <input type="date" id="fromdate" name="fromdate" class="form-control" required>
                            </div>
                            
                            <div class="form-group">
                                <label for="todate">To Date:</label>
                                <input type="date" id="todate" name="todate" class="form-control" required>
                            </div>
                            
                            <div class="form-group text-center">
                                <button type="submit" name="submit" class="btn btn-primary">Generate Report</button>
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
