<?php
session_start();

// 1. KONEKSI DATABASE
$host = "localhost";
$user = "root";
$pass = "";
$db   = "sip06";

$koneksi = mysqli_connect($host, $user, $pass, $db);

if (!$koneksi) {
    die("Koneksi Database Gagal: " . mysqli_connect_error());
}

// 2. FUNGSI LOGIKA ANALISIS STUNTING (Standar Baku WHO TB/U)
function hitungStatusStunting($umur_bulan, $tinggi_badan, $jenis_kelamin) {
    $standar_tb = [
        'L' => [0 => 49.9, 6 => 67.6, 12 => 75.7, 24 => 87.8, 36 => 96.1, 48 => 103.3, 60 => 110.0],
        'P' => [0 => 49.1, 6 => 65.7, 12 => 74.0, 24 => 86.4, 36 => 95.1, 48 => 102.7, 60 => 109.4]
    ];

    $keys = array_keys($standar_tb[$jenis_kelamin]);
    $umur_ref = 0;
    foreach ($keys as $k) {
        if ($umur_bulan >= $k) {
            $umur_ref = $k;
        }
    }

    $median = $standar_tb[$jenis_kelamin][$umur_ref];
    $selisih = $tinggi_badan - $median;

    if ($selisih < -10) {
        return ['status' => 'Stunting', 'class' => 'danger', 'analisis' => 'Terindikasi Stunting'];
    } elseif ($selisih < -5) {
        return ['status' => 'Risiko', 'class' => 'warning', 'analisis' => 'Risiko Stunting'];
    } else {
        return ['status' => 'Normal', 'class' => 'success', 'analisis' => 'Normal'];
    }
}

$pesan_sukses = false;
$pesan_error = false;

// 3. PROSES DELETE DATA
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['action_delete'])) {
    $balita_id = (int)$_POST['balita_id'];
    $pemeriksaan_id = (int)$_POST['pemeriksaan_id'];
    $orang_tua_id = (int)$_POST['orang_tua_id'];

    mysqli_begin_transaction($koneksi);
    try {
        mysqli_query($koneksi, "DELETE FROM pemeriksaan_balita WHERE id = '$pemeriksaan_id'");
        mysqli_query($koneksi, "DELETE FROM balita WHERE id = '$balita_id'");
        if ($orang_tua_id > 0) {
            mysqli_query($koneksi, "DELETE FROM orang_tua WHERE id = '$orang_tua_id'");
        }
        mysqli_commit($koneksi);
        $pesan_sukses = "Data balita berhasil dihapus!";
    } catch (Exception $e) {
        mysqli_rollback($koneksi);
        $pesan_error = "Gagal menghapus data: " . $e->getMessage();
    }
}

