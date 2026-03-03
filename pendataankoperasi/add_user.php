<?php
include 'includes/auth.php';
include 'config/database.php';

if ($_SESSION['role'] != 'admin') {
    header("Location: dashboard.php");
    exit;
}

if (isset($_POST['submit'])) {

    $username = $_POST['username'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $role     = $_POST['role'];

    $stmt = mysqli_prepare($conn, "INSERT INTO users (username,password,role) VALUES (?,?,?)");
    mysqli_stmt_bind_param($stmt, "sss", $username, $password, $role);
    mysqli_stmt_execute($stmt);

    header("Location: dashboard.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Tambah User</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body class="add-page">

<?php include 'includes/sidebar.php'; ?>

<div class="main">
    <div class="topbar">
        <h1>Tambah User</h1>
        <div class="profile">
            <?= $_SESSION['username']; ?>
        </div>
    </div>

    <div class="form-card">
        <form method="POST">
            <div class="form-group">
                <label>Username</label>
                <input type="text" name="username" required>
            </div>

            <div class="form-group">
                <label>Password</label>
                <input type="password" name="password" required>
            </div>

            <div class="form-group">
                <label>Role</label>
                <select name="role">
                    <option value="anggota">Anggota</option>
                    <option value="admin">Admin</option>
                </select>
            </div>

            <button class="btn" name="submit">Tambah User</button>
        </form>
    </div>
</div>

</body>
</html>