<?php
// Data dummy untuk tampilan
$kader_nama = "Neti";
$username = "kader_cikutra";

$balita = [
    'nama' => 'Aisyah',
    'nik' => '3273xxxxxxxxxxxx',
    'jenis_kelamin' => 'Perempuan',
    'umur' => '14 bulan',
    'tanggal_pemeriksaan' => '08 Juni 2026',
    'berat_badan' => '8.2 kg',
    'panjang_badan' => '78.0 cm',
    'lingkar_kepala' => '42.0 cm',
    'status_cf' => 'Mendekati',
    'cf_value' => '0.58 / 58%'
];

$data_diagnosa = [
    [
        'no' => 1,
        'tanggal' => '08 Juni 2026 10:30 WIB',
        'catatan' => 'Hasil analisis menunjukkan status gizi balita mendekati stunting dengan nilai CF kombinasi 0.58 (58%). Panjang badan balita berada pada kategori mendekati stunting, perlu pemantauan dan stimulasi gizi.',
        'saran' => [
            'Tingkatkan asupan protein hewani (telur, ikan, daging, ayam)',
            'Perbanyak konsumsi sayur dan buah',
            'Pastikan asupan ASI/MPASI seimbang',
            'Berikan makanan tinggi energi dan zinc'
        ],
        'tindakan' => 'Pemantauan & Stimulasi'
    ]
];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hasil Diagnosa Pemeriksaan Balita - POSYANDU SEHAT</title>
    <script src="https://unpkg.com/lucide@latest"></script>
    <style>
        /* RESET & GENERAL STYLES */
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        body {
            background-color: #f8fafc;
            color: #334155;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }

        .layout {
            display: flex;
            flex: 1;
        }

        /* SIDEBAR STYLES */
        .sidebar {
            width: 260px;
            background-color: #ffffff;
            border-right: 1px solid #e2e8f0;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            padding: 20px 15px;
            min-height: calc(100vh - 40px);
        }

        .profile-box {
            display: flex;
            align-items: center;
            gap: 12px;
            padding-bottom: 20px;
            border-bottom: 1px solid #f1f5f9;
            margin-bottom: 20px;
        }

        .avatar-circle {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background-color: #e2e8f0;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
            color: #475569;
            border: 1px solid #cbd5e1;
        }

        .profile-text h4 {
            font-size: 14px;
            color: #1e293b;
        }

        .profile-text p {
            font-size: 12px;
            color: #64748b;
        }

        .nav-menu {
            list-style: none;
        }

        .nav-menu li {
            margin-bottom: 6px;
        }

        .nav-menu a {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 10px 12px;
            color: #475569;
            text-decoration: none;
            font-size: 13.5px;
            border-radius: 6px;
            transition: all 0.2s;
        }

        .nav-menu a:hover {
            background-color: #f1f5f9;
            color: #0284c7;
        }

        .nav-menu li.active a {
            background-color: #e0f2fe;
            color: #0284c7;
            font-weight: 600;
        }

        .login-card {
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            padding: 12px;
            text-align: center;
            background-color: #fff;
        }

        .login-card label {
            font-size: 11px;
            color: #64748b;
            display: block;
        }

        .login-card .user-val {
            font-size: 13px;
            font-weight: bold;
            color: #1e293b;
            margin: 4px 0 10px 0;
        }

        .btn-logout {
            width: 100%;
            padding: 6px;
            background-color: #fff;
            border: 1px solid #cbd5e1;
            border-radius: 4px;
            cursor: pointer;
            font-size: 12px;
            transition: background 0.2s;
        }

        .btn-logout:hover {
            background-color: #f1f5f9;
        }

        /* MAIN CONTENT STYLES */
        .main {
            flex: 1;
            padding: 25px 30px;
            background-color: #ffffff;
        }

        .top-bar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
            padding-bottom: 10px;
            border-bottom: 1px solid #f1f5f9;
        }

        .top-bar h2 {
            font-size: 18px;
            color: #1e293b;
        }

        .top-bar span {
            font-size: 12px;
            color: #94a3b8;
        }

        .page-header h1 {
            font-size: 20px;
            color: #0f172a;
            margin-bottom: 4px;
        }

        .page-header p {
            font-size: 13px;
            color: #64748b;
            margin-bottom: 20px;
        }

        .action-bar {
            display: flex;
            justify-content: space-between;
            margin-bottom: 20px;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 8px 14px;
            font-size: 12px;
            border: 1px solid #cbd5e1;
            border-radius: 6px;
            background: #fff;
            color: #334155;
            cursor: pointer;
            text-decoration: none;
        }

        .btn:hover {
            background-color: #f8fafc;
        }

        /* CARD BALITA */
        .card-balita {
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            padding: 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
            background-color: #fff;
        }

        .balita-details {
            display: flex;
            align-items: center;
            gap: 20px;
            flex: 1;
        }

        .balita-avatar {
            width: 60px;
            height: 60px;
            border-radius: 50%;
            background-color: #f1f5f9;
            display: flex;
            align-items: center;
            justify-content: center;
            border: 1px solid #cbd5e1;
        }

        .info-grid {
            display: grid;
            grid-template-columns: auto 1fr;
            gap: 6px 10px;
            font-size: 13px;
            margin-right: 20px;
        }

        .info-grid .label {
            color: #64748b;
        }

        .status-box {
            background-color: #fef9c3;
            border: 1px solid #fde047;
            padding: 15px 25px;
            border-radius: 8px;
            text-align: center;
            min-width: 200px;
        }

        .status-title {
            font-size: 11px;
            color: #854d0e;
            margin-bottom: 4px;
        }

        .status-box h3 {
            color: #a16207;
            font-size: 18px;
            margin-bottom: 2px;
        }

        .status-box p {
            font-size: 12px;
            color: #ca8a04;
        }

        /* TABLE STYLES */
        .table-section-title {
            font-weight: 600;
            font-size: 15px;
            margin-bottom: 12px;
            color: #1e293b;
        }

        .table-container {
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            overflow: hidden;
            margin-bottom: 15px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 12.5px;
        }

        th, td {
            padding: 12px;
            text-align: left;
            vertical-align: top;
            border-bottom: 1px solid #e2e8f0;
        }

        th {
            background-color: #f8fafc;
            color: #475569;
            font-weight: 600;
        }

        .saran-list {
            padding-left: 16px;
            margin: 0;
        }

        .saran-list li {
            margin-bottom: 4px;
        }

        .tindakan-select {
            width: 100%;
            padding: 6px;
            border: 1px solid #cbd5e1;
            border-radius: 4px;
            font-size: 12px;
        }

        .table-actions {
            display: flex;
            flex-direction: column;
            gap: 6px;
        }

        .action-item {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            color: #475569;
            text-decoration: none;
            font-size: 12px;
        }

        .action-item:hover {
            color: #0284c7;
        }

        .btn-add {
            margin-bottom: 20px;
        }

        /* INFO CARD & PAGINATION */
        .info-card {
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            padding: 12px 16px;
            display: flex;
            align-items: flex-start;
            gap: 12px;
            background-color: #f8fafc;
            margin-bottom: 20px;
        }

        .info-card h4 {
            font-size: 13px;
            margin-bottom: 2px;
        }

        .info-card p {
            font-size: 12px;
            color: #64748b;
        }

        .pagination {
            display: flex;
            justify-content: flex-end;
            align-items: center;
            gap: 6px;
            font-size: 12px;
            color: #64748b;
        }

        .pagination button {
            padding: 4px 10px;
            border: 1px solid #cbd5e1;
            background: #fff;
            border-radius: 4px;
            cursor: pointer;
        }

        .pagination button.active {
            background-color: #e2e8f0;
            font-weight: bold;
        }

        footer {
            text-align: center;
            padding: 12px;
            font-size: 11px;
            color: #94a3b8;
            border-top: 1px solid #e2e8f0;
            background-color: #fff;
        }
    </style>
