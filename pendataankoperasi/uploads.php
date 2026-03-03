<?php
include 'includes/auth.php';
include 'includes/header.php';
include 'includes/sidebar.php';
include 'config/database.php';

if($_SESSION['role'] != 'admin') { // hanya anggota bisa upload
    $username = $_SESSION['username'];

    if(isset($_POST['submit'])) {
        if(isset($_FILES['file']) && $_FILES['file']['error'] == 0) {
            $filename = basename($_FILES['file']['name']);
            $targetDir = "uploads/";
            $targetFile = $targetDir . $filename;

            // Upload file
            if(move_uploaded_file($_FILES['file']['tmp_name'], $targetFile)) {
                // Simpan di database
                $stmt = mysqli_prepare($conn, "INSERT INTO files (filename, uploaded_by, status) VALUES (?, ?, 'pending')");
                mysqli_stmt_bind_param($stmt, "ss", $filename, $username);
                mysqli_stmt_execute($stmt);

                $msg = "File berhasil diupload, menunggu verifikasi admin.";
            } else {
                $msg = "Gagal upload file.";
            }
        } else {
            $msg = "Tidak ada file yang diupload.";
        }
    }
} else {
    header("Location: dashboard.php"); // admin tidak boleh akses halaman ini
    exit;
}
?>

<div class="main">
    <div class="topbar">
        <h1>Upload Bukti Transfer</h1>
    </div>

    <?php if(isset($msg)) echo "<p>$msg</p>"; ?>

    <form method="POST" enctype="multipart/form-data">
        <label for="file">Pilih File Bukti Transfer:</label><br>
        <input type="file" name="file" id="file" required><br><br>
        <button type="submit" name="submit">Upload</button>
    </form>
</div>

<?php include 'includes/footer.php'; ?>