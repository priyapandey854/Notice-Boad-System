<?php 
session_start();
include('includes/dbconnection.php');
if (strlen($_SESSION['nbid']==0)) {
  header('location:logout.php');
} else {
    $page_title = "Search Notice";
    $breadcrumb = "Home > Search Notice";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Search Notice - Notice Board System</title>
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
                        <h3>Search Notices</h3>
                    </div>
                    <div class="card-body">
                        <form method="post" class="form">
                            <div class="form-group">
                                <label for="searchtitle">Search by Title:</label>
                                <input type="text" id="searchtitle" name="searchtitle" 
                                       placeholder="Enter notice title to search..." 
                                       class="form-control" 
                                       value="<?php echo isset($_POST['searchtitle']) ? $_POST['searchtitle'] : ''; ?>" 
                                       required>
                            </div>
                            
                            <div class="form-group text-center">
                                <button type="submit" name="search" class="btn btn-primary">Search</button>
                            </div>
                        </form>
                        
                        <?php if(isset($_POST['search'])) {
                            $searchtitle = $_POST['searchtitle'];
                            $sql = "SELECT * FROM notices WHERE title LIKE '%$searchtitle%' ORDER BY created_at DESC";
                            $result = $con->query($sql);
                        ?>
                        
                        <hr>
                        <h4>Search Results for: "<?php echo $searchtitle; ?>"</h4>
                        
                        <div class="table-responsive">
                            <table class="table">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Category</th>
                                        <th>Title</th>
                                        <th>Created By</th>
                                        <th>Created Date</th>
                                        <th>Status</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php 
                                    if ($result->num_rows > 0) {
                                        $cnt = 1;
                                        while ($row = $result->fetch_assoc()): ?>
                                            <tr>
                                                <td><?php echo $cnt; ?></td>
                                                <td><?php echo $row['category']; ?></td>
                                                <td><?php echo $row['title']; ?></td>
                                                <td><?php echo $row['created_by']; ?></td>
                                                <td><?php echo date('Y-m-d', strtotime($row['created_at'])); ?></td>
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
                                            <td colspan="7" class="text-center">No notices found matching your search criteria.</td>
                                        </tr>
                                    <?php } ?>
                                </tbody>
                            </table>
                        </div>
                        <?php } ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
<?php } ?>
