<?php
require_once '../../auth/auth_check.php';
requireLogin();
require_once '../../config/database.php';

// Parameter pencarian dan paginasi
$search = isset($_GET['search']) ? $_GET['search'] : '';
$bulan = isset($_GET['bulan']) ? $_GET['bulan'] : date('m');
$tahun = isset($_GET['tahun']) ? $_GET['tahun'] : date('Y');
$pos_id = isset($_GET['pos_id']) ? $_GET['pos_id'] : 'semua';
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$per_page = 10;
$offset = ($page - 1) * $per_page;

// Query untuk mendapatkan data pos
$pos_query = "SELECT id, nama_pos FROM pos_pelayanan ORDER BY nama_pos";
$pos_stmt = $pdo->query($pos_query);
$pos_list = $pos_stmt->fetchAll();

// Query dasar dengan pencarian
$base_query = "
    SELECT a.*, pa.tanggal_pemeriksaan, pa.umur, pa.bb, pa.tb, v.nama_vaksin, pp.nama_pos, pp.id as pos_id 
    FROM anak a 
    LEFT JOIN pemeriksaan_anak pa ON a.id = pa.anak_id 
    LEFT JOIN vaksin v ON pa.vaksin_id = v.id 
    LEFT JOIN pos_pelayanan pp ON pa.pos_id = pp.id 
    WHERE (
        pa.tanggal_pemeriksaan = (
            SELECT MAX(tanggal_pemeriksaan) 
            FROM pemeriksaan_anak 
            WHERE anak_id = a.id
            AND MONTH(tanggal_pemeriksaan) = :bulan 
            AND YEAR(tanggal_pemeriksaan) = :tahun
        ) 
        OR pa.tanggal_pemeriksaan IS NULL
    )
";

if ($search) {
    $base_query .= " AND (a.nama LIKE :search OR a.nik LIKE :search)";
}

if ($pos_id !== 'semua') {
    $base_query .= " AND (pp.id = :pos_id OR (pa.tanggal_pemeriksaan IS NULL AND :pos_id = 'semua'))";
}

$base_query .= " ORDER BY a.nama ASC";

// Hitung total data
$count_query = "SELECT COUNT(*) FROM ($base_query) as total";
$stmt = $pdo->prepare($count_query);

$stmt->bindValue(':bulan', $bulan);
$stmt->bindValue(':tahun', $tahun);

if ($search) {
    $search_param = "%$search%";
    $stmt->bindValue(':search', $search_param);
}

if ($pos_id !== 'semua') {
    $stmt->bindValue(':pos_id', $pos_id);
}

$stmt->execute();
$total_records = $stmt->fetchColumn();
$total_pages = ceil($total_records / $per_page);

// Ambil data dengan paginasi
$query = $base_query . " LIMIT :limit OFFSET :offset";
$stmt = $pdo->prepare($query);

$stmt->bindValue(':bulan', $bulan);
$stmt->bindValue(':tahun', $tahun);

if ($search) {
    $search_param = "%$search%";
    $stmt->bindValue(':search', $search_param);
}

if ($pos_id !== 'semua') {
    $stmt->bindValue(':pos_id', $pos_id);
}

$stmt->bindValue(':limit', $per_page, PDO::PARAM_INT);
$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);

$stmt->execute();
$anak = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Anak - Posyandu</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
</head>

