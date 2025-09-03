<?php
require_once '../../auth/auth_check.php';
requireLogin();
require_once '../../config/database.php';

if (!isset($_GET['id'])) {
    header("Location: index.php?error=1");
    exit;
}

try {
    $stmt = $pdo->prepare("
        SELECT a.*, pa.tanggal_pemeriksaan, pa.umur, pa.bb, pa.tb, pa.vaksin_id, pa.pos_id 
        FROM anak a 
        LEFT JOIN pemeriksaan_anak pa ON a.id = pa.anak_id 
        WHERE a.id = ? 
        ORDER BY pa.tanggal_pemeriksaan DESC 
        LIMIT 1
    ");
    $stmt->execute([$_GET['id']]);
    $anak = $stmt->fetch();

    if (!$anak) {
        header("Location: index.php?error=1");
        exit;
    }
} catch (PDOException $e) {
    error_log("Error fetching child: " . $e->getMessage());
    header("Location: index.php?error=1");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $pdo->beginTransaction();

        // Update data anak
        $stmt = $pdo->prepare("UPDATE anak SET nik = ?, nama = ?, jenis_kelamin = ?, tanggal_lahir = ?, nama_ibu = ? WHERE id = ?");
        $stmt->execute([
            $_POST['nik'],
            $_POST['nama'],
            $_POST['jenis_kelamin'],
            $_POST['tanggal_lahir'],
            $_POST['nama_ibu'],
            $_GET['id']
        ]);

        // Update atau insert data pemeriksaan
        if ($anak['tanggal_pemeriksaan']) {
            $stmt = $pdo->prepare("
                UPDATE pemeriksaan_anak 
                SET tanggal_pemeriksaan = ?, umur = ?, bb = ?, tb = ?, vaksin_id = ?, pos_id = ? 
                WHERE anak_id = ? AND tanggal_pemeriksaan = ?
            ");
            $stmt->execute([
                $_POST['tanggal_pemeriksaan'],
                $_POST['umur'],
                $_POST['bb'],
                $_POST['tb'],
                $_POST['vaksin_id'],
                $_POST['pos_id'],
                $_GET['id'],
                $anak['tanggal_pemeriksaan']
            ]);
        } else {
            $stmt = $pdo->prepare("
                INSERT INTO pemeriksaan_anak (anak_id, tanggal_pemeriksaan, umur, bb, tb, vaksin_id, pos_id) 
                VALUES (?, ?, ?, ?, ?, ?, ?)
            ");
            $stmt->execute([
                $_GET['id'],
                $_POST['tanggal_pemeriksaan'],
                $_POST['umur'],
                $_POST['bb'],
                $_POST['tb'],
                $_POST['vaksin_id'],
                $_POST['pos_id']
            ]);
        }

        $pdo->commit();
        header("Location: index.php?success=2");
        exit;
    } catch (PDOException $e) {
        $pdo->rollBack();
        error_log("Error updating child: " . $e->getMessage());
        header("Location: index.php?error=1");
        exit;
    }
}

// Ambil data vaksin untuk dropdown
$stmt = $pdo->query("SELECT id, nama_vaksin FROM vaksin ORDER BY nama_vaksin");
$vaksin_list = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Ambil data pos pelayanan untuk dropdown
$stmt = $pdo->query("SELECT id, nama_pos FROM pos_pelayanan ORDER BY nama_pos");
$pos_list = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Data Anak - Posyandu</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
</head>

<body class="bg-gray-100">
    <?php include '../../include/header.php'; ?>
    <?php include '../../include/sidebar.php'; ?>

    <main class="lg:ml-64 pt-16 min-h-screen bg-gray-50">
        <div class="p-4 sm:p-6">
            <div class="flex justify-between items-center mb-6">
                <h1 class="text-2xl font-semibold text-gray-800">Edit Data Anak</h1>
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
                <form method="POST" class="space-y-6">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">NIK</label>
                            <input type="text" name="nik" value="<?= htmlspecialchars($anak['nik']) ?>" required
                                class="block w-full rounded-lg border border-gray-300 bg-gray-50 px-4 py-2 focus:border-blue-500 focus:ring-blue-500">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Nama</label>
                            <input type="text" name="nama" value="<?= htmlspecialchars($anak['nama']) ?>" required
                                class="block w-full rounded-lg border border-gray-300 bg-gray-50 px-4 py-2 focus:border-blue-500 focus:ring-blue-500">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Jenis Kelamin</label>
                            <select name="jenis_kelamin" required
                                class="block w-full rounded-lg border border-gray-300 bg-gray-50 px-4 py-2 focus:border-blue-500 focus:ring-blue-500">
                                <option value="Laki-laki" <?= $anak['jenis_kelamin'] === 'Laki-laki' ? 'selected' : '' ?>>
                                    Laki-laki</option>
                                <option value="Perempuan" <?= $anak['jenis_kelamin'] === 'Perempuan' ? 'selected' : '' ?>>
                                    Perempuan</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Tanggal Lahir</label>
                            <input type="date" name="tanggal_lahir" value="<?= $anak['tanggal_lahir'] ?>" required
                                class="block w-full rounded-lg border border-gray-300 bg-gray-50 px-4 py-2 focus:border-blue-500 focus:ring-blue-500">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Nama Ibu</label>
                            <input type="text" name="nama_ibu" value="<?= htmlspecialchars($anak['nama_ibu']) ?>" required
                                class="block w-full rounded-lg border border-gray-300 bg-gray-50 px-4 py-2 focus:border-blue-500 focus:ring-blue-500">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Tanggal Pemeriksaan</label>
                            <input type="date" name="tanggal_pemeriksaan"
                                value="<?= $anak['tanggal_pemeriksaan'] ?: date('Y-m-d') ?>" required
                                class="block w-full rounded-lg border border-gray-300 bg-gray-50 px-4 py-2 focus:border-blue-500 focus:ring-blue-500">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Umur (bulan)</label>
                            <input type="number" name="umur" min="0" value="<?= $anak['umur'] ?: 0 ?>" required
                                class="block w-full rounded-lg border border-gray-300 bg-gray-50 px-4 py-2 focus:border-blue-500 focus:ring-blue-500">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Berat Badan (kg)</label>
                            <input type="number" name="bb" step="0.1" min="0" value="<?= $anak['bb'] ?: 0 ?>" required
                                class="block w-full rounded-lg border border-gray-300 bg-gray-50 px-4 py-2 focus:border-blue-500 focus:ring-blue-500">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Tinggi Badan (cm)</label>
                            <input type="number" name="tb" step="0.1" min="0" value="<?= $anak['tb'] ?: 0 ?>" required
                                class="block w-full rounded-lg border border-gray-300 bg-gray-50 px-4 py-2 focus:border-blue-500 focus:ring-blue-500">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Vaksin</label>
                            <select name="vaksin_id" required
                                class="block w-full rounded-lg border border-gray-300 bg-gray-50 px-4 py-2 focus:border-blue-500 focus:ring-blue-500">
                                <option value="">Pilih Vaksin</option>
                                <?php foreach ($vaksin_list as $vaksin): ?>
                                    <option value="<?= $vaksin['id'] ?>"
                                        <?= $anak['vaksin_id'] == $vaksin['id'] ? 'selected' : '' ?>>
                                        <?= htmlspecialchars($vaksin['nama_vaksin']) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Pos Pelayanan</label>
                            <select name="pos_id" required
                                class="block w-full rounded-lg border border-gray-300 bg-gray-50 px-4 py-2 focus:border-blue-500 focus:ring-blue-500">
                                <option value="">Pilih Pos Pelayanan</option>
                                <?php foreach ($pos_list as $pos): ?>
                                    <option value="<?= $pos['id'] ?>"
                                        <?= $anak['pos_id'] == $pos['id'] ? 'selected' : '' ?>>
                                        <?= htmlspecialchars($pos['nama_pos']) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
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