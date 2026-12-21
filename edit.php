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

    $jk_key = ($jenis_kelamin === 'Laki-Laki' || $jenis_kelamin === 'L') ? 'L' : 'P';
    $keys = array_keys($standar_tb[$jk_key]);
    $umur_ref = 0;
    foreach ($keys as $k) {
        if ($umur_bulan >= $k) {
            $umur_ref = $k;
        }
    }

    $median = $standar_tb[$jk_key][$umur_ref];
    $selisih = $tinggi_badan - $median;

    if ($selisih < -10) {
        return ['status' => 'Stunting', 'analisis' => 'Terindikasi Stunting'];
    } elseif ($selisih < -5) {
        return ['status' => 'Risiko', 'analisis' => 'Risiko Stunting'];
    } else {
        return ['status' => 'Normal', 'analisis' => 'Normal'];
    }
}

// 3. AMBIL DATA BALITA BERDASARKAN ID
if (!isset($_GET['id']) || empty($_GET['id'])) {
    header("Location: pendaftaran.php");
    exit();
}

$id_balita = (int)$_GET['id'];

// Query join 3 tabel
$query = "SELECT b.*, ot.nama_orang_tua, p.id AS id_pemeriksaan, p.tanggal_pemeriksaan, 
                 p.tinggi_badan, p.berat_badan, p.umur_bulan, p.lingkar_kepala 
          FROM balita b
          LEFT JOIN orang_tua ot ON b.orang_tua_id = ot.id
          LEFT JOIN pemeriksaan_balita p ON b.id = p.balita_id
          WHERE b.id = $id_balita
          ORDER BY p.id DESC LIMIT 1";

$result = mysqli_query($koneksi, $query);
$data = mysqli_fetch_assoc($result);

if (!$data) {
    echo "Data balita tidak ditemukan!";
    exit();
}

