<?php
session_start();
require_once '../config/database.php';

if (isset($_SESSION['user_id'])) {
    header('Location: dashboard.php');
    exit();
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = $_POST['password'];
    $agree_terms = isset($_POST['agree_terms']) ? true : false;
    
    if (!$agree_terms) {
        $error = 'Anda harus menyetujui Privacy Policy & Terms of Service';
    } else {
        $query = "SELECT * FROM calon_mahasiswa WHERE username = '$username'";
        $result = mysqli_query($conn, $query);
        
        if (mysqli_num_rows($result) == 1) {
            $user = mysqli_fetch_assoc($result);
            
            if (password_verify($password, $user['password'])) {
                $_SESSION['user_id'] = $user['id_calon'];
                $_SESSION['username'] = $user['username'];
                $_SESSION['nama_lengkap'] = $user['nama_lengkap'];
                $_SESSION['role'] = 'user';
                
                if (empty($user['nomor_test'])) {
                    $tahun = date('Y');
                    $nomor_test = $tahun . str_pad($user['id_calon'], 6, '0', STR_PAD_LEFT);
                    $update = "UPDATE calon_mahasiswa SET nomor_test = '$nomor_test' WHERE id_calon = {$user['id_calon']}";
                    mysqli_query($conn, $update);
                }
                
                header('Location: dashboard.php');
                exit();
            } else {
                $error = 'Username atau password salah!';
            }
        } else {
            $error = 'Username atau password salah!';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Calon Mahasiswa - Universitas Nusa Cendekia</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
            min-height: 100vh;
            background: linear-gradient(135deg, #0c2340 0%, #1a4a7a 50%, #0f3d6b 100%);
            display: flex; flex-direction: column; align-items: center;
            justify-content: center; padding: 2rem 1rem;
        }
        .header-area { text-align: center; margin-bottom: 2rem; }
        .logo-wrap {
            width: 80px; height: 80px; border-radius: 50%;
            background: rgba(255,255,255,0.12);
            border: 2px solid rgba(255,255,255,0.25);
            display: flex; align-items: center; justify-content: center;
            margin: 0 auto 1rem; font-size: 36px;
        }
        .univ-name { color: #fff; font-size: 22px; font-weight: 600; letter-spacing: 0.5px; }
        .univ-sub  { color: rgba(255,255,255,0.65); font-size: 14px; margin-top: 4px; }
        .card {
            background: rgba(255,255,255,0.07);
            backdrop-filter: blur(12px);
            border: 0.5px solid rgba(255,255,255,0.18);
            border-radius: 16px; padding: 2rem;
            width: 100%; max-width: 440px;
        }
        .card-title { color: #fff; font-size: 20px; font-weight: 600; margin-bottom: 1.5rem; }
        .alert {
            background: rgba(220,53,69,0.2);
            border: 0.5px solid rgba(220,53,69,0.4);
            border-radius: 8px; padding: 0.75rem 1rem;
            color: #fca5a5; font-size: 14px; margin-bottom: 1rem;
        }
        .form-group { margin-bottom: 1.25rem; }
        .form-label {
            display: block; color: rgba(255,255,255,0.75);
            font-size: 13px; font-weight: 500; margin-bottom: 6px;
        }
        .form-control {
            width: 100%; background: rgba(255,255,255,0.08);
            border: 0.5px solid rgba(255,255,255,0.22);
            border-radius: 8px; padding: 10px 14px;
            color: #fff; font-size: 15px; outline: none;
            transition: border 0.2s, background 0.2s;
        }
        .form-control::placeholder { color: rgba(255,255,255,0.3); }
        .form-control:focus {
            background: rgba(255,255,255,0.13);
            border-color: rgba(100,200,255,0.6);
            box-shadow: 0 0 0 3px rgba(100,200,255,0.12);
        }
        .checkbox-group { display: flex; align-items: flex-start; gap: 10px; margin-bottom: 1.5rem; }
        .checkbox-group input[type=checkbox] {
            width: 16px; height: 16px; margin-top: 2px;
            accent-color: #38bdf8; flex-shrink: 0; cursor: pointer;
        }
        .checkbox-label { color: rgba(255,255,255,0.75); font-size: 13px; line-height: 1.6; }
        .terms-link { color: #38bdf8; text-decoration: underline; cursor: pointer; }
        .btn-primary {
            width: 100%; background: #1d6fb5; border: none;
            border-radius: 8px; color: #fff; font-size: 15px;
            font-weight: 600; padding: 11px; cursor: pointer;
            transition: background 0.2s, transform 0.1s;
        }
        .btn-primary:hover  { background: #1a5e9a; }
        .btn-primary:active { transform: scale(0.98); }
        .divider {
            border: none; border-top: 0.5px solid rgba(255,255,255,0.12);
            margin: 1.25rem 0;
        }
        .footer-links { text-align: center; display: flex; flex-direction: column; gap: 8px; }
        .footer-links p { font-size: 13px; color: rgba(255,255,255,0.6); }
        .footer-links a { color: #7dd3fc; text-decoration: none; }
        .footer-links a:hover { text-decoration: underline; }
        .back-link { color: rgba(255,255,255,0.45) !important; }

        /* Modal */
        .modal-overlay {
            display: none; position: fixed; inset: 0;
            background: rgba(0,0,0,0.6); z-index: 100;
            align-items: center; justify-content: center; padding: 1rem;
        }
        .modal-overlay.active { display: flex; }
        .modal {
            background: #0f2a47; border: 0.5px solid rgba(255,255,255,0.2);
            border-radius: 14px; padding: 1.5rem;
            max-width: 420px; width: 100%; max-height: 80vh; overflow-y: auto;
        }
        .modal h3 { color: #fff; font-size: 16px; font-weight: 600; margin-bottom: 1rem; }
        .modal ol { color: rgba(255,255,255,0.75); font-size: 13px; line-height: 1.8; padding-left: 1.25rem; }
        .modal-close {
            width: 100%; margin-top: 1.25rem;
            background: rgba(255,255,255,0.1);
            border: 0.5px solid rgba(255,255,255,0.2);
            border-radius: 8px; color: #fff; font-size: 14px;
            padding: 9px; cursor: pointer;
        }
        .modal-close:hover { background: rgba(255,255,255,0.16); }
    </style>
</head>
<body>

<div class="header-area">
    <div class="logo-wrap">
        <img src="University Logo.png" width="50" alt="Logo" onerror="this.style.display='none';this.parentNode.innerHTML='🎓';">
    </div>
    <div class="univ-name">UNIVERSITAS NUSA CENDEKIA</div>
    <div class="univ-sub">Portal Calon Mahasiswa Baru</div>
</div>

<div class="card">
    <div class="card-title">Login Calon Mahasiswa</div>

    <?php if ($error): ?>
        <div class="alert"><?php echo $error; ?></div>
    <?php endif; ?>

    <form method="POST" action="">
        <div class="form-group">
            <label class="form-label">Username</label>
            <input type="text" name="username" class="form-control" placeholder="Masukkan username Anda" required>
        </div>

        <div class="form-group">
            <label class="form-label">Password</label>
            <input type="password" name="password" class="form-control" placeholder="Masukkan password Anda" required>
        </div>

        <div class="checkbox-group">
            <input type="checkbox" name="agree_terms" id="agree_terms" required>
            <label for="agree_terms" class="checkbox-label">
                Saya menyetujui
                <a href="#" class="terms-link" onclick="showTerms(); return false;">Privacy Policy &amp; Terms of Service</a>
            </label>
        </div>

        <button type="submit" class="btn-primary">Masuk</button>

        <hr class="divider">

        <div class="footer-links">
            <p>Belum punya akun? <a href="register.php">Daftar di sini</a></p>
            <p><a href="../index.php" class="back-link">← Kembali ke Halaman Utama</a></p>
        </div>
    </form>
</div>

<!-- Modal Privacy Policy -->
<div class="modal-overlay" id="termsModal">
    <div class="modal">
        <h3>Privacy Policy &amp; Terms of Service</h3>
        <ol>
            <li>Data pribadi Anda akan dijaga kerahasiaannya</li>
            <li>Informasi yang Anda berikan hanya digunakan untuk keperluan pendaftaran</li>
            <li>Anda bertanggung jawab atas kebenaran data yang diberikan</li>
            <li>Universitas berhak membatalkan pendaftaran jika ditemukan data palsu</li>
            <li>Keputusan panitia bersifat final dan tidak dapat diganggu gugat</li>
        </ol>
        <button class="modal-close" onclick="closeTerms()">Tutup</button>
    </div>
</div>

<script>
    function showTerms() {
        document.getElementById('termsModal').classList.add('active');
    }
    function closeTerms() {
        document.getElementById('termsModal').classList.remove('active');
    }
</script>

</body>
</html>