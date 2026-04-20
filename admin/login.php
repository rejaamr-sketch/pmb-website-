<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

session_start();
require_once '../config/database.php';

if (isset($_SESSION['admin_id'])) {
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
        $query = "SELECT * FROM admin WHERE username = '$username'";
        $result = mysqli_query($conn, $query);

        if (mysqli_num_rows($result) == 1) {
            $admin = mysqli_fetch_assoc($result);

            if (password_verify($password, $admin['password'])) {
                $_SESSION['admin_id'] = $admin['id_admin'];
                $_SESSION['admin_username'] = $admin['username'];
                $_SESSION['admin_nama'] = $admin['nama_lengkap'];
                $_SESSION['role'] = 'admin';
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
    <title>Login Admin - Universitas Nusa Cendekia</title>
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: system-ui, -apple-system, sans-serif; background: linear-gradient(135deg, #1e3a5f 0%, #0f2240 100%); min-height: 100vh; display: flex; align-items: center; justify-content: center; padding: 1.5rem; }

        .wrap { width: 100%; max-width: 440px; display: flex; flex-direction: column; gap: 1.25rem; }

        .brand { text-align: center; color: #fff; }
        .logo-ring { width: 64px; height: 64px; border-radius: 50%; background: rgba(255,255,255,0.15); border: 1.5px solid rgba(255,255,255,0.3); display: flex; align-items: center; justify-content: center; margin: 0 auto 1rem; font-size: 20px; font-weight: 700; color: #fff; letter-spacing: 1px; }
        .brand h1 { font-size: 18px; font-weight: 700; }
        .brand p { font-size: 13px; color: rgba(255,255,255,0.6); margin-top: 4px; }

        .card { background: #fff; border-radius: 16px; overflow: hidden; box-shadow: 0 20px 60px rgba(0,0,0,0.3); }
        .card-head { padding: 1.25rem 1.5rem; border-bottom: 1px solid #f3f4f6; display: flex; align-items: center; gap: 10px; }
        .card-head-icon { width: 32px; height: 32px; border-radius: 8px; background: #dbeafe; display: flex; align-items: center; justify-content: center; }
        .card-head h2 { font-size: 15px; font-weight: 600; color: #111; }
        .card-body { padding: 1.5rem; }

        .form-group { display: flex; flex-direction: column; gap: 5px; margin-bottom: 1rem; }
        label { font-size: 13px; font-weight: 500; color: #374151; }
        .input-wrap { position: relative; }
        .input-icon { position: absolute; left: 11px; top: 50%; transform: translateY(-50%); pointer-events: none; }
        input[type=text], input[type=password] { width: 100%; padding: 10px 12px 10px 36px; border: 1px solid #d1d5db; border-radius: 8px; background: #fafafa; color: #111; font-size: 14px; font-family: inherit; outline: none; transition: border-color .15s, box-shadow .15s; }
        input[type=text]:focus, input[type=password]:focus { border-color: #3b82f6; box-shadow: 0 0 0 3px rgba(59,130,246,.1); background: #fff; }
        .show-pw { position: absolute; right: 11px; top: 50%; transform: translateY(-50%); background: none; border: none; cursor: pointer; color: #9ca3af; font-size: 12px; padding: 2px 4px; }

        .checkbox-row { display: flex; align-items: flex-start; gap: 8px; margin-bottom: 1.25rem; }
        .checkbox-row input[type=checkbox] { margin-top: 2px; accent-color: #2563eb; width: 15px; height: 15px; flex-shrink: 0; }
        .checkbox-row label { font-size: 13px; color: #374151; line-height: 1.5; }
        .checkbox-row a { color: #2563eb; text-decoration: none; }

        .btn-submit { width: 100%; padding: 11px; border-radius: 8px; background: #2563eb; color: #fff; font-size: 15px; font-weight: 600; border: none; cursor: pointer; transition: background .15s; }
        .btn-submit:hover { background: #1d4ed8; }

        .back-link { text-align: center; margin-top: 1rem; font-size: 13px; }
        .back-link a { color: #6b7280; text-decoration: none; }
        .back-link a:hover { color: #2563eb; }

        .alert { padding: 10px 14px; border-radius: 8px; font-size: 13px; margin-bottom: 1rem; background: #fee2e2; color: #991b1b; border: 1px solid #fca5a5; }
        .hint-box { background: #eff6ff; border: 1px solid #bfdbfe; border-radius: 8px; padding: 10px 14px; margin-bottom: 1rem; font-size: 12.5px; color: #1e40af; line-height: 1.6; }
        .hint-box strong { display: block; margin-bottom: 4px; font-size: 13px; }
        .hint-row { display: flex; align-items: center; gap: 6px; }
        .hint-label { color: #6b7280; min-width: 70px; }
        .hint-val { font-family: monospace; background: #dbeafe; padding: 1px 7px; border-radius: 4px; color: #1d4ed8; font-size: 13px; }
    </style>
</head>
<body>
<div class="wrap">
    <div class="brand">
        <div class="logo-ring">UN</div>
        <h1>Universitas Nusa Cendekia</h1>
        <p>Portal Administrator</p>
    </div>

    <div class="card">
        <div class="card-head">
            <div class="card-head-icon">
                <svg width="16" height="16" fill="none" viewBox="0 0 24 24"><rect x="3" y="11" width="18" height="11" rx="2" stroke="#1d4ed8" stroke-width="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4" stroke="#1d4ed8" stroke-width="2" stroke-linecap="round"/></svg>
            </div>
            <h2>Login administrator</h2>
        </div>
        <div class="card-body">

            <!-- INFO AKUN (hapus bagian ini di production) -->
            <div class="hint-box">
                <strong>Info akun admin (dev only)</strong>
                <div class="hint-row"><span class="hint-label">Username</span><span class="hint-val">admin</span></div>
                <div class="hint-row" style="margin-top:4px"><span class="hint-label">Password</span><span class="hint-val">cek tabel <em>admin</em> di database</span></div>
                <div style="margin-top:6px;font-size:11.5px;color:#6b7280">
                </div>
            </div>
            <!-- AKHIR INFO AKUN -->

            <?php if ($error): ?>
                <div class="alert"><?php echo htmlspecialchars($error); ?></div>
            <?php endif; ?>

            <form method="POST" action="">
                <div class="form-group">
                    <label for="username">Username</label>
                    <div class="input-wrap">
                        <span class="input-icon">
                            <svg width="15" height="15" fill="none" viewBox="0 0 24 24"><circle cx="12" cy="8" r="4" stroke="#9ca3af" stroke-width="2"/><path d="M4 20c0-4 3.6-7 8-7s8 3 8 7" stroke="#9ca3af" stroke-width="2" stroke-linecap="round"/></svg>
                        </span>
                        <input type="text" id="username" name="username" placeholder="Masukkan username" required autofocus>
                    </div>
                </div>

                <div class="form-group">
                    <label for="password">Password</label>
                    <div class="input-wrap">
                        <span class="input-icon">
                            <svg width="15" height="15" fill="none" viewBox="0 0 24 24"><rect x="3" y="11" width="18" height="11" rx="2" stroke="#9ca3af" stroke-width="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4" stroke="#9ca3af" stroke-width="2" stroke-linecap="round"/></svg>
                        </span>
                        <input type="password" id="password" name="password" placeholder="Masukkan password" required>
                        <button type="button" class="show-pw" onclick="togglePw()">tampilkan</button>
                    </div>
                </div>

                <div class="checkbox-row">
                    <input type="checkbox" name="agree_terms" id="agree_terms" required>
                    <label for="agree_terms">
                        Saya menyetujui <a href="#" onclick="showTerms(); return false;">Privacy Policy &amp; Terms of Service</a>
                    </label>
                </div>

                <button type="submit" class="btn-submit">Masuk</button>

                <div class="back-link">
                    <a href="../index.php">← Kembali ke halaman utama</a>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function togglePw() {
    var inp = document.getElementById('password');
    var btn = inp.nextElementSibling;
    if (inp.type === 'password') { inp.type = 'text'; btn.textContent = 'sembunyikan'; }
    else { inp.type = 'password'; btn.textContent = 'tampilkan'; }
}
function showTerms() {
    alert('PRIVACY POLICY & TERMS OF SERVICE\n\n' +
        '1. Akses admin hanya untuk pengelola sistem\n' +
        '2. Jaga kerahasiaan username dan password\n' +
        '3. Tidak boleh menyalahgunakan akses admin\n' +
        '4. Bertanggung jawab atas semua aktivitas yang dilakukan\n' +
        '5. Laporkan jika terjadi pelanggaran keamanan\n\n' +
        'Dengan menyetujui, Anda telah membaca dan memahami kebijakan ini.');
}
</script>
</body>
</html>