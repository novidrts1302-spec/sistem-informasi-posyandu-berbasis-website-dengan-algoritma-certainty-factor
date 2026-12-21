<?php
// Data dummy untuk dashboard Orang Tua
$orangtua_nama = "Ibu Ani";

// Ringkasan Statistik Balita
$stats = [
    'total_balita' => '1 Anak',
    'gizi_normal' => '1 Anak',
    'indikasi_wasting' => '0 Anak',
    'terindikasi_stunting' => '0 Anak'
];

// Informasi Balita
$balita_info = [
    'nama' => 'Aisyah',
    'tanggal_lahir' => '2024-04-12',
    'usia' => '1 tahun 2 bulan',
    'jenis_kelamin' => 'Perempuan'
];

// Hasil Pemeriksaan Terakhir
$pemeriksaan_terakhir = [
    'tanggal' => date('d F Y'), // Format tanggal otomatis
    'bb' => '10.0',
    'tb' => '85.0',
    'lk' => '45.0',
    'imunisasi' => 'Vit A, Imunisasi Lengkap',
    'status_gizi' => 'Gizi Normal'
];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Beranda Orang Tua - POSYANDU SEHAT</title>
    <!-- Lucide Icons & Chart.js CDN -->
    <script src="https://unpkg.com/lucide@latest"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    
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
            width: 250px;
            background-color: #ffffff;
            border-right: 1px solid #e2e8f0;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            padding: 20px 15px;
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
            background-color: #f1f5f9;
            display: flex;
            align-items: center;
            justify-content: center;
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
            background-color: #e2e8f0;
            color: #0f172a;
            font-weight: 600;
        }

        .sidebar-bottom {
            border-top: 1px solid #f1f5f9;
            padding-top: 15px;
        }

        .btn-logout-link {
            display: flex;
            align-items: center;
            gap: 10px;
            color: #475569;
            text-decoration: none;
            font-size: 13.5px;
            padding: 8px 12px;
            border-radius: 6px;
            transition: background 0.2s;
            cursor: pointer;
        }

        .btn-logout-link:hover {
            background-color: #fef2f2;
            color: #ef4444;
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
            padding-bottom: 15px;
            border-bottom: 1px solid #f1f5f9;
        }

        .top-bar h2 {
            font-size: 20px;
            color: #1e293b;
        }

        .top-bar .date-info {
            display: flex;
            align-items: center;
            gap: 6px;
            font-size: 12px;
            color: #64748b;
        }

        .section-title {
            font-size: 15px;
            font-weight: 600;
            color: #1e293b;
            margin-bottom: 12px;
        }

        /* STATS CARDS GRID */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 15px;
            margin-bottom: 25px;
        }

        .stat-card {
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            padding: 15px;
            background-color: #fff;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .stat-header {
            display: flex;
            align-items: center;
            gap: 6px;
            font-size: 12px;
            color: #475569;
            margin-bottom: 8px;
            font-weight: 500;
        }

        .stat-value {
            font-size: 18px;
            font-weight: bold;
            color: #0f172a;
        }

        /* DASHBOARD ROW (CHART & INFO) */
        .dashboard-row {
            display: grid;
            grid-template-columns: 1.6fr 1fr;
            gap: 20px;
            margin-bottom: 25px;
        }

        .card-box {
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            padding: 18px;
            background-color: #fff;
        }

        .chart-note {
            font-size: 11px;
            color: #64748b;
            margin-top: 10px;
            font-style: italic;
        }

        /* INFO BALITA CARD */
        .balita-info-body {
            display: flex;
            align-items: center;
            gap: 20px;
            margin-top: 10px;
        }

        .balita-large-avatar {
            width: 70px;
            height: 70px;
            border-radius: 50%;
            background-color: #f1f5f9;
            display: flex;
            align-items: center;
            justify-content: center;
            border: 1px solid #cbd5e1;
            flex-shrink: 0;
        }

        .info-list {
            display: grid;
            grid-template-columns: auto 1fr;
            gap: 8px 12px;
            font-size: 13px;
        }

        .info-list .label {
            color: #475569;
        }

        .info-list .value {
            color: #0f172a;
            font-weight: 500;
        }

        /* TABLE STYLES */
        .table-container {
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            overflow: hidden;
            margin-bottom: 12px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 13px;
        }

        th, td {
            padding: 12px 15px;
            text-align: center;
            border-bottom: 1px solid #e2e8f0;
        }

        th {
            background-color: #f8fafc;
            color: #475569;
            font-weight: 600;
        }

        .badge-status {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            padding: 4px 10px;
            border-radius: 12px;
            font-size: 12px;
            border: 1px solid #cbd5e1;
            background-color: #fff;
            color: #334155;
        }

        .badge-status span {
            width: 8px;
            height: 8px;
            border-radius: 50%;
            background-color: #22c55e;
            display: inline-block;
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
                <div class="avatar-circle">
                    <i data-lucide="user" size="20" color="#475569"></i>
                </div>
                <div class="profile-text">
                    <h4>Orangtua</h4>
                    <p>Orang Tua Balita</p>
                </div>
            </div>
            <ul class="nav-menu">
                <li class="active"><a href="javascript:void(0);"><i data-lucide="home" size="16"></i> Beranda</a></li>
                <li><a href="javascript:void(0);"><i data-lucide="baby" size="16"></i> Data Balita</a></li>
                <li><a href="javascript:void(0);"><i data-lucide="clipboard-list" size="16"></i> Hasil Pemeriksaan</a></li>
            </ul>
        </div>

        <div class="sidebar-bottom">
            <a href="javascript:void(0);" onclick="alert('Fitur keluar/logout dapat dihubungkan ke session_destroy()');" class="btn-logout-link">
                <i data-lucide="log-out" size="16"></i> Keluar
            </a>
        </div>
    </aside>

    <!-- MAIN CONTENT -->
    <main class="main">
        <div class="top-bar">
            <h2>Selamat Datang, Orang Tua [<?= htmlspecialchars($orangtua_nama); ?>]</h2>
            <div class="date-info">
                <span><?= date('d F Y'); ?></span>
                <i data-lucide="calendar" size="14"></i>
            </div>
        </div>

        <!-- RINGKASAN DATA BALITA -->
        <div class="section-title">Ringkasan Data Balita</div>
        <div class="stats-grid">
            <div class="stat-card">
                <div>
                    <div class="stat-header"><i data-lucide="baby" size="16"></i> Total Balita</div>
                    <div class="stat-value"><?= $stats['total_balita']; ?></div>
                </div>
                <i data-lucide="users" size="28" color="#94a3b8"></i>
            </div>
            <div class="stat-card">
                <div>
                    <div class="stat-header"><i data-lucide="circle" size="10" color="#22c55e"></i> Gizi Normal</div>
                    <div class="stat-value"><?= $stats['gizi_normal']; ?></div>
                </div>
                <i data-lucide="thumbs-up" size="24" color="#94a3b8"></i>
            </div>
            <div class="stat-card">
                <div>
                    <div class="stat-header"><i data-lucide="circle" size="10" color="#eab308"></i> Indikasi Wasting</div>
                    <div class="stat-value"><?= $stats['indikasi_wasting']; ?></div>
                </div>
                <i data-lucide="scale" size="24" color="#94a3b8"></i>
            </div>
            <div class="stat-card">
                <div>
                    <div class="stat-header"><i data-lucide="circle" size="10" color="#ef4444"></i> Terindikasi Stunting</div>
                    <div class="stat-value"><?= $stats['terindikasi_stunting']; ?></div>
                </div>
                <i data-lucide="ruler" size="24" color="#94a3b8"></i>
            </div>
        </div>

        <!-- GRAFIK & INFORMASI BALITA -->
        <div class="dashboard-row">
            <div class="card-box">
                <div class="section-title">Grafik Tren Status Gizi</div>
                <div style="height: 180px;">
                    <canvas id="stuntingChart"></canvas>
                </div>
                <div class="chart-note">*Data berdasarkan hasil pemeriksaan bulan terakhir</div>
            </div>

            <div class="card-box">
                <div class="section-title">Informasi Balita</div>
                <div class="balita-info-body">
                    <div class="balita-large-avatar">
                        <i data-lucide="user" size="36" color="#64748b"></i>
                    </div>
                    <div class="info-list">
                        <span class="label">Nama Balita</span><span class="value">: <?= htmlspecialchars($balita_info['nama']); ?></span>
                        <span class="label">Tanggal Lahir</span><span class="value">: <?= htmlspecialchars($balita_info['tanggal_lahir']); ?></span>
                        <span class="label">Usia</span><span class="value">: <?= htmlspecialchars($balita_info['usia']); ?></span>
                        <span class="label">Jenis Kelamin</span><span class="value">: <?= htmlspecialchars($balita_info['jenis_kelamin']); ?></span>
                    </div>
                </div>
            </div>
        </div>

        <!-- HASIL PEMERIKSAAN TERAKHIR -->
        <div class="card-box" style="padding: 15px;">
            <div class="section-title">Hasil Pemeriksaan Terakhir</div>
            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>Tanggal Periksa</th>
                            <th>Berat Badan (kg)</th>
                            <th>Tinggi Badan (cm)</th>
                            <th>Lingkar Kepala (cm)</th>
                            <th>Imunisasi/Vitamin</th>
                            <th>Status Gizi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td><?= $pemeriksaan_terakhir['tanggal']; ?></td>
                            <td><?= $pemeriksaan_terakhir['bb']; ?></td>
                            <td><?= $pemeriksaan_terakhir['tb']; ?></td>
                            <td><?= $pemeriksaan_terakhir['lk']; ?></td>
                            <td><?= $pemeriksaan_terakhir['imunisasi']; ?></td>
                            <td>
                                <div class="badge-status">
                                    <span></span> <?= $pemeriksaan_terakhir['status_gizi']; ?>
                                </div>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
            <a href="javascript:void(0);" class="btn-logout-link" style="display:inline-flex; width:auto; border: 1px solid #cbd5e1; font-size:12px; padding:6px 12px; background:#fff; border-radius:6px; color:#334155;">
                Lihat Riwayat Pemeriksaan
            </a>
        </div>
    </main>
</div>

<footer>
    Posyandu Cikutra RW 06 | Sistem Informasi Stunting | Versi 1.0
</footer>

<script>
    // Initialize Lucide Icons
    lucide.createIcons();

    // Chart.js Configuration
    const ctx = document.getElementById('stuntingChart').getContext('2d');
    new Chart(ctx, {
        type: 'line',
        data: {
            labels: ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun'],
            datasets: [
                {
                    label: '% Gizi Normal',
                    data: [70, 65, 70, 85, 68, 72],
                    borderColor: '#334155',
                    borderWidth: 2,
                    tension: 0.4,
                    pointRadius: 0
                },
                {
                    label: '% Indikasi Wasting',
                    data: [60, 42, 45, 50, 28, 45],
                    borderColor: '#64748b',
                    borderWidth: 1.5,
                    borderDash: [5, 5],
                    tension: 0.4,
                    pointRadius: 0
                },
                {
                    label: '% Terindikasi Stunting',
                    data: [38, 30, 28, 30, 15, 22],
                    borderColor: '#94a3b8',
                    borderWidth: 1.5,
                    borderDash: [2, 2],
                    tension: 0.4,
                    pointRadius: 0
                }
            ]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'bottom',
                    labels: {
                        boxWidth: 12,
                        font: { size: 10 }
                    }
                }
            },
            scales: {
                y: {
                    min: 0,
                    max: 100,
                    ticks: { stepSize: 25, font: { size: 10 } },
                    grid: { color: '#f1f5f9' }
                },
                x: {
                    ticks: { font: { size: 10 } },
                    grid: { display: false }
                }
            }
        }
    });
</script>

</body>
</html>