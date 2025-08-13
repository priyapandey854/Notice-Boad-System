<?php
session_start();
include('includes/dbconnection.php');
if (strlen($_SESSION['nbid']==0)) {
  header('location:logout.php');
} else {

    if(isset($_POST['submit'])) {
        $catname = $_POST['catname'];
        $query = mysqli_query($con, "INSERT INTO tblcategory (categoryName) VALUES ('$catname')");
        if ($query) {
            echo "<script>alert('Category has been added');</script>"; 
            echo "<script>window.location.href = 'category.php'</script>";  
        } else {
            echo "<script>alert('Something went wrong. Please try again');</script>"; 
            echo "<script>window.location.href = 'category.php'</script>"; 
        }
    }

    // For deleting category
    if(isset($_GET['catid'])) {
        $catid = intval($_GET['catid']);
        $sql = mysqli_query($con, "DELETE FROM tblcategory WHERE id='$catid'");
        echo "<script>alert('Category deleted');</script>"; 
        echo "<script>window.location.href = 'category.php'</script>";    
    }
    
    $page_title = "Category Management";
    $breadcrumb = "Home > Category";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Category - Notice Board System</title>
    <link href="css/admin-style.css" rel="stylesheet">
</head>

<body>
    <div class="page-wrapper">
        <?php include_once('includes/sidebar.php'); ?>
        
        <div class="main-content">
            <?php include_once('includes/header.php'); ?>
            
            <div class="content-wrapper">
                <!-- Add Category Form -->
                <div class="card">
                    <div class="card-header">
                        Add New Category
                    </div>
                    <div class="card-body">
                        <form action="" method="post" name="submit">
                            <div class="form-group">
                                <label>Category Name</label>
                                <input class="form-control" type="text" name="catname" placeholder="Enter category name" required>
                            </div>
                            <div class="form-group">
                                <button class="btn btn-primary" type="submit" name="submit">Add Category</button>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- Category List -->
                <div class="card">
                    <div class="card-header">
                        Manage Categories
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Category Name</th>
                                        <th>Creation Date</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $sql = "SELECT * FROM tblcategory ORDER BY id DESC";
                                    $query = mysqli_query($con, $sql);
                                    $cnt = 1;
                                    while ($row = mysqli_fetch_array($query)) {
                                    ?>
                                    <tr>
                                        <td><?php echo $cnt; ?></td>
                                        <td><strong><?php echo $row['categoryName']; ?></strong></td>
                                        <td><?php echo date('M j, Y', strtotime($row['creationDate'])); ?></td>
                                        <td>
                                            <a href="category.php?catid=<?php echo $row['id']; ?>" class="btn btn-danger" onclick="return confirm('Are you sure you want to delete this category?')">Delete</a>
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
