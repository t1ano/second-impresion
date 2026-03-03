<?php 
include 'includes/auth.php';
include 'config/database.php';

if ($_SESSION['role'] != 'admin') {
    header("Location: dashboard.php");
    exit;
}

include 'includes/header.php';
include 'includes/sidebar.php';
?>

<link rel="stylesheet" href="assets/css/users.css">

<div class="main">
    <div class="topbar">
        <h1>Daftar User</h1>
    </div>
    <div class="user-container">
        <?php
        $stmt = $conn->prepare("SELECT id, username, role FROM users WHERE role != ?");
        $role = 'admin';
        $stmt->bind_param("s", $role);
        $stmt->execute();
        $stmt->bind_result($id, $username, $role);
        while ($stmt->fetch()) {
        ?>
            <div class="user-card">
                <div class="user-info">
                    <h3><?= htmlspecialchars($username); ?></h3>
                    <p>Role: <?= htmlspecialchars($role); ?></p>
                </div>
                <div class="user-actions">
                    <a href="delete_user.php?id=<?= $id; ?>" 
                       class="btn-delete"
                       onclick="return confirm('Yakin ingin menghapus user ini?')">
                       Delete
                    </a>
                </div>
            </div>
        <?php } ?>
    </div>
</div>

<?php include 'includes/footer.php'; ?>