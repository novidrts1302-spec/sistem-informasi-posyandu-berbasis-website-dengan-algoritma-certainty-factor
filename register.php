<?php
session_start();
include 'koneksi.php'; // Hubungkan ke database

$pesan = "";
$sukses = false;

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $email               = trim($_POST['email'] ?? '');
    $telepon             = trim($_POST['telepon'] ?? '');
    $no_kk               = trim($_POST['no_kk'] ?? '');
    $username            = trim($_POST['username'] ?? $email); // Menggunakan email jika username tidak diisi
    $password            = $_POST['password'] ?? '';
    $konfirmasi_password = $_POST['konfirmasi_password'] ?? '';
    $akses               = $_POST['akses'] ?? 'orang_tua'; // Tangkap hak akses dari form

    // Validasi input wajib
    if (empty($email) || empty($password) || empty($akses)) {
        $pesan = "Semua kolom wajib diisi!";
    } elseif ($password !== $konfirmasi_password) {
        $pesan = "Konfirmasi password tidak cocok!";
    } else {
        // Cek apakah email atau username sudah terdaftar
        $cek_query = "SELECT id FROM users WHERE email = ? OR username = ? LIMIT 1";
        $stmt_cek = mysqli_prepare($koneksi, $cek_query);
        mysqli_stmt_bind_param($stmt_cek, "ss", $email, $username);
        mysqli_stmt_execute($stmt_cek);
        mysqli_stmt_store_result($stmt_cek);

        if (mysqli_stmt_num_rows($stmt_cek) > 0) {
            $pesan = "Email atau Username sudah terdaftar!";
        } else {
            // Hash password
            $hashed_password = password_hash($password, PASSWORD_BCRYPT);

            // SIMPAN DATA KE DATABASE DENGAN PREPARED STATEMENT
            $insert_query = "INSERT INTO users (email, telepon, no_kk, username, password, akses) 
                            VALUES (?, ?, ?, ?, ?, ?)";
            $stmt_insert = mysqli_prepare($koneksi, $insert_query);
            mysqli_stmt_bind_param($stmt_insert, "ssssss", $email, $telepon, $no_kk, $username, $hashed_password, $akses);

            if (mysqli_stmt_execute($stmt_insert)) {
                $pesan = "Registrasi berhasil! Mengalihkan ke halaman login...";
                $sukses = true;
                // Redirect otomatis ke halaman login setelah 2 detik
                header("refresh:2;url=index.php");
            } else {
                $pesan = "Gagal menyimpan data: " . mysqli_error($koneksi);
            }
            mysqli_stmt_close($stmt_insert);
        }
        mysqli_stmt_close($stmt_cek);
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Buat Akun Baru - Posyandu Cikutra</title>
    <link rel="stylesheet" href="styleregister.css">
    <!-- Lucide Icons -->
    <script src="https://unpkg.com/lucide@latest"></script>
    <style>
        .input-wrapper {
            position: relative;
            display: flex;
            align-items: center;
        }
        .input-wrapper input,
        .input-wrapper select {
            width: 100%;
        }
        .toggle-password {
            position: absolute;
            right: 15px;
            background: none;
            border: none;
            cursor: pointer;
            color: #6b7280;
            z-index: 10;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 0;
        }
        .toggle-password:hover {
            color: #111827;
        }
        #password, #konfirmasi_password {
            padding-right: 45px;
        }
        .input-icon {
            margin-right: 10px;
        }
    </style>
