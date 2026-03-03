<?php
include 'includes/auth.php';
include 'config/database.php';

error_reporting(E_ALL);
ini_set('display_errors', 1);

if ($_SESSION['role'] != 'admin') {
    die("Akses ditolak!");
}

if (isset($_GET['id'])) {

    $id = intval($_GET['id']);

    // Langsung hapus tanpa cek role (karena admin sudah difilter di users.php)
    $stmt = $conn->prepare("DELETE FROM users WHERE id = ?");
    $stmt->bind_param("i", $id);

    if ($stmt->execute()) {
        header("Location: users.php");
        exit;
    } else {
        echo "Gagal menghapus: " . $stmt->error;
    }
}