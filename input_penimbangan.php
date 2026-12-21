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

$pesan_sukses = false;
$pesan_error = false;

// 2. PROSES HAPUS DATA PEMERIKSAAN
if (isset($_GET['action']) && $_GET['action'] === 'delete' && isset($_GET['id'])) {
    $id_hapus = (int)$_GET['id'];
    $query_delete = "DELETE FROM pemeriksaan_balita WHERE id = $id_hapus";
    if (mysqli_query($koneksi, $query_delete)) {
        header("Location: " . $_SERVER['PHP_SELF'] . "?msg=deleted");
        exit;
    } else {
        $pesan_error = "Gagal menghapus data: " . mysqli_error($koneksi);
    }
}

if (isset($_GET['msg']) && $_GET['msg'] === 'deleted') {
    $pesan_sukses = "Data hasil pemeriksaan berhasil dihapus!";
}

// 3. PROSES SIMPAN / EDIT HASIL PEMERIKSAAN
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['action_simpan_pemeriksaan'])) {
    $pemeriksaan_id  = isset($_POST['pemeriksaan_id']) ? (int)$_POST['pemeriksaan_id'] : 0;
    $balita_id       = (int)$_POST['balita_id'];
    $tgl_pemeriksaan = mysqli_real_escape_string($koneksi, $_POST['tgl_pemeriksaan']);
    $berat_badan     = (float)$_POST['berat_badan'];
    $tinggi_badan    = (float)$_POST['tinggi_badan'];
    $lingkar_kepala  = (float)$_POST['lingkar_kepala'];
    $indikasi_status = mysqli_real_escape_string($koneksi, $_POST['indikasi_status']);
    
    // Analisis stunting
    if ($indikasi_status == 'Stunting') {
        $analisis_stunting = 'Terindikasi Stunting';
    } elseif ($indikasi_status == 'Risiko Stunting') {
        $analisis_stunting = 'Risiko Stunting';
    } else {
        $analisis_stunting = 'Normal';
    }

    if ($balita_id > 0) {
        if ($pemeriksaan_id > 0) {
            // EDIT DATA
            $query_p = "UPDATE pemeriksaan_balita SET 
                        tanggal_pemeriksaan = '$tgl_pemeriksaan',
                        tinggi_badan = '$tinggi_badan',
                        berat_badan = '$berat_badan',
                        lingkar_kepala = '$lingkar_kepala',
                        indikasi_status = '$indikasi_status',
                        analisis_stunting = '$analisis_stunting'
                        WHERE id = $pemeriksaan_id";
            $pesan_ok = "Data hasil pemeriksaan berhasil diperbarui!";
        } else {
            // TAMBAH DATA BARU
            $query_p = "INSERT INTO pemeriksaan_balita 
                        (balita_id, tanggal_pemeriksaan, tinggi_badan, berat_badan, lingkar_kepala, indikasi_status, analisis_stunting) 
                        VALUES ('$balita_id', '$tgl_pemeriksaan', '$tinggi_badan', '$berat_badan', '$lingkar_kepala', '$indikasi_status', '$analisis_stunting')";
            $pesan_ok = "Data hasil pemeriksaan balita berhasil disimpan!";
        }
        
        if (mysqli_query($koneksi, $query_p)) {
            $pesan_sukses = $pesan_ok;
        } else {
            $pesan_error = "Gagal memproses data: " . mysqli_error($koneksi);
        }
    } else {
        $pesan_error = "Pilih data balita terlebih dahulu!";
    }
}

// 4. FETCH DATA BALITA UNTUK DROPDOWN/SEARCH AUTOCOMPLETE
$query_balita = "SELECT id, nik_balita, nama_balita, jenis_kelamin FROM balita ORDER BY nama_balita ASC";
$res_balita = mysqli_query($koneksi, $query_balita);
$list_balita = [];
while ($b = mysqli_fetch_assoc($res_balita)) {
    $list_balita[] = $b;
}

// 5. FETCH DATA RIWAYAT PEMERIKSAAN UNTUK TABEL
$query_tabel = "SELECT b.id AS balita_id, b.nik_balita, b.nama_balita, b.jenis_kelamin, 
                       p.id AS pemeriksaan_id, p.tanggal_pemeriksaan, p.tinggi_badan, p.berat_badan, p.lingkar_kepala, p.indikasi_status, p.analisis_stunting
                FROM pemeriksaan_balita p
                JOIN balita b ON p.balita_id = b.id
                ORDER BY p.id DESC";
