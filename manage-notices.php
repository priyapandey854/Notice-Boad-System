<?php 
session_start();
include('includes/dbconnection.php');
if (strlen($_SESSION['nbid']==0)) {
  header('location:logout.php');
} else { 
    $page_title = "Manage Notices";
    $breadcrumb = "Home > Manage Notices";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Manage Notices - Notice Board System</title>
    <link href="css/admin-style.css" rel="stylesheet">
</head>

<body>
    <div class="page-wrapper">
        <?php include_once('includes/sidebar.php'); ?>
        
        <div class="main-content">
            <?php include_once('includes/header.php'); ?>
            
            <div class="content-wrapper">
                <div class="card">
                    <div class="card-header d-flex justify-between align-center">
                        <span>Manage Notices</span>
                        <a href="add-notices.php" class="btn btn-success">Add New Notice</a>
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
                                        <th>Created Date</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $sql = "SELECT notices.*, tblcategory.categoryName 
                                            FROM notices 
                                            LEFT JOIN tblcategory ON notices.category = tblcategory.categoryName 
                                            ORDER BY notices.created_at DESC";
                                    $query = mysqli_query($con, $sql);
                                    $cnt = 1;
                                    while ($row = mysqli_fetch_array($query)) {
                                    ?>
                                    <tr>
                                        <td><?php echo $cnt; ?></td>
                                        <td><?php echo $row['categoryName'] ? $row['categoryName'] : $row['category']; ?></td>
                                        <td><strong><?php echo $row['title']; ?></strong></td>
                                        <td>
                                            <span class="status-badge <?php echo ($row['status'] == 'active') ? 'status-active' : 'status-inactive'; ?>">
                                                <?php echo ucfirst($row['status']); ?>
                                            </span>
                                        </td>
                                        <td><?php echo date('M j, Y g:i A', strtotime($row['created_at'])); ?></td>
                                        <td>
                                            <a href="edit_notice.php?id=<?php echo $row['id']; ?>" class="btn btn-warning">Edit</a>
                                            <a href="delete_notice.php?id=<?php echo $row['id']; ?>" class="btn btn-danger" onclick="return confirm('Are you sure you want to delete this notice?')">Delete</a>
                                        </td>
                                    </tr>
                                    <?php 
                                    $cnt++; 
                                    } ?>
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