</head>
<body>

<div class="layout">
    <!-- SIDEBAR -->
    <aside class="sidebar">
        <div>
            <div class="profile-box">
                <div class="avatar-circle">P</div>
                <div class="profile-text">
                    <h4>Admin / Kader</h4>
                    <p>Posyandu Cikutra</p>
                </div>
            </div>
            <ul class="nav-menu">
                <li><a href="dashboard.php"><i data-lucide="home" size="16"></i> Dashboard Utama</a></li>
                <li><a href="#"><i data-lucide="baby" size="16"></i> Data Anak & Orang Tua</a></li>
                <li><a href="input_penimbangan.php"><i data-lucide="scale" size="16"></i> Input Penimbangan & TB</a></li>
                <li class="active"><a href="hasil_analisis.php"><i data-lucide="line-chart" size="16"></i> Grafik Stunting Tracker</a></li>
                <li><a href="#"><i data-lucide="file-text" size="16"></i> Laporan Bulanan</a></li>
                <li><a href="#"><i data-lucide="settings" size="16"></i> Pengaturan Akun</a></li>
            </ul>
        </div>

        <div class="login-card">
            <label>LOGIN: Kader</label>
            <div class="user-val">[<?= $username; ?>]</div>
            <a href="logout.php"><button class="btn-logout">Keluar</button></a>
        </div>
    </aside>

    <!-- MAIN CONTENT -->
    <main class="main">
        <div class="top-bar">
            <h2>Selamat Datang, Kader [<?= $kader_nama; ?>]</h2>
            <span>Tanggal otomatis</span>
        </div>

        <div class="page-header">
            <h1>Hasil Diagnosa Pemeriksaan Balita</h1>
            <p>Berikut adalah hasil diagnosa status stunting berdasarkan analisis menggunakan metode Certainty Factor.</p>
        </div>

        <!-- ACTION BAR -->
        <div class="action-bar">
            <a href="hasil_analisis.php" class="btn"><i data-lucide="arrow-left" size="14"></i> Kembali ke Hasil Analisis</a>
            <button class="btn" onclick="window.print()"><i data-lucide="file-text" size="14"></i> Export PDF</button>
        </div>

        <!-- CARD BALITA -->
        <div class="card-balita">
            <div class="balita-details">
                <div class="balita-avatar">
                    <i data-lucide="user" size="32" color="#64748b"></i>
                </div>
                <div class="info-grid">
                    <span class="label">Nama Balita</span><span>: <?= $balita['nama']; ?></span>
                    <span class="label">NIK Balita</span><span>: <?= $balita['nik']; ?></span>
                    <span class="label">Jenis Kelamin</span><span>: <?= $balita['jenis_kelamin']; ?></span>
                    <span class="label">Umur</span><span>: <?= $balita['umur']; ?></span>
                </div>
                <div class="info-grid">
                    <span class="label">Tanggal Pemeriksaan</span><span>: <?= $balita['tanggal_pemeriksaan']; ?></span>
                    <span class="label">Berat Badan</span><span>: <?= $balita['berat_badan']; ?></span>
                    <span class="label">Panjang Badan</span><span>: <?= $balita['panjang_badan']; ?></span>
                    <span class="label">Lingkar Kepala</span><span>: <?= $balita['lingkar_kepala']; ?></span>
                </div>
            </div>

            <div class="status-box">
                <div class="status-title">Hasil Analisis (CF Kombinasi)</div>
                <h3><?= $balita['status_cf']; ?></h3>
                <p>(CF: <?= $balita['cf_value']; ?>)</p>
            </div>
        </div>

        <!-- TABEL DIAGNOSA -->
        <div class="table-section-title">Data Diagnosa</div>
        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th style="width: 35px;">No</th>
                        <th style="width: 120px;">Tanggal Diagnosa</th>
                        <th>Catatan Diagnosa</th>
                        <th>Saran Perbaikan Gizi</th>
                        <th style="width: 160px;">Tindakan</th>
                        <th style="width: 110px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($data_diagnosa as $row): ?>
                    <tr>
                        <td style="text-align: center;"><?= $row['no']; ?></td>
                        <td style="text-align: center;"><?= $row['tanggal']; ?></td>
                        <td><?= $row['catatan']; ?></td>
                        <td>
                            <ul class="saran-list">
                                <?php foreach ($row['saran'] as $saran): ?>
                                    <li><?= $saran; ?></li>
                                <?php endforeach; ?>
                            </ul>
                        </td>
                        <td>
                            <select class="tindakan-select">
                                <option value="Pemantauan & Stimulasi" selected><?= $row['tindakan']; ?></option>
                                <option value="Rujukan ke Puskesmas">Rujukan ke Puskesmas</option>
                                <option value="Pemberian Makanan Tambahan">Pemberian Makanan Tambahan</option>
                            </select>
                        </td>
                        <td>
                            <div class="table-actions">
                                <a href="edit.php" class="action-item"><i data-lucide="edit-2" size="14"></i> Edit</a>
                                <a href="#" class="action-item"><i data-lucide="trash-2" size="14"></i> Hapus</a>
                                <a href="#" class="action-item" onclick="window.print()"><i data-lucide="printer" size="14"></i> Print</a>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <button class="btn btn-add"><i data-lucide="plus" size="14"></i> Tambah Diagnosa</button>

        <!-- INFO CARD -->
        <div class="info-card">
            <i data-lucide="info" size="16" color="#475569"></i>
            <div>
                <h4>Informasi</h4>
                <p>Diagnosa ini dapat diperbarui jika terdapat pemeriksaan ulang pada periode berikutnya.</p>
            </div>
        </div>

        <!-- PAGINATION -->
        <div class="pagination">
            <span>Page</span>
            <button class="active">1</button>
            <button>2</button>
            <button>&gt;</button>
        </div>
    </main>
</div>

<footer>
    Posyandu Cikutra RW 06 | Sistem Informasi Stunting | Versi 1.0
</footer>

<script>
    lucide.createIcons();
</script>

</body>
</html>