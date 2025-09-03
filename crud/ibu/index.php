<?php
require_once '../../auth/auth_check.php';
requireLogin();
require_once '../../config/database.php';

// Parameter pencarian dan paginasi
$search = isset($_GET['search']) ? $_GET['search'] : '';
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$per_page = 10;
$offset = ($page - 1) * $per_page;
$bulan = isset($_GET['bulan']) ? $_GET['bulan'] : '';
$tahun = isset($_GET['tahun']) ? $_GET['tahun'] : '';

// Query dasar dengan pencarian
$base_query = "
    SELECT DISTINCT i.*, 
    (SELECT pi.tanggal_pemeriksaan FROM pemeriksaan_ibu pi 
     WHERE pi.ibu_id = i.id 
     ORDER BY pi.tanggal_pemeriksaan DESC LIMIT 1) as tanggal_pemeriksaan,
    (SELECT pi.bb FROM pemeriksaan_ibu pi 
     WHERE pi.ibu_id = i.id 
     ORDER BY pi.tanggal_pemeriksaan DESC LIMIT 1) as bb,
    (SELECT pi.tb FROM pemeriksaan_ibu pi 
     WHERE pi.ibu_id = i.id 
     ORDER BY pi.tanggal_pemeriksaan DESC LIMIT 1) as tb,
    (SELECT pi.usia_kandungan FROM pemeriksaan_ibu pi 
     WHERE pi.ibu_id = i.id 
     ORDER BY pi.tanggal_pemeriksaan DESC LIMIT 1) as usia_kandungan
    FROM ibu i
    WHERE 1=1
";

if ($search) {
    $base_query .= " AND (i.nama LIKE :search OR i.nik LIKE :search)";
}

// Tambahkan filter bulan dan tahun
if ($bulan && $tahun) {
    $base_query .= " AND EXISTS (
        SELECT 1 FROM pemeriksaan_ibu pi 
        WHERE pi.ibu_id = i.id 
        AND MONTH(pi.tanggal_pemeriksaan) = :bulan 
        AND YEAR(pi.tanggal_pemeriksaan) = :tahun
    )";
} elseif ($bulan) {
    $base_query .= " AND EXISTS (
        SELECT 1 FROM pemeriksaan_ibu pi 
        WHERE pi.ibu_id = i.id 
        AND MONTH(pi.tanggal_pemeriksaan) = :bulan
    )";
} elseif ($tahun) {
    $base_query .= " AND EXISTS (
        SELECT 1 FROM pemeriksaan_ibu pi 
        WHERE pi.ibu_id = i.id 
        AND YEAR(pi.tanggal_pemeriksaan) = :tahun
    )";
}

$base_query .= " ORDER BY i.nama ASC";

// Hitung total data
$count_query = "SELECT COUNT(*) FROM ($base_query) as total";
$stmt = $pdo->prepare($count_query);

if ($search) {
    $stmt->bindValue(':search', "%$search%");
}

if ($bulan && $tahun) {
    $stmt->bindValue(':bulan', $bulan);
    $stmt->bindValue(':tahun', $tahun);
} elseif ($bulan) {
    $stmt->bindValue(':bulan', $bulan);
} elseif ($tahun) {
    $stmt->bindValue(':tahun', $tahun);
}

$stmt->execute();
$total_records = $stmt->fetchColumn();
$total_pages = ceil($total_records / $per_page);

// Ambil data dengan paginasi
$query = $base_query . " LIMIT :limit OFFSET :offset";
$stmt = $pdo->prepare($query);

if ($search) {
    $stmt->bindValue(':search', "%$search%");
}

if ($bulan && $tahun) {
    $stmt->bindValue(':bulan', $bulan);
    $stmt->bindValue(':tahun', $tahun);
} elseif ($bulan) {
    $stmt->bindValue(':bulan', $bulan);
} elseif ($tahun) {
    $stmt->bindValue(':tahun', $tahun);
}

$stmt->bindValue(':limit', $per_page, PDO::PARAM_INT);
$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
$stmt->execute();
$ibu = $stmt->fetchAll();

?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Ibu Hamil - Posyandu</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
</head>

