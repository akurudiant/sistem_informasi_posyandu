<?php
require_once '../../auth/auth_check.php';
requireLogin();
require_once '../../config/database.php';

// Terima ID dari POST, bukan GET
if (!isset($_POST['id']) || empty($_POST['id'])) {
    header("Location: index.php?error=no_id");
    exit;
}

$id = $_POST['id']; // Gunakan POST

try {
    $pdo->beginTransaction();

    // Optional: Cek apakah ID ada
    $stmt = $pdo->prepare("SELECT id FROM vaksin WHERE id = ?");
    $stmt->execute([$id]);
    if ($stmt->rowCount() === 0) {
        $pdo->rollBack();
        header("Location: index.php?error=not_found");
        exit;
    }

    // Set NULL di pemeriksaan jika terhubung
    $stmt = $pdo->prepare("UPDATE pemeriksaan_anak SET vaksin_id = NULL WHERE vaksin_id = ?");
    $stmt->execute([$id]);

    // Hapus vaksin
    $stmt = $pdo->prepare("DELETE FROM vaksin WHERE id = ?");
    $stmt->execute([$id]);

    $pdo->commit();
    header("Location: index.php?success=3");
    exit;
} catch (PDOException $e) {
    $pdo->rollBack();
    error_log("Error deleting vaccine: " . $e->getMessage());
    header("Location: index.php?error=1");
    exit;
}
