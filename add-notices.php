<?php 
session_start();
include('includes/dbconnection.php');
if (strlen($_SESSION['nbid']==0)) {
  header('location:logout.php');
} else {
    if(isset($_POST['submit'])) {
        $title = $_POST['title'];
        $content = $_POST['content'];
        $category = $_POST['category'];
        $admin_id = $_SESSION['nbid'];
        $sql = "INSERT INTO notices (category, title, content, created_by) VALUES (?, ?, ?, ?)";
        $stmt = $con->prepare($sql);
        $stmt->bind_param('sssi', $category, $title, $content, $admin_id);
        if($stmt->execute()) {
            echo "<script>alert('Notice added successfully');</script>"; 
            echo "<script>window.location.href = 'manage-notices.php'</script>";    
        } else {
            $msg = "Something went wrong. Please try again.";
        }
    }
    
    $page_title = "Add Notice";
    $breadcrumb = "Home > Add Notice";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Add Notice - Notice Board System</title>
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
                        Add New Notice
                    </div>
                    <div class="card-body">
                        <?php if(isset($msg)): ?>
                            <div class="alert alert-danger">
                                <?php echo $msg; ?>
                            </div>
                        <?php endif; ?>
                        
                        <form action="" method="post" name="submit">
                            <div class="form-group">
                                <label>Category</label>
                                <select class="form-control" name="category" required>
                                    <option value="">Select Category</option>
                                    <?php
                                    $sql = "SELECT categoryName FROM tblcategory";
                                    $query = mysqli_query($con, $sql);
                                    while ($row = mysqli_fetch_array($query)) {
                                    ?>
                                    <option value="<?php echo $row['categoryName']; ?>"><?php echo $row['categoryName']; ?></option>
                                    <?php } ?>
                                </select>
                            </div>
                            
                            <div class="form-group">
                                <label>Notice Title</label>
                                <input class="form-control" type="text" name="title" placeholder="Enter notice title" required>
                            </div>
                            
                            <div class="form-group">
                                <label>Notice Content</label>
                                <textarea class="form-control" name="content" placeholder="Enter notice content" rows="8" required></textarea>
                            </div>
                            
                            <div class="form-group">
                                <button class="btn btn-primary" type="submit" name="submit">Add Notice</button>
                                <a href="manage-notices.php" class="btn btn-secondary">Cancel</a>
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
