<?php
require_once 'auth.php';
require_once 'config.php';
requireLogin();
requireAdmin();

$stmt = $conn->prepare('SELECT id, username, email, role, created_at FROM users ORDER BY id ASC');
$users = [];
if ($stmt) {
    $stmt->execute();
    $result = $stmt->get_result();
    while ($row = $result->fetch_assoc()) {
        $users[] = $row;
    }
    $stmt->close();
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="style.css?">
</head>
<body>
<?php include 'navbar.php'; ?>

<h2>Admin Dashboard</h2>

<div class="cards">
    <div class="card">
        <h3>Registered Users</h3>
        <p><?php echo count($users); ?></p>
    </div>
    <div class="card">
        <h3>Access Level</h3>
        <p style="font-size:1.2rem;">Admin</p>
    </div>
</div>

<div class="report-section">
    <h3>User Directory</h3>
    <?php if (!empty($users)): ?>
    <table class="report-table">
        <tr>
            <th>ID</th><th>Username</th><th>Email</th>
            <th>Role</th><th>Registered</th>
        </tr>
        <?php foreach ($users as $u): ?>
        <tr>
            <td><?php echo htmlspecialchars($u['id']); ?></td>
            <td><?php echo htmlspecialchars($u['username']); ?></td>
            <td><?php echo htmlspecialchars($u['email']); ?></td>
            <td><?php echo htmlspecialchars($u['role']); ?></td>
            <td><?php echo htmlspecialchars($u['created_at']); ?></td>
        </tr>
        <?php endforeach; ?>
    </table>
    <?php else: ?>
        <p>No users found.</p>
    <?php endif; ?>
</div>

</body>
</html>