// 4. PROSES INPUT & UPDATE DATA
if ($_SERVER["REQUEST_METHOD"] === "POST" && (isset($_POST['action_submit']) || isset($_POST['action_update']))) {
    $nik_balita       = mysqli_real_escape_string($koneksi, $_POST['nik_balita']);
    $nama_balita      = mysqli_real_escape_string($koneksi, $_POST['nama_balita']);
    $nama_orang_tua   = mysqli_real_escape_string($koneksi, $_POST['nama_orang_tua']);
    $tgl_lahir        = $_POST['tgl_lahir'];
    $tgl_pemeriksaan  = $_POST['tgl_pemeriksaan'];
    $jenis_kelamin    = $_POST['jenis_kelamin'];
    $tinggi_badan     = (float)$_POST['tinggi_badan'];
    $berat_badan      = (float)$_POST['berat_badan'];
    $umur_bulan       = (int)$_POST['umur_bulan'];
    $lingkar_kepala   = (float)$_POST['lingkar_kepala'];

    $hasil_analisis = hitungStatusStunting($umur_bulan, $tinggi_badan, $jenis_kelamin);
    $status_gizi    = $hasil_analisis['status'];
    $analisis_st    = $hasil_analisis['analisis'];
    $jk_db          = ($jenis_kelamin === 'L') ? 'Laki-Laki' : 'Perempuan';

    mysqli_begin_transaction($koneksi);

    try {
        if (isset($_POST['action_update'])) {
            // EDIT / UPDATE DATA
            $balita_id      = (int)$_POST['balita_id'];
            $pemeriksaan_id = (int)$_POST['pemeriksaan_id'];
            $orang_tua_id   = (int)$_POST['orang_tua_id'];

            mysqli_query($koneksi, "UPDATE orang_tua SET nama_orang_tua = '$nama_orang_tua' WHERE id = '$orang_tua_id'");
            mysqli_query($koneksi, "UPDATE balita SET nik_balita = '$nik_balita', nama_balita = '$nama_balita', jenis_kelamin = '$jk_db', tanggal_lahir = '$tgl_lahir' WHERE id = '$balita_id'");
            mysqli_query($koneksi, "UPDATE pemeriksaan_balita SET tanggal_pemeriksaan = '$tgl_pemeriksaan', umur_bulan = '$umur_bulan', tinggi_badan = '$tinggi_badan', berat_badan = '$berat_badan', lingkar_kepala = '$lingkar_kepala', indikasi_status = '$status_gizi', analisis_stunting = '$analisis_st' WHERE id = '$pemeriksaan_id'");

            mysqli_commit($koneksi);
            $pesan_sukses = "Data balita berhasil diperbarui!";
        } else {
            // INSERT DATA BARU
            $query_ot = "INSERT INTO orang_tua (nama_orang_tua) VALUES ('$nama_orang_tua')";
            mysqli_query($koneksi, $query_ot);
            $orang_tua_id = mysqli_insert_id($koneksi);

            $query_b = "INSERT INTO balita (orang_tua_id, nik_balita, nama_balita, jenis_kelamin, tanggal_lahir) 
                        VALUES ('$orang_tua_id', '$nik_balita', '$nama_balita', '$jk_db', '$tgl_lahir')";
            mysqli_query($koneksi, $query_b);
            $balita_id = mysqli_insert_id($koneksi);

            $query_p = "INSERT INTO pemeriksaan_balita 
                        (balita_id, tanggal_pemeriksaan, umur_bulan, tinggi_badan, berat_badan, lingkar_kepala, indikasi_status, analisis_stunting) 
                        VALUES ('$balita_id', '$tgl_pemeriksaan', '$umur_bulan', '$tinggi_badan', '$berat_badan', '$lingkar_kepala', '$status_gizi', '$analisis_st')";
            mysqli_query($koneksi, $query_p);

            mysqli_commit($koneksi);
            $pesan_sukses = "Pendaftaran balita dan data pemeriksaan berhasil disimpan!";
        }
    } catch (Exception $e) {
        mysqli_rollback($koneksi);
        $pesan_error = "Gagal memproses data: " . $e->getMessage();
    }
}

// 5. FETCH DATA DASHBOARD
$query_tabel = "SELECT b.id AS balita_id, b.nik_balita, b.nama_balita, b.jenis_kelamin, b.tanggal_lahir,
                       ot.id AS orang_tua_id, ot.nama_orang_tua,
                       p.id AS pemeriksaan_id, p.tanggal_pemeriksaan, p.umur_bulan, p.tinggi_badan, p.berat_badan, p.lingkar_kepala, p.indikasi_status, p.analisis_stunting
                FROM balita b 
                LEFT JOIN orang_tua ot ON b.orang_tua_id = ot.id
                JOIN pemeriksaan_balita p ON b.id = p.balita_id 
                ORDER BY p.id DESC";
$result_tabel = mysqli_query($koneksi, $query_tabel);

