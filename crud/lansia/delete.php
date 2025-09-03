<?php
require_once '../../auth/auth_check.php';
requireLogin();
require_once '../../config/database.php';

if (!isset($_GET['id'])) {
    header("Location: index.php?error=1");
    exit;
}

try {
    $pdo->beginTransaction();

    // Hapus data pemeriksaan lansia terlebih dahulu
    $stmt = $pdo->prepare("DELETE FROM pemeriksaan_lansia WHERE lansia_id = ?");
    $stmt->execute([$_GET['id']]);

    // Hapus data lansia
    $stmt = $pdo->prepare("DELETE FROM lansia WHERE id = ?");
    $stmt->execute([$_GET['id']]);

    $pdo->commit();
    header("Location: index.php?success=3");
    exit;
} catch (PDOException $e) {
    $pdo->rollBack();
    error_log("Error deleting lansia: " . $e->getMessage());
    header("Location: index.php?error=1");
    exit;
}
