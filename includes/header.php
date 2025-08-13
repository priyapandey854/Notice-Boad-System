<div class="main-header">
    <button class="mobile-menu-toggle" onclick="toggleSidebar()">☰ Menu</button>
    <div class="d-flex justify-between align-center w-100">
        <div>
            <h1 class="header-title"><?php echo isset($page_title) ? $page_title : 'Admin Panel'; ?></h1>
            <div class="header-breadcrumb">
                <?php echo isset($breadcrumb) ? $breadcrumb : 'Dashboard'; ?>
            </div>
        </div>
        <div class="d-flex align-center">
            <?php
            $adminid=$_SESSION['nbid'];
            $ret=mysqli_query($con,"select AdminName from tbladmin where ID='$adminid'");
            $row=mysqli_fetch_array($ret);
            $name=$row['AdminName'];
            ?>
            <div style="margin-right: 20px;">
                <strong>Welcome, <?php echo $name; ?></strong>
            </div>
            <a href="logout.php" class="btn btn-danger">Logout</a>
        </div>
    </div>
</div>

<script>
function toggleSidebar() {
    document.querySelector('.sidebar').classList.toggle('active');
}
</script>
