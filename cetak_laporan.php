 <?php
// Data dummy untuk dashboard Kader Posyandu
$kader_nama = "Siti";

$stat_cards = [
    'total_anak' => '128 Anak',
    'gizi_normal' => '100 Anak',
    'indikasi_wasting' => '18 Anak',
    'terindikasi_stunting' => '10 Anak'
];

$daftar_anak = [
    ['nama' => 'Aisyah', 'status' => 'Risiko', 'badge_color' => '#eab308'],
    ['nama' => 'Budi', 'status' => 'Stunting', 'badge_color' => '#ef4444'],
    ['nama' => 'Citra', 'status' => 'Normal', 'badge_color' => '#22c55e'],
    ['nama' => 'Daffa', 'status' => 'Normal', 'badge_color' => '#22c55e'],
    ['nama' => 'Dafia', 'status' => 'Normal', 'badge_color' => '#22c55e']
];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>POSYANDU SEHAT - Dashboard Kader</title>
    <!-- Lucide Icons & CSS -->
    <script src="https://unpkg.com/lucide@latest"></script>
    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        body {
            background-color: #f8fafc;
            color: #334155;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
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
            font-weight: bold;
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
            font-size: 13px;
            border-radius: 6px;
            transition: all 0.2s;
        }

        .nav-menu a:hover, .nav-menu li.active a {
            background-color: #f1f5f9;
            color: #0f172a;
            font-weight: 600;
        }

        .login-info-box {
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            padding: 15px;
            text-align: center;
            background: #fff;
        }

        .login-info-box p {
            font-size: 12px;
            color: #475569;
            margin-bottom: 10px;
        }

        .btn-outline {
            width: 100%;
            padding: 8px;
            border: 1px solid #64748b;
            background: #fff;
            border-radius: 6px;
            cursor: pointer;
            font-size: 13px;
            font-weight: 500;
        }

        /* MAIN CONTENT STYLES */
        .main {
            flex: 1;
            padding: 25px 30px;
            background-color: #ffffff;
            position: relative;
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

        /* DATA SECTION */
        .data-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 15px;
        }

        .btn-add {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 8px 16px;
            border: 1px solid #475569;
            background-color: #fff;
            border-radius: 6px;
            cursor: pointer;
            font-size: 13px;
            font-weight: 600;
        }

        /* TABLE STYLES */
        .table-container {
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            overflow: hidden;
            margin-bottom: 15px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 13px;
        }

        th, td {
            padding: 12px 15px;
            text-align: left;
            border-bottom: 1px solid #e2e8f0;
        }

        th {
            background-color: #f8fafc;
            color: #475569;
            font-weight: 600;
        }

        .action-btns {
            display: flex;
            gap: 12px;
            align-items: center;
        }

        .action-btn {
            display: inline-flex;
            align-items: center;
            gap: 3px;
            font-size: 11px;
            color: #475569;
            text-decoration: none;
            cursor: pointer;
        }

        /* MODAL STYLES */
        .modal-overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.4);
            display: flex;
            justify-content: center;
            align-items: center;
            z-index: 999;
        }

        .modal-card {
            background: #ffffff;
            width: 480px;
            border-radius: 8px;
            border: 1px solid #cbd5e1;
            box-shadow: 0 10px 25px rgba(0,0,0,0.1);
            padding: 20px 24px;
        }

        .modal-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 18px;
        }

        .modal-header h3 {
            font-size: 15px;
            color: #1e293b;
        }

        .btn-close {
            background: none;
            border: none;
            font-size: 18px;
            cursor: pointer;
            color: #64748b;
        }

        .form-group {
            margin-bottom: 14px;
        }

        .form-group label {
            display: block;
            font-size: 12px;
            font-weight: 600;
            color: #334155;
            margin-bottom: 5px;
        }

        .form-control, select {
            width: 100%;
            padding: 8px 12px;
            font-size: 13px;
            border: 1px solid #cbd5e1;
            border-radius: 6px;
            outline: none;
            background-color: #fff;
        }

        .modal-footer {
            display: flex;
            justify-content: flex-end;
            gap: 10px;
            margin-top: 20px;
        }

        .btn-cancel {
            padding: 8px 20px;
            border: 1px solid #cbd5e1;
            background-color: #fff;
            border-radius: 6px;
            cursor: pointer;
            font-size: 13px;
        }

        .btn-submit {
            padding: 8px 20px;
            border: none;
            background-color: #22c55e;
            color: white;
            border-radius: 6px;
            cursor: pointer;
            font-size: 13px;
            font-weight: 600;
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
                <li class="active"><a href="javascript:void(0);"><i data-lucide="home" size="16"></i> Dashboard Utama</a></li>
                <li><a href="javascript:void(0);"><i data-lucide="users" size="16"></i> Data Anak & Orang Tua</a></li>
                <li><a href="javascript:void(0);"><i data-lucide="scale" size="16"></i> Input Penimbangan & TB</a></li>
                <li><a href="javascript:void(0);"><i data-lucide="line-chart" size="16"></i> Grafik Stunting Tracker</a></li>
                <li><a href="javascript:void(0);" onclick="openModal()"><i data-lucide="file-text" size="16"></i> Laporan Bulanan</a></li>
                <li><a href="javascript:void(0);"><i data-lucide="settings" size="16"></i> Pengaturan Akun</a></li>
            </ul>
        </div>

        <div class="login-info-box">
            <p>LOGIN: Kader<br><strong>[Username]</strong></p>
            <button class="btn-outline" onclick="alert('Berhasil Keluar');">Keluar</button>
        </div>
    </aside>

    <!-- MAIN CONTENT -->
    <main class="main">
        <div class="top-bar">
            <h2>Selamat Datang, Kader [<?= htmlspecialchars($kader_nama); ?>]</h2>
            <div class="date-info">
                <span>Tanggal otomatis</span>
                <i data-lucide="calendar" size="14"></i>
            </div>
        </div>

        <!-- STATISTIK -->
        <div class="stats-grid">
            <div class="stat-card">
                <div>
                    <div class="stat-header"><i data-lucide="baby" size="16"></i> Total Balita</div>
                    <div class="stat-value"><?= $stat_cards['total_anak']; ?></div>
                </div>
                <i data-lucide="users" size="28" color="#94a3b8"></i>
            </div>
            <div class="stat-card">
                <div>
                    <div class="stat-header"><i data-lucide="circle" size="10" color="#22c55e"></i> Gizi Normal</div>
                    <div class="stat-value"><?= $stat_cards['gizi_normal']; ?></div>
                </div>
                <i data-lucide="thumbs-up" size="24" color="#94a3b8"></i>
            </div>
            <div class="stat-card">
                <div>
                    <div class="stat-header"><i data-lucide="circle" size="10" color="#eab308"></i> Indikasi Wasting</div>
                    <div class="stat-value"><?= $stat_cards['indikasi_wasting']; ?></div>
                </div>
                <i data-lucide="scale" size="24" color="#94a3b8"></i>
            </div>
            <div class="stat-card">
                <div>
                    <div class="stat-header"><i data-lucide="circle" size="10" color="#ef4444"></i> Terindikasi Stunting</div>
                    <div class="stat-value"><?= $stat_cards['terindikasi_stunting']; ?></div>
                </div>
                <i data-lucide="ruler" size="24" color="#94a3b8"></i>
            </div>
        </div>

        <!-- TABEL DATA -->
        <div class="data-header">
            <h3>Data Balita</h3>
            <button class="btn-add">+ Tambah Balita</button>
        </div>

        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>Nama</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($daftar_anak as $row): ?>
                    <tr>
                        <td><?= htmlspecialchars($row['nama']); ?></td>
                        <td>
                            <span style="display:inline-flex; align-items:center; gap:6px;">
                                <span style="width:8px; height:8px; border-radius:50%; background-color:<?= $row['badge_color']; ?>;"></span>
                                <?= htmlspecialchars($row['status']); ?>
                            </span>
                        </td>
                        <td>
                            <div class="action-btns">
                                <a class="action-btn"><i data-lucide="edit-3" size="14"></i> Edit</a>
                                <a class="action-btn"><i data-lucide="trash-2" size="14"></i> Delete</a>
                                <a class="action-btn"><i data-lucide="eye" size="14"></i> Lihat</a>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </main>
</div>

<!-- MODAL CETAK LAPORAN HASIL PEMERIKSAAN -->
<div class="modal-overlay" id="reportModal" style="display:flex;">
    <div class="modal-card">
        <div class="modal-header">
            <h3>Cetak Laporan Hasil Pemeriksaan (Kader)</h3>
            <button class="btn-close" onclick="closeModal()">✕</button>
        </div>
        
        <form action="" method="POST">
            <div class="form-group">
                <label>1. Id Laporan</label>
                <input type="text" class="form-control" name="id_laporan" value="1026-07-003" readonly>
            </div>

            <div class="form-group">
                <label>2. Nama Balita (enum)</label>
                <select name="nama_balita" class="form-control">
                    <option value="">Pilih Nama Balita</option>
                    <option value="Aisyah" selected>Aisyah</option>
                    <option value="Budi">Budi</option>
                    <option value="Citra">Citra</option>
                </select>
            </div>

            <div class="form-group">
                <label>3. Jenis Laporan (enum)</label>
                <select name="jenis_laporan" class="form-control">
                    <option value="">Pilih Jenis Laporan</option>
                    <option value="KMS" selected>Bulanan (KMS)</option>
                    <option value="Gizi">Triwulanan (Gizi)</option>
                    <option value="Stunting">Tahunan (Stunting Summary)</option>
                </select>
            </div>

            <div class="form-group">
                <label>4. Periode (date YY-MM-DD)</label>
                <input type="text" class="form-control" name="periode" value="<?= date('y-m-d'); ?>">
            </div>

            <div class="form-group">
                <label>Format File (varchar 50)</label>
                <select name="format_file" class="form-control">
                    <option value="pdf" selected>pdf (Printable)</option>
                    <option value="csv">.csv (Data)</option>
                </select>
            </div>

            <div class="form-group">
                <label>Tgl Generate (Date time YYYY-MM-DD HH:MM:SS)</label>
                <input type="text" class="form-control" name="tgl_generate" value="<?= date('Y-m-d H:i:s'); ?>" readonly>
            </div>

            <div class="modal-footer">
                <button type="button" class="btn-cancel" onclick="closeModal()">Batal</button>
                <button type="submit" class="btn-submit">Cetak & Generate Laporan</button>
            </div>
        </form>
    </div>
</div>

<footer>
    Posyandu Cikutra RW 06 | Sistem Informasi Stunting | Versi 1.0
</footer>

<script>
    lucide.createIcons();

    function openModal() {
        document.getElementById('reportModal').style.display = 'flex';
    }

    function closeModal() {
        document.getElementById('reportModal').style.display = 'none';
    }
</script>

</body>
</html>