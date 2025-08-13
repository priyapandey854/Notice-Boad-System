<?php 
session_start();
include('includes/dbconnection.php');
if (strlen($_SESSION['nbid']==0)) {
  header('location:logout.php');
} else { 
    $page_title = "Dashboard";
    $breadcrumb = "Home > Dashboard";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Dashboard - Notice Board System</title>
    <link href="css/admin-style.css" rel="stylesheet">
</head>

<body>
    <div class="page-wrapper">
        <?php include_once('includes/sidebar.php'); ?>
        
        <div class="main-content">
            <?php include_once('includes/header.php'); ?>
            
            <div class="content-wrapper">
                <!-- Stats Cards -->
                <div class="stats-container">
                    <?php
                    $query = mysqli_query($con, "select id from notices");
                    $total_notices = mysqli_num_rows($query);
                    
                    $query1 = mysqli_query($con, "select id from notices where status='active'");
                    $active_notices = mysqli_num_rows($query1);
                    
                    $query2 = mysqli_query($con, "select id from notices where status='inactive'");
                    $inactive_notices = mysqli_num_rows($query2);
                    
                    $query3 = mysqli_query($con, "select id from tblcategory");
                    $total_categories = mysqli_num_rows($query3);
                    ?>
                    
                    <div class="stat-box">
                        <div class="stat-number"><?php echo $total_notices; ?></div>
                        <div class="stat-label">Total Notices</div>
                    </div>
                    
                    <div class="stat-box">
                        <div class="stat-number" style="color: #27ae60;"><?php echo $active_notices; ?></div>
                        <div class="stat-label">Active Notices</div>
                    </div>
                    
                    <div class="stat-box">
                        <div class="stat-number" style="color: #e74c3c;"><?php echo $inactive_notices; ?></div>
                        <div class="stat-label">Inactive Notices</div>
                    </div>
                    
                    <div class="stat-box">
                        <div class="stat-number" style="color: #f39c12;"><?php echo $total_categories; ?></div>
                        <div class="stat-label">Categories</div>
                    </div>
                </div>
                
                <!-- Recent Notices -->
                <div class="card">
                    <div class="card-header">
                        Recent Notices
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Category</th>
                                        <th>Title</th>
                                        <th>Status</th>
                                        <th>Date</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $sql = "SELECT notices.*, tblcategory.categoryName 
                                            FROM notices 
                                            JOIN tblcategory ON notices.category = tblcategory.categoryName 
                                            ORDER BY notices.created_at DESC 
                                            LIMIT 10";
                                    $query = mysqli_query($con, $sql);
                                    $cnt = 1;
                                    while ($row = mysqli_fetch_array($query)) {
                                    ?>
                                    <tr>
                                        <td><?php echo $cnt; ?></td>
                                        <td><?php echo $row['categoryName']; ?></td>
                                        <td><?php echo $row['title']; ?></td>
                                        <td>
                                            <span class="status-badge <?php echo ($row['status'] == 'active') ? 'status-active' : 'status-inactive'; ?>">
                                                <?php echo $row['status']; ?>
                                            </span>
                                        </td>
                                        <td><?php echo date('M j, Y', strtotime($row['created_at'])); ?></td>
                                        <td>
                                            <a href="edit_notice.php?id=<?php echo $row['id']; ?>" class="btn btn-warning">Edit</a>
                                            <a href="delete_notice.php?id=<?php echo $row['id']; ?>" class="btn btn-danger" onclick="return confirm('Are you sure?')">Delete</a>
                                        </td>
                                    </tr>
                                    <?php 
                                    $cnt++; 
                                    } ?>
                                </tbody>
                            </table>
                        </div>
                        
                        <div class="text-center mt-20">
                            <a href="manage-notices.php" class="btn btn-primary">View All Notices</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
<?php } ?>
