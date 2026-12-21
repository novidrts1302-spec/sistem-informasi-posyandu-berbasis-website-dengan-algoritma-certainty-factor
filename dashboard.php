<?php
session_start();

// PHP Logika Data Dinamis
$kader_nama = "Nama";
$username = "Username";
$posyandu_name = "Posyandu Cikuitra";
$rw_info = "RW 06 (Juni 2026)";

// Data Ringkasan Balita
$total_balita = 150;
$gizi_normal = 125;
$indikasi_wasting = 15;
$terindikasi_stunting = 10;
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $posyandu_name; ?> - Sistem Informasi Stunting</title>
    <!-- CSS Internal/External -->
    <link rel="stylesheet" href="styledashboard.css">
    <!-- Chart.js untuk Rendering Grafik Tren -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        /* Memastikan tag <a> berpenampilan persis seperti tombol */
        a.btn-logout {
            display: block;
            text-align: center;
            text-decoration: none;
            box-sizing: border-box;
            width: 100%;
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
                        <p><?php echo $posyandu_name; ?></p>
                    </div>
                </div>

                <ul class="menu-list">
                    <!-- PERBAIKAN: Mengarahkan tautan ke dashboard.php -->
                    <li class="active"><a href="dashboard.php">Dashboard Utama</a></li>
                    <li><a href="pendaftaran.php">Data Anak & Orang Tua</a></li>
                    <li><a href="#">Input Penimbangan & TB</a></li>
                    <li><a href="#">Grafik Stunting Tracker</a></li>
                    <li><a href="#">Laporan Bulanan</a></li>
                    <li><a href="#">Pengaturan Akun</a></li>
                </ul>
            </div>

            <div class="login-box">
                <p>LOGIN: Kader</p>
                <div class="username">[<?php echo $username; ?>]</div>
                <a href="logout.php" class="btn-logout">Keluar</a>
            </div>
        </aside>

        <!-- MAIN CONTENT -->
        <main class="main-content">
            <!-- Header Atas -->
            <div class="header-title">
                <h1>Selamat Datang, Kader [<?php echo $kader_nama; ?>]</h1>
                <span>Tanggal otomatis</span>
            </div>

            <!-- Ringkasan Cards -->
            <div class="section-title">Ringkasan Data Balita <?php echo $rw_info; ?></div>
            <div class="cards-grid">
                
                <div class="card">
                    <div class="card-info">
                        <div class="status">Total Balita</div>
                        <div class="count"><?php echo $total_balita; ?> <span>Anak</span></div>
                    </div>
                    <div class="card-icon">👶</div>
                </div>

                <div class="card">
                    <div class="card-info">
                        <div class="status"><span class="dot dot-green"></span> Gizi Normal</div>
                        <div class="count"><?php echo $gizi_normal; ?> <span>Anak</span></div>
                    </div>
                    <div class="card-icon">👍</div>
                </div>

                <div class="card">
                    <div class="card-info">
                        <div class="status"><span class="dot dot-yellow"></span> Indikasi Wasting</div>
                        <div class="count"><?php echo $indikasi_wasting; ?> <span>Anak</span></div>
                    </div>
                    <div class="card-icon">⚖️</div>
                </div>

                <div class="card">
                    <div class="card-info">
                        <div class="status"><span class="dot dot-red"></span> Terindikasi Stunting</div>
                        <div class="count"><?php echo $terindikasi_stunting; ?> <span>Anak</span></div>
                    </div>
                    <div class="card-icon">📏</div>
                </div>

            </div>

            <!-- Bagian Grafik & Form -->
            <div class="content-grid">
                
                <!-- Box Grafik (Kiri) -->
                <div class="box">
                    <div class="section-title">Grafik Tren Prevalensi Stunting (Juni 2026)</div>
                    <div class="chart-container">
                        <canvas id="stuntingChart"></canvas>
                    </div>
                </div>

                <!-- Box Form (Kanan) -->
                <div class="box">
                    <div class="box-header">
                        <div class="section-title" style="margin:0;">Input Data Balita Baru</div>
                        <button class="btn-close">CLOSE (X)</button>
                    </div>

                    <div class="inner-form-box">
                        <div class="form-title">SIMPLIFIED FORM INPUT DATA BALITA</div>
                        
                        <form action="proses_input.php" method="POST">
                            <div class="form-group">
                                <label>Nama Anak:</label>
                                <select name="nama_anak">
                                    <option value="">[Pilih dari Daftar / Ketik...]</option>
                                </select>
                            </div>

                            <div class="form-group">
                                <label>Tanggal Pengukuran:</label>
                                <input type="date" name="tgl_pengukuran">
                            </div>

                            <div class="form-row-3">
                                <div class="form-group">
                                    <label>Berat (kg):</label>
                                    <input type="text" placeholder="[0.0]" name="berat">
                                </div>
                                <div class="form-group">
                                    <label>Tinggi (cm):</label>
                                    <input type="text" placeholder="[0.0]" name="tinggi">
                                </div>
                                <div class="form-group">
                                    <label>L. Kepala (cm):</label>
                                    <input type="text" placeholder="[0.0]" name="lingkar_kepala">
                                </div>
                            </div>

                            <div class="form-group">
                                <label><strong>Imunisasi/Vitamin (Ceklis)</strong></label>
                                <div class="checkbox-group">
                                    <label><input type="checkbox" name="vit_a" checked> Vitamin A</label>
                                    <label><input type="checkbox" name="imunisasi_lengkap"> Imunisasi Lengkap</label>
                                    <label><input type="checkbox" name="obat_cacing"> Obat Cacing</label>
                                    <label><input type="checkbox" name="zat_besi"> Zat Besi</label>
                                </div>
                            </div>

                            <div class="status-gizi">
                                STATUS GIZI: <span style="color: green;">(Otomatis: Normal) 👍</span>
                            </div>

                            <button type="submit" class="btn-submit">SIMPAN DATA</button>
                            <div class="form-note">*Pastikan data sudah benar.</div>
                        </form>
                    </div>
                </div>

            </div>
        </main>
    </div>

    <!-- FOOTER -->
    <footer>
        <?php echo $posyandu_name; ?> RW 06 | Sistem Informasi Stunting | Versi 1.0
    </footer>

    <!-- JS Render Grafik Tren -->
    <script>
        const ctx = document.getElementById('stuntingChart').getContext('2d');
        new Chart(ctx, {
            type: 'line',
            data: {
                labels: ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun'],
                datasets: [
                    {
                        label: '% Balita Stunting 1',
                        data: [75, 60, 65, 85, 60, 62],
                        borderColor: '#2563eb',
                        tension: 0.4,
                        fill: false
                    },
                    {
                        label: '% Balita Stunting 2',
                        data: [62, 50, 50, 68, 38, 50],
                        borderColor: '#16a34a',
                        tension: 0.4,
                        fill: false
                    },
                    {
                        label: '% Balita Stunting 3',
                        data: [60, 42, 40, 56, 25, 35],
                        borderColor: '#dc2626',
                        tension: 0.4,
                        fill: false
                    },
                    {
                        label: '% Line Chart',
                        data: [50, 40, 38, 55, 30, 50],
                        borderColor: '#d97706',
                        tension: 0.4,
                        fill: false
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: { boxWidth: 10, font: { size: 10 } }
                    }
                },
                scales: {
                    y: { beginAtZero: true, max: 100 }
                }
            }
        });
    </script>
</body>
</html>