<?php
session_start();
include 'koneksi.php'; // Hubungkan ke database

$error_message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = mysqli_real_escape_string($koneksi, trim($_POST['username'] ?? ''));
    $password = trim($_POST['password'] ?? '');
    $akses = mysqli_real_escape_string($koneksi, $_POST['akses'] ?? '');

    if (!empty($username) && !empty($password)) {
        // AMBIL DATA DARI DATABASE MYSQL
        $query = "SELECT * FROM users WHERE (username='$username' OR email='$username') AND akses='$akses'";
        $result = mysqli_query($koneksi, $query);

        if (mysqli_num_rows($result) === 1) {
            $row = mysqli_fetch_assoc($result);

            // Verifikasi Password (Mendukung password_hash maupun teks biasa)
            if (password_verify($password, $row['password']) || $password === $row['password']) {
                $_SESSION['user_id'] = $row['id'];
                $_SESSION['username'] = $row['username'];
                $_SESSION['akses'] = $row['akses'];

                header("Location: dashboard.php");
                exit;
            } else {
                $error_message = "Password salah!";
            }
        } else {
            $error_message = "Username/Email atau Hak Akses tidak ditemukan!";
        }
    } else {
        $error_message = "Username dan Password wajib diisi!";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Posyandu Cikuitra</title>
    <!-- Menghubungkan ke file CSS Login -->
    <link rel="stylesheet" href="stylelogin.css">
    <!-- Lucide Icons -->
    <script src="https://unpkg.com/lucide@latest"></script>
</head>
<body>

    <div class="login-card">
        
        <!-- PANEL KIRI: Form Login -->
        <div class="left-panel">
            <div class="form-header">
                <h1>LOGIN</h1>
            </div>

            <div class="welcome-title">Selamat datang kembali!</div>
            <div class="welcome-subtitle">Silakan masuk untuk melanjutkan ke sistem.</div>

            <?php if (!empty($error_message)): ?>
                <div style="margin-bottom: 15px; padding: 8px 12px; background: #fee2e2; border: 1px solid #ef4444; color: #991b1b; border-radius: 6px; font-size: 12px;">
                    <?php echo htmlspecialchars($error_message); ?>
                </div>
            <?php endif; ?>

            <form action="index.php" method="POST">
                
                <!-- Input Username -->
                <div class="form-group">
                    <label for="username">Username</label>
                    <div class="input-wrapper">
                        <i data-lucide="user" class="input-icon"></i>
                        <input type="text" id="username" name="username" placeholder="Masukkan username Anda" required>
                    </div>
                </div>

                <!-- Input Password -->
                <div class="form-group">
                    <label for="password">Password</label>
                    <div class="input-wrapper">
                        <i data-lucide="lock" class="input-icon"></i>
                        <input type="password" id="password" name="password" placeholder="Masukkan password Anda" required>
                        <i data-lucide="eye" class="toggle-password"></i>
                    </div>
                </div>

                <!-- Select Akses Sebagai -->
                <div class="form-group">
                    <label for="akses">Akses sebagai</label>
                    <div class="input-wrapper">
                        <i data-lucide="user-check" class="input-icon"></i>
                        <select id="akses" name="akses">
                            <option value="kader">Kader</option>
                            <option value="admin">Admin Posyandu</option>
                            <option value="orang_tua">Orang Tua / Warga</option>
                        </select>
                        <i data-lucide="chevron-down" class="select-arrow"></i>
                    </div>
                </div>

                <!-- Tombol Submit Login -->
                <button type="submit" class="btn-login">
                    <i data-lucide="lock" class="w-4 h-4"></i> Login
                </button>

                <!-- Tombol Ke Halaman Registrasi -->
                <a href="register.php" class="btn-register">
                    <i data-lucide="user-plus" class="w-4 h-4"></i> Daftar Akun Baru
                </a>

            </form>
        </div>

        <!-- PANEL KANAN: Branding & Informasi -->
        <div class="right-panel">
            <div class="logo-section">
                <!-- SVG Icon Rumah & Keluarga -->
                <svg class="logo-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M3 10l9-7 9 7v10a1 1 0 0 1-1 1H4a1 1 0 0 1-1-1V10z"></path>
                    <path d="M12 12a1.5 1.5 0 1 0 0-3 1.5 1.5 0 0 0 0 3z"></path>
                    <path d="M9 18v-2a2 2 0 0 1 2-2h2a2 2 0 0 1 2 2v2"></path>
                </svg>
                <h2>POSYANDU CIKUITRA</h2>
                <p>Sistem Informasi Stunting</p>
            </div>

            <p class="description">
                Sistem informasi untuk membantu kader dalam pengelolaan data balita dan monitoring stunting.
            </p>

            <div class="illustration">
                <!-- SVG Ilustrasi Petugas & Anak -->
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

    </div>

    <!-- FOOTER HALAMAN -->
    <div class="footer-text">
        © 2026 Posyandu Cikuitra RW 06 | Sistem Informasi Stunting | Versi 1.0
    </div>

    <!-- Script Render Icon Lucide -->
    <script>
        lucide.createIcons();
    </script>
</body>
</html>