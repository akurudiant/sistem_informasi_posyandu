<?php
require_once '../../auth/auth_check.php';
requireLogin();
require_once '../../config/database.php';

if (isset($_GET['id'])) {
    try {
        // Cek apakah user mencoba menghapus data mereka sendiri
        if ($_GET['id'] == $_SESSION['user_id']) {
            header("Location: index.php?error=4");
            exit;
        }

        // Hapus data petugas
        $stmt = $pdo->prepare("DELETE FROM petugas WHERE id = ?");
        $stmt->execute([$_GET['id']]);

        header("Location: index.php?success=3");
        exit;
    } catch (PDOException $e) {
        error_log("Error deleting data: " . $e->getMessage());
        header("Location: index.php?error=1");
        exit;
    }
} else {
    header("Location: index.php");
    exit;
}
