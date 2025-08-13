<?php
session_start();
error_reporting(0);
include('includes/dbconnection.php');
if (strlen($_SESSION['nbid']==0)) {
  header('location:logout.php');
} else {
    $page_title = "Report Details";
    $breadcrumb = "Home > Reports > Details";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Report Details - Notice Board System</title>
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
                        <a href="bwdates-reports.php" class="btn btn-secondary">Back to Reports</a>
                    </div>
                    <div class="card-body">
                        <?php
                        $fdate = $_POST['fromdate'];
                        $tdate = $_POST['todate'];
                        ?>
                        <h4 class="text-center" style="color: #3498db; margin-bottom: 20px;">
                            Report from <?php echo $fdate ?> to <?php echo $tdate ?>
                        </h4>
                        
                        <div class="table-responsive">
                            <table class="table">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Category</th>
                                        <th>Title</th>
                                        <th>Created By</th>
                                        <th>Status</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php 
                                    $sql = "SELECT * FROM notices WHERE date(created_at) BETWEEN '$fdate' AND '$tdate' ORDER BY created_at DESC";
                                    $result = $con->query($sql);
                                    $cnt = 1;
                                    
                                    if ($result->num_rows > 0) {
                                        while ($row = $result->fetch_assoc()): ?>
                                            <tr>
                                                <td><?php echo $cnt; ?></td>
                                                <td><?php echo $row['category']; ?></td>
                                                <td><?php echo $row['title']; ?></td>
                                                <td><?php echo $row['created_by']; ?></td>
                                                <td>
                                                    <?php if($row['status']=='inactive'){ ?>
                                                        <span class="badge badge-danger">Inactive</span>
                                                    <?php } else { ?>
                                                        <span class="badge badge-success">Active</span>
                                                    <?php } ?>
                                                </td>
                                                <td>
                                                    <a href="edit_notice.php?id=<?php echo $row['id']; ?>" class="btn btn-primary btn-sm">Edit</a>
                                                    <a href="delete_notice.php?id=<?php echo $row['id']; ?>" 
                                                       onclick="return confirm('Do you really want to delete?');" 
                                                       class="btn btn-danger btn-sm">Delete</a>
                                                </td>
                                            </tr>
                                        <?php $cnt++; endwhile; 
                                    } else { ?>
                                        <tr>
                                            <td colspan="6" class="text-center">No notices found for the selected date range.</td>
                                        </tr>
                                    <?php } ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
<?php } ?>