</head>
<body>

    <div class="register-card">
        
        <!-- PANEL KIRI: Branding & Informasi -->
        <div class="left-panel">
            <div class="logo-section">
                <!-- SVG Icon Rumah & Keluarga -->
                <svg class="logo-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M3 10l9-7 9 7v10a1 1 0 0 1-1 1H4a1 1 0 0 1-1-1V10z"></path>
                    <path d="M12 12a1.5 1.5 0 1 0 0-3 1.5 1.5 0 0 0 0 3z"></path>
                    <path d="M9 18v-2a2 2 0 0 1 2-2h2a2 2 0 0 1 2 2v2"></path>
                </svg>
                <h2>POSYANDU CIKUTRA</h2>
                <p>Sistem Informasi Stunting</p>
            </div>

            <p class="description">
                Daftarkan diri Anda untuk mendapatkan akses layanan dan informasi Posyandu Cikutra RW 06.
            </p>

            <div class="illustration">
                <!-- SVG Ilustrasi Petugas & Ibu Anak -->
                <svg viewBox="0 0 300 200" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <rect x="10" y="20" width="280" height="160" rx="10" stroke="#333" stroke-width="2" fill="#fafafa"/>
                    <circle cx="80" cy="80" r="25" stroke="#333" stroke-width="2"/>
                    <path d="M40 150 C40 120, 120 120, 120 150" stroke="#333" stroke-width="2"/>
                    <circle cx="180" cy="90" r="20" stroke="#333" stroke-width="2"/>
                    <path d="M150 160 C150 130, 210 130, 210 160" stroke="#333" stroke-width="2"/>
                    <rect x="230" y="60" width="10" height="90" stroke="#333" stroke-width="2"/>
                    <rect x="220" y="130" width="30" height="20" stroke="#333" stroke-width="2"/>
                </svg>
            </div>
        </div>

        <!-- PANEL KANAN: Form Registrasi -->
        <div class="right-panel">
            <div class="form-header">
                <h1>Buat Akun Baru</h1>
                <p>Silakan lengkapi data diri Anda untuk membuat akun.</p>
            </div>

            <?php if (!empty($pesan)): ?>
                <div style="margin-bottom: 15px; padding: 10px; border-radius: 6px; font-size: 12px; <?php echo $sukses ? 'background: #dcfce7; color: #15803d; border: 1px solid #86efac;' : 'background: #fee2e2; color: #b91c1c; border: 1px solid #fca5a5;'; ?>">
                    <?php echo htmlspecialchars($pesan); ?>
                </div>
            <?php endif; ?>

            <form action="register.php" method="POST">
                
                <!-- Input Email -->
                <div class="form-group">
                    <label for="email">Email</label>
                    <div class="input-wrapper">
                        <i data-lucide="mail" class="input-icon"></i>
                        <input type="email" id="email" name="email" placeholder="Masukkan email Anda" required>
                    </div>
                </div>

                <!-- Input No Telepon -->
                <div class="form-group">
                    <label for="telepon">No Telepon</label>
                    <div class="input-wrapper">
                        <i data-lucide="phone" class="input-icon"></i>
                        <input type="tel" id="telepon" name="telepon" placeholder="Masukkan nomor telepon" required>
                    </div>
                </div>

                <!-- Input No KK -->
                <div class="form-group">
                    <label for="no_kk">No KK</label>
                    <div class="input-wrapper">
                        <i data-lucide="users" class="input-icon"></i>
                        <input type="text" id="no_kk" name="no_kk" placeholder="Masukkan nomor KK" required>
                    </div>
                </div>

                <!-- Select Akses / Daftar Sebagai -->
                <div class="form-group">
                    <label for="akses">Daftar Sebagai</label>
                    <div class="input-wrapper">
                        <i data-lucide="user-check" class="input-icon"></i>
                        <select id="akses" name="akses" required>
                            <option value="">-- Pilih Akses --</option>
                            <option value="kader">Kader</option>
                            <option value="orang_tua">Orang Tua / Warga</option>
                        </select>
                    </div>
                </div>

                <!-- Input Password -->
                <div class="form-group">
                    <label for="password">Password</label>
                    <div class="input-wrapper">
                        <i data-lucide="lock" class="input-icon"></i>
                        <input type="password" id="password" name="password" placeholder="Masukkan password" required>
                        <button type="button" class="toggle-password" onclick="togglePasswordVisibility('password', this)">
                            <i data-lucide="eye"></i>
                        </button>
                    </div>
                </div>

                <!-- Input Konfirmasi Password -->
                <div class="form-group">
                    <label for="konfirmasi_password">Konfirmasi Password</label>
                    <div class="input-wrapper">
                        <i data-lucide="lock" class="input-icon"></i>
                        <input type="password" id="konfirmasi_password" name="konfirmasi_password" placeholder="Ulangi password Anda" required>
                        <button type="button" class="toggle-password" onclick="togglePasswordVisibility('konfirmasi_password', this)">
                            <i data-lucide="eye"></i>
                        </button>
                    </div>
                </div>

                <!-- Tombol Submit -->
                <button type="submit" class="btn-submit">Daftar</button>

            </form>

            <div class="login-link">
                Sudah punya akun? <a href="index.php">Login di sini</a>
            </div>
        </div>

    </div>

    <!-- Script Render Icon & Toggle Visibility Password -->
    <script>
        lucide.createIcons();

        function togglePasswordVisibility(inputId, btnElement) {
            const input = document.getElementById(inputId);
            const isPassword = input.type === "password";

            input.type = isPassword ? "text" : "password";
            btnElement.innerHTML = `<i data-lucide="${isPassword ? 'eye-off' : 'eye'}"></i>`;
            
            // Re-render ikon Lucide
            lucide.createIcons();
        }
    </script>
</body>
</html>