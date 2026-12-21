 <!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>POSYANDU SEHAT - Hasil Analisis Pemeriksaan (Certainty Factor)</title>
    <!-- Lucide Icons untuk Ikon Sidebar -->
    <script src="https://unpkg.com/lucide@latest"></script>
    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        body {
            background-color: #f4f6f9;
            color: #333;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }

        .container {
            display: flex;
            flex: 1;
        }

        /* --- SIDEBAR --- */
        .sidebar {
            width: 250px;
            background: #ffffff;
            border-right: 1px solid #e5e7eb;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            padding: 20px 15px;
            flex-shrink: 0;
        }

        .profile-header {
            display: flex;
            align-items: center;
            gap: 12px;
            padding-bottom: 20px;
            border-bottom: 1px solid #eee;
            margin-bottom: 20px;
        }

        .avatar {
            width: 40px;
            height: 40px;
            background: #e5e7eb;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
            border: 1px solid #ccc;
        }

        .profile-info h3 { font-size: 14px; color: #111; }
        .profile-info p { font-size: 12px; color: #666; }

        .menu-list { list-style: none; }
        .menu-list li { margin-bottom: 8px; }
        .menu-list a {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 10px 12px;
            color: #4b5563;
            text-decoration: none;
            border-radius: 6px;
            font-size: 14px;
        }
        .menu-list li.active a, .menu-list a:hover {
            background-color: #e0e7ff;
            color: #1d4ed8;
            font-weight: 600;
        }

        .login-box {
            border: 1px solid #ccc;
            padding: 15px;
            border-radius: 8px;
            text-align: center;
            background: #fafafa;
        }
        .login-box .username { margin: 8px 0; font-weight: bold; font-size: 13px; }
        .btn-logout {
            display: block;
            width: 100%;
            padding: 6px;
            border: 1px solid #aaa;
            background: #fff;
            cursor: pointer;
            border-radius: 4px;
            text-decoration: none;
            color: #333;
            font-size: 13px;
        }
        .btn-logout:hover { background: #eee; }

        /* --- MAIN CONTENT --- */
        .main-content {
            flex: 1;
            padding: 25px;
            overflow-x: auto;
        }

        .header-title {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }
        .header-title h1 { font-size: 18px; }
        .header-title span { font-size: 12px; color: #666; }

        .section-header {
            margin-bottom: 15px;
        }
        .section-header h2 {
            font-size: 16px;
            font-weight: 600;
            margin-bottom: 4px;
        }
        .section-header p {
            font-size: 12px;
            color: #555;
        }

        /* --- FILTER & TOOLBAR --- */
        .toolbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 15px;
            gap: 10px;
            flex-wrap: wrap;
        }

        .filter-group {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .input-search {
            position: relative;
            display: flex;
            align-items: center;
        }
        .input-search input {
            padding: 8px 30px 8px 12px;
            border: 1px solid #ccc;
            border-radius: 6px;
            font-size: 13px;
            width: 220px;
        }
        .input-search i {
            position: absolute;
            right: 10px;
            color: #777;
        }

        .date-filter {
            display: flex;
            align-items: center;
            gap: 6px;
            font-size: 12px;
            color: #555;
        }
        .date-filter input {
            padding: 7px 10px;
            border: 1px solid #ccc;
            border-radius: 6px;
            font-size: 12px;
        }

        .btn-export {
            display: flex;
            align-items: center;
            gap: 6px;
            padding: 8px 16px;
            background: #fff;
            border: 1px solid #333;
            border-radius: 6px;
            font-size: 13px;
            font-weight: 500;
            cursor: pointer;
        }
        .btn-export:hover { background: #f0f0f0; }

        /* --- TABLE STYLE --- */
        .table-container {
            background: #fff;
            border: 1px solid #ccc;
            border-radius: 6px;
            overflow: hidden;
            margin-bottom: 20px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 12px;
            text-align: center;
        }

        th, td {
            border: 1px solid #d1d5db;
            padding: 10px 8px;
            vertical-align: middle;
        }

        th {
            background-color: #f9fafb;
            font-weight: 600;
        }

        .sub-badge {
            display: inline-block;
            padding: 4px 10px;
            border-radius: 12px;
            font-weight: bold;
            font-size: 11px;
            margin-bottom: 4px;
            border: 1px solid rgba(0,0,0,0.1);
        }

        .cf-val {
            font-size: 11px;
            color: #444;
        }

        /* Badge Status Color */
        .bg-normal { background-color: #e5e7eb; color: #374151; }
        .bg-mendekati { background-color: #fef3c7; color: #92400e; border-color: #f59e0b; }
        .bg-stunting { background-color: #fecaca; color: #991b1b; border-color: #ef4444; }
        .bg-tidak-stunting { background-color: #d1fae5; color: #065f46; border-color: #10b981; }

        /* --- FOOTER CARD (KETERANGAN & INTERPRETASI) --- */
        .info-cards {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px;
            margin-bottom: 15px;
        }

        .card-info {
            background: #fff;
            border: 1px solid #ccc;
            border-radius: 6px;
            padding: 15px;
            font-size: 12px;
        }

        .card-info h4 {
            font-size: 13px;
            margin-bottom: 10px;
        }

        .status-legend-item {
            display: flex;
            align-items: center;
            gap: 8px;
            margin-bottom: 8px;
        }

        .dot {
            width: 12px;
            height: 12px;
            border-radius: 50%;
            display: inline-block;
        }
        .dot-green { background-color: #10b981; }
        .dot-yellow { background-color: #f59e0b; }
        .dot-red { background-color: #ef4444; }

        .interpretasi-list {
            list-style: none;
            line-height: 1.8;
        }

        /* --- PAGINATION --- */
        .pagination {
            display: flex;
            justify-content: flex-end;
            align-items: center;
            gap: 5px;
            font-size: 12px;
        }

        .pagination button {
            padding: 4px 8px;
            border: 1px solid #ccc;
            background: #fff;
            border-radius: 4px;
            cursor: pointer;
        }
        .pagination button.active {
            background: #e5e7eb;
            font-weight: bold;
        }

        /* --- FOOTER --- */
        footer {
            text-align: left;
            padding: 12px 25px;
            background: #fff;
            border-top: 1px solid #e5e7eb;
            font-size: 11px;
            color: #666;
        }
    </style>
</head>
<body>

<div class="container">
    <!-- SIDEBAR -->
    <aside class="sidebar">
        <div>
            <div class="profile-header">
                <div class="avatar">P</div>
                <div class="profile-info">
                    <h3>Admin / Kader</h3>
                    <p>Posyandu Cikutra</p>
                </div>
            </div>
            <ul class="menu-list">
                <li><a href="#"><i data-lucide="home" size="18"></i> Dashboard Utama</a></li>
                <li><a href="#"><i data-lucide="baby" size="18"></i> Data Anak & Orang Tua</a></li>
                <li><a href="#"><i data-lucide="scale" size="18"></i> Input Penimbangan & TB</a></li>
                <li class="active"><a href="#"><i data-lucide="line-chart" size="18"></i> Grafik Stunting Tracker</a></li>
                <li><a href="#"><i data-lucide="file-text" size="18"></i> Laporan Bulanan</a></li>
                <li><a href="#"><i data-lucide="settings" size="18"></i> Pengaturan Akun</a></li>
            </ul>
        </div>
        <div class="login-box">
            <p style="font-size:11px; color:#666;">LOGIN: Kader</p>
            <div class="username">[Username]</div>
            <a href="#" class="btn-logout">Keluar</a>
        </div>
    </aside>

    <!-- MAIN CONTENT -->
    <main class="main-content">
        <div class="header-title">
            <h1>Selamat Datang, Kader [Nama]</h1>
            <span>Tanggal meoris otomatis</span>
        </div>

        <div class="section-header">
            <h2>Hasil Analisis Pemeriksaan (Certainty Factor)</h2>
            <p>Berikut adalah hasil analisis status stunting berdasarkan data antropometri balita menggunakan metode Certainty Factor.</p>
        </div>

        <!-- TOOLBAR / FILTER -->
        <div class="toolbar">
            <div class="filter-group">
                <div class="input-search">
                    <input type="text" id="searchInput" placeholder="Cari Nama / NIK Balita" onkeyup="filterTable()">
                    <i data-lucide="search" size="16"></i>
                </div>
                <div class="date-filter">
                    <span>Dari Tanggal</span>
                    <input type="date">
                    <span>sampai Tanggal</span>
                    <input type="date">
                </div>
            </div>
            <button class="btn-export" onclick="window.print()">
                <i data-lucide="file-text" size="16"></i> Export PDF
            </button>
        </div>

        <!-- TABEL ANALISIS -->
        <div class="table-container">
            <table id="cfTable">
                <thead>
                    <tr>
                        <th rowspan="2" style="width: 40px;">No</th>
                        <th rowspan="2">Nama Balita</th>
                        <th rowspan="2" style="width: 60px;">Umur</th>
                        <th rowspan="2">Panjang Badan (cm)</th>
                        <th rowspan="2">Berat Badan (kg)</th>
                        <th rowspan="2">Lingkar Kepala (cm)</th>
                        <th colspan="4">Hasil Analisis (Certainty Factor)</th>
                        <th rowspan="2">Status Stunting</th>
                        <th rowspan="2" style="width: 180px;">Keterangan</th>
                    </tr>
                    <tr>
                        <th>Panjang Badan</th>
                        <th>Berat Badan</th>
                        <th>Lingkar Kepala</th>
                        <th>CF Kombinasi</th>
                    </tr>
                </thead>
                <tbody>
                    <!-- BARIS 1 -->
                    <tr>
                        <td>1</td>
                        <td style="text-align: left;">
                            <strong>Aisyah</strong><br>
                            <span style="color:#777; font-size:11px;">(3273xxxxxxxx)</span>
                        </td>
                        <td>14 bln</td>
                        <td>78.0</td>
                        <td>8.2</td>
                        <td>42.0</td>
                        <td>
                            <span class="sub-badge bg-mendekati">Mendekati</span><br>
                            <span class="cf-val">(CF: 0.45)</span>
                        </td>
                        <td>
                            <span class="sub-badge bg-mendekati">Mendekati</span><br>
                            <span class="cf-val">(CF: 0.40)</span>
                        </td>
                        <td>
                            <span class="sub-badge bg-normal">Normal</span><br>
                            <span class="cf-val">(CF: 0.10)</span>
                        </td>
                        <td><strong>0.58<br>(58%)</strong></td>
                        <td><span class="sub-badge bg-mendekati" style="font-size:12px; padding:6px 12px;">Mendekati</span></td>
                        <td style="text-align: left;">Perlu pemantauan dan stimulasi gizi</td>
                    </tr>

                    <!-- BARIS 2 -->
                    <tr>
                        <td>2</td>
                        <td style="text-align: left;">
                            <strong>Budi</strong><br>
                            <span style="color:#777; font-size:11px;">(3273xxxxxxxx)</span>
                        </td>
                        <td>18 bln</td>
                        <td>72.0</td>
                        <td>7.0</td>
                        <td>41.0</td>
                        <td>
                            <span class="sub-badge bg-stunting">Stunting</span><br>
                            <span class="cf-val">(CF: 0.80)</span>
                        </td>
                        <td>
                            <span class="sub-badge bg-stunting">Stunting</span><br>
                            <span class="cf-val">(CF: 0.75)</span>
                        </td>
                        <td>
                            <span class="sub-badge bg-mendekati">Mendekati</span><br>
                            <span class="cf-val">(CF: 0.50)</span>
                        </td>
                        <td><strong>0.86<br>(86%)</strong></td>
                        <td><span class="sub-badge bg-stunting" style="font-size:12px; padding:6px 12px;">Stunting</span></td>
                        <td style="text-align: left;">Segera konsultasi ke tenaga kesehatan</td>
                    </tr>

                    <!-- BARIS 3 -->
                    <tr>
                        <td>3</td>
                        <td style="text-align: left;">
                            <strong>Citra</strong><br>
                            <span style="color:#777; font-size:11px;">(3273xxxxxxxx)</span>
                        </td>
                        <td>12 bln</td>
                        <td>85.0</td>
                        <td>10.0</td>
                        <td>45.0</td>
                        <td>
                            <span class="sub-badge bg-normal">Normal</span><br>
                            <span class="cf-val">(CF: 0.10)</span>
                        </td>
                        <td>
                            <span class="sub-badge bg-normal">Normal</span><br>
                            <span class="cf-val">(CF: 0.10)</span>
                        </td>
                        <td>
                            <span class="sub-badge bg-normal">Normal</span><br>
                            <span class="cf-val">(CF: 0.10)</span>
                        </td>
                        <td><strong>0.12<br>(12%)</strong></td>
                        <td><span class="sub-badge bg-tidak-stunting" style="font-size:12px; padding:6px 12px;">Tidak Stunting</span></td>
                        <td style="text-align: left;">Pertumbuhan baik</td>
                    </tr>
                </tbody>
            </table>
        </div>

        <!-- INFO CARDS BELOW TABLE -->
        <div class="info-cards">
            <div class="card-info">
                <h4>Keterangan Status</h4>
                <div class="status-legend-item">
                    <span class="dot dot-green"></span>
                    <strong>Tidak Stunting</strong> : Status gizi baik, tidak ada indikasi stunting.
                </div>
                <div class="status-legend-item">
                    <span class="dot dot-yellow"></span>
                    <strong>Mendekati</strong> : Terdapat indikasi ringan, perlu pemantauan dan stimulasi.
                </div>
                <div class="status-legend-item">
                    <span class="dot dot-red"></span>
                    <strong>Stunting</strong> : Terdapat indikasi stunting, segera konsultasi ke tenaga kesehatan.
                </div>
            </div>

            <div class="card-info">
                <h4>Interpretasi Certainty Factor</h4>
                <ul class="interpretasi-list">
                    <li>• <strong>0.00 – 0.39</strong> : Tidak Stunting</li>
                    <li>• <strong>0.40 – 0.69</strong> : Mendekati</li>
                    <li>• <strong>0.70 – 1.00</strong> : Stunting</li>
                </ul>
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

<!-- FOOTER -->
<footer>
    Posyandu Cikutra RW 06 | Sistem Informasi Stunting | Versi 1.0
</footer>

<script>
    // Inisialisasi ikon Lucide
    lucide.createIcons();

    // Fungsi Filter Tabel Sederhana
    function filterTable() {
        const input = document.getElementById('searchInput').value.toLowerCase();
        const rows = document.querySelectorAll('#cfTable tbody tr');

        rows.forEach(row => {
            const text = row.innerText.toLowerCase();
            if (text.includes(input)) {
                row.style.display = '';
            } else {
                row.style.display = 'none';
            }
        });
    }
</script>

</body>
</html>