// 4. PROSES UPDATE DATA SAAT FORM DISUBMIT
$pesan_sukses = "";
$pesan_error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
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

    // Hitung ulang status stunting
    $hasil_analisis = hitungStatusStunting($umur_bulan, $tinggi_badan, $jenis_kelamin);
    $status_gizi    = $hasil_analisis['status'];
    $analisis_st    = $hasil_analisis['analisis'];

    mysqli_begin_transaction($koneksi);

    try {
        // A. Update Orang Tua
        $ot_id = $data['orang_tua_id'];
        if ($ot_id) {
            mysqli_query($koneksi, "UPDATE orang_tua SET nama_orang_tua = '$nama_orang_tua' WHERE id = $ot_id");
        }

        // B. Update Balita
        mysqli_query($koneksi, "UPDATE balita SET 
            nik_balita = '$nik_balita',
            nama_balita = '$nama_balita',
            jenis_kelamin = '$jenis_kelamin',
            tanggal_lahir = '$tgl_lahir'
            WHERE id = $id_balita");

        // C. Update atau Insert Pemeriksaan
        $pem_id = $data['id_pemeriksaan'];
        if ($pem_id) {
            mysqli_query($koneksi, "UPDATE pemeriksaan_balita SET 
                tanggal_pemeriksaan = '$tgl_pemeriksaan',
                umur_bulan = '$umur_bulan',
                tinggi_badan = '$tinggi_badan',
                berat_badan = '$berat_badan',
                lingkar_kepala = '$lingkar_kepala',
                indikasi_status = '$status_gizi',
                analisis_stunting = '$analisis_st'
                WHERE id = $pem_id");
        } else {
            mysqli_query($koneksi, "INSERT INTO pemeriksaan_balita 
                (balita_id, tanggal_pemeriksaan, umur_bulan, tinggi_badan, berat_badan, lingkar_kepala, indikasi_status, analisis_stunting) 
                VALUES ('$id_balita', '$tgl_pemeriksaan', '$umur_bulan', '$tinggi_badan', '$berat_badan', '$lingkar_kepala', '$status_gizi', '$analisis_st')");
        }

        mysqli_commit($koneksi);
        header("Location: pendaftaran.php?status=updated");
        exit();
    } catch (Exception $e) {
        mysqli_rollback($koneksi);
        $pesan_error = "Gagal memperbarui data: " . $e->getMessage();
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Data Balita - Posyandu Cikutra</title>
    <script src="https://unpkg.com/lucide@latest"></script>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        body { background-color: #f4f6f9; color: #333; padding: 30px; display: flex; justify-content: center; }
        .card-edit { background: #fff; width: 650px; max-width: 100%; border-radius: 8px; border: 1px solid #ccc; box-shadow: 0 4px 12px rgba(0,0,0,0.1); overflow: hidden; }
        .card-header { padding: 15px 20px; background: #fdfdfd; border-bottom: 1px solid #eee; display: flex; justify-content: space-between; align-items: center; }
        .card-header h2 { font-size: 18px; }
        .card-body { padding: 20px; }
        .form-grid-2 { display: grid; grid-template-columns: 1fr 1fr; gap: 15px; margin-bottom: 12px; }
        .form-group { display: flex; flex-direction: column; gap: 5px; }
        .form-group label { font-size: 12px; font-weight: bold; color: #333; }
        .form-group input, .form-group select { padding: 8px 10px; border: 1px solid #ccc; border-radius: 4px; font-size: 13px; width: 100%; }
        .section-divider { font-size: 12px; font-weight: bold; margin: 18px 0 10px 0; text-transform: uppercase; letter-spacing: 0.5px; color: #555; }
        .card-footer { padding: 15px 20px; display: flex; justify-content: flex-end; gap: 10px; border-top: 1px solid #eee; background: #fdfdfd; }
        .btn-cancel { padding: 8px 20px; border: 1px solid #ccc; background: #fff; border-radius: 4px; cursor: pointer; text-decoration: none; color: #333; font-size: 13px; }
        .btn-submit { padding: 8px 18px; border: 1px solid #333; background: #1d4ed8; color: #fff; border-radius: 4px; font-weight: bold; cursor: pointer; font-size: 13px; }
        .btn-submit:hover { background: #1e40af; }
        .alert-danger { background: #fee2e2; color: #991b1b; padding: 10px; border-radius: 6px; margin-bottom: 15px; font-size: 13px; }
    </style>
</head>
<body>

<div class="card-edit">
    <div class="card-header">
        <h2>Edit Data Balita</h2>
        <a href="pendaftaran.php" class="btn-cancel">Kembali</a>
    </div>

    <form action="" method="POST">
        <div class="card-body">
            <?php if ($pesan_error): ?>
                <div class="alert-danger"><?php echo $pesan_error; ?></div>
            <?php endif; ?>

            <div class="form-grid-2">
                <div class="form-group">
                    <label>NIK Balita</label>
                    <input type="text" name="nik_balita" value="<?php echo htmlspecialchars($data['nik_balita'] ?? ''); ?>" required>
                </div>
                <div class="form-group">
                    <label>Nama Balita</label>
                    <input type="text" name="nama_balita" value="<?php echo htmlspecialchars($data['nama_balita'] ?? ''); ?>" required>
                </div>
            </div>

            <div class="form-grid-2">
                <div class="form-group">
                    <label>Tanggal Lahir</label>
                    <input type="date" name="tgl_lahir" value="<?php echo $data['tanggal_lahir'] ?? ''; ?>" required>
                </div>
                <div class="form-group">
                    <label>Nama Orang Tua</label>
                    <input type="text" name="nama_orang_tua" value="<?php echo htmlspecialchars($data['nama_orang_tua'] ?? ''); ?>" required>
                </div>
            </div>

            <div class="section-divider">HASIL PEMERIKSAAN & ANALISIS</div>

            <div class="form-grid-2">
                <div class="form-group">
                    <label>Tanggal Pemeriksaan</label>
                    <input type="date" name="tgl_pemeriksaan" value="<?php echo $data['tanggal_pemeriksaan'] ?? date('Y-m-d'); ?>" required>
                </div>
                <div class="form-group">
                    <label>Jenis Kelamin</label>
                    <select name="jenis_kelamin" required>
                        <option value="Laki-Laki" <?php echo ($data['jenis_kelamin'] == 'Laki-Laki' || $data['jenis_kelamin'] == 'L') ? 'selected' : ''; ?>>Laki-Laki</option>
                        <option value="Perempuan" <?php echo ($data['jenis_kelamin'] == 'Perempuan' || $data['jenis_kelamin'] == 'P') ? 'selected' : ''; ?>>Perempuan</option>
                    </select>
                </div>
            </div>

            <div class="form-grid-2">
                <div class="form-group">
                    <label>Tinggi Badan (cm)</label>
                    <input type="number" step="0.1" name="tinggi_badan" value="<?php echo $data['tinggi_badan'] ?? ''; ?>" required>
                </div>
                <div class="form-group">
                    <label>Berat Badan (kg)</label>
                    <input type="number" step="0.1" name="berat_badan" value="<?php echo $data['berat_badan'] ?? ''; ?>" required>
                </div>
            </div>

            <div class="form-grid-2">
                <div class="form-group">
                    <label>Umur (Bulan)</label>
                    <input type="number" name="umur_bulan" value="<?php echo $data['umur_bulan'] ?? ''; ?>" required>
                </div>
                <div class="form-group">
                    <label>Lingkar Kepala (cm)</label>
                    <input type="number" step="0.1" name="lingkar_kepala" value="<?php echo $data['lingkar_kepala'] ?? ''; ?>">
                </div>
            </div>
        </div>

        <div class="card-footer">
            <a href="pendaftaran.php" class="btn-cancel">Batal</a>
            <button type="submit" class="btn-submit">Simpan Perubahan</button>
        </div>
    </form>
</div>

</body>
</html>