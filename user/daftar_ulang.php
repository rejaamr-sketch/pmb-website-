<?php
session_start();
require_once '../config/database.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

$user_id = $_SESSION['user_id'];

$query = "SELECT cm.*, ps.nama_prodi, ps.kode_prodi 
          FROM calon_mahasiswa cm 
          LEFT JOIN program_studi ps ON cm.id_prodi = ps.id_prodi 
          WHERE cm.id_calon = $user_id";
$result = mysqli_query($conn, $query);
$user = mysqli_fetch_assoc($result);

if ($user['status_kelulusan'] != 'lulus') {
    header('Location: pengumuman.php');
    exit();
}

if ($user['status_daftar_ulang'] == 'sudah') {
    header('Location: surat_pernyataan.php');
    exit();
}

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $upload_dir = '../uploads/ktp/';
    
    if (!file_exists($upload_dir)) {
        mkdir($upload_dir, 0777, true);
    }
    
    $foto_ktp = '';
    
    if (isset($_FILES['foto_ktp']) && $_FILES['foto_ktp']['error'] == 0) {
        $file_ext = strtolower(pathinfo($_FILES['foto_ktp']['name'], PATHINFO_EXTENSION));
        $allowed_ext = ['jpg', 'jpeg', 'png', 'pdf'];
        
        if (in_array($file_ext, $allowed_ext)) {
            $file_name = 'ktp_' . $user_id . '_' . time() . '.' . $file_ext;
            $file_path = $upload_dir . $file_name;
            
            if (move_uploaded_file($_FILES['foto_ktp']['tmp_name'], $file_path)) {
                $foto_ktp = $file_name;
            }
        } else {
            $error = 'Format file tidak valid. Gunakan JPG, PNG, atau PDF';
        }
    }
    
    if (empty($error)) {
        $tahun = date('Y');
        $kode_prodi = $user['kode_prodi'];
        $nim = $tahun . $kode_prodi . str_pad($user_id, 4, '0', STR_PAD_LEFT);
        
        $tanggal_daftar_ulang = date('Y-m-d H:i:s');
        $update = "UPDATE calon_mahasiswa SET 
                   status_daftar_ulang = 'sudah', 
                   nim = '$nim', 
                   tanggal_daftar_ulang = '$tanggal_daftar_ulang'";
        
        if (!empty($foto_ktp)) {
            $update .= ", foto_ktp = '$foto_ktp'";
        }
        
        $update .= " WHERE id_calon = $user_id";
        
        if (mysqli_query($conn, $update)) {
            header('Location: surat_pernyataan.php');
            exit();
        } else {
            $error = 'Terjadi kesalahan: ' . mysqli_error($conn);
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Ulang — Universitas Nusa Cendekia</title>
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
            background: #f4f6f9;
            color: #1a1a2e;
            min-height: 100vh;
        }

        .page {
            max-width: 780px;
            margin: 0 auto;
            padding: 2rem 1rem 3rem;
        }

        /* Topbar */
        .topbar {
            background: #fff;
            border: 1px solid #e8eaf0;
            border-radius: 14px;
            padding: 1.25rem 1.5rem;
            display: flex;
            align-items: center;
            gap: 1rem;
            margin-bottom: 1.25rem;
        }
        .topbar-logo {
            width: 46px;
            height: 46px;
            border-radius: 50%;
            background: #dbeafe;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 15px;
            font-weight: 600;
            color: #1d4ed8;
            flex-shrink: 0;
        }
        .topbar h1 { font-size: 16px; font-weight: 600; color: #1a1a2e; }
        .topbar p  { font-size: 13px; color: #6b7280; margin-top: 2px; }

        /* Nav */
        .nav {
            background: #fff;
            border: 1px solid #e8eaf0;
            border-radius: 14px;
            padding: 6px;
            display: flex;
            gap: 4px;
            margin-bottom: 1.25rem;
        }
        .nav a {
            flex: 1;
            text-align: center;
            padding: 9px 12px;
            font-size: 13px;
            border-radius: 10px;
            color: #6b7280;
            text-decoration: none;
            transition: background 0.15s, color 0.15s;
        }
        .nav a:hover { background: #f3f4f6; color: #1a1a2e; }
        .nav a.active { background: #1d4ed8; color: #eff6ff; font-weight: 500; }
        .nav a.nav-logout { margin-left: auto; color: #b91c1c; }
        .nav a.nav-logout:hover { background: #fef2f2; }

        /* Banner */
        .banner {
            background: #f0fdf4;
            border: 1px solid #86efac;
            border-radius: 12px;
            padding: 1rem 1.25rem;
            display: flex;
            gap: 10px;
            align-items: flex-start;
            margin-bottom: 1.25rem;
        }
        .banner-dot {
            width: 8px; height: 8px;
            border-radius: 50%;
            background: #16a34a;
            margin-top: 6px;
            flex-shrink: 0;
        }
        .banner p { font-size: 14px; color: #14532d; line-height: 1.6; }

        /* Error */
        .alert-error {
            background: #fef2f2;
            border: 1px solid #fca5a5;
            border-radius: 12px;
            padding: 1rem 1.25rem;
            font-size: 14px;
            color: #7f1d1d;
            margin-bottom: 1.25rem;
        }

        /* Cards */
        .card {
            background: #fff;
            border: 1px solid #e8eaf0;
            border-radius: 14px;
            padding: 1.5rem;
            margin-bottom: 1rem;
        }

        .section-label {
            font-size: 11px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.07em;
            color: #9ca3af;
            margin-bottom: 1.25rem;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .section-label::after {
            content: '';
            flex: 1;
            height: 1px;
            background: #f3f4f6;
        }

        /* Data grid */
        .data-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 14px;
        }
        .data-item label {
            display: block;
            font-size: 11px;
            color: #9ca3af;
            margin-bottom: 4px;
            font-weight: 500;
            text-transform: uppercase;
            letter-spacing: 0.04em;
        }
        .data-item .value {
            font-size: 14px;
            color: #1a1a2e;
            font-weight: 500;
        }
        .data-item.full { grid-column: 1 / -1; }

        .badge {
            display: inline-block;
            padding: 4px 12px;
            border-radius: 999px;
            font-size: 13px;
            font-weight: 500;
        }
        .badge-blue   { background: #dbeafe; color: #1d4ed8; }
        .badge-purple { background: #ede9fe; color: #5b21b6; }

        /* Upload zone */
        .upload-zone {
            border: 1.5px dashed #d1d5db;
            border-radius: 12px;
            background: #f9fafb;
            padding: 2rem;
            text-align: center;
            cursor: pointer;
            transition: border-color 0.15s, background 0.15s;
            position: relative;
        }
        .upload-zone:hover { border-color: #1d4ed8; background: #eff6ff; }
        .upload-zone input[type="file"] {
            position: absolute;
            inset: 0;
            opacity: 0;
            cursor: pointer;
            width: 100%;
            height: 100%;
        }
        .upload-icon {
            width: 44px; height: 44px;
            background: #dbeafe;
            border-radius: 10px;
            margin: 0 auto 10px;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .upload-zone .upload-title { font-size: 14px; font-weight: 500; color: #1a1a2e; }
        .upload-zone .upload-sub   { font-size: 13px; color: #6b7280; margin-top: 4px; }
        .upload-zone .upload-hint  { font-size: 12px; color: #9ca3af; margin-top: 6px; }

        /* Warning / pernyataan */
        .warning-card {
            background: #fffbeb;
            border: 1px solid #fcd34d;
            border-radius: 14px;
            padding: 1.25rem 1.5rem;
            margin-bottom: 1rem;
        }
        .warning-title {
            font-size: 13px;
            font-weight: 600;
            color: #78350f;
            margin-bottom: 10px;
        }
        .warning-list { list-style: none; display: flex; flex-direction: column; gap: 8px; }
        .warning-list li {
            font-size: 13px;
            color: #92400e;
            display: flex;
            align-items: flex-start;
            gap: 8px;
            line-height: 1.55;
        }
        .warning-list li::before {
            content: '';
            width: 5px; height: 5px;
            border-radius: 50%;
            background: #d97706;
            margin-top: 7px;
            flex-shrink: 0;
        }

        /* NIM preview */
        .nim-preview {
            display: flex;
            justify-content: center;
            margin: 0.5rem 0 1.5rem;
        }
        .nim-box {
            background: #ede9fe;
            border: 1px solid #c4b5fd;
            border-radius: 12px;
            padding: 12px 28px;
            text-align: center;
        }
        .nim-box label {
            display: block;
            font-size: 11px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.06em;
            color: #6d28d9;
            margin-bottom: 5px;
        }
        .nim-box span {
            font-size: 20px;
            font-weight: 600;
            color: #3b0764;
            letter-spacing: 0.12em;
        }

        /* Actions */
        .actions {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 12px;
        }
        .btn-primary {
            background: #1d4ed8;
            color: #eff6ff;
            border: none;
            border-radius: 10px;
            padding: 13px 44px;
            font-size: 14px;
            font-weight: 500;
            cursor: pointer;
            letter-spacing: 0.01em;
            transition: background 0.15s, transform 0.1s;
        }
        .btn-primary:hover  { background: #1e40af; }
        .btn-primary:active { transform: scale(0.98); }
        .btn-secondary {
            background: transparent;
            border: 1px solid #e5e7eb;
            border-radius: 10px;
            padding: 10px 28px;
            font-size: 13px;
            color: #6b7280;
            cursor: pointer;
            text-decoration: none;
            transition: background 0.15s, border-color 0.15s;
        }
        .btn-secondary:hover { background: #f3f4f6; border-color: #d1d5db; color: #1a1a2e; }

        @media (max-width: 520px) {
            .data-grid { grid-template-columns: 1fr; }
            .data-item.full { grid-column: 1; }
        }
    </style>
</head>
<body>
<div class="page">

    <!-- Topbar -->
    <div class="topbar">
        <div class="topbar-logo">UN</div>
        <div>
            <h1>Universitas Nusa Cendekia</h1>
            <p>Sistem Penerimaan Mahasiswa Baru</p>
        </div>
    </div>

    <!-- Nav -->
    <nav class="nav no-print">
        <a href="dashboard.php">Dashboard</a>
        <a href="pengumuman.php">Pengumuman</a>
        <a href="daftar_ulang.php" class="active">Daftar ulang</a>
        <a href="logout.php" class="nav-logout">Logout</a>
    </nav>

    <!-- Success banner -->
    <div class="banner">
        <div class="banner-dot"></div>
        <p><strong>Selamat!</strong> Anda telah lulus seleksi. Silakan lengkapi form di bawah ini untuk melakukan daftar ulang dan mendapatkan NIM.</p>
    </div>

    <!-- Error -->
    <?php if ($error): ?>
        <div class="alert-error"><?php echo htmlspecialchars($error); ?></div>
    <?php endif; ?>

    <!-- Data mahasiswa -->
    <div class="card">
        <div class="section-label">Data calon mahasiswa</div>
        <div class="data-grid">
            <div class="data-item full">
                <label>Nama lengkap</label>
                <div class="value"><?php echo htmlspecialchars($user['nama_lengkap']); ?></div>
            </div>
            <div class="data-item">
                <label>Email</label>
                <div class="value" style="font-size:13px;"><?php echo htmlspecialchars($user['email']); ?></div>
            </div>
            <div class="data-item">
                <label>No. telepon</label>
                <div class="value"><?php echo htmlspecialchars($user['no_telepon']); ?></div>
            </div>
            <div class="data-item full">
                <label>Alamat</label>
                <div class="value"><?php echo htmlspecialchars($user['alamat']); ?></div>
            </div>
            <div class="data-item">
                <label>Tanggal lahir</label>
                <div class="value"><?php echo date('d F Y', strtotime($user['tanggal_lahir'])); ?></div>
            </div>
            <div class="data-item">
                <label>Jenis kelamin</label>
                <div class="value"><?php echo $user['jenis_kelamin'] == 'L' ? 'Laki-laki' : 'Perempuan'; ?></div>
            </div>
            <div class="data-item">
                <label>Program studi</label>
                <div class="value">
                    <span class="badge badge-purple"><?php echo htmlspecialchars($user['nama_prodi']); ?></span>
                </div>
            </div>
            <div class="data-item">
                <label>Nomor test</label>
                <div class="value">
                    <span class="badge badge-blue"><?php echo htmlspecialchars($user['nomor_test']); ?></span>
                </div>
            </div>
        </div>
    </div>

    <!-- Form -->
    <form method="POST" enctype="multipart/form-data">

        <!-- Upload KTP -->
        <div class="card">
            <div class="section-label">Upload dokumen <span style="color:#d1d5db;font-weight:400;text-transform:none;letter-spacing:0;">&nbsp;— opsional</span></div>
            <div class="upload-zone">
                <input type="file" name="foto_ktp" accept=".jpg,.jpeg,.png,.pdf">
                <div class="upload-icon">
                    <svg width="20" height="20" viewBox="0 0 20 20" fill="none">
                        <path d="M10 3v10M6 7l4-4 4 4" stroke="#1d4ed8" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                        <path d="M3 16h14" stroke="#1d4ed8" stroke-width="1.5" stroke-linecap="round"/>
                    </svg>
                </div>
                <div class="upload-title">Foto / scan KTP</div>
                <div class="upload-sub">Klik untuk memilih file</div>
                <div class="upload-hint">JPG, PNG, atau PDF — maks. 2 MB</div>
            </div>
        </div>

        <!-- Pernyataan -->
        <div class="warning-card">
            <p class="warning-title">Pernyataan</p>
            <ul class="warning-list">
                <li>Semua data yang saya berikan adalah benar dan dapat dipertanggungjawabkan</li>
                <li>Saya bersedia mengikuti semua peraturan yang berlaku di Universitas Nusa Cendekia</li>
                <li>Saya siap untuk memulai perkuliahan sesuai jadwal yang ditentukan</li>
                <li>Saya memahami bahwa pemalsuan data dapat mengakibatkan pembatalan penerimaan</li>
            </ul>
        </div>

        <!-- NIM preview -->
        <div class="nim-preview">
            <?php
                $tahun_prev = date('Y');
                $nim_prev = $tahun_prev . $user['kode_prodi'] . str_pad($user_id, 4, '0', STR_PAD_LEFT);
            ?>
            <div class="nim-box">
                <label>NIM yang akan diterbitkan</label>
                <span><?php echo htmlspecialchars($nim_prev); ?></span>
            </div>
        </div>

        <!-- Tombol aksi -->
        <div class="actions">
            <button type="submit" class="btn-primary">
                Konfirmasi daftar ulang &amp; dapatkan NIM
            </button>
            <a href="dashboard.php" class="btn-secondary">← Kembali ke dashboard</a>
        </div>

    </form>
</div>
</body>
</html>