<?php
require_once '../../auth/auth_check.php';
requireLogin();
require_once '../../config/database.php';

// Ambil parameter
$bulan = $_GET['bulan'] ?? date('m');
$tahun = $_GET['tahun'] ?? date('Y');
$kategori = $_GET['kategori'] ?? 'semua';
$pos_id = $_GET['pos_id'] ?? 'semua';

// Query untuk mendapatkan data pos jika dipilih
$pos_nama = 'Semua Pos';
if ($pos_id !== 'semua') {
    $pos_query = "SELECT nama_pos FROM pos_pelayanan WHERE id = ?";
    $pos_stmt = $pdo->prepare($pos_query);
    $pos_stmt->execute([$pos_id]);
    $pos = $pos_stmt->fetch();
    if ($pos) {
        $pos_nama = $pos['nama_pos'];
    }
}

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
?>
<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <title>Laporan Posyandu</title>
    <style>
        @media print {
            .no-print {
                display: none;
            }
        }

        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 20px;
        }

        .header {
            text-align: center;
            margin-bottom: 20px;
        }

        .header h1 {
            margin: 0;
            color: #333;
        }

        .info {
            background-color: #f8f9fa;
            padding: 15px;
            margin-bottom: 20px;
            border-radius: 5px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }

        th,
        td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: center;
        }

        th {
            background-color: #f2f2f2;
        }

        .text-left {
            text-align: left;
        }

        .footer {
            margin-top: 50px;
            text-align: center;
        }

        .print-button {
            background-color: #4CAF50;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            margin-bottom: 20px;
        }

        .print-button:hover {
            background-color: #45a049;
        }
    </style>
</head>

<body>
    <div class="no-print">
        <button class="print-button" onclick="window.print()">Cetak Laporan</button>
    </div>

    <div class="header">
        <h1>LAPORAN POSYANDU</h1>
    </div>

    <div class="info">
        <p><strong>Bulan Pemeriksaan:</strong> <?= date('F Y', mktime(0, 0, 0, $bulan, 1, $tahun)) ?></p>
        <p><strong>Kategori:</strong> <?= $kategori === 'semua' ? 'Semua Kategori' : ucfirst($kategori) ?></p>
        <p><strong>Pos Pelayanan:</strong> <?= $pos_nama ?></p>
        <p><strong>Tanggal Cetak:</strong> <?= date('d F Y H:i:s') ?></p>
    </div>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Tanggal</th>
                <th>Nama</th>
                <th>Tanggal Lahir</th>
                <th>Umur</th>
                <th>BB (kg)</th>
                <th>TB (cm)</th>
                <th>Vaksin</th>
                <th>Keterangan</th>
                <th>Kategori</th>
                <th>Pos Pelayanan</th>
            </tr>
        </thead>
        <tbody>
            <?php $no = 1;
            foreach ($laporan as $row): ?>
                <tr>
                    <td><?= $no++ ?></td>
                    <td><?= date('d/m/Y', strtotime($row['tanggal_pemeriksaan'])) ?></td>
                    <td><?= htmlspecialchars($row['nama']) ?></td>
                    <td><?= date('d/m/Y', strtotime($row['tanggal_lahir'])) ?></td>
                    <td><?= $row['umur'] ?? '-' ?></td>
                    <td><?= number_format($row['bb'], 1) ?></td>
                    <td><?= number_format($row['tb'], 1) ?></td>
                    <td><?= htmlspecialchars($row['nama_vaksin'] ?? '-') ?></td>
                    <td><?= $row['usia_kandungan'] ? $row['usia_kandungan'] . ' minggu' : '-' ?></td>
                    <td><?= ucfirst($row['kategori']) ?></td>
                    <td><?= htmlspecialchars($row['nama_pos'] ?? '-') ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <div class="footer">
        <p>Total Data: <?= count($laporan) ?> record</p>
        <p>Mengetahui,<br>Kepala Posyandu</p>
        <br><br><br>
        <p>(_________________)</p>
    </div>
</body>

</html>