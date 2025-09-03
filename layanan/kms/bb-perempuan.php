<?php
require_once '../../auth/auth_check.php';
requireLogin();
require_once '../../config/database.php';

// Parameter pencarian dan filter
$search = isset($_GET['search']) ? $_GET['search'] : '';
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$per_page = 5;
$offset = ($page - 1) * $per_page;

// Base query
$base_query = "
    FROM anak a
    LEFT JOIN pemeriksaan_anak pa ON a.id = pa.anak_id
    WHERE a.jenis_kelamin = 'Perempuan' 
    AND (pa.tb IS NOT NULL OR pa.bb IS NOT NULL)
";

// Tambahkan kondisi pencarian
if (!empty($search)) {
    $base_query .= " AND a.nama LIKE :search";
}

// Query untuk total data
$count_query = "SELECT COUNT(DISTINCT a.id) " . $base_query;
$count_stmt = $pdo->prepare($count_query);
if (!empty($search)) {
    $count_stmt->bindValue(':search', "%$search%");
}
$count_stmt->execute();
$total_records = $count_stmt->fetchColumn();
$total_pages = ceil($total_records / $per_page);

// Query untuk data anak
$query = "
    SELECT 
        a.id,
        a.nama,
        a.tanggal_lahir,
        GROUP_CONCAT(pa.tanggal_pemeriksaan ORDER BY pa.tanggal_pemeriksaan) as tanggal_list,
        GROUP_CONCAT(pa.umur ORDER BY pa.tanggal_pemeriksaan) as umur_list,
        GROUP_CONCAT(pa.bb ORDER BY pa.tanggal_pemeriksaan) as bb_list,
        GROUP_CONCAT(pa.tb ORDER BY pa.tanggal_pemeriksaan) as tb_list
    " . $base_query . "
    GROUP BY a.id, a.nama, a.tanggal_lahir
    ORDER BY a.nama
    LIMIT :offset, :per_page
";

$stmt = $pdo->prepare($query);
$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
$stmt->bindValue(':per_page', $per_page, PDO::PARAM_INT);
if (!empty($search)) {
    $stmt->bindValue(':search', "%$search%");
}
$stmt->execute();
$data_anak = $stmt->fetchAll();

include '../../include/header.php';
include '../../include/sidebar.php';
?>

