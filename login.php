<?php
session_start();
include 'koneksi.php';

$error_message = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $username = trim($_POST['username'] ?? '');
    $password = trim($_POST['password'] ?? '');
    $akses = trim($_POST['akses'] ?? '');

    // Validasi input
    if (empty($username) || empty($password) || empty($akses)) {
        $error_message = "Username, password, dan akses wajib diisi!";
    }
    // Hanya memperbolehkan akses Kader dan Orang Tua
    elseif (!in_array($akses, ['kader', 'orang_tua'])) {
        $error_message = "Hak akses tidak valid!";
    }
    else {
        $query = "SELECT * FROM users 
                  WHERE (username = ? OR email = ?) 
                  AND akses = ?
                  LIMIT 1";

        $stmt = mysqli_prepare($koneksi, $query);

        if ($stmt) {
            mysqli_stmt_bind_param(
                $stmt,
                "sss",
                $username,
                $username,
                $akses
            );

            mysqli_stmt_execute($stmt);
            $result = mysqli_stmt_get_result($stmt);

            if (mysqli_num_rows($result) === 1) {
                $row = mysqli_fetch_assoc($result);

                $password_valid = password_verify($password, $row['password']) || $password === $row['password'];

                if ($password_valid) {
                    $_SESSION['user_id'] = $row['id'];
                    $_SESSION['username'] = $row['username'];
                    $_SESSION['akses'] = $row['akses'];

                    if ($row['akses'] === 'kader') {
                        header("Location: dashboard.php");
                        exit;
                    } elseif ($row['akses'] === 'orang_tua') {
                        header("Location: dashboard_orangtua.php");
                        exit;
                    }
                } else {
                    $error_message = "Password yang Anda masukkan salah!";
                }
            } else {
                $error_message = "Username/Email atau hak akses tidak ditemukan!";
            }

            mysqli_stmt_close($stmt);
        } else {
            $error_message = "Terjadi kesalahan pada sistem. Silakan coba kembali.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Posyandu Cikutra</title>
    <link rel="stylesheet" href="stylelogin.css">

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

        /* Styling Tombol Mata */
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
            outline: none;
        }

        .toggle-password:hover {
            color: #111827;
        }

        #password {
            padding-right: 45px;
        }

        .input-icon {
            margin-right: 10px;
        }

        .error-message {
            margin-bottom: 15px;
            padding: 10px 12px;
            background-color: #fee2e2;
            border: 1px solid #ef4444;
            color: #991b1b;
            border-radius: 6px;
            font-size: 13px;
        }
    </style>
</head>

<body>

<div class="login-card">

    <!-- PANEL KIRI -->
    <div class="left-panel">

        <div class="form-header">
            <h1>LOGIN</h1>
        </div>

        <div class="welcome-title">Selamat datang kembali!</div>
        <div class="welcome-subtitle">Silakan masuk untuk melanjutkan ke sistem.</div>

        <!-- PESAN ERROR -->
        <?php if (!empty($error_message)): ?>
            <div class="error-message">
                <?php echo htmlspecialchars($error_message); ?>
            </div>
        <?php endif; ?>

        <!-- FORM LOGIN -->
        <form action="index.php" method="POST">

            <!-- USERNAME -->
            <div class="form-group">
                <label for="username">Username</label>
                <div class="input-wrapper">
                    <i data-lucide="user" class="input-icon"></i>
                    <input type="text" id="username" name="username" placeholder="Masukkan username atau email" required>
                </div>
            </div>

            <!-- PASSWORD -->
            <div class="form-group">
                <label for="password">Password</label>
                <div class="input-wrapper">
                    <i data-lucide="lock" class="input-icon"></i>
                    <input type="password" id="password" name="password" placeholder="Masukkan password Anda" required>
                    <button type="button" id="btnTogglePassword" class="toggle-password" aria-label="Tampilkan password">
                        <i id="iconMata" data-lucide="eye"></i>
                    </button>
                </div>
            </div>

            <!-- AKSES (HANYA KADER & ORANG TUA / WARGA) -->
            <div class="form-group">
                <label for="akses">Akses sebagai</label>
                <div class="input-wrapper">
                    <i data-lucide="user-check" class="input-icon"></i>
                    <select id="akses" name="akses" required>
                        <option value="kader">Kader</option>
                        <option value="orang_tua">Orang Tua / Warga</option>
                    </select>
                </div>
            </div>

            <!-- TOMBOL LOGIN -->
            <button type="submit" class="btn-login">
                <i data-lucide="lock"></i> Login
            </button>

            <!-- TOMBOL REGISTER -->
            <a href="register.php" class="btn-register">
                <i data-lucide="user-plus"></i> Daftar Akun Baru
            </a>

        </form>

    </div>

    <!-- PANEL KANAN -->
    <div class="right-panel">

        <div class="logo-section">
            <svg class="logo-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                <path d="M3 10l9-7 9 7v10a1 1 0 0 1-1 1H4a1 1 0 0 1-1-1V10z"></path>
                <path d="M12 12a1.5 1.5 0 1 0 0-3 1.5 1.5 0 0 0 0 3z"></path>
                <path d="M9 18v-2a2 2 0 0 1 2-2h2a2 2 0 0 1 2 2v2"></path>
            </svg>
            <h2>POSYANDU CIKUTRA</h2>
            <p>Sistem Informasi Stunting</p>
        </div>

        <p class="description">
            Sistem informasi untuk membantu kader dalam pengelolaan data balita dan monitoring stunting.
        </p>

        <!-- ILUSTRASI -->
        <div class="illustration">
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
<div class="footer-text" style="text-align: center; margin-top: 20px; font-size: 12px; color: #666;">
    © 2026 Posyandu Cikutra RW 06 | Sistem Informasi Stunting | Versi 1.0
</div>

<!-- JAVASCRIPT PERBAIKAN IKON MATA -->
<script>
    // Inisialisasi ikon Lucide pertama kali
    lucide.createIcons();

    const btnToggle = document.getElementById('btnTogglePassword');
    const inputPassword = document.getElementById('password');

    btnToggle.addEventListener('click', function (e) {
        // Mencegah behavior bawaan form
        e.preventDefault();

        // Cek status input saat ini
        const isPassword = inputPassword.type === 'password';
        
        // Ubah tipe input antara text dan password
        inputPassword.type = isPassword ? 'text' : 'password';

        // Ganti elemen HTML ikon di dalam button
        const newIconName = isPassword ? 'eye-off' : 'eye';
        btnToggle.innerHTML = `<i data-lucide="${newIconName}"></i>`;

        // Panggil kembali createIcons agar SVG Lucide merender ulang elemen baru
        lucide.createIcons();
    });
</script>

</body>
</html>