<?php
require_once '../../auth/auth_check.php';
requireLogin();
require_once '../../config/database.php';

// Ambil parameter
$bulan = $_GET['bulan'] ?? date('m');
$tahun = $_GET['tahun'] ?? date('Y');
$kategori = $_GET['kategori'] ?? 'semua';
$pos_id = $_GET['pos_id'] ?? 'semua';

// Query untuk mendapatkan data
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

// Set header untuk CSV
header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename="Laporan_Posyandu_' . ($kategori === 'semua' ? 'Semua' : ucfirst($kategori)) . '_' . ($pos_id === 'semua' ? 'Semua_Pos' : 'Pos_' . $pos_id) . '_' . date('F_Y', mktime(0, 0, 0, $bulan, 1, $tahun)) . '.csv"');

// Tambahkan BOM agar Excel bisa membaca UTF-8
echo "\xEF\xBB\xBF";

$output = fopen('php://output', 'w');

// Gunakan delimiter semicolon (;) dan enclosure double quote (")
$delimiter = ";";
$enclosure = '"';

// Header CSV
$headers = [
    'No',
    'Tanggal Pemeriksaan',
    'Nama',
    'Tanggal Lahir',
    'Umur',
    'Berat Badan (kg)',
    'Tinggi Badan (cm)',
    'Keterangan', // Ganti dari 'Usia Kandungan'
    'Kategori',
    'Pos Pelayanan'
];

fputcsv($output, $headers, $delimiter, $enclosure);

// Data CSV
$no = 1;
foreach ($laporan as $row) {
    // Format tanggal
    $tanggal_pemeriksaan = $row['tanggal_pemeriksaan'] ? "'" . date('d/m/Y', strtotime($row['tanggal_pemeriksaan'])) : '-';
    $tanggal_lahir = $row['tanggal_lahir'] ? "'" . date('d/m/Y', strtotime($row['tanggal_lahir'])) : '-';

    // Tentukan isi kolom "Keterangan" berdasarkan kategori
    $keterangan = '-';
    if ($row['kategori'] === 'ibu') {
        $keterangan = $row['usia_kandungan'] ? $row['usia_kandungan'] . ' minggu' : '-';
    } elseif ($row['kategori'] === 'anak') {
        $keterangan = $row['nama_vaksin'] ?? '-';
    }

    // Modifikasi umur: lansia tanpa "bulan"
    $umur = '-';
    if ($row['umur']) {
        $umur = ($row['kategori'] === 'lansia') ? $row['umur'] : $row['umur'] . ' bulan';
    }

    $data = [
        $no++,
        $tanggal_pemeriksaan,
        trim($row['nama']),
        $tanggal_lahir,
        $umur,
        $row['bb'] ? number_format($row['bb'], 1, ',', '.') . ' kg' : '-',
        $row['tb'] ? number_format($row['tb'], 1, ',', '.') . ' cm' : '-',
        trim($keterangan),
        ucfirst($row['kategori']),
        trim($row['nama_pos'] ?? '-')
    ];

    fputcsv($output, $data, $delimiter, $enclosure);
}

fclose($output);
