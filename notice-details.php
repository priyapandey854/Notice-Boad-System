<?php 
include('includes/dbconnection.php'); ?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
<title>Notice Details - Notice Board System</title>
<link rel="stylesheet" href="css/public-style.css">
</head>
<body>
    <div class="main-container">
        <!-- Header -->
        <div class="header">
            <div class="header-content">
                <div class="logo">
                    <h1>Notice Board <b>System</b></h1>
                </div>
                <div class="nav-links">
                    <a href="index.php">Home</a>
                    <a href="login.php">Admin Login</a>
                </div>
            </div>
        </div>

        <!-- Notice Details -->
        <div class="notice-details">
            <a href="index.php" class="back-btn">← Back to Notices</a>
            
            <?php 
            $nid = intval($_GET['nid']);
            $sql = "SELECT * FROM notices where status='active' and id='$nid'";
            $result = $con->query($sql);
            
            if($result && $result->num_rows > 0):
                $row = $result->fetch_assoc(); ?>
                
                <h2 class="detail-title">Notice Details</h2>
                
                <table class="detail-table">
                    <tr>
                        <th>Category</th>
                        <td><?php echo htmlspecialchars($row['category']); ?></td>
                    </tr>
                    <tr>
                        <th>Title</th>
                        <td><?php echo htmlspecialchars($row['title']); ?></td>
                    </tr>
                    <tr>
                        <th>Details</th>
                        <td><?php echo nl2br(htmlspecialchars($row['content'])); ?></td>
                    </tr>
                    <tr>
                        <th>Created On</th>
                        <td><?php echo date('F j, Y \a\t g:i A', strtotime($row['created_at'])); ?></td>
                    </tr>
                </table>
                
            <?php else: ?>
                <div class="empty-state">
                    <div class="icon">Error</div>
                    <h3>Notice Not Found</h3>
                    <p>The notice you're looking for doesn't exist or has been removed.</p>
                    <a href="index.php" class="view-btn" style="margin-top: 15px;">Go Back to Notices</a>
                </div>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>                                		