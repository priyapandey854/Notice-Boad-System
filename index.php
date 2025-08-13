<?php 
include('includes/dbconnection.php'); ?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
<title>Notice Board System - Public View</title>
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

        <!-- Notice Board -->
        <div class="notice-board">
            <h2 class="board-title">Latest Notices</h2>
            
            <!-- Search Box -->
            <div class="search-container">
                <form method="GET" action="index.php" class="search-form">
                    <div class="search-input-group">
                        <input type="text" name="search" placeholder="Search notices by title, category, or content..." 
                               value="<?php echo isset($_GET['search']) ? htmlspecialchars($_GET['search']) : ''; ?>" 
                               class="search-input">
                        <button type="submit" class="search-btn">Search</button>
                        <?php if(isset($_GET['search']) && !empty($_GET['search'])): ?>
                            <a href="index.php" class="clear-search-btn">Clear</a>
                        <?php endif; ?>
                    </div>
                </form>
            </div>
            
            <?php 
            // Search functionality
            $search = isset($_GET['search']) ? trim($_GET['search']) : '';
            
            if (!empty($search)) {
                $searchTerm = mysqli_real_escape_string($con, $search);
                $sql = "SELECT * FROM notices WHERE status='active' AND (title LIKE '%$searchTerm%' OR category LIKE '%$searchTerm%' OR content LIKE '%$searchTerm%') ORDER BY created_at DESC";
                $searchQuery = true;
            } else {
                $sql = "SELECT * FROM notices WHERE status='active' ORDER BY created_at DESC";
                $searchQuery = false;
            }
            
            $result = $con->query($sql);
            $count = mysqli_num_rows($result);
            
            if($count > 0): ?>
                <?php if($searchQuery): ?>
                    <div class="search-results">
                        <p>Found <strong><?php echo $count; ?></strong> notice(s) matching "<strong><?php echo htmlspecialchars($search); ?></strong>"</p>
                    </div>
                <?php endif; ?>
                
                <table class="notice-table">
                    <thead>
                        <tr>
                            <th width="50">#</th>
                            <th width="150">Category</th>
                            <th>Title</th>
                            <th width="150">Date</th>
                            <th width="100">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        $cnt = 1;
                        while ($row = $result->fetch_assoc()): ?>
                            <tr>
                                <td><?php echo $cnt; ?></td>
                                <td>
                                    <span class="category-badge"><?php echo htmlspecialchars($row['category']); ?></span>
                                </td>
                                <td><strong><?php echo htmlspecialchars($row['title']); ?></strong></td>
                                <td><?php echo date('M j, Y', strtotime($row['created_at'])); ?></td>
                                <td>
                                    <a href="notice-details.php?nid=<?php echo $row['id']; ?>" class="view-btn">View</a>
                                </td>
                            </tr>
                        <?php 
                        $cnt++;
                        endwhile; ?>
                    </tbody>
                </table>
            <?php else: ?>
                <div class="empty-state">
                    <?php if($searchQuery): ?>
                        <div class="icon">Search</div>
                        <h3>No Results Found</h3>
                        <p>No notices found matching "<strong><?php echo htmlspecialchars($search); ?></strong>". Try different keywords.</p>
                        <a href="index.php" class="view-btn" style="margin-top: 15px;">View All Notices</a>
                    <?php else: ?>
                        <div class="icon">Notice</div>
                        <h3>No Notices Available</h3>
                        <p>There are currently no active notices to display.</p>
                    <?php endif; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>