// Hitung Ringkasan
$total_balita = mysqli_num_rows($result_tabel);
$total_normal = mysqli_num_rows(mysqli_query($koneksi, "SELECT id FROM pemeriksaan_balita WHERE indikasi_status='Normal'"));
$total_risiko = mysqli_num_rows(mysqli_query($koneksi, "SELECT id FROM pemeriksaan_balita WHERE indikasi_status='Risiko'"));
$total_stunting = mysqli_num_rows(mysqli_query($koneksi, "SELECT id FROM pemeriksaan_balita WHERE indikasi_status='Stunting'"));
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Posyandu Cikutra - Pendaftaran Balita</title>
    <script src="https://unpkg.com/lucide@latest"></script>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        body { background-color: #f4f6f9; color: #333; display: flex; flex-direction: column; min-height: 100vh; }
        .container { display: flex; flex: 1; }
        .sidebar { width: 250px; background: #ffffff; border-right: 1px solid #e5e7eb; display: flex; flex-direction: column; justify-content: space-between; padding: 20px 15px; }
        .profile-header { display: flex; align-items: center; gap: 12px; padding-bottom: 20px; border-bottom: 1px solid #eee; margin-bottom: 20px; }
        .avatar { width: 40px; height: 40px; background: #e5e7eb; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-weight: bold; border: 1px solid #ccc; }
        .profile-info h3 { font-size: 14px; color: #111; }
        .profile-info p { font-size: 12px; color: #666; }
        .menu-list { list-style: none; }
        .menu-list li { margin-bottom: 8px; }
        .menu-list a { display: flex; align-items: center; gap: 10px; padding: 10px 12px; color: #4b5563; text-decoration: none; border-radius: 6px; font-size: 14px; }
        .menu-list li.active a, .menu-list a:hover { background-color: #e0e7ff; color: #1d4ed8; font-weight: 600; }
        .login-box { border: 1px solid #ccc; padding: 15px; border-radius: 8px; text-align: center; background: #fafafa; }
        .login-box .username { margin: 8px 0; font-weight: bold; font-size: 13px; }
        .btn-logout { display: block; width: 100%; padding: 6px; border: 1px solid #aaa; background: #fff; cursor: pointer; border-radius: 4px; text-decoration: none; color: #333; font-size: 13px; }
        .btn-logout:hover { background: #eee; }
        .main-content { flex: 1; padding: 25px; }
        .header-title { display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; }
        .header-title h1 { font-size: 20px; }
        .cards-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 15px; margin-bottom: 25px; }
        .card { background: #fff; padding: 15px; border-radius: 8px; border: 1px solid #e5e7eb; display: flex; justify-content: space-between; align-items: center; }
        .card .count { font-size: 22px; font-weight: bold; margin-top: 5px; }
        .table-container { background: #fff; border: 1px solid #e5e7eb; border-radius: 8px; padding: 20px; }
        .table-header-tools { display: flex; justify-content: space-between; align-items: center; margin-bottom: 15px; }
        .search-input { padding: 8px 12px; border: 1px solid #ccc; border-radius: 6px; width: 250px; }
        .btn-add { background: #ffffff; border: 1px solid #333; padding: 8px 16px; border-radius: 6px; cursor: pointer; font-weight: bold; display: flex; align-items: center; gap: 5px; }
        .btn-add:hover { background: #f0f0f0; }
        table { width: 100%; border-collapse: collapse; text-align: left; }
        th, td { padding: 12px; border-bottom: 1px solid #eee; font-size: 14px; }
        th { background-color: #f9fafb; }
        .badge { display: inline-flex; align-items: center; gap: 5px; font-size: 13px; }
        .dot { width: 10px; height: 10px; border-radius: 50%; display: inline-block; }
        .dot-warning { background: #f59e0b; }
        .dot-danger { background: #ef4444; }
        .dot-success { background: #10b981; }
        .action-btns { display: flex; gap: 10px; font-size: 12px; color: #555; }
        .action-btns span, .action-btns button { cursor: pointer; display: flex; align-items: center; gap: 2px; border: none; background: none; color: inherit; font-size: inherit; }
        .modal-backdrop { position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0, 0, 0, 0.4); display: none; justify-content: center; align-items: center; z-index: 999; }
        .modal-box { background: #fff; width: 580px; max-width: 90%; border-radius: 8px; box-shadow: 0 10px 25px rgba(0,0,0,0.2); border: 1px solid #ccc; overflow: hidden; }
        .modal-header { display: flex; justify-content: space-between; align-items: center; padding: 12px 20px; border-bottom: 1px solid #ddd; background: #fdfdfd; }
        .modal-header h2 { font-size: 16px; font-weight: 600; }
        .btn-close-modal { background: none; border: none; font-size: 18px; cursor: pointer; color: #666; }
        .modal-body { padding: 20px; max-height: 80vh; overflow-y: auto; }
        .form-grid-2 { display: grid; grid-template-columns: 1fr 1fr; gap: 15px; margin-bottom: 12px; }
        .form-group { display: flex; flex-direction: column; gap: 5px; }
        .form-group label { font-size: 12px; font-weight: bold; color: #333; }
        .form-group input, .form-group select { padding: 8px 10px; border: 1px solid #ccc; border-radius: 4px; font-size: 13px; width: 100%; }
        .section-divider { font-size: 12px; font-weight: bold; margin: 15px 0 10px 0; text-transform: uppercase; letter-spacing: 0.5px; }
        .status-options { display: flex; gap: 15px; font-size: 12px; align-items: center; margin-top: 5px; }
        .modal-footer { padding: 15px 20px; display: flex; justify-content: flex-end; gap: 10px; border-top: 1px solid #eee; background: #fdfdfd; }
        .btn-cancel { padding: 8px 20px; border: 1px solid #ccc; background: #fff; border-radius: 4px; cursor: pointer; }
        .btn-submit-modal { padding: 8px 15px; border: 1px solid #333; background: #fff; border-radius: 4px; font-weight: bold; cursor: pointer; }
        .btn-submit-modal:hover { background: #f0f0f0; }
        .alert-success { background: #d1fae5; color: #065f46; padding: 12px; border-radius: 6px; margin-bottom: 15px; font-size: 14px; }
        .alert-danger { background: #fee2e2; color: #991b1b; padding: 12px; border-radius: 6px; margin-bottom: 15px; font-size: 14px; }
        
        /* CSS Tambahan Modal Detail */
        .detail-row { display: flex; justify-content: space-between; padding: 8px 0; border-bottom: 1px dashed #eee; font-size: 13px; }
        .detail-label { color: #666; font-weight: 500; }
        .detail-value { font-weight: 600; color: #111; }

        footer { text-align: center; padding: 12px; background: #fff; border-top: 1px solid #e5e7eb; font-size: 12px; color: #666; }
    </style>
</head>
<body>

<div class="container">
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
                <li><a href="#"><i data-lucide="home"></i> Dashboard Utama</a></li>
                <li class="active"><a href="#"><i data-lucide="baby"></i> Data Anak & Orang Tua</a></li>
                <li><a href="#"><i data-lucide="scale"></i> Input Penimbangan & TB</a></li>
                <li><a href="#"><i data-lucide="line-chart"></i> Grafik Stunting Tracker</a></li>
                <li><a href="#"><i data-lucide="file-text"></i> Laporan Bulanan</a></li>
                <li><a href="#"><i data-lucide="settings"></i> Pengaturan Akun</a></li>
            </ul>
        </div>
        <div class="login-box">
            <p style="font-size:12px;">LOGIN: Kader</p>
            <div class="username">[Username]</div>
            <a href="logout.php" class="btn-logout">Keluar</a>
        </div>
    </aside>

    <main class="main-content">
        <?php if ($pesan_sukses): ?>
            <div class="alert-success"><?php echo $pesan_sukses; ?></div>
        <?php endif; ?>
        <?php if ($pesan_error): ?>
            <div class="alert-danger"><?php echo $pesan_error; ?></div>
        <?php endif; ?>

        <div class="header-title">
            <h1>Selamat Datang, Kader [Nama]</h1>
            <span style="font-size: 12px; color: #666;"><?php echo date('d M Y'); ?></span>
        </div>

        <div class="cards-grid">
            <div class="card">
                <div>
                    <div style="font-size: 12px;">Total Balita</div>
                    <div class="count"><?php echo $total_balita; ?></div>
                </div>
                <i data-lucide="baby" size="28"></i>
            </div>
            <div class="card">
                <div>
                    <div style="font-size: 12px;">Gizi Normal</div>
                    <div class="count"><?php echo $total_normal; ?></div>
                </div>
                <i data-lucide="smile" size="28"></i>
            </div>
            <div class="card">
                <div>
                    <div style="font-size: 12px;">Risiko Stunting</div>
                    <div class="count"><?php echo $total_risiko; ?></div>
                </div>
                <i data-lucide="alert-circle" size="28"></i>
            </div>
            <div class="card">
                <div>
                    <div style="font-size: 12px;">Terindikasi Stunting</div>
                    <div class="count"><?php echo $total_stunting; ?> Anak</div>
                </div>
                <i data-lucide="user-x" size="28"></i>
            </div>
        </div>

        <div class="table-container">
            <div class="table-header-tools">
                <input type="text" class="search-input" placeholder="Cari Balita...">
                <button class="btn-add" id="btnOpenModal">+ Tambah Balita</button>
            </div>

            <table>
                <thead>
                    <tr>
                        <th>Nama</th>
                        <th>Status</th>
                        <th style="text-align: center;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (mysqli_num_rows($result_tabel) > 0): ?>
                        <?php while ($row = mysqli_fetch_assoc($result_tabel)): 
                            $class_badge = 'success';
                            if ($row['indikasi_status'] == 'Risiko') $class_badge = 'warning';
                            if ($row['indikasi_status'] == 'Stunting') $class_badge = 'danger';
                        ?>
                        <tr>
                            <td><?php echo htmlspecialchars($row['nama_balita']); ?></td>
                            <td>
                                <span class="badge">
                                    <span class="dot dot-<?php echo $class_badge; ?>"></span>
                                    <?php echo htmlspecialchars($row['indikasi_status']); ?>
                                </span>
                            </td>
                            <td style="text-align: center;">
                                <div class="action-btns" style="justify-content: center;">
                                    <button class="btn-edit" 
                                        data-balita_id="<?php echo $row['balita_id']; ?>"
                                        data-pemeriksaan_id="<?php echo $row['pemeriksaan_id']; ?>"
                                        data-orang_tua_id="<?php echo $row['orang_tua_id']; ?>"
                                        data-nik_balita="<?php echo htmlspecialchars($row['nik_balita']); ?>"
                                        data-nama_balita="<?php echo htmlspecialchars($row['nama_balita']); ?>"
                                        data-nama_orang_tua="<?php echo htmlspecialchars($row['nama_orang_tua']); ?>"
                                        data-tgl_lahir="<?php echo $row['tanggal_lahir']; ?>"
                                        data-tgl_pemeriksaan="<?php echo $row['tanggal_pemeriksaan']; ?>"
                                        data-jenis_kelamin="<?php echo ($row['jenis_kelamin'] === 'Laki-Laki') ? 'L' : 'P'; ?>"
                                        data-tinggi_badan="<?php echo $row['tinggi_badan']; ?>"
                                        data-berat_badan="<?php echo $row['berat_badan']; ?>"
                                        data-umur_bulan="<?php echo $row['umur_bulan']; ?>"
                                        data-lingkar_kepala="<?php echo $row['lingkar_kepala']; ?>">
                                        <i data-lucide="edit-2" size="14"></i> Edit
                                    </button>

                                    <form method="POST" action="" style="display:inline;" onsubmit="return confirm('Apakah Anda yakin ingin menghapus data ini?');">
                                        <input type="hidden" name="action_delete" value="1">
                                        <input type="hidden" name="balita_id" value="<?php echo $row['balita_id']; ?>">
                                        <input type="hidden" name="pemeriksaan_id" value="<?php echo $row['pemeriksaan_id']; ?>">
                                        <input type="hidden" name="orang_tua_id" value="<?php echo $row['orang_tua_id']; ?>">
                                        <button type="submit" style="color: #ef4444;"><i data-lucide="trash-2" size="14"></i> Delete</button>
                                    </form>

                                    <!-- Tombol Lihat dengan Data Atribut Lengkap -->
                                    <button class="btn-view"
                                        data-nik_balita="<?php echo htmlspecialchars($row['nik_balita']); ?>"
                                        data-nama_balita="<?php echo htmlspecialchars($row['nama_balita']); ?>"
                                        data-tgl_lahir="<?php echo date('d-m-Y', strtotime($row['tanggal_lahir'])); ?>"
                                        data-nama_orang_tua="<?php echo htmlspecialchars($row['nama_orang_tua']); ?>"
                                        data-jenis_kelamin="<?php echo htmlspecialchars($row['jenis_kelamin']); ?>"
                                        data-tgl_pemeriksaan="<?php echo date('d-m-Y', strtotime($row['tanggal_pemeriksaan'])); ?>"
                                        data-umur_bulan="<?php echo $row['umur_bulan']; ?>"
                                        data-tinggi_badan="<?php echo $row['tinggi_badan']; ?>"
                                        data-berat_badan="<?php echo $row['berat_badan']; ?>"
                                        data-lingkar_kepala="<?php echo $row['lingkar_kepala']; ?>"
                                        data-indikasi_status="<?php echo htmlspecialchars($row['indikasi_status']); ?>"
                                        data-analisis_stunting="<?php echo htmlspecialchars($row['analisis_stunting']); ?>">
                                        <i data-lucide="eye" size="14"></i> Lihat
                                    </button>
                                </div>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr><td colspan="3" style="text-align:center;">Belum ada data balita.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </main>
</div>

<!-- MODAL FORM INPUT & EDIT -->
<div class="modal-backdrop" id="modalForm">
    <div class="modal-box">
        <div class="modal-header">
            <h2 id="modalTitle">Form Input Pendaftaran Balita</h2>
            <button class="btn-close-modal" id="btnCloseModal">&times;</button>
        </div>

        <form action="" method="POST" id="formBalita">
            <input type="hidden" name="action_submit" id="actionSubmit" value="1">
            <input type="hidden" name="action_update" id="actionUpdate" value="0" disabled>
            <input type="hidden" name="balita_id" id="formBalitaId">
            <input type="hidden" name="pemeriksaan_id" id="formPemeriksaanId">
            <input type="hidden" name="orang_tua_id" id="formOrangTuaId">

            <div class="modal-body">
                <div class="form-grid-2">
                    <div class="form-group">
                        <label>NIK Balita</label>
                        <input type="text" name="nik_balita" id="formNik" placeholder="NIK Balita" required>
                    </div>
                    <div class="form-group">
                        <label>Nama Balita</label>
                        <input type="text" id="inputNama" name="nama_balita" placeholder="Nama Balita" required>
                    </div>
                </div>

                <div class="form-grid-2">
                    <div class="form-group">
                        <label>Nama Balita (Konfirmasi)</label>
                        <input type="text" id="inputNamaKonf" placeholder="Nama Balita" readonly>
                    </div>
                    <div class="form-group">
                        <label>Tanggal Lahir</label>
                        <input type="date" name="tgl_lahir" id="formTglLahir" required>
                    </div>
                </div>

                <div class="form-grid-2">
                    <div class="form-group">
                        <label>Nama Orang Tua</label>
                        <input type="text" name="nama_orang_tua" id="formNamaOrtu" placeholder="Nama Orang Tua" required>
                    </div>
                    <div class="form-group">
                        <label>Tanggal Pemeriksaan</label>
                        <input type="date" name="tgl_pemeriksaan" id="formTglPemeriksaan" value="<?php echo date('Y-m-d'); ?>" required>
                    </div>
                </div>

                <div class="section-divider">II. HASIL PEMERIKSAAN & ANALISIS</div>

                <div class="form-grid-2">
                    <div class="form-group">
                        <label>Jenis Kelamin</label>
                        <select name="jenis_kelamin" id="formJk" required>
                            <option value="">Laki-Laki / Perempuan</option>
                            <option value="L">Laki-Laki</option>
                            <option value="P">Perempuan</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Tinggi Badan (cm)</label>
                        <input type="number" step="0.1" name="tinggi_badan" id="formTb" placeholder="Float input" required>
                    </div>
                </div>

                <div class="form-grid-2">
                    <div class="form-group">
                        <label>Berat Badan (kg)</label>
                        <input type="number" step="0.1" name="berat_badan" id="formBb" placeholder="Float input" required>
                    </div>
                    <div class="form-group">
                        <label>Umur (Bulan)</label>
                        <input type="number" name="umur_bulan" id="formUmur" placeholder="Integer input" required>
                    </div>
                </div>

                <div class="form-grid-2">
                    <div class="form-group">
                        <label>Lingkar Kepala (cm)</label>
                        <input type="number" step="0.1" name="lingkar_kepala" id="formLk" placeholder="Integer input">
                    </div>
                </div>

                <div class="form-group" style="margin-top: 10px;">
                    <label>Indikasi Status Stunting</label>
                    <div class="status-options">
                        <span><span class="dot dot-warning"></span> Risiko</span>
                        <span><span class="dot dot-danger"></span> Stunting</span>
                    </div>
                    <div class="status-options" style="margin-top: 5px;">
                        <span><span class="dot dot-success"></span> Analisis: Normal</span>
                        <span><span class="dot dot-danger"></span> Analisis: Terindikasi Stunting</span>
                    </div>
                </div>
            </div>

            <div class="modal-footer">
                <button type="button" class="btn-cancel" id="btnCancelModal">Batal</button>
                <button type="submit" class="btn-submit-modal" id="btnSubmitModal">Daftarkan Balita & Lanjut Pemeriksaan</button>
            </div>
        </form>
    </div>
</div>

<!-- MODAL LIHAT DETAIL BALITA -->
<div class="modal-backdrop" id="modalDetail">
    <div class="modal-box">
        <div class="modal-header">
            <h2>Detail Data Balita & Pemeriksaan</h2>
            <button class="btn-close-modal" id="btnCloseDetail">&times;</button>
        </div>
        <div class="modal-body">
            <div class="section-divider" style="margin-top:0;">I. DATA IDENTITAS</div>
            <div class="detail-row"><span class="detail-label">NIK Balita:</span> <span class="detail-value" id="viewNik">-</span></div>
            <div class="detail-row"><span class="detail-label">Nama Balita:</span> <span class="detail-value" id="viewNamaBalita">-</span></div>
            <div class="detail-row"><span class="detail-label">Jenis Kelamin:</span> <span class="detail-value" id="viewJk">-</span></div>
            <div class="detail-row"><span class="detail-label">Tanggal Lahir:</span> <span class="detail-value" id="viewTglLahir">-</span></div>
            <div class="detail-row"><span class="detail-label">Nama Orang Tua:</span> <span class="detail-value" id="viewNamaOrtu">-</span></div>

            <div class="section-divider">II. DATA HASIL PEMERIKSAAN</div>
            <div class="detail-row"><span class="detail-label">Tanggal Pemeriksaan:</span> <span class="detail-value" id="viewTglPemeriksaan">-</span></div>
            <div class="detail-row"><span class="detail-label">Umur:</span> <span class="detail-value" id="viewUmur">-</span></div>
            <div class="detail-row"><span class="detail-label">Tinggi Badan (TB):</span> <span class="detail-value" id="viewTb">-</span></div>
            <div class="detail-row"><span class="detail-label">Berat Badan (BB):</span> <span class="detail-value" id="viewBb">-</span></div>
            <div class="detail-row"><span class="detail-label">Lingkar Kepala:</span> <span class="detail-value" id="viewLk">-</span></div>

            <div class="section-divider">III. HASIL ANALISIS STUNTING</div>
            <div class="detail-row"><span class="detail-label">Status Indikasi:</span> <span class="detail-value" id="viewStatus">-</span></div>
            <div class="detail-row"><span class="detail-label">Hasil Analisis:</span> <span class="detail-value" id="viewAnalisis">-</span></div>
        </div>
        <div class="modal-footer">
            <button type="button" class="btn-cancel" id="btnCancelDetail">Tutup</button>
        </div>
    </div>
</div>

<footer>
    Posyandu Cikutra RW 06 | Sistem Informasi Stunting | Versi 1.0
</footer>

<script>
    lucide.createIcons();

    // Modal Form (Input/Edit)
    const modal = document.getElementById('modalForm');
    const btnOpen = document.getElementById('btnOpenModal');
    const btnClose = document.getElementById('btnCloseModal');
    const btnCancel = document.getElementById('btnCancelModal');
    
    const formBalita = document.getElementById('formBalita');
    const modalTitle = document.getElementById('modalTitle');
    const btnSubmitModal = document.getElementById('btnSubmitModal');

    const actionSubmit = document.getElementById('actionSubmit');
    const actionUpdate = document.getElementById('actionUpdate');

    const inputNama = document.getElementById('inputNama');
    const inputNamaKonf = document.getElementById('inputNamaKonf');

    // Modal Detail (Lihat)
    const modalDetail = document.getElementById('modalDetail');
    const btnCloseDetail = document.getElementById('btnCloseDetail');
    const btnCancelDetail = document.getElementById('btnCancelDetail');

    // Auto sync nama balita konfirmasi
    inputNama.addEventListener('input', (e) => {
        inputNamaKonf.value = e.target.value;
    });

    // Reset Form untuk Modal Tambah Data
    btnOpen.addEventListener('click', () => {
        formBalita.reset();
        modalTitle.innerText = 'Form Input Pendaftaran Balita';
        btnSubmitModal.innerText = 'Daftarkan Balita & Lanjut Pemeriksaan';

        actionSubmit.disabled = false;
        actionUpdate.disabled = true;

        modal.style.display = 'flex';
    });

    const closeModal = () => { modal.style.display = 'none'; };
    const closeDetailModal = () => { modalDetail.style.display = 'none'; };

    btnClose.addEventListener('click', closeModal);
    btnCancel.addEventListener('click', closeModal);
    
    btnCloseDetail.addEventListener('click', closeDetailModal);
    btnCancelDetail.addEventListener('click', closeDetailModal);

    window.addEventListener('click', (e) => {
        if (e.target === modal) closeModal();
        if (e.target === modalDetail) closeDetailModal();
    });

    // Event Listener Klik Tombol Edit
    document.querySelectorAll('.btn-edit').forEach(button => {
        button.addEventListener('click', function() {
            modalTitle.innerText = 'Form Edit Data Balita';
            btnSubmitModal.innerText = 'Simpan Perubahan';

            actionSubmit.disabled = true;
            actionUpdate.disabled = false;

            document.getElementById('formBalitaId').value = this.dataset.balita_id;
            document.getElementById('formPemeriksaanId').value = this.dataset.pemeriksaan_id;
            document.getElementById('formOrangTuaId').value = this.dataset.orang_tua_id;

            document.getElementById('formNik').value = this.dataset.nik_balita;
            inputNama.value = this.dataset.nama_balita;
            inputNamaKonf.value = this.dataset.nama_balita;
            document.getElementById('formNamaOrtu').value = this.dataset.nama_orang_tua;
            document.getElementById('formTglLahir').value = this.dataset.tgl_lahir;
            document.getElementById('formTglPemeriksaan').value = this.dataset.tgl_pemeriksaan;
            document.getElementById('formJk').value = this.dataset.jenis_kelamin;
            document.getElementById('formTb').value = this.dataset.tinggi_badan;
            document.getElementById('formBb').value = this.dataset.berat_badan;
            document.getElementById('formUmur').value = this.dataset.umur_bulan;
            document.getElementById('formLk').value = this.dataset.lingkar_kepala;

            modal.style.display = 'flex';
        });
    });

    // Event Listener Klik Tombol Lihat Detail
    document.querySelectorAll('.btn-view').forEach(button => {
        button.addEventListener('click', function() {
            document.getElementById('viewNik').innerText = this.dataset.nik_balita;
            document.getElementById('viewNamaBalita').innerText = this.dataset.nama_balita;
            document.getElementById('viewJk').innerText = this.dataset.jenis_kelamin;
            document.getElementById('viewTglLahir').innerText = this.dataset.tgl_lahir;
            document.getElementById('viewNamaOrtu').innerText = this.dataset.nama_orang_tua;

            document.getElementById('viewTglPemeriksaan').innerText = this.dataset.tgl_pemeriksaan;
            document.getElementById('viewUmur').innerText = this.dataset.umur_bulan + ' Bulan';
            document.getElementById('viewTb').innerText = this.dataset.tinggi_badan + ' cm';
            document.getElementById('viewBb').innerText = this.dataset.berat_badan + ' kg';
            document.getElementById('viewLk').innerText = this.dataset.lingkar_kepala + ' cm';

            document.getElementById('viewStatus').innerText = this.dataset.indikasi_status;
            document.getElementById('viewAnalisis').innerText = this.dataset.analisis_stunting;

            modalDetail.style.display = 'flex';
        });
    });
</script>

</body>
</html>