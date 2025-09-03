<?php
require_once '../../auth/auth_check.php';
requireLogin();
require_once '../../config/database.php';

if (!isset($_GET['id'])) {
    header("Location: index.php?error=1");
    exit;
}

// Ambil data anak
$stmt = $pdo->prepare("SELECT * FROM anak WHERE id = ?");
$stmt->execute([$_GET['id']]);
$anak = $stmt->fetch();

if (!$anak) {
    header("Location: index.php?error=2");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $pdo->beginTransaction();

        // Insert data pemeriksaan
        $stmt = $pdo->prepare("INSERT INTO pemeriksaan_anak (anak_id, tanggal_pemeriksaan, umur, bb, tb, vaksin_id, pos_id) VALUES (?, ?, ?, ?, ?, ?, ?)");
        $stmt->execute([
            $_GET['id'],
            $_POST['tanggal_pemeriksaan'],
            $_POST['umur'],
            $_POST['bb'],
            $_POST['tb'],
            $_POST['vaksin_id'],
            $_POST['pos_id']
        ]);

        $pdo->commit();
        header("Location: index.php?success=1");
        exit;
    } catch (PDOException $e) {
        $pdo->rollBack();
        error_log("Error adding examination: " . $e->getMessage());
        header("Location: index.php?error=1");
        exit;
    }
}

// Ambil data vaksin untuk dropdown
$stmt = $pdo->query("SELECT * FROM vaksin");
$vaksin = $stmt->fetchAll();

// Ambil data pos pelayanan untuk dropdown
$stmt = $pdo->query("SELECT * FROM pos_pelayanan");
$pos = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Pemeriksaan Anak - Posyandu</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
</head>

<body class="bg-gray-100">
    <?php include '../../include/header.php'; ?>
    <?php include '../../include/sidebar.php'; ?>

    <main class="lg:ml-64 pt-16 min-h-screen bg-gray-50">
        <div class="p-4 sm:p-6">
            <div class="flex justify-between items-center mb-6">
                <h1 class="text-2xl font-semibold text-gray-800">Tambah Pemeriksaan Anak</h1>
                <a href="index.php"
                    class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded-lg flex items-center transition duration-200">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                    </svg>
                    Kembali
                </a>
            </div>

            <div class="bg-white rounded-lg shadow-sm p-6">
                <div class="mb-6">
                    <h2 class="text-lg font-medium text-gray-900">Data Anak</h2>
                    <div class="mt-2 grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <p class="text-sm text-gray-500">NIK</p>
                            <p class="text-sm font-medium text-gray-900"><?= htmlspecialchars($anak['nik']) ?></p>
                        </div>
                        <div>
                            <p class="text-sm text-gray-500">Nama</p>
                            <p class="text-sm font-medium text-gray-900"><?= htmlspecialchars($anak['nama']) ?></p>
                        </div>
                        <div>
                            <p class="text-sm text-gray-500">Jenis Kelamin</p>
                            <p class="text-sm font-medium text-gray-900"><?= htmlspecialchars($anak['jenis_kelamin']) ?></p>
                        </div>
                        <div>
                            <p class="text-sm text-gray-500">Tanggal Lahir</p>
                            <p class="text-sm font-medium text-gray-900"><?= date('d/m/Y', strtotime($anak['tanggal_lahir'])) ?></p>
                        </div>
                    </div>
                </div>

                <form method="POST" class="space-y-6">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Tanggal Pemeriksaan</label>
                            <input type="date" name="tanggal_pemeriksaan" required
                                class="block w-full rounded-lg border border-gray-300 bg-gray-50 px-4 py-2 focus:border-blue-500 focus:ring-blue-500">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Umur (bulan)</label>
                            <input type="number" name="umur" required
                                class="block w-full rounded-lg border border-gray-300 bg-gray-50 px-4 py-2 focus:border-blue-500 focus:ring-blue-500">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Berat Badan (kg)</label>
                            <input type="number" step="0.1" name="bb" required
                                class="block w-full rounded-lg border border-gray-300 bg-gray-50 px-4 py-2 focus:border-blue-500 focus:ring-blue-500">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Tinggi Badan (cm)</label>
                            <input type="number" step="0.1" name="tb" required
                                class="block w-full rounded-lg border border-gray-300 bg-gray-50 px-4 py-2 focus:border-blue-500 focus:ring-blue-500">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Vaksin</label>
                            <select name="vaksin_id" required
                                class="block w-full rounded-lg border border-gray-300 bg-gray-50 px-4 py-2 focus:border-blue-500 focus:ring-blue-500">
                                <option value="">Pilih Vaksin</option>
                                <?php foreach ($vaksin as $v): ?>
                                    <option value="<?= $v['id'] ?>"><?= htmlspecialchars($v['nama_vaksin']) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Pos Pelayanan</label>
                            <select name="pos_id" required
                                class="block w-full rounded-lg border border-gray-300 bg-gray-50 px-4 py-2 focus:border-blue-500 focus:ring-blue-500">
                                <option value="">Pilih Pos Pelayanan</option>
                                <?php foreach ($pos as $p): ?>
                                    <option value="<?= $p['id'] ?>"><?= htmlspecialchars($p['nama_pos']) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>

                    <div class="flex justify-end">
                        <button type="submit"
                            class="bg-blue-500 hover:bg-blue-600 text-white px-6 py-2 rounded-lg transition duration-200">
                            Simpan Pemeriksaan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </main>

    <?php include '../../include/footer.php'; ?>
</body>

</html>