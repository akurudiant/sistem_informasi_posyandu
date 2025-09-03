<?php
require_once '../../auth/auth_check.php';
requireLogin();
require_once '../../config/database.php';

if (!isset($_GET['id'])) {
    header("Location: index.php?error=1");
    exit;
}

try {
    // Ambil data lansia dan pemeriksaan terbaru
    $stmt = $pdo->prepare("
        SELECT l.*, pl.tanggal_pemeriksaan, pl.umur, pl.bb, pl.tb 
        FROM lansia l 
        LEFT JOIN pemeriksaan_lansia pl ON l.id = pl.lansia_id 
        WHERE l.id = ? 
        ORDER BY pl.tanggal_pemeriksaan DESC 
        LIMIT 1
    ");
    $stmt->execute([$_GET['id']]);
    $lansia = $stmt->fetch();

    if (!$lansia) {
        header("Location: index.php?error=2");
        exit;
    }
} catch (PDOException $e) {
    error_log("Error fetching data: " . $e->getMessage());
    header("Location: index.php?error=1");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $pdo->beginTransaction();

        // Update data lansia
        $stmt = $pdo->prepare("
            UPDATE lansia 
            SET nik = ?, nama = ?, jenis_kelamin = ?, tanggal_lahir = ? 
            WHERE id = ?
        ");
        $stmt->execute([
            $_POST['nik'],
            $_POST['nama'],
            $_POST['jenis_kelamin'],
            $_POST['tanggal_lahir'],
            $_GET['id']
        ]);

        // Cek apakah sudah ada pemeriksaan lansia
        $stmt = $pdo->prepare("SELECT id FROM pemeriksaan_lansia WHERE lansia_id = ?");
        $stmt->execute([$_GET['id']]);
        $pemeriksaan = $stmt->fetch();

        if ($pemeriksaan) {
            // Update pemeriksaan
            $stmt = $pdo->prepare("
                UPDATE pemeriksaan_lansia 
                SET tanggal_pemeriksaan = ?, umur = ?, bb = ?, tb = ? 
                WHERE lansia_id = ?
            ");
            $stmt->execute([
                $_POST['tanggal_pemeriksaan'],
                $_POST['umur'],
                $_POST['bb'],
                $_POST['tb'],
                $_GET['id']
            ]);
        } else {
            // Insert pemeriksaan baru
            $stmt = $pdo->prepare("
                INSERT INTO pemeriksaan_lansia (lansia_id, tanggal_pemeriksaan, umur, bb, tb) 
                VALUES (?, ?, ?, ?, ?)
            ");
            $stmt->execute([
                $_GET['id'],
                $_POST['tanggal_pemeriksaan'],
                $_POST['umur'],
                $_POST['bb'],
                $_POST['tb']
            ]);
        }

        $pdo->commit();
        header("Location: index.php?success=2");
        exit;
    } catch (PDOException $e) {
        $pdo->rollBack();
        error_log("Error updating data: " . $e->getMessage());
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
    <title>Edit Data Lansia - Posyandu</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
</head>
<body class="bg-gray-100">
    <?php include '../../include/header.php'; ?>
    <?php include '../../include/sidebar.php'; ?>

    <main class="lg:ml-64 pt-16 min-h-screen bg-gray-50">
        <div class="p-4 sm:p-6">
            <div class="flex justify-between items-center mb-6">
                <h1 class="text-2xl font-semibold text-gray-800">Edit Data Lansia</h1>
                <a href="index.php" class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded-lg flex items-center transition duration-200">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                    </svg>
                    Kembali
                </a>
            </div>

            <div class="bg-white rounded-lg shadow-sm p-6">
                <form method="POST" class="space-y-6">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-sm font-medium text-gray-700">NIK</label>
                            <input type="text" name="nik" required value="<?= htmlspecialchars($lansia['nik'] ?? '') ?>"
                                class="mt-1 block w-full rounded-lg border border-gray-300 bg-gray-50 px-4 py-2 focus:border-blue-500 focus:ring-blue-500">
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700">Nama</label>
                            <input type="text" name="nama" required value="<?= htmlspecialchars($lansia['nama'] ?? '') ?>"
                                class="mt-1 block w-full rounded-lg border border-gray-300 bg-gray-50 px-4 py-2 focus:border-blue-500 focus:ring-blue-500">
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700">Jenis Kelamin</label>
                            <select name="jenis_kelamin" required
                                class="mt-1 block w-full rounded-lg border border-gray-300 bg-gray-50 px-4 py-2 focus:border-blue-500 focus:ring-blue-500">
                                <option value="">Pilih Jenis Kelamin</option>
                                <option value="Laki-laki" <?= ($lansia['jenis_kelamin'] ?? '') === 'Laki-laki' ? 'selected' : '' ?>>Laki-laki</option>
                                <option value="Perempuan" <?= ($lansia['jenis_kelamin'] ?? '') === 'Perempuan' ? 'selected' : '' ?>>Perempuan</option>
                            </select>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700">Tanggal Lahir</label>
                            <input type="date" name="tanggal_lahir" required value="<?= $lansia['tanggal_lahir'] ?? '' ?>"
                                class="mt-1 block w-full rounded-lg border border-gray-300 bg-gray-50 px-4 py-2 focus:border-blue-500 focus:ring-blue-500">
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700">Tanggal Pemeriksaan</label>
                            <input type="date" name="tanggal_pemeriksaan" required
                                value="<?= $lansia['tanggal_pemeriksaan'] ?? date('Y-m-d') ?>"
                                class="mt-1 block w-full rounded-lg border border-gray-300 bg-gray-50 px-4 py-2 focus:border-blue-500 focus:ring-blue-500">
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700">Umur (tahun)</label>
                            <input type="number" name="umur" required min="0" value="<?= $lansia['umur'] ?? 0 ?>"
                                class="mt-1 block w-full rounded-lg border border-gray-300 bg-gray-50 px-4 py-2 focus:border-blue-500 focus:ring-blue-500">
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700">Berat Badan (kg)</label>
                            <input type="number" name="bb" required step="0.1" min="0" value="<?= $lansia['bb'] ?? 0 ?>"
                                class="mt-1 block w-full rounded-lg border border-gray-300 bg-gray-50 px-4 py-2 focus:border-blue-500 focus:ring-blue-500">
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700">Tinggi Badan (cm)</label>
                            <input type="number" name="tb" required step="0.1" min="0" value="<?= $lansia['tb'] ?? 0 ?>"
                                class="mt-1 block w-full rounded-lg border border-gray-300 bg-gray-50 px-4 py-2 focus:border-blue-500 focus:ring-blue-500">
                        </div>
                    </div>

                    <div class="flex justify-end">
                        <button type="submit"
                            class="bg-blue-500 hover:bg-blue-600 text-white px-6 py-2 rounded-lg transition duration-200">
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