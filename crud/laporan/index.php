<?php
require_once '../../auth/auth_check.php';
requireLogin();
require_once '../../config/database.php';

// Ambil parameter filter
$bulan = isset($_GET['bulan']) ? $_GET['bulan'] : date('m');
$tahun = isset($_GET['tahun']) ? $_GET['tahun'] : date('Y');
$kategori = isset($_GET['kategori']) ? $_GET['kategori'] : 'semua';
$pos_id = isset($_GET['pos_id']) ? $_GET['pos_id'] : 'semua';

// Query untuk mendapatkan data pos
$pos_query = "SELECT id, nama_pos FROM pos_pelayanan ORDER BY nama_pos";
$pos_stmt = $pdo->query($pos_query);
$pos_list = $pos_stmt->fetchAll();

// Query untuk mendapatkan data laporan berdasarkan kategori
$query = "
    SELECT 
        'anak' as kategori,
        pa.tanggal_pemeriksaan,
        a.nama,
        a.tanggal_lahir,
        pa.umur,
        pa.bb,
        pa.tb,
        v.nama_vaksin,
        NULL as usia_kandungan,
        pp.nama_pos,
        pp.id as pos_id
    FROM pemeriksaan_anak pa
    LEFT JOIN anak a ON pa.anak_id = a.id
    LEFT JOIN vaksin v ON pa.vaksin_id = v.id
    LEFT JOIN pos_pelayanan pp ON pa.pos_id = pp.id
    WHERE MONTH(pa.tanggal_pemeriksaan) = ? AND YEAR(pa.tanggal_pemeriksaan) = ?
    
    UNION ALL
    
    SELECT 
        'ibu' as kategori,
        pi.tanggal_pemeriksaan,
        i.nama,
        i.tanggal_lahir,
        NULL as umur,
        pi.bb,
        pi.tb,
        NULL as nama_vaksin,
        pi.usia_kandungan,
        NULL as nama_pos,
        NULL as pos_id
    FROM pemeriksaan_ibu pi
    LEFT JOIN ibu i ON pi.ibu_id = i.id
    WHERE MONTH(pi.tanggal_pemeriksaan) = ? AND YEAR(pi.tanggal_pemeriksaan) = ?
    
    UNION ALL
    
    SELECT 
        'lansia' as kategori,
        pl.tanggal_pemeriksaan,
        l.nama,
        l.tanggal_lahir,
        pl.umur,
        pl.bb,
        pl.tb,
        NULL as nama_vaksin,
        NULL as usia_kandungan,
        NULL as nama_pos,
        NULL as pos_id
    FROM pemeriksaan_lansia pl
    LEFT JOIN lansia l ON pl.lansia_id = l.id
    WHERE MONTH(pl.tanggal_pemeriksaan) = ? AND YEAR(pl.tanggal_pemeriksaan) = ?
";

// Tambahkan filter kategori dan pos jika dipilih
if ($kategori !== 'semua' || $pos_id !== 'semua') {
    $query = "SELECT * FROM ($query) as data WHERE 1=1";
    if ($kategori !== 'semua') {
        $query .= " AND kategori = ?";
    }
    if ($pos_id !== 'semua') {
        $query .= " AND pos_id = ?";
    }

    $params = [$bulan, $tahun, $bulan, $tahun, $bulan, $tahun];
    if ($kategori !== 'semua') {
        $params[] = $kategori;
    }
    if ($pos_id !== 'semua') {
        $params[] = $pos_id;
    }

    $stmt = $pdo->prepare($query);
    $stmt->execute($params);
} else {
    $stmt = $pdo->prepare($query);
    $stmt->execute([$bulan, $tahun, $bulan, $tahun, $bulan, $tahun]);
}

$laporan = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Bulanan - Posyandu</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
</head>

