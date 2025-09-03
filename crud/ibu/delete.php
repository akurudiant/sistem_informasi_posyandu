<?php
require_once '../../auth/auth_check.php';
requireLogin();
require_once '../../config/database.php';

if (isset($_GET['id'])) {
    try {
        $pdo->beginTransaction();

        // Hapus data pemeriksaan ibu terlebih dahulu
        $stmt = $pdo->prepare("DELETE FROM pemeriksaan_ibu WHERE ibu_id = ?");
        $stmt->execute([$_GET['id']]);

        // Hapus data ibu
        $stmt = $pdo->prepare("DELETE FROM ibu WHERE id = ?");
        $stmt->execute([$_GET['id']]);

        $pdo->commit();
        header("Location: index.php?success=3");
        exit;
    } catch (PDOException $e) {
        $pdo->rollBack();
        error_log("Error deleting data: " . $e->getMessage());
        header("Location: index.php?error=1");
        exit;
    }
} else {
    header("Location: index.php");
    exit;
}