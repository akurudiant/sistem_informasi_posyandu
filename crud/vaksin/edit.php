<?php
require_once '../../auth/auth_check.php';
requireLogin();
require_once '../../config/database.php';

if (!isset($_GET['id'])) {
    header("Location: index.php?error=1");
    exit;
}

try {
    $stmt = $pdo->prepare("SELECT * FROM vaksin WHERE id = ?");
    $stmt->execute([$_GET['id']]);
    $vaksin = $stmt->fetch();

    if (!$vaksin) {
        header("Location: index.php?error=1");
        exit;
    }
} catch (PDOException $e) {
    error_log("Error fetching vaccine: " . $e->getMessage());
    header("Location: index.php?error=1");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $stmt = $pdo->prepare("UPDATE vaksin SET nama_vaksin = ?, jenis_vaksin = ?, keterangan = ? WHERE id = ?");
        $stmt->execute([
            $_POST['nama_vaksin'],
            $_POST['jenis_vaksin'],
            $_POST['keterangan'],
            $_GET['id']
        ]);

        header("Location: index.php?success=2");
        exit;
    } catch (PDOException $e) {
        error_log("Error updating vaccine: " . $e->getMessage());
        header("Location: index.php?error=1");
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Vaksin - Posyandu</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
</head>

<body class="bg-gray-100">
    <?php include '../../include/header.php'; ?>
    <?php include '../../include/sidebar.php'; ?>

    <main class="lg:ml-64 pt-16 min-h-screen bg-gray-50">
        <div class="p-4 sm:p-6">
            <div class="flex justify-between items-center mb-6">
                <h1 class="text-2xl font-semibold text-gray-800">Edit Vaksin</h1>
                <a href="index.php" class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded-lg flex items-center transition duration-200">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                    </svg>
                    Kembali
                </a>
            </div>

            <div class="bg-white rounded-lg shadow-sm p-6">
                <form method="POST" class="space-y-6">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Nama Vaksin</label>
                        <input type="text" name="nama_vaksin" value="<?= htmlspecialchars($vaksin['nama_vaksin']) ?>" required
                            class="block w-full rounded-lg border border-gray-300 bg-gray-50 px-4 py-2 focus:border-blue-500 focus:ring-blue-500">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Jenis Vaksin</label>
                        <select name="jenis_vaksin" required
                            class="block w-full rounded-lg border border-gray-300 bg-gray-50 px-4 py-2 focus:border-blue-500 focus:ring-blue-500">
                            <option value="">Pilih Jenis Vaksin</option>
                            <option value="Wajib" <?= $vaksin['jenis_vaksin'] === 'Wajib' ? 'selected' : '' ?>>Wajib</option>
                            <option value="Tambahan" <?= $vaksin['jenis_vaksin'] === 'Tambahan' ? 'selected' : '' ?>>Tambahan</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Keterangan</label>
                        <textarea name="keterangan" rows="3"
                            class="block w-full rounded-lg border border-gray-300 bg-gray-50 px-4 py-2 focus:border-blue-500 focus:ring-blue-500"><?= htmlspecialchars($vaksin['keterangan']) ?></textarea>
                    </div>

                    <div class="flex justify-end">
                        <button type="submit" class="bg-blue-500 hover:bg-blue-600 text-white px-6 py-2 rounded-lg transition duration-200">
                            Simpan Perubahan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </main>

    <?php include '../../include/footer.php'; ?>
</body>

</html>