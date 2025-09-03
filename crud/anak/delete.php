<?php
require_once '../../auth/auth_check.php';
requireLogin();
require_once '../../config/database.php';

if (isset($_GET['id'])) {
    try {
        $pdo->beginTransaction();

        // Hapus data pemeriksaan anak terlebih dahulu
        $stmt = $pdo->prepare("DELETE FROM pemeriksaan_anak WHERE anak_id = ?");
        $stmt->execute([$_GET['id']]);

        // Hapus data anak
        $stmt = $pdo->prepare("DELETE FROM anak WHERE id = ?");
        $stmt->execute([$_GET['id']]);

        $pdo->commit();
        header("Location: index.php?success=3");
        exit;
    } catch (PDOException $e) {
        $pdo->rollBack();
        error_log("Error deleting child: " . $e->getMessage());
        header("Location: index.php?error=1");
        exit;
    }
} else {
    header("Location: index.php");
    exit;
}