<main class="lg:ml-64 pt-16 min-h-screen bg-gray-50">
    <div class="p-4 sm:p-6">
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-2xl font-semibold text-gray-800">Analisis Pertumbuhan Anak Perempuan</h1>
        </div>

        <!-- Filter dan Pencarian -->
        <!-- Filter dan Pencarian -->
        <div class="bg-white rounded-lg shadow-lg mb-6 p-6 border border-gray-100">
            <form method="GET" class="flex flex-wrap gap-4 items-end">
                <div class="flex-1 min-w-[300px]">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Cari Nama Anak</label>
                    <div class="relative">
                        <input type="text" name="search" value="<?= htmlspecialchars($search) ?>"
                            class="block w-full rounded-lg border border-gray-200 bg-gray-50 px-4 py-3 pr-12 text-sm focus:border-primary-500 focus:ring-2 focus:ring-primary-200 focus:outline-none"
                            placeholder="Masukkan nama anak...">
                        <div class="absolute inset-y-0 right-0 flex items-center pr-3">
                            <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                            </svg>
                        </div>
                    </div>
                </div>
                <div class="flex gap-3">
                    <button type="submit"
                        class="bg-blue-600 hover:bg-blue-700 text-white font-medium py-3 px-6 rounded-lg transition duration-150 ease-in-out shadow-sm hover:shadow flex items-center">
                        <span>Cari</span>
                    </button>
                    <?php if (!empty($search)): ?>
                        <a href="?"
                            class="border border-gray-200 bg-white text-gray-600 hover:bg-gray-50 hover:text-gray-800 font-medium py-3 px-6 rounded-lg transition duration-150 ease-in-out flex items-center">
                            Reset
                        </a>
                    <?php endif; ?>
                </div>
            </form>
        </div>

        <?php if (empty($data_anak)): ?>
            <div class="bg-yellow-50 border-l-4 border-yellow-400 p-4 mb-6">
                <div class="flex">
                    <div class="flex-shrink-0">
                        <svg class="h-5 w-5 text-yellow-400" viewBox="0 0 20 20" fill="currentColor">
                            <path fill-rule="evenodd"
                                d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z"
                                clip-rule="evenodd" />
                        </svg>
                    </div>
                    <div class="ml-3">
                        <p class="text-sm text-yellow-700">
                            Tidak ada data anak yang ditemukan.
                        </p>
                    </div>
                </div>
            </div>
        <?php endif; ?>

        <!-- Grid untuk card anak -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
            <?php foreach ($data_anak as $anak):
                $tanggal_array = explode(',', $anak['tanggal_list']);
                $umur_array = explode(',', $anak['umur_list']);
                $bb_array = explode(',', $anak['bb_list']);
                $tb_array = explode(',', $anak['tb_list']);

                // Ambil data terbaru
                $latest_index = count($tanggal_array) - 1;
                $latest_data = [
                    'tanggal' => date('d/m/Y', strtotime($tanggal_array[$latest_index])),
                    'umur' => $umur_array[$latest_index],
                    'bb' => $bb_array[$latest_index],
                    'tb' => $tb_array[$latest_index],
                    'perubahan_bb' => $latest_index > 0 ? number_format($bb_array[$latest_index] - $bb_array[$latest_index - 1], 1) : 0,
                    'perubahan_tb' => $latest_index > 0 ? number_format($tb_array[$latest_index] - $tb_array[$latest_index - 1], 1) : 0
                ];
            ?>
                <!-- Card untuk setiap anak -->
                <div class="bg-white rounded-lg shadow-sm hover:shadow-md transition-shadow duration-200 overflow-hidden">
                    <div class="p-4">
                        <div class="flex items-center justify-between mb-3">
                            <h3 class="text-lg font-semibold text-gray-800 truncate"><?= htmlspecialchars($anak['nama']) ?>
                            </h3>
                            <span class="px-2 py-1 bg-primary-50 text-primary-700 text-xs rounded-full">
                                <?= $latest_data['umur'] ?> bulan
                            </span>
                        </div>
                        <p class="text-sm text-gray-600 mb-3">
                            <svg class="w-4 h-4 inline-block mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                            </svg>
                            <?= date('d/m/Y', strtotime($anak['tanggal_lahir'])) ?>
                        </p>

                        <div class="flex justify-between items-center mb-3">
                            <div>
                                <p class="text-xs text-gray-500">Berat Badan Terakhir</p>
                                <p class="text-lg font-semibold text-gray-800"><?= number_format($latest_data['bb'], 1) ?>
                                    kg</p>
                            </div>
                            <div class="text-right">
                                <p class="text-xs text-gray-500">Perubahan</p>
                                <p
                                    class="<?= $latest_data['perubahan_bb'] > 0 ? 'text-green-600' : ($latest_data['perubahan_bb'] < 0 ? 'text-red-600' : 'text-gray-600') ?> font-semibold">
                                    <?= $latest_data['perubahan_bb'] > 0 ? '+' . $latest_data['perubahan_bb'] : $latest_data['perubahan_bb'] ?>
                                    kg
                                </p>
                            </div>
                        </div>

                        <div class="flex justify-between items-center mb-3">
                            <div>
                                <p class="text-xs text-gray-500">Tinggi Badan Terakhir</p>
                                <p class="text-lg font-semibold text-gray-800"><?= number_format($latest_data['tb'], 1) ?>
                                    cm</p>
                            </div>
                            <div class="text-right">
                                <p class="text-xs text-gray-500">Perubahan</p>
                                <p
                                    class="<?= $latest_data['perubahan_tb'] > 0 ? 'text-green-600' : ($latest_data['perubahan_tb'] < 0 ? 'text-red-600' : 'text-gray-600') ?> font-semibold">
                                    <?= $latest_data['perubahan_tb'] > 0 ? '+' . $latest_data['perubahan_tb'] : $latest_data['perubahan_tb'] ?>
                                    cm
                                </p>
                            </div>
                        </div>

                        <!-- Mini Chart -->
                        <div class="h-20">
                            <canvas id="miniChart_<?= $anak['id'] ?>"></canvas>
                        </div>

                        <!-- Tombol Detail -->
                        <button onclick="showDetail_<?= $anak['id'] ?>()"
                            class="mt-3 w-full bg-blue-500 hover:bg-blue-600 text-white font-medium py-2 px-4 rounded-md transition duration-150 ease-in-out text-sm shadow-sm hover:shadow-md">
                            Lihat Detail
                        </button>
                    </div>
                </div>

                <!-- Modal Detail -->
                <div id="modal_<?= $anak['id'] ?>" class="fixed inset-0 bg-black bg-opacity-50 hidden z-50">
                    <div class="flex items-center justify-center min-h-screen p-4">
                        <div class="bg-white rounded-lg shadow-xl w-full max-w-4xl">
                            <div class="p-6">
                                <div class="flex justify-between items-center mb-4">
                                    <h2 class="text-xl font-semibold text-gray-800"><?= htmlspecialchars($anak['nama']) ?>
                                    </h2>
                                    <button onclick="hideDetail_<?= $anak['id'] ?>()"
                                        class="text-gray-400 hover:text-gray-600">
                                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M6 18L18 6M6 6l12 12" />
                                        </svg>
                                    </button>
                                </div>

                                <!-- Tabel Pertumbuhan dalam Modal -->
                                <div class="overflow-x-auto">
                                    <table class="min-w-full divide-y divide-gray-200">
                                        <thead class="bg-gray-50">
                                            <tr>
                                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">
                                                    Tanggal</th>
                                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">
                                                    Umur (bulan)</th>
                                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">
                                                    BB (kg)</th>
                                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">
                                                    Perubahan BB</th>
                                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">
                                                    TB (cm)</th>
                                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">
                                                    Perubahan TB</th>
                                            </tr>
                                        </thead>
                                        <tbody class="bg-white divide-y divide-gray-200">
                                            <?php
                                            $pertumbuhan = [];
                                            for ($i = 0; $i < count($tanggal_array); $i++) {
                                                $pertumbuhan[$i] = [
                                                    'tanggal' => date('d/m/Y', strtotime($tanggal_array[$i])),
                                                    'umur' => $umur_array[$i],
                                                    'bb' => $bb_array[$i],
                                                    'tb' => $tb_array[$i],
                                                    'perubahan_bb' => $i > 0 ? number_format($bb_array[$i] - $bb_array[$i - 1], 1) : 0,
                                                    'perubahan_tb' => $i > 0 ? number_format($tb_array[$i] - $tb_array[$i - 1], 1) : 0
                                                ];
                                            }
                                            foreach ($pertumbuhan as $p):
                                            ?>
                                                <tr>
                                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                                        <?= $p['tanggal'] ?></td>
                                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                                        <?= $p['umur'] ?></td>
                                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                                        <?= number_format($p['bb'], 1) ?></td>
                                                    <td class="px-6 py-4 whitespace-nowrap text-sm">
                                                        <span
                                                            class="<?= $p['perubahan_bb'] > 0 ? 'text-green-600' : ($p['perubahan_bb'] < 0 ? 'text-red-600' : 'text-gray-600') ?>">
                                                            <?= $p['perubahan_bb'] > 0 ? '+' . $p['perubahan_bb'] : $p['perubahan_bb'] ?>
                                                            kg
                                                        </span>
                                                    </td>
                                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                                        <?= number_format($p['tb'], 1) ?></td>
                                                    <td class="px-6 py-4 whitespace-nowrap text-sm">
                                                        <span
                                                            class="<?= $p['perubahan_tb'] > 0 ? 'text-green-600' : ($p['perubahan_tb'] < 0 ? 'text-red-600' : 'text-gray-600') ?>">
                                                            <?= $p['perubahan_tb'] > 0 ? '+' . $p['perubahan_tb'] : $p['perubahan_tb'] ?>
                                                            cm
                                                        </span>
                                                    </td>
                                                </tr>
                                            <?php endforeach; ?>
                                        </tbody>
                                    </table>
                                </div>

                                <!-- Grafik Detail -->
                                <div class="mt-6">
                                    <canvas id="detailChart_<?= $anak['id'] ?>"></canvas>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <script>
                    // Mini Chart
                    new Chart(document.getElementById('miniChart_<?= $anak["id"] ?>').getContext('2d'), {
                        type: 'line',
                        data: {
                            labels: <?= json_encode(array_column($pertumbuhan, 'tanggal')) ?>,
                            datasets: [{
                                    label: 'BB (kg)',
                                    data: <?= json_encode(array_column($pertumbuhan, 'bb')) ?>,
                                    borderColor: 'rgb(153, 102, 255)',
                                    tension: 0.4,
                                    pointRadius: 0,
                                    borderWidth: 2
                                },
                                {
                                    label: 'TB (cm)',
                                    data: <?= json_encode(array_column($pertumbuhan, 'tb')) ?>,
                                    borderColor: 'rgb(255, 99, 132)',
                                    tension: 0.4,
                                    pointRadius: 0,
                                    borderWidth: 2
                                }
                            ]
                        },
                        options: {
                            responsive: true,
                            maintainAspectRatio: false,
                            plugins: {
                                legend: {
                                    display: false
                                }
                            },
                            scales: {
                                x: {
                                    display: false
                                },
                                y: {
                                    display: false
                                }
                            }
                        }
                    });

                    // Detail Chart
                    new Chart(document.getElementById('detailChart_<?= $anak["id"] ?>').getContext('2d'), {
                        type: 'line',
                        data: {
                            labels: <?= json_encode(array_column($pertumbuhan, 'tanggal')) ?>,
                            datasets: [{
                                    label: 'Berat Badan (kg)',
                                    data: <?= json_encode(array_column($pertumbuhan, 'bb')) ?>,
                                    borderColor: 'rgb(153, 102, 255)',
                                    tension: 0.1
                                },
                                {
                                    label: 'Tinggi Badan (cm)',
                                    data: <?= json_encode(array_column($pertumbuhan, 'tb')) ?>,
                                    borderColor: 'rgb(255, 99, 132)',
                                    tension: 0.1
                                }
                            ]
                        },
                        options: {
                            responsive: true,
                            plugins: {
                                title: {
                                    display: true,
                                    text: 'Grafik Pertumbuhan <?= htmlspecialchars($anak['nama']) ?>'
                                }
                            }
                        }
                    });

                    // Modal functions
                    function showDetail_<?= $anak['id'] ?>() {
                        document.getElementById('modal_<?= $anak['id'] ?>').classList.remove('hidden');
                        document.body.style.overflow = 'hidden';
                    }

                    function hideDetail_<?= $anak['id'] ?>() {
                        document.getElementById('modal_<?= $anak['id'] ?>').classList.add('hidden');
                        document.body.style.overflow = 'auto';
                    }
                </script>
            <?php endforeach; ?>
        </div>

        <!-- Pagination -->
        <?php if ($total_pages > 1): ?>
            <div class="flex justify-center mt-6">
                <nav class="relative z-0 inline-flex rounded-md shadow-sm -space-x-px" aria-label="Pagination">
                    <?php if ($page > 1): ?>
                        <a href="?page=<?= $page - 1 ?>&search=<?= urlencode($search) ?>"
                            class="relative inline-flex items-center px-2 py-2 rounded-l-md border border-gray-300 bg-white text-sm font-medium text-gray-500 hover:bg-gray-50">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                            </svg>
                        </a>
                    <?php endif; ?>

                    <?php for ($i = 1; $i <= $total_pages; $i++): ?>
                        <a href="?page=<?= $i ?>&search=<?= urlencode($search) ?>"
                            class="relative inline-flex items-center px-4 py-2 border border-gray-300 bg-white text-sm font-medium <?= $i === $page ? 'text-primary-600 bg-primary-50' : 'text-gray-700 hover:bg-gray-50' ?>">
                            <?= $i ?>
                        </a>
                    <?php endfor; ?>

                    <?php if ($page < $total_pages): ?>
                        <a href="?page=<?= $page + 1 ?>&search=<?= urlencode($search) ?>"
                            class="relative inline-flex items-center px-2 py-2 rounded-r-md border border-gray-300 bg-white text-sm font-medium text-gray-500 hover:bg-gray-50">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                            </svg>
                        </a>
                    <?php endif; ?>
                </nav>
            </div>
        <?php endif; ?>
    </div>
</main>

<!-- Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<?php include '../../include/footer.php'; ?>