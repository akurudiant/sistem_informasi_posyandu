<?php
require_once '../../auth/auth_check.php';
requireLogin();
require_once '../../config/database.php';

if (isset($_GET['id'])) {
    try {
        $pdo->beginTransaction();

        // Hapus data pos pelayanan
        $stmt = $pdo->prepare("DELETE FROM pos_pelayanan WHERE id = ?");
        $stmt->execute([$_GET['id']]);

        $pdo->commit();
        header("Location: index.php?success=3");
        exit;
    } catch (PDOException $e) {
        $pdo->rollBack();
        error_log("Error deleting pos: " . $e->getMessage());
        header("Location: index.php?error=1");
        exit;
    }
} else {
    header("Location: index.php");
    exit;
}
