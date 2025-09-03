<?php
require_once 'auth/auth_check.php';
requireLogin();
require_once 'config/database.php';

// Query untuk statistik
$stats = [
    'total_anak' => $pdo->query("SELECT COUNT(*) FROM anak")->fetchColumn(),
    'total_ibu' => $pdo->query("SELECT COUNT(*) FROM ibu")->fetchColumn(),
    'total_lansia' => $pdo->query("SELECT COUNT(*) FROM lansia")->fetchColumn(),
    'pemeriksaan_bulan_ini' => $pdo->query("
        SELECT COUNT(*) FROM (
            SELECT 'anak' as kategori, tanggal_pemeriksaan FROM pemeriksaan_anak
            UNION ALL
            SELECT 'ibu' as kategori, tanggal_pemeriksaan FROM pemeriksaan_ibu
            UNION ALL
            SELECT 'lansia' as kategori, tanggal_pemeriksaan FROM pemeriksaan_lansia
        ) as semua_pemeriksaan
        WHERE MONTH(tanggal_pemeriksaan) = MONTH(CURRENT_DATE())
        AND YEAR(tanggal_pemeriksaan) = YEAR(CURRENT_DATE())
    ")->fetchColumn()
];

// Query untuk grafik pertumbuhan
$pertumbuhan = $pdo->query("
    SELECT 
        MONTH(tanggal_pemeriksaan) as bulan,
        COUNT(*) as jumlah
    FROM (
        SELECT tanggal_pemeriksaan FROM pemeriksaan_anak
        UNION ALL
        SELECT tanggal_pemeriksaan FROM pemeriksaan_ibu
        UNION ALL
        SELECT tanggal_pemeriksaan FROM pemeriksaan_lansia
    ) as semua_pemeriksaan
    WHERE YEAR(tanggal_pemeriksaan) = YEAR(CURRENT_DATE())
    GROUP BY MONTH(tanggal_pemeriksaan)
    ORDER BY bulan
")->fetchAll(PDO::FETCH_ASSOC);

// Query untuk aktivitas terbaru
$aktivitas = $pdo->query("
    SELECT 
        'anak' as kategori,
        tanggal_pemeriksaan,
        CONCAT('Pemeriksaan anak - ', a.nama) as deskripsi
    FROM pemeriksaan_anak pa
    JOIN anak a ON pa.anak_id = a.id
    UNION ALL
    SELECT 
        'ibu' as kategori,
        tanggal_pemeriksaan,
        CONCAT('Pemeriksaan ibu - ', i.nama) as deskripsi
    FROM pemeriksaan_ibu pi
    JOIN ibu i ON pi.ibu_id = i.id
    UNION ALL
    SELECT 
        'lansia' as kategori,
        tanggal_pemeriksaan,
        CONCAT('Pemeriksaan lansia - ', l.nama) as deskripsi
    FROM pemeriksaan_lansia pl
    JOIN lansia l ON pl.lansia_id = l.id
    ORDER BY tanggal_pemeriksaan DESC
    LIMIT 5
")->fetchAll(PDO::FETCH_ASSOC);

include 'include/header.php';
include 'include/sidebar.php';
?>

<main class="lg:ml-64 pt-16 min-h-screen">
    <div class="p-4 sm:p-6">
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-2xl font-semibold text-gray-800">Dashboard Posyandu</h1>
            <div class="flex items-center space-x-4">
                <span class="text-sm text-gray-600">Selamat datang,
                    <?php echo htmlspecialchars($_SESSION['user_nama']); ?></span>
            </div>
        </div>

        <!-- Statistik Card -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-6 mb-6">
            <div class="bg-gradient-to-br from-blue-500 to-blue-600 rounded-lg shadow-lg p-4 sm:p-6">
                <div class="flex items-center">
                    <div class="p-3 bg-blue-600 rounded-full">
                        <i class="bi bi-people text-xl sm:text-2xl text-white"></i>
                    </div>
                    <div class="ml-4">
                        <h3 class="text-white text-base sm:text-lg font-semibold">Total Balita</h3>
                        <p class="text-white text-2xl sm:text-3xl font-bold"><?= $stats['total_anak'] ?></p>
                        <p class="text-blue-100 text-xs sm:text-sm">Terdaftar</p>
                    </div>
                </div>
            </div>

            <div class="bg-gradient-to-br from-green-500 to-green-600 rounded-lg shadow-lg p-4 sm:p-6">
                <div class="flex items-center">
                    <div class="p-3 bg-green-600 rounded-full">
                        <i class="bi bi-clipboard-pulse text-xl sm:text-2xl text-white"></i>
                    </div>
                    <div class="ml-4">
                        <h3 class="text-white text-base sm:text-lg font-semibold">Pemeriksaan</h3>
                        <p class="text-white text-2xl sm:text-3xl font-bold"><?= $stats['pemeriksaan_bulan_ini'] ?></p>
                        <p class="text-green-100 text-xs sm:text-sm">Bulan Ini</p>
                    </div>
                </div>
            </div>

            <div class="bg-gradient-to-br from-yellow-500 to-yellow-600 rounded-lg shadow-lg p-4 sm:p-6">
                <div class="flex items-center">
                    <div class="p-3 bg-yellow-600 rounded-full">
                        <i class="bi bi-person-heart text-xl sm:text-2xl text-white"></i>
                    </div>
                    <div class="ml-4">
                        <h3 class="text-white text-base sm:text-lg font-semibold">Ibu Hamil</h3>
                        <p class="text-white text-2xl sm:text-3xl font-bold"><?= $stats['total_ibu'] ?></p>
                        <p class="text-yellow-100 text-xs sm:text-sm">Terdaftar</p>
                    </div>
                </div>
            </div>

            <div class="bg-gradient-to-br from-purple-500 to-purple-600 rounded-lg shadow-lg p-4 sm:p-6">
                <div class="flex items-center">
                    <div class="p-3 bg-purple-600 rounded-full">
                        <i class="bi bi-person-walking text-xl sm:text-2xl text-white"></i>
                    </div>
                    <div class="ml-4">
                        <h3 class="text-white text-base sm:text-lg font-semibold">Lansia</h3>
                        <p class="text-white text-2xl sm:text-3xl font-bold"><?= $stats['total_lansia'] ?></p>
                        <p class="text-purple-100 text-xs sm:text-sm">Terdaftar</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Grafik dan Aktivitas -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-4 sm:gap-6">
            <div class="lg:col-span-2">
                <div class="bg-white rounded-lg shadow-lg p-4 sm:p-6">
                    <h2 class="text-lg font-semibold text-gray-800 mb-4">Grafik Pemeriksaan Bulanan</h2>
                    <canvas id="grafikPemeriksaan" height="300"></canvas>
                </div>
            </div>

            <div class="lg:col-span-1">
                <div class="bg-white rounded-lg shadow-lg p-4 sm:p-6">
                    <h2 class="text-lg font-semibold text-gray-800 mb-4">Aktivitas Terbaru</h2>
                    <div class="space-y-4">
                        <?php foreach ($aktivitas as $aktif): ?>
                        <div
                            class="border-l-4 <?= $aktif['kategori'] == 'anak' ? 'border-blue-500' : ($aktif['kategori'] == 'ibu' ? 'border-yellow-500' : 'border-purple-500') ?> pl-4">
                            <p class="text-xs sm:text-sm text-gray-500">
                                <?= date('d M Y', strtotime($aktif['tanggal_pemeriksaan'])) ?></p>
                            <p class="text-sm sm:text-base text-gray-700"><?= htmlspecialchars($aktif['deskripsi']) ?>
                            </p>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
// Data untuk grafik
const dataPemeriksaan = <?= json_encode($pertumbuhan) ?>;
const labels = dataPemeriksaan.map(item => {
    const bulan = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Ags', 'Sep', 'Okt', 'Nov', 'Des'];
    return bulan[item.bulan - 1];
});
const data = dataPemeriksaan.map(item => item.jumlah);

// Konfigurasi grafik
const ctx = document.getElementById('grafikPemeriksaan').getContext('2d');
new Chart(ctx, {
    type: 'line',
    data: {
        labels: labels,
        datasets: [{
            label: 'Jumlah Pemeriksaan',
            data: data,
            borderColor: 'rgb(59, 130, 246)',
            backgroundColor: 'rgba(59, 130, 246, 0.1)',
            tension: 0.4,
            fill: true
        }]
    },
    options: {
        responsive: true,
        plugins: {
            legend: {
                position: 'top',
            },
            title: {
                display: true,
                text: 'Pemeriksaan Bulanan Tahun <?= date('Y') ?>'
            }
        },
        scales: {
            y: {
                beginAtZero: true,
                ticks: {
                    stepSize: 1
                }
            }
        }
    }
});
</script>

<?php include 'include/footer.php'; ?>