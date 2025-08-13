<?php
session_start();
include('includes/dbconnection.php');
if (strlen($_SESSION['nbid']==0)) {
  header('location:logout.php');
} else {

    if (isset($_GET['id'])) {
        $id = $_GET['id'];
        
        // Fetch the notice
        $sql = "SELECT * FROM notices WHERE id = ?";
        $stmt = $con->prepare($sql);
        $stmt->bind_param('i', $id);
        $stmt->execute();
        $result = $stmt->get_result();
        $notice = $result->fetch_assoc();
        
        // Update notice
        if ($_SERVER["REQUEST_METHOD"] == "POST") {
            $title = $_POST['title'];
            $content = $_POST['content'];
            $status = $_POST['status'];
            $category = $_POST['category'];
            
            $sql = "UPDATE notices SET title = ?, content = ?, status = ?, category = ? WHERE id = ?";
            $stmt = $con->prepare($sql);
            $stmt->bind_param('ssssi', $title, $content, $status, $category, $id);
            if($stmt->execute()) {
                echo "<script>alert('Notice updated successfully');</script>"; 
                echo "<script>window.location.href = 'manage-notices.php'</script>";  
            } else {
                $msg = "Something went wrong. Please try again.";
            }
        }
    } else {
        header('location:manage-notices.php');
    }
    
    $page_title = "Edit Notice";
    $breadcrumb = "Home > Edit Notice";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Edit Notice - Notice Board System</title>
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
                        Edit Notice
                    </div>
                    <div class="card-body">
                        <?php if(isset($msg)): ?>
                            <div class="alert alert-danger">
                                <?php echo $msg; ?>
                            </div>
                        <?php endif; ?>
                        
                        <form action="" method="post">
                            <div class="form-group">
                                <label>Category</label>
                                <select class="form-control" name="category" required>
                                    <option value="">Select Category</option>
                                    <?php
                                    $sql = "SELECT categoryName FROM tblcategory";
                                    $query = mysqli_query($con, $sql);
                                    while ($row = mysqli_fetch_array($query)) {
                                        $selected = ($row['categoryName'] == $notice['category']) ? 'selected' : '';
                                    ?>
                                    <option value="<?php echo $row['categoryName']; ?>" <?php echo $selected; ?>><?php echo $row['categoryName']; ?></option>
                                    <?php } ?>
                                </select>
                            </div>
                            
                            <div class="form-group">
                                <label>Notice Title</label>
                                <input class="form-control" type="text" name="title" value="<?php echo htmlspecialchars($notice['title']); ?>" required>
                            </div>
                            
                            <div class="form-group">
                                <label>Notice Content</label>
                                <textarea class="form-control" name="content" rows="8" required><?php echo htmlspecialchars($notice['content']); ?></textarea>
                            </div>
                            
                            <div class="form-group">
                                <label>Status</label>
                                <select class="form-control" name="status" required>
                                    <option value="active" <?php echo ($notice['status'] == 'active') ? 'selected' : ''; ?>>Active</option>
                                    <option value="inactive" <?php echo ($notice['status'] == 'inactive') ? 'selected' : ''; ?>>Inactive</option>
                                </select>
                            </div>
                            
                            <div class="form-group">
                                <button class="btn btn-primary" type="submit">Update Notice</button>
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