<body class="bg-gray-100">
    <?php include '../../include/header.php'; ?>
    <?php include '../../include/sidebar.php'; ?>

    <main class="lg:ml-64 pt-16 min-h-screen bg-gray-50">
        <div class="p-4 sm:p-6">
            <div class="flex justify-between items-center mb-6">
                <h1 class="text-2xl font-semibold text-gray-800">Data Anak</h1>
                <a href="create.php"
                    class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded-lg flex items-center transition duration-200">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                    </svg>
                    Tambah Data
                </a>
            </div>

            <?php if (isset($_GET['success'])): ?>
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                Data berhasil
                <?php echo $_GET['success'] == 1 ? 'ditambahkan' : ($_GET['success'] == 2 ? 'diupdate' : 'dihapus'); ?>.
            </div>
            <?php endif; ?>

            <?php if (isset($_GET['error'])): ?>
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                Terjadi kesalahan saat memproses data.
            </div>
            <?php endif; ?>

            <!-- Form Pencarian -->
            <div class="bg-white rounded-lg shadow-sm p-4 mb-6">
                <form method="GET" class="grid grid-cols-1 md:grid-cols-4 gap-4">
                    <div>
                        <input type="text" name="search" value="<?= htmlspecialchars($search) ?>"
                            placeholder="Cari berdasarkan nama atau NIK..."
                            class="block w-full rounded-lg border border-gray-300 bg-gray-50 px-4 py-2 focus:border-blue-500 focus:ring-blue-500">
                    </div>
                    <div>
                        <select name="pos_id"
                            class="block w-full rounded-lg border border-gray-300 bg-gray-50 px-4 py-2 focus:border-blue-500 focus:ring-blue-500">
                            <option value="semua" <?= $pos_id === 'semua' ? 'selected' : '' ?>>Semua Pos</option>
                            <?php foreach ($pos_list as $pos): ?>
                            <option value="<?= $pos['id'] ?>" <?= $pos_id == $pos['id'] ? 'selected' : '' ?>>
                                <?= htmlspecialchars($pos['nama_pos']) ?>
                            </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div>
                        <select name="bulan"
                            class="block w-full rounded-lg border border-gray-300 bg-gray-50 px-4 py-2 focus:border-blue-500 focus:ring-blue-500">
                            <?php for ($i = 1; $i <= 12; $i++): ?>
                            <option value="<?= sprintf('%02d', $i) ?>"
                                <?= $bulan == sprintf('%02d', $i) ? 'selected' : '' ?>>
                                <?= date('F', mktime(0, 0, 0, $i, 1)) ?>
                            </option>
                            <?php endfor; ?>
                        </select>
                    </div>
                    <div>
                        <select name="tahun"
                            class="block w-full rounded-lg border border-gray-300 bg-gray-50 px-4 py-2 focus:border-blue-500 focus:ring-blue-500">
                            <?php for ($i = date('Y'); $i >= date('Y') - 5; $i--): ?>
                            <option value="<?= $i ?>" <?= $tahun == $i ? 'selected' : '' ?>><?= $i ?></option>
                            <?php endfor; ?>
                        </select>
                    </div>
                    <div class="md:col-span-4">
                        <button type="submit"
                            class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded-lg transition duration-200">
                            Cari
                        </button>
                    </div>
                </form>
            </div>

            <!-- Info Jumlah Data -->
            <div class="bg-white rounded-lg shadow-sm p-4 mb-6">
                <p class="text-gray-600">Total Data: <span class="font-semibold"><?= $total_records ?></span> record</p>
            </div>

            <!-- Tabel Data -->
            <div class="bg-white rounded-lg shadow-sm overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th
                                    class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    No</th>
                                <th
                                    class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    NIK</th>
                                <th
                                    class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Nama</th>
                                <th
                                    class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Jenis Kelamin</th>
                                <th
                                    class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Tanggal Lahir</th>
                                <th
                                    class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Nama Ibu</th>
                                <th
                                    class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Pemeriksaan Terakhir</th>
                                <th
                                    class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Umur</th>
                                <th
                                    class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    BB</th>
                                <th
                                    class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    TB</th>
                                <th
                                    class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Vaksin</th>
                                <th
                                    class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Pos Pelayanan</th>
                                <th
                                    class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            <?php if (empty($anak)): ?>
                            <tr>
                                <td colspan="13" class="px-6 py-4 text-center text-gray-500">
                                    Tidak ada data ditemukan
                                </td>
                            </tr>
                            <?php else: ?>
                            <?php foreach ($anak as $index => $row): ?>
                            <tr>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                    <?= $offset + $index + 1 ?>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                    <?= htmlspecialchars($row['nik']) ?>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                    <?= htmlspecialchars($row['nama']) ?>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                    <?= htmlspecialchars($row['jenis_kelamin']) ?>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                    <?= date('d/m/Y', strtotime($row['tanggal_lahir'])) ?>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                    <?= htmlspecialchars($row['nama_ibu']) ?>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                    <?= $row['tanggal_pemeriksaan'] ? date('d/m/Y', strtotime($row['tanggal_pemeriksaan'])) : '-' ?>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                    <?= $row['umur'] ? $row['umur'] . ' bulan' : '-' ?>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                    <?= $row['bb'] ? $row['bb'] . ' kg' : '-' ?>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                    <?= $row['tb'] ? $row['tb'] . ' cm' : '-' ?>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                    <?= $row['nama_vaksin'] ?? '-' ?>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                    <?= $row['nama_pos'] ?? '-' ?>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                    <a href="edit.php?id=<?= $row['id'] ?>"
                                        class="text-blue-600 hover:text-blue-900 mr-3">
                                        <i class="bi bi-pencil-square"></i>
                                    </a>
                                    <a href="pemeriksaan.php?id=<?= $row['id'] ?>"
                                        class="text-green-600 hover:text-green-900 mr-3">
                                        <i class="bi bi-plus-circle"></i>
                                    </a>
                                    <a href="delete.php?id=<?= $row['id'] ?>" class="text-red-600 hover:text-red-900"
                                        onclick="return confirm('Apakah Anda yakin ingin menghapus data ini?')">
                                        <i class="bi bi-trash"></i>
                                    </a>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Paginasi -->
            <?php if ($total_pages > 1): ?>
            <div class="flex justify-center mt-6">
                <nav class="relative z-0 inline-flex rounded-md shadow-sm -space-x-px" aria-label="Pagination">
                    <?php if ($page > 1): ?>
                    <a href="?page=<?= $page - 1 ?>&search=<?= urlencode($search) ?>&pos_id=<?= $pos_id ?>&bulan=<?= $bulan ?>&tahun=<?= $tahun ?>"
                        class="relative inline-flex items-center px-2 py-2 rounded-l-md border border-gray-300 bg-white text-sm font-medium text-gray-500 hover:bg-gray-50">
                        <span class="sr-only">Previous</span>
                        <i class="bi bi-chevron-left"></i>
                    </a>
                    <?php endif; ?>

                    <?php for ($i = 1; $i <= $total_pages; $i++): ?>
                    <a href="?page=<?= $i ?>&search=<?= urlencode($search) ?>&pos_id=<?= $pos_id ?>&bulan=<?= $bulan ?>&tahun=<?= $tahun ?>"
                        class="relative inline-flex items-center px-4 py-2 border border-gray-300 bg-white text-sm font-medium <?= $i === $page ? 'text-blue-600 bg-blue-50' : 'text-gray-700 hover:bg-gray-50' ?>">
                        <?= $i ?>
                    </a>
                    <?php endfor; ?>

                    <?php if ($page < $total_pages): ?>
                    <a href="?page=<?= $page + 1 ?>&search=<?= urlencode($search) ?>&pos_id=<?= $pos_id ?>&bulan=<?= $bulan ?>&tahun=<?= $tahun ?>"
                        class="relative inline-flex items-center px-2 py-2 rounded-r-md border border-gray-300 bg-white text-sm font-medium text-gray-500 hover:bg-gray-50">
                        <span class="sr-only">Next</span>
                        <i class="bi bi-chevron-right"></i>
                    </a>
                    <?php endif; ?>
                </nav>
            </div>
            <?php endif; ?>
        </div>
    </main>

    <?php include '../../include/footer.php'; ?>
</body>

</html>