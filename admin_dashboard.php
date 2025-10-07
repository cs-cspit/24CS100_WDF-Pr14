<?php
session_start();
include 'connect.php';
if (!isset($_SESSION['username']) || $_SESSION['role'] != 'admin') {
    echo "Access denied. Admins only.";
    exit;
}
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $stmt = $conn->prepare("DELETE FROM users WHERE user_id=?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    header("Location: admin_dashboard.php");
    exit;
}
if (isset($_POST['update'])) {
    $id = intval($_POST['user_id']);
    $username = trim($_POST['username']);
    $role = $_POST['role'];
    $stmt = $conn->prepare("UPDATE users SET username=?, role=? WHERE user_id=?");
    $stmt->bind_param("ssi", $username, $role, $id);
    $stmt->execute();
    header("Location: admin_dashboard.php");
    exit;
}
$result = $conn->query("SELECT * FROM users");
?>

<h2>Admin Dashboard - Manage Users</h2>
<table border="1">
<tr>
<th>ID</th>
<th>Username</th>
<th>Role</th>
<th>Actions</th>
</tr>
<?php while($row = $result->fetch_assoc()): ?>
<tr>
<td><?= $row['user_id'] ?></td>
<td><?= htmlspecialchars($row['username']) ?></td>
<td><?= $row['role'] ?></td>
<td>
    <a href="admin_dashboard.php?edit=<?= $row['user_id'] ?>">Edit</a> | 
    <a href="admin_dashboard.php?delete=<?= $row['user_id'] ?>" onclick="return confirm('Delete this user?')">Delete</a>
</td>
</tr>
<?php endwhile; ?>
</table>

<?php

if (isset($_GET['edit'])) {
    $id = intval($_GET['edit']);
    $stmt = $conn->prepare("SELECT * FROM users WHERE user_id=?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result2 = $stmt->get_result();
    $user = $result2->fetch_assoc();
?>
<h3>Edit User</h3>
<form method="post">
    <input type="hidden" name="user_id" value="<?= $user['user_id'] ?>">
    Username: <input type="text" name="username" value="<?= htmlspecialchars($user['username']) ?>"><br>
    Role:
    <select name="role">
        <option value="admin" <?= $user['role']=='admin'?'selected':'' ?>>Admin</option>
        <option value="user" <?= $user['role']=='user'?'selected':'' ?>>User</option>
    </select><br>
    <input type="submit" name="update" value="Update User">
</form>
<?php } ?>

<br><a href="logout.php">Logout</a>
