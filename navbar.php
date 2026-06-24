<?php
require_once 'auth.php';
$activePage = basename($_SERVER['PHP_SELF']);
?>
<nav class="navbar">
    <div class="navbar-links">
        <a href="index.php"  class="<?php echo $activePage === 'index.php'  ? 'active' : ''; ?>">Home</a>
        <a href="report.php" class="<?php echo $activePage === 'report.php' ? 'active' : ''; ?>">Reports</a>
        <?php if (isAdmin()): ?>
            <a href="add.php"    class="<?php echo $activePage === 'add.php'    ? 'active' : ''; ?>">+ Add</a>
            <a href="admin.php"  class="<?php echo $activePage === 'admin.php'  ? 'active' : ''; ?>">Users</a>
        <?php endif; ?>
    </div>
    <div class="navbar-user">
        <span><?php echo htmlspecialchars(getUsername()); ?></span>
        <span class="badge-<?php echo isAdmin() ? 'admin' : 'staff'; ?>"><?php echo isAdmin() ? 'Admin' : 'Staff'; ?></span>
        <a href="logout.php" class="btn-logout">Logout</a>
    </div>
</nav>