$result_tabel = mysqli_query($koneksi, $query_tabel);

// Stats Count
$total_balita = mysqli_num_rows(mysqli_query($koneksi, "SELECT id FROM balita"));
$total_stunting = mysqli_num_rows(mysqli_query($koneksi, "SELECT id FROM pemeriksaan_balita WHERE indikasi_status='Stunting'"));
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>POSYANDU SEHAT - Input Penimbangan & TB</title>
    <script src="https://unpkg.com/lucide@latest"></script>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        body { background-color: #f4f6f9; color: #333; display: flex; flex-direction: column; min-height: 100vh; }
        .container { display: flex; flex: 1; }
        
        /* Sidebar */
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
        
        /* Main Content */
        .main-content { flex: 1; padding: 25px; }
        .header-title { display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; }
        .header-title h1 { font-size: 20px; }
        .cards-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 15px; margin-bottom: 25px; }
        .card { background: #fff; padding: 15px; border-radius: 8px; border: 1px solid #e5e7eb; display: flex; justify-content: space-between; align-items: center; }
        .card .count { font-size: 22px; font-weight: bold; margin-top: 5px; }
        
        /* Table & Action */
        .table-container { background: #fff; border: 1px solid #e5e7eb; border-radius: 8px; padding: 20px; }
        .table-header-tools { display: flex; justify-content: space-between; align-items: center; margin-bottom: 15px; }
        .search-input { padding: 8px 12px; border: 1px solid #ccc; border-radius: 6px; width: 250px; }
        .btn-add { background: #ffffff; border: 1px solid #333; padding: 8px 16px; border-radius: 6px; cursor: pointer; font-weight: bold; display: flex; align-items: center; gap: 5px; }
        .btn-add:hover { background: #f0f0f0; }
        table { width: 100%; border-collapse: collapse; text-align: left; }
        th, td { padding: 12px; border-bottom: 1px solid #eee; font-size: 14px; }
        th { background-color: #f9fafb; }
        .radio-status { display: flex; align-items: center; gap: 6px; }

        /* Action Buttons */
        .btn-action { display: inline-flex; align-items: center; gap: 4px; cursor: pointer; background: none; border: none; font-size: 12px; color: #555; text-decoration: none; }
        .btn-action:hover { color: #1d4ed8; }

        /* Modal Wireframe Style */
        .modal-backdrop { position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0, 0, 0, 0.4); display: none; justify-content: center; align-items: center; z-index: 999; }
        .modal-box { background: #fff; width: 550px; max-width: 90%; border-radius: 8px; box-shadow: 0 10px 25px rgba(0,0,0,0.2); border: 1px solid #333; overflow: hidden; }
        .modal-header { padding: 12px 20px; border-bottom: 1px solid #ccc; background: #fff; text-align: center; }
        .modal-header h2 { font-size: 16px; font-weight: 600; }
        .modal-body { padding: 20px; }

        .search-box-group { border: 1px solid #aaa; border-radius: 6px; padding: 10px; margin-bottom: 15px; background: #fafafa; }
        .search-box-group legend { font-size: 12px; padding: 0 5px; font-weight: bold; }
        .input-with-icon { display: flex; align-items: center; position: relative; }
        .input-with-icon input { width: 100%; padding: 8px 30px 8px 10px; border: 1px solid #ccc; border-radius: 4px; }
        .input-with-icon i { position: absolute; right: 8px; color: #666; }

        .form-grid-2 { display: grid; grid-template-columns: 1fr 1fr; gap: 15px; margin-bottom: 12px; }
        .form-group { display: flex; flex-direction: column; gap: 4px; }
        .form-group label { font-size: 12px; font-weight: 500; color: #333; }
        .form-group input, .form-group select { padding: 8px; border: 1px solid #ccc; border-radius: 4px; font-size: 13px; }

        .modal-footer { padding: 15px 20px; display: flex; justify-content: center; gap: 15px; border-top: 1px solid #eee; }
        .btn-modal-cancel { padding: 8px 25px; border: 1px solid #333; background: #fff; border-radius: 4px; cursor: pointer; }
        .btn-modal-submit { padding: 8px 20px; border: 1px solid #333; background: #fff; border-radius: 4px; font-weight: bold; cursor: pointer; }
        .btn-modal-submit:hover, .btn-modal-cancel:hover { background: #f0f0f0; }

        .alert-success { background: #d1fae5; color: #065f46; padding: 12px; border-radius: 6px; margin-bottom: 15px; }
        .alert-danger { background: #fee2e2; color: #991b1b; padding: 12px; border-radius: 6px; margin-bottom: 15px; }
        footer { text-align: center; padding: 12px; background: #fff; border-top: 1px solid #e5e7eb; font-size: 12px; color: #666; }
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
                <li><a href="#"><i data-lucide="home"></i> Dashboard Utama</a></li>
                <li><a href="#"><i data-lucide="baby"></i> Data Anak & Orang Tua</a></li>
                <li class="active"><a href="#"><i data-lucide="scale"></i> Input Penimbangan & TB</a></li>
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

    <!-- MAIN CONTENT -->
    <main class="main-content">
        <?php if ($pesan_sukses): ?>
            <div class="alert-success"><?php echo $pesan_sukses; ?></div>
        <?php endif; ?>
        <?php if ($pesan_error): ?>
            <div class="alert-danger"><?php echo $pesan_error; ?></div>
        <?php endif; ?>

        <div class="header-title">
            <h1>Selamat Datang, Kader</h1>
            <span style="font-size: 12px; color: #666;"><?php echo date('d F Y'); ?></span>
        </div>

        <div class="cards-grid">
            <div class="card">
                <div>
                    <div style="font-size: 12px;">Data Balita</div>
                    <div class="count"><?php echo $total_balita; ?></div>
                </div>
                <i data-lucide="baby" size="28"></i>
            </div>
            <div class="card">
                <div>
                    <div style="font-size: 12px;">Pemeriksaan Selesai</div>
                    <div class="count"><?php echo mysqli_num_rows($result_tabel); ?></div>
                </div>
                <i data-lucide="check-circle" size="28"></i>
            </div>
            <div class="card">
                <div>
                    <div style="font-size: 12px;">Terindikasi Stunting</div>
                    <div class="count"><?php echo $total_stunting; ?> Anak</div>
                </div>
                <i data-lucide="alert-triangle" size="28"></i>
            </div>
        </div>

        <div class="table-container">
            <div class="table-header-tools">
                <input type="text" id="tableSearch" class="search-input" placeholder="Cari Balita..." onkeyup="searchTable()">
                <button class="btn-add" id="btnOpenModal">+ Tambah Balita</button>
            </div>

            <table id="dataTable">
                <thead>
                    <tr>
                        <th>Nama</th>
                        <th>Status</th>
                        <th style="text-align: center;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (mysqli_num_rows($result_tabel) > 0): ?>
                        <?php while ($row = mysqli_fetch_assoc($result_tabel)): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($row['nama_balita']); ?></td>
                            <td>
                                <div class="radio-status">
                                    <input type="radio" checked disabled>
                                    <span><?php echo htmlspecialchars($row['indikasi_status']); ?></span>
                                </div>
                            </td>
                            <td style="text-align: center;">
                                <div style="display: flex; gap: 15px; justify-content: center; font-size: 12px;">
                                    <button class="btn-action" onclick='openEditModal(<?php echo json_encode($row); ?>)'>
                                        <i data-lucide="edit" size="14"></i> Edit
                                    </button>
                                    <a href="?action=delete&id=<?php echo $row['pemeriksaan_id']; ?>" class="btn-action" style="color: #dc2626;" onclick="return confirm('Apakah Anda yakin ingin menghapus data ini?')">
                                        <i data-lucide="trash-2" size="14"></i> Delete
                                    </a>
                                    <button class="btn-action" onclick='openDetailModal(<?php echo json_encode($row); ?>)'>
                                        <i data-lucide="eye" size="14"></i> Lihat
                                    </button>
                                </div>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr><td colspan="3" style="text-align:center;">Belum ada data pemeriksaan.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </main>
</div>

<!-- MODAL INPUT / EDIT -->
<div class="modal-backdrop" id="modalInput">
    <div class="modal-box">
        <div class="modal-header">
            <h2 id="modalTitle">Form Input Hasil Pemeriksaan Balita</h2>
        </div>

        <form action="" method="POST" id="formPemeriksaan">
            <input type="hidden" name="action_simpan_pemeriksaan" value="1">
            <input type="hidden" name="pemeriksaan_id" id="pemeriksaan_id" value="">
            <input type="hidden" name="balita_id" id="balita_id" value="">
            
            <div class="modal-body">
                <!-- Field Tanggal -->
                <div class="form-group" style="margin-bottom: 12px;">
                    <label>Tanggal Pemeriksaan</label>
                    <input type="date" name="tgl_pemeriksaan" id="tgl_pemeriksaan" value="<?php echo date('Y-m-d'); ?>" required>
                </div>

                <!-- Search Box Balita -->
                <fieldset class="search-box-group" id="group_search">
                    <legend>Pencarian Balita (Cari Nama atau NIK)</legend>
                    <div class="input-with-icon">
                        <input type="text" id="search_balita" list="list_balita_data" placeholder="Ketik nama atau NIK balita..." autocomplete="off">
                        <i data-lucide="search" size="16"></i>
                    </div>
                    <datalist id="list_balita_data">
                        <?php foreach($list_balita as $b): ?>
                            <option value="<?php echo htmlspecialchars($b['nama_balita']); ?>" data-id="<?php echo $b['id']; ?>" data-nik="<?php echo $b['nik_balita']; ?>" data-jk="<?php echo $b['jenis_kelamin']; ?>">
                                NIK: <?php echo $b['nik_balita']; ?>
                            </option>
                        <?php endforeach; ?>
                    </datalist>
                </fieldset>

                <!-- Data Balita Display -->
                <div class="form-grid-2">
                    <div class="form-group">
                        <label>NIK Balita</label>
                        <input type="text" id="nik_balita" readonly placeholder="Auto Fill">
                    </div>
                    <div class="form-group">
                        <label>Nama Balita</label>
                        <input type="text" id="nama_balita_display" readonly placeholder="Auto Fill">
                    </div>
                </div>

                <div class="form-group" style="margin-bottom: 12px;">
                    <label>Jenis Kelamin</label>
                    <input type="text" id="jenis_kelamin" readonly placeholder="Auto Fill">
                </div>

                <!-- Physical Measurements -->
                <div class="form-grid-2">
                    <div class="form-group">
                        <label>Berat Badan (kg)</label>
                        <input type="number" step="0.1" name="berat_badan" id="berat_badan" placeholder="8.2" required>
                    </div>
                    <div class="form-group">
                        <label>Tinggi Badan (cm)</label>
                        <input type="number" step="0.1" name="tinggi_badan" id="tinggi_badan" placeholder="78" required>
                    </div>
                </div>

                <div class="form-grid-2">
                    <div class="form-group">
                        <label>Lingkar Kepala (cm)</label>
                        <input type="number" step="0.1" name="lingkar_kepala" id="lingkar_kepala" placeholder="42" required>
                    </div>
                    <div class="form-group">
                        <label>Status (Pilih Hasil)</label>
                        <select name="indikasi_status" id="indikasi_status" required>
                            <option value="">-- Pilih Status --</option>
                            <option value="Normal">Normal</option>
                            <option value="Risiko Stunting">Risiko Stunting</option>
                            <option value="Stunting">Stunting</option>
                        </select>
                    </div>
                </div>
            </div>

            <div class="modal-footer">
                <button type="button" class="btn-modal-cancel" id="btnCancelModal">Batal</button>
                <button type="submit" class="btn-modal-submit">Simpan Hasil Pemeriksaan</button>
            </div>
        </form>
    </div>
</div>

<!-- MODAL LIHAT DETAIL -->
<div class="modal-backdrop" id="modalDetail">
    <div class="modal-box">
        <div class="modal-header">
            <h2>Detail Hasil Pemeriksaan Balita</h2>
        </div>
        <div class="modal-body" id="detailContent">
            <!-- Isi detail dipopulasikan lewat JS -->
        </div>
        <div class="modal-footer">
            <button type="button" class="btn-modal-cancel" onclick="document.getElementById('modalDetail').style.display='none'">Tutup</button>
        </div>
    </div>
</div>

<footer>
    Posyandu Cikutra RW 06 | Sistem Informasi Stunting | Versi 1.0
</footer>

<script>
    lucide.createIcons();

    const modalInput = document.getElementById('modalInput');
    const modalDetail = document.getElementById('modalDetail');
    const btnOpenModal = document.getElementById('btnOpenModal');
    const btnCancelModal = document.getElementById('btnCancelModal');
    
    // reset form ke kondisi awal saat Tambah Data
    btnOpenModal.addEventListener('click', () => {
        document.getElementById('formPemeriksaan').reset();
        document.getElementById('pemeriksaan_id').value = '';
        document.getElementById('balita_id').value = '';
        document.getElementById('modalTitle').innerText = 'Form Input Hasil Pemeriksaan Balita';
        document.getElementById('group_search').style.display = 'block';
        modalInput.style.display = 'flex';
    });

    btnCancelModal.addEventListener('click', () => {
        modalInput.style.display = 'none';
    });

    // Auto-fill saat pilih Balita
    const searchInput = document.getElementById('search_balita');
    const datalist = document.getElementById('list_balita_data');

    searchInput.addEventListener('input', function() {
        const val = this.value;
        const options = datalist.querySelectorAll('option');
        
        options.forEach(opt => {
            if (opt.value === val) {
                document.getElementById('balita_id').value = opt.dataset.id;
                document.getElementById('nik_balita').value = opt.dataset.nik;
                document.getElementById('nama_balita_display').value = val;
                document.getElementById('jenis_kelamin').value = opt.dataset.jk;
            }
        });
    });

    // Buka Modal Edit
    function openEditModal(data) {
        document.getElementById('modalTitle').innerText = 'Edit Hasil Pemeriksaan Balita';
        document.getElementById('pemeriksaan_id').value = data.pemeriksaan_id;
        document.getElementById('balita_id').value = data.balita_id;
        document.getElementById('nik_balita').value = data.nik_balita;
        document.getElementById('nama_balita_display').value = data.nama_balita;
        document.getElementById('jenis_kelamin').value = data.jenis_kelamin;
        document.getElementById('tgl_pemeriksaan').value = data.tanggal_pemeriksaan;
        document.getElementById('berat_badan').value = data.berat_badan;
        document.getElementById('tinggi_badan').value = data.tinggi_badan;
        document.getElementById('lingkar_kepala').value = data.lingkar_kepala;
        document.getElementById('indikasi_status').value = data.indikasi_status;
        
        document.getElementById('group_search').style.display = 'none'; 
        modalInput.style.display = 'flex';
    }

    // Buka Modal Detail (Lihat)
    function openDetailModal(data) {
        const content = `
            <table style="width:100%; font-size:14px; line-height:1.8;">
                <tr><td><strong>Nama Balita:</strong></td><td>${data.nama_balita}</td></tr>
                <tr><td><strong>NIK Balita:</strong></td><td>${data.nik_balita}</td></tr>
                <tr><td><strong>Jenis Kelamin:</strong></td><td>${data.jenis_kelamin}</td></tr>
                <tr><td><strong>Tanggal Periksa:</strong></td><td>${data.tanggal_pemeriksaan}</td></tr>
                <tr><td><strong>Tinggi Badan:</strong></td><td>${data.tinggi_badan} cm</td></tr>
                <tr><td><strong>Berat Badan:</strong></td><td>${data.berat_badan} kg</td></tr>
                <tr><td><strong>Lingkar Kepala:</strong></td><td>${data.lingkar_kepala} cm</td></tr>
                <tr><td><strong>Status Indikasi:</strong></td><td>${data.indikasi_status}</td></tr>
                <tr><td><strong>Analisis Stunting:</strong></td><td>${data.analisis_stunting || '-'}</td></tr>
            </table>
        `;
        document.getElementById('detailContent').innerHTML = content;
        modalDetail.style.display = 'flex';
    }

    // Fungsi Live Search Tabel
    function searchTable() {
        const filter = document.getElementById('tableSearch').value.toUpperCase();
        const trs = document.getElementById('dataTable').getElementsByTagName('tr');

        for (let i = 1; i < trs.length; i++) {
            const td = trs[i].getElementsByTagName('td')[0];
            if (td) {
                const txtValue = td.textContent || td.innerText;
                trs[i].style.display = txtValue.toUpperCase().indexOf(filter) > -1 ? "" : "none";
            }
        }
    }
</script>

</body>
</html>