<body class="bg-gray-100">
    <?php include '../../include/header.php'; ?>
    <?php include '../../include/sidebar.php'; ?>

    <main class="lg:ml-64 pt-16 min-h-screen bg-gray-50">
        <div class="p-4 sm:p-6">
            <div class="flex justify-between items-center mb-6">
                <h1 class="text-2xl font-semibold text-gray-800">Data Ibu Hamil</h1>
                <a href="create.php"
                    class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded-lg flex items-center transition duration-200">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                    </svg>
                    Tambah Data
                </a>
            </div>

            <!-- Search Form -->
            <div class="bg-white rounded-lg shadow-sm p-4 mb-6">
                <form method="GET" class="flex flex-col lg:flex-row gap-4">
                    <div class="flex-1">
                        <input type="text" name="search" value="<?= htmlspecialchars($search) ?>"
                            placeholder="Cari nama atau NIK..."
                            class="block w-full rounded-lg border border-gray-300 bg-gray-50 px-4 py-2 focus:border-blue-500 focus:ring-blue-500">
                    </div>
                    <div class="grid grid-cols-2 lg:grid-cols-3 gap-4">
                        <select name="bulan"
                            class="block w-full rounded-lg border border-gray-300 bg-gray-50 px-4 py-2 focus:border-blue-500 focus:ring-blue-500">
                            <option value="">Semua Bulan</option>
                            <?php for ($i = 1; $i <= 12; $i++): ?>
                                <option value="<?= sprintf('%02d', $i) ?>"
                                    <?= $bulan == sprintf('%02d', $i) ? 'selected' : '' ?>>
                                    <?= date('F', mktime(0, 0, 0, $i, 1)) ?>
                                </option>
                            <?php endfor; ?>
                        </select>
                        <select name="tahun"
                            class="block w-full rounded-lg border border-gray-300 bg-gray-50 px-4 py-2 focus:border-blue-500 focus:ring-blue-500">
                            <option value="">Semua Tahun</option>
                            <?php for ($i = date('Y'); $i >= date('Y') - 5; $i--): ?>
                                <option value="<?= $i ?>" <?= $tahun == $i ? 'selected' : '' ?>><?= $i ?></option>
                            <?php endfor; ?>
                        </select>
                        <button type="submit"
                            class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded-lg transition duration-200">
                            Cari
                        </button>
                    </div>
                </form>
            </div>

            <!-- Success/Error Messages -->
            <?php if (isset($_GET['success'])): ?>
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-lg mb-6">
                    <?php
                    switch ($_GET['success']) {
                        case 1:
                            echo "Data ibu hamil berhasil ditambahkan";
                            break;
                        case 2:
                            echo "Data ibu hamil berhasil diperbarui";
                            break;
                        case 3:
                            echo "Data ibu hamil berhasil dihapus";
                            break;
                    }
                    ?>
                </div>
            <?php endif; ?>

            <?php if (isset($_GET['error'])): ?>
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-lg mb-6">
                    <?php
                    switch ($_GET['error']) {
                        case 1:
                            echo "Terjadi kesalahan saat memproses data";
                            break;
                        case 2:
                            echo "Data tidak ditemukan";
                            break;
                    }
                    ?>
                </div>
            <?php endif; ?>

            <!-- Data Table -->
            <div class="bg-white rounded-lg shadow-sm overflow-hidden">
                <?php if (empty($ibu)): ?>
                    <div class="p-6 text-center text-gray-500">
                        <?= $search ? "Tidak ada data yang ditemukan" : "Belum ada data ibu hamil" ?>
                    </div>
                <?php else: ?>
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
                                        Tanggal Lahir</th>
                                    <th
                                        class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Pemeriksaan Terakhir</th>
                                    <th
                                        class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        BB</th>
                                    <th
                                        class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        TB</th>
                                    <th
                                        class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Usia Kandungan</th>
                                    <th
                                        class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                <?php foreach ($ibu as $index => $row): ?>
                                    <tr>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                            <?= $offset + $index + 1 ?></td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                            <?= htmlspecialchars($row['nik']) ?></td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                            <?= htmlspecialchars($row['nama']) ?></td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                            <?= date('d/m/Y', strtotime($row['tanggal_lahir'])) ?></td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                            <?php if ($row['tanggal_pemeriksaan']): ?>
                                                <?= date('d/m/Y', strtotime($row['tanggal_pemeriksaan'])) ?>
                                            <?php else: ?>
                                                -
                                            <?php endif; ?>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                            <?= $row['bb'] ? $row['bb'] . ' kg' : '-' ?></td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                            <?= $row['tb'] ? $row['tb'] . ' cm' : '-' ?></td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                            <?= $row['usia_kandungan'] ? $row['usia_kandungan'] . ' minggu' : '-' ?></td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                            <a href="edit.php?id=<?= $row['id'] ?>"
                                                class="text-blue-600 hover:text-blue-900 mr-3">Edit</a>
                                            <button
                                                onclick="showDeleteModal(<?= $row['id'] ?>, '<?= htmlspecialchars($row['nama']) ?>')"
                                                class="text-red-600 hover:text-red-900">Hapus</button>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>

                    <!-- Pagination -->
                    <?php if ($total_pages > 1): ?>
                        <div class="px-6 py-4 border-t border-gray-200">
                            <div class="flex justify-between items-center">
                                <div class="text-sm text-gray-700">
                                    Menampilkan <?= $offset + 1 ?> - <?= min($offset + $per_page, $total_records) ?> dari
                                    <?= $total_records ?> data
                                </div>
                                <div class="flex space-x-2">
                                    <?php if ($page > 1): ?>
                                        <a href="?page=<?= $page - 1 ?><?= $search ? '&search=' . urlencode($search) : '' ?>"
                                            class="px-3 py-1 rounded-lg border border-gray-300 bg-white text-gray-700 hover:bg-gray-50">
                                            Sebelumnya
                                        </a>
                                    <?php endif; ?>

                                    <?php for ($i = 1; $i <= $total_pages; $i++): ?>
                                        <a href="?page=<?= $i ?><?= $search ? '&search=' . urlencode($search) : '' ?>"
                                            class="px-3 py-1 rounded-lg border <?= $i === $page ? 'border-blue-500 bg-blue-50 text-blue-600' : 'border-gray-300 bg-white text-gray-700 hover:bg-gray-50' ?>">
                                            <?= $i ?>
                                        </a>
                                    <?php endfor; ?>

                                    <?php if ($page < $total_pages): ?>
                                        <a href="?page=<?= $page + 1 ?><?= $search ? '&search=' . urlencode($search) : '' ?>"
                                            class="px-3 py-1 rounded-lg border border-gray-300 bg-white text-gray-700 hover:bg-gray-50">
                                            Selanjutnya
                                        </a>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    <?php endif; ?>
                <?php endif; ?>
            </div>
        </div>
    </main>

    <!-- Delete Modal -->
    <div id="deleteModal" class="fixed inset-0 bg-black bg-opacity-50 z-50">
        <div class="flex items-center justify-center min-h-screen">
            <div class="bg-white rounded-lg shadow-xl max-w-md w-full mx-4">
                <div class="p-6">
                    <h3 class="text-lg font-medium text-gray-900 mb-4">Konfirmasi Penghapusan</h3>
                    <p class="text-gray-600 mb-6">Apakah Anda yakin ingin menghapus data ibu hamil <span id="deleteName"
                            class="font-semibold"></span>?</p>
                    <div class="flex justify-end space-x-3">
                        <button onclick="hideDeleteModal()"
                            class="px-4 py-2 text-gray-700 bg-gray-100 hover:bg-gray-200 rounded-lg transition duration-200">
                            Batal
                        </button>
                        <a id="deleteButton" href="#"
                            class="px-4 py-2 text-white bg-red-600 hover:bg-red-700 rounded-lg transition duration-200">
                            Hapus
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Sembunyikan modal saat halaman dimuat
        document.getElementById('deleteModal').classList.add('hidden');

        function showDeleteModal(id, name) {
            document.getElementById('deleteName').textContent = name;
            document.getElementById('deleteButton').href = `delete.php?id=${id}`;
            document.getElementById('deleteModal').classList.remove('hidden');
        }

        function hideDeleteModal() {
            document.getElementById('deleteModal').classList.add('hidden');
        }

        // Close modal when clicking outside
        document.getElementById('deleteModal').addEventListener('click', function(e) {
            if (e.target === this) {
                hideDeleteModal();
            }
        });
    </script>

    <?php include '../../include/footer.php'; ?>
</body>

</html>