<div class="sidebar">
    <div class="sidebar-header">
        <h3>Notice Board Admin</h3>
    </div>
    <ul class="sidebar-menu">
        <li>
            <a href="dashboard.php" <?php if(basename($_SERVER['PHP_SELF']) == 'dashboard.php') echo 'class="active"'; ?>>
                Dashboard
            </a>
        </li>
        <li>
            <a href="category.php" <?php if(basename($_SERVER['PHP_SELF']) == 'category.php') echo 'class="active"'; ?>>
                Category
            </a>
        </li>
        <li>
            <a href="add-notices.php" <?php if(basename($_SERVER['PHP_SELF']) == 'add-notices.php') echo 'class="active"'; ?>>
                Add Notice
            </a>
        </li>
        <li>
            <a href="manage-notices.php" <?php if(basename($_SERVER['PHP_SELF']) == 'manage-notices.php') echo 'class="active"'; ?>>
                Manage Notices
            </a>
        </li>
        <li>
            <a href="bwdates-reports.php" <?php if(basename($_SERVER['PHP_SELF']) == 'bwdates-reports.php') echo 'class="active"'; ?>>
                Date Reports
            </a>
        </li>
        <li>
            <a href="admin-profile.php" <?php if(basename($_SERVER['PHP_SELF']) == 'admin-profile.php') echo 'class="active"'; ?>>
                Profile
            </a>
        </li>
        <li>
            <a href="change-password.php" <?php if(basename($_SERVER['PHP_SELF']) == 'change-password.php') echo 'class="active"'; ?>>
                Change Password
            </a>
        </li>
        <li>
            <a href="logout.php">
                Logout
            </a>
        </li>
    </ul>
</div>
