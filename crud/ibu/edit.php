<?php
require_once '../../auth/auth_check.php';
requireLogin();
require_once '../../config/database.php';

if (!isset($_GET['id'])) {
    header("Location: index.php?error=1");
    exit;
}

try {
    // Ambil data ibu dan pemeriksaan terbaru
    $stmt = $pdo->prepare("
        SELECT i.*, pi.tanggal_pemeriksaan, pi.bb, pi.tb, pi.usia_kandungan 
        FROM ibu i 
        LEFT JOIN pemeriksaan_ibu pi ON i.id = pi.ibu_id 
        WHERE i.id = ? 
        ORDER BY pi.tanggal_pemeriksaan DESC 
        LIMIT 1
    ");
    $stmt->execute([$_GET['id']]);
    $ibu = $stmt->fetch();

    if (!$ibu) {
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

        // Update data ibu
        $stmt = $pdo->prepare("UPDATE ibu SET nik = ?, nama = ?, tanggal_lahir = ? WHERE id = ?");
        $stmt->execute([
            $_POST['nik'],
            $_POST['nama'],
            $_POST['tanggal_lahir'],
            $_GET['id']
        ]);

        // Update atau insert data pemeriksaan
        if ($ibu['tanggal_pemeriksaan']) {
            $stmt = $pdo->prepare("
                UPDATE pemeriksaan_ibu 
                SET tanggal_pemeriksaan = ?, bb = ?, tb = ?, usia_kandungan = ? 
                WHERE ibu_id = ? AND tanggal_pemeriksaan = ?
            ");
            $stmt->execute([
                $_POST['tanggal_pemeriksaan'],
                $_POST['bb'],
                $_POST['tb'],
                $_POST['usia_kandungan'],
                $_GET['id'],
                $ibu['tanggal_pemeriksaan']
            ]);
        } else {
            $stmt = $pdo->prepare("
                INSERT INTO pemeriksaan_ibu (ibu_id, tanggal_pemeriksaan, bb, tb, usia_kandungan) 
                VALUES (?, ?, ?, ?, ?)
            ");
            $stmt->execute([
                $_GET['id'],
                $_POST['tanggal_pemeriksaan'],
                $_POST['bb'],
                $_POST['tb'],
                $_POST['usia_kandungan']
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
    <title>Edit Data Ibu Hamil - Posyandu</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
</head>

<body class="bg-gray-100">
    <?php include '../../include/header.php'; ?>
    <?php include '../../include/sidebar.php'; ?>

    <main class="lg:ml-64 pt-16 min-h-screen bg-gray-50">
        <div class="p-4 sm:p-6">
            <div class="flex justify-between items-center mb-6">
                <h1 class="text-2xl font-semibold text-gray-800">Edit Data Ibu Hamil</h1>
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
                            <input type="text" name="nik" required value="<?= htmlspecialchars($ibu['nik']) ?>"
                                class="mt-1 block w-full rounded-lg border border-gray-300 bg-gray-50 px-4 py-2 focus:border-blue-500 focus:ring-blue-500">
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700">Nama</label>
                            <input type="text" name="nama" required value="<?= htmlspecialchars($ibu['nama']) ?>"
                                class="mt-1 block w-full rounded-lg border border-gray-300 bg-gray-50 px-4 py-2 focus:border-blue-500 focus:ring-blue-500">
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700">Tanggal Lahir</label>
                            <input type="date" name="tanggal_lahir" required value="<?= $ibu['tanggal_lahir'] ?>"
                                class="mt-1 block w-full rounded-lg border border-gray-300 bg-gray-50 px-4 py-2 focus:border-blue-500 focus:ring-blue-500">
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700">Tanggal Pemeriksaan</label>
                            <input type="date" name="tanggal_pemeriksaan" required
                                value="<?= $ibu['tanggal_pemeriksaan'] ?: date('Y-m-d') ?>"
                                class="mt-1 block w-full rounded-lg border border-gray-300 bg-gray-50 px-4 py-2 focus:border-blue-500 focus:ring-blue-500">
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700">Berat Badan (kg)</label>
                            <input type="number" name="bb" required step="0.1" min="0" value="<?= $ibu['bb'] ?: 0 ?>"
                                class="mt-1 block w-full rounded-lg border border-gray-300 bg-gray-50 px-4 py-2 focus:border-blue-500 focus:ring-blue-500">
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700">Tinggi Badan (cm)</label>
                            <input type="number" name="tb" required step="0.1" min="0" value="<?= $ibu['tb'] ?: 0 ?>"
                                class="mt-1 block w-full rounded-lg border border-gray-300 bg-gray-50 px-4 py-2 focus:border-blue-500 focus:ring-blue-500">
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700">Usia Kandungan (minggu)</label>
                            <input type="number" name="usia_kandungan" required min="0" value="<?= $ibu['usia_kandungan'] ?: 0 ?>"
                                class="mt-1 block w-full rounded-lg border border-gray-300 bg-gray-50 px-4 py-2 focus:border-blue-500 focus:ring-blue-500">
                        </div>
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