<body class="bg-gray-100">
    <?php include '../../include/header.php'; ?>
    <?php include '../../include/sidebar.php'; ?>

    <main class="lg:ml-64 pt-16 min-h-screen bg-gray-50">
        <div class="p-4 sm:p-6">
            <div class="flex flex-col lg:flex-row justify-between items-start lg:items-center mb-6 gap-4">
                <h1 class="text-2xl font-semibold text-gray-800">Laporan Bulanan</h1>
                <div class="flex flex-col lg:flex-row gap-4 w-full lg:w-auto">
                    <form method="GET" class="flex flex-col lg:flex-row gap-4 w-full lg:w-auto">
                        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 w-full">
                            <select name="kategori"
                                class="block w-full rounded-lg border border-gray-300 bg-gray-50 px-4 py-2 focus:border-blue-500 focus:ring-blue-500">
                                <option value="semua" <?= $kategori === 'semua' ? 'selected' : '' ?>>Semua Kategori
                                </option>
                                <option value="anak" <?= $kategori === 'anak' ? 'selected' : '' ?>>Anak</option>
                                <option value="ibu" <?= $kategori === 'ibu' ? 'selected' : '' ?>>Ibu Hamil</option>
                                <option value="lansia" <?= $kategori === 'lansia' ? 'selected' : '' ?>>Lansia</option>
                            </select>
                            <select name="pos_id"
                                class="block w-full rounded-lg border border-gray-300 bg-gray-50 px-4 py-2 focus:border-blue-500 focus:ring-blue-500">
                                <option value="semua" <?= $pos_id === 'semua' ? 'selected' : '' ?>>Semua Pos</option>
                                <?php foreach ($pos_list as $pos): ?>
                                <option value="<?= $pos['id'] ?>" <?= $pos_id == $pos['id'] ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($pos['nama_pos']) ?>
                                </option>
                                <?php endforeach; ?>
                            </select>
                            <select name="bulan"
                                class="block w-full rounded-lg border border-gray-300 bg-gray-50 px-4 py-2 focus:border-blue-500 focus:ring-blue-500">
                                <?php for ($i = 1; $i <= 12; $i++): ?>
                                <option value="<?= sprintf('%02d', $i) ?>"
                                    <?= $bulan == sprintf('%02d', $i) ? 'selected' : '' ?>>
                                    <?= date('F', mktime(0, 0, 0, $i, 1)) ?>
                                </option>
                                <?php endfor; ?>
                            </select>
                            <select name="tahun"
                                class="block w-full rounded-lg border border-gray-300 bg-gray-50 px-4 py-2 focus:border-blue-500 focus:ring-blue-500">
                                <?php for ($i = date('Y'); $i >= date('Y') - 5; $i--): ?>
                                <option value="<?= $i ?>" <?= $tahun == $i ? 'selected' : '' ?>><?= $i ?></option>
                                <?php endfor; ?>
                            </select>
                        </div>
                        <button type="submit"
                            class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded-lg transition duration-200 w-full lg:w-auto">
                            Filter
                        </button>
                    </form>
                    <div class="flex flex-col sm:flex-row gap-2 w-full lg:w-auto">
                        <a href="export.php?format=csv&bulan=<?= $bulan ?>&tahun=<?= $tahun ?>&kategori=<?= $kategori ?>&pos_id=<?= $pos_id ?>"
                            class="bg-green-500 hover:bg-green-600 text-white px-4 py-2 rounded-lg flex items-center justify-center transition duration-200 w-full lg:w-auto">
                            <i class="bi bi-file-excel mr-2"></i>Export CSV
                        </a>
                        <a href="print.php?bulan=<?= $bulan ?>&tahun=<?= $tahun ?>&kategori=<?= $kategori ?>&pos_id=<?= $pos_id ?>"
                            class="bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded-lg flex items-center justify-center transition duration-200 w-full lg:w-auto">
                            <i class="bi bi-printer mr-2"></i>Print
                        </a>
                    </div>
                </div>
            </div>

            <!-- Form Pencarian -->
            

            <!-- Tabel Laporan -->
            <div class="bg-white rounded-lg shadow-sm overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th
                                    class="px-3 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider whitespace-nowrap">
                                    No</th>
                                <th
                                    class="px-3 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider whitespace-nowrap">
                                    Tanggal</th>
                                <th
                                    class="px-3 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider whitespace-nowrap">
                                    Nama</th>
                                <th
                                    class="px-3 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider whitespace-nowrap">
                                    Tanggal Lahir</th>
                                <th
                                    class="px-3 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider whitespace-nowrap">
                                    Umur</th>
                                <th
                                    class="px-3 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider whitespace-nowrap">
                                    BB</th>
                                <th
                                    class="px-3 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider whitespace-nowrap">
                                    TB</th>
                                <th
                                    class="px-3 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider whitespace-nowrap">
                                    Vaksin</th>
                                <th
                                    class="px-3 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider whitespace-nowrap">
                                    Kategori</th>
                                <th
                                    class="px-3 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider whitespace-nowrap">
                                    Pos Pelayanan</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            <?php if (empty($laporan)): ?>
                            <tr>
                                <td colspan="11" class="px-3 py-4 text-center text-gray-500">
                                    Tidak ada data ditemukan
                                </td>
                            </tr>
                            <?php else: ?>
                            <?php foreach ($laporan as $index => $row): ?>
                            <tr class="hover:bg-gray-50">
                                <td class="px-3 py-4 whitespace-nowrap text-sm text-gray-900">
                                    <?= $index + 1 ?></td>
                                <td class="px-3 py-4 whitespace-nowrap text-sm text-gray-900">
                                    <?= date('d/m/Y', strtotime($row['tanggal_pemeriksaan'])) ?>
                                </td>
                                <td class="px-3 py-4 whitespace-nowrap text-sm text-gray-900">
                                    <?= htmlspecialchars($row['nama']) ?>
                                </td>
                                <td class="px-3 py-4 whitespace-nowrap text-sm text-gray-900">
                                    <?= date('d/m/Y', strtotime($row['tanggal_lahir'])) ?>
                                </td>
                              <td class="px-3 py-4 whitespace-nowrap text-sm text-gray-900">
    <?php 
        if ($row['umur']) {
            // Jika kategori lansia, tampilkan tanpa "bulan"
            echo ($row['kategori'] === 'lansia') ? $row['umur'] : $row['umur'] . ' bulan';
        } else {
            echo '-';
        }
    ?>
</td>
                                <td class="px-3 py-4 whitespace-nowrap text-sm text-gray-900">
                                    <?= $row['bb'] ? $row['bb'] . ' kg' : '-' ?>
                                </td>
                                <td class="px-3 py-4 whitespace-nowrap text-sm text-gray-900">
                                    <?= $row['tb'] ? $row['tb'] . ' cm' : '-' ?>
                                </td>
                                <td class="px-3 py-4 whitespace-nowrap text-sm text-gray-900">
                                    <?= htmlspecialchars($row['nama_vaksin'] ?? '-') ?>
                                </td>
                                
                                
                                <td class="px-3 py-4 whitespace-nowrap text-sm text-gray-900">
                                    <?= ucfirst($row['kategori']) ?>
                                </td>
                                <td class="px-3 py-4 whitespace-nowrap text-sm text-gray-900">
                                    <?= htmlspecialchars($row['nama_pos'] ?? '-') ?>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </main>

    <?php include '../../include/footer.php'; ?>
</body>

</html>