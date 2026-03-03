<?php
include 'includes/auth.php';
include 'includes/header.php';
include 'includes/sidebar.php';
include 'config/database.php';

// ========================
// LOGIC HAPUS FILE (ADMIN ONLY)
// ========================
if (isset($_POST['delete_id']) && $_SESSION['role'] == 'admin') {
    $id = intval($_POST['delete_id']);
    $stmt = mysqli_prepare($conn, "SELECT filename FROM files WHERE id=?");
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);

    if ($data = mysqli_fetch_assoc($result)) {
        $filePath = "uploads/" . $data['filename'];
        if (file_exists($filePath)) unlink($filePath);

        $stmt = mysqli_prepare($conn, "DELETE FROM files WHERE id=?");
        mysqli_stmt_bind_param($stmt, "i", $id);
        mysqli_stmt_execute($stmt);
    }
    header("Location: dashboard.php");
    exit;
}

// ========================
// LOGIC APPROVE / REJECT (ADMIN)
// ========================
if($_SESSION['role'] == 'admin' && isset($_GET['action'], $_GET['id'])) {
    $id = intval($_GET['id']);
    if($_GET['action'] === 'approve') {
        mysqli_query($conn, "UPDATE files SET status='approved' WHERE id=$id");
    } elseif($_GET['action'] === 'reject') {
        mysqli_query($conn, "UPDATE files SET status='rejected' WHERE id=$id");
    }
    header("Location: dashboard.php");
    exit;
}

// ========================
// STATISTIK
// ========================
$totalUsers = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM users"))['total'];
$totalFiles = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM files"))['total'];

// Status card untuk anggota
if($_SESSION['role'] != 'admin') {
    $username = mysqli_real_escape_string($conn, $_SESSION['username']);
    $lastFile = mysqli_query($conn, "SELECT status FROM files WHERE uploaded_by='$username' ORDER BY uploaded_at DESC LIMIT 1");
    $lastFileData = mysqli_fetch_assoc($lastFile);

    if($lastFileData) {
        switch($lastFileData['status']) {
            case 'approved': $statusCard = "Paid"; break;
            case 'rejected': $statusCard = "Unpaid"; break;
            default: $statusCard = "Pending"; break;
        }
    } else {
        $statusCard = "No File";
    }
} else {
    $statusCard = "Online";
}
?>

<div class="main">
    <div class="topbar">
        <h1>Dashboard</h1>
        <div class="profile">
            <?= $_SESSION['username']; ?> (<?= $_SESSION['role']; ?>)
        </div>
    </div>

    <?php if($_SESSION['role'] == 'admin'): ?>
        <a href="add_user.php"><button class="btn">+ Add User</button></a>
        <br><br>
    <?php endif; ?>

    <!-- ================= CARDS ================= -->
    <div class="cards">
        <div class="card">
            <h3>Total Users</h3>
            <p><?= $totalUsers ?></p>
        </div>
        <div class="card">
            <h3>Total Files</h3>
            <p><?= $totalFiles ?></p>
        </div>
        <div class="card">
            <h3>Status</h3>
            <p><?= $statusCard ?></p>
        </div>
    </div>

    <!-- ================= FILE SECTION ================= -->
    <div class="file-section">
        <h2>
            <?php if($_SESSION['role'] == 'admin'): ?>
                File Masuk (Pending Verification)
            <?php else: ?>
                File Saya
            <?php endif; ?>
        </h2>

        <div class="file-list">
        <?php
        if($_SESSION['role'] == 'admin') {
            // Admin lihat semua file pending
            $query = mysqli_query($conn, "SELECT * FROM files WHERE status='pending' ORDER BY uploaded_at DESC");
        } else {
            // User lihat file mereka sendiri
            $username = mysqli_real_escape_string($conn, $_SESSION['username']);
            $query = mysqli_query($conn, "SELECT * FROM files WHERE uploaded_by='$username' ORDER BY uploaded_at DESC");
        }

        while($row = mysqli_fetch_assoc($query)) {
            // Status file untuk anggota
            if($_SESSION['role'] != 'admin') {
                $fileStatus = $row['status'] === 'approved' ? "Paid" : ($row['status'] === 'rejected' ? "Unpaid" : "Pending");
            }
        ?>
            <div class="file-item">
                <div>
                    <strong><?= $row['filename']; ?></strong><br>
                    <small><?= $row['uploaded_at']; ?></small>
                    <?php if($_SESSION['role'] == 'admin'): ?>
                        <br><small>Upload by: <?= $row['uploaded_by']; ?></small>
                    <?php else: ?>
                        <br><small>Status: <?= $fileStatus ?></small>
                    <?php endif; ?>
                </div>

                <div class="file-actions">
                    <a href="uploads/<?= $row['filename']; ?>" download class="btn-download">Download</a>

                    <?php if($_SESSION['role'] == 'admin'): ?>
                        <a href="dashboard.php?action=approve&id=<?= $row['id']; ?>" class="btn-approve"
                           onclick="return confirm('Setujui transfer ini?')">Approve</a>
                        <a href="dashboard.php?action=reject&id=<?= $row['id']; ?>" class="btn-reject"
                           onclick="return confirm('Tolak transfer ini?')">Reject</a>

                        <form method="POST" style="display:inline;">
                            <input type="hidden" name="delete_id" value="<?= $row['id']; ?>">
                            <button type="submit" class="btn-delete"
                                onclick="return confirm('Hapus file ini?')">Hapus</button>
                        </form>
                    <?php endif; ?>
                </div>
            </div>
        <?php } ?>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>