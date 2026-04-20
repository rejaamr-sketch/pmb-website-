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
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard — Universitas Nusa Cendekia</title>
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
            background: #f4f6f9;
            color: #1a1a2e;
            min-height: 100vh;
        }

        .page {
            max-width: 860px;
            margin: 0 auto;
            padding: 2rem 1rem 3rem;
        }

        /* ── Topbar ── */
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
            width: 46px; height: 46px;
            border-radius: 50%;
            background: #dbeafe;
            display: flex; align-items: center; justify-content: center;
            font-size: 15px; font-weight: 600; color: #1d4ed8;
            flex-shrink: 0;
        }
        .topbar h1 { font-size: 16px; font-weight: 600; color: #1a1a2e; }
        .topbar p  { font-size: 13px; color: #6b7280; margin-top: 2px; }

        /* ── Nav ── */
        .nav {
            background: #fff;
            border: 1px solid #e8eaf0;
            border-radius: 14px;
            padding: 6px;
            display: flex;
            gap: 4px;
            margin-bottom: 1.5rem;
            flex-wrap: wrap;
        }
        .nav a {
            flex: 1;
            text-align: center;
            padding: 9px 10px;
            font-size: 13px;
            border-radius: 10px;
            color: #6b7280;
            text-decoration: none;
            white-space: nowrap;
            transition: background 0.15s, color 0.15s;
        }
        .nav a:hover { background: #f3f4f6; color: #1a1a2e; }
        .nav a.active { background: #1d4ed8; color: #eff6ff; font-weight: 500; }
        .nav a.nav-logout { margin-left: auto; color: #b91c1c; }
        .nav a.nav-logout:hover { background: #fef2f2; }

        /* ── Welcome bar ── */
        .welcome {
            background: #1d4ed8;
            border-radius: 14px;
            padding: 1.5rem;
            color: #eff6ff;
            margin-bottom: 1.25rem;
            display: flex;
            align-items: center;
            gap: 14px;
        }
        .welcome-avatar {
            width: 52px; height: 52px;
            border-radius: 50%;
            background: rgba(255,255,255,0.18);
            display: flex; align-items: center; justify-content: center;
            font-size: 22px; font-weight: 600; color: #fff;
            flex-shrink: 0;
        }
        .welcome h2 { font-size: 18px; font-weight: 600; }
        .welcome p  { font-size: 13px; color: #bfdbfe; margin-top: 3px; }

        /* ── Grid 2 col ── */
        .grid-2 {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 1rem;
            margin-bottom: 1rem;
        }

        /* ── Cards ── */
        .card {
            background: #fff;
            border: 1px solid #e8eaf0;
            border-radius: 14px;
            padding: 1.5rem;
        }
        .card-label {
            font-size: 11px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.07em;
            color: #9ca3af;
            margin-bottom: 1rem;
            display: flex; align-items: center; gap: 10px;
        }
        .card-label::after { content:''; flex:1; height:1px; background:#f3f4f6; }

        /* Nomor test card */
        .nim-card {
            background: #1e3a8a;
            border: none;
            color: #eff6ff;
        }
        .nim-card .card-label { color: #93c5fd; }
        .nim-card .card-label::after { background: rgba(255,255,255,0.12); }
        .nim-number {
            font-size: 2rem;
            font-weight: 700;
            letter-spacing: 0.06em;
            color: #fff;
            margin: 8px 0 6px;
        }
        .nim-hint { font-size: 12px; color: #93c5fd; }

        /* Status table */
        .status-table { width: 100%; border-collapse: collapse; }
        .status-table td { padding: 9px 0; font-size: 14px; border-bottom: 1px solid #f3f4f6; }
        .status-table tr:last-child td { border-bottom: none; }
        .status-table td:first-child { color: #6b7280; width: 48%; }
        .status-table td:last-child  { font-weight: 500; color: #1a1a2e; }

        /* Badges */
        .badge {
            display: inline-block;
            padding: 3px 10px;
            border-radius: 999px;
            font-size: 12px;
            font-weight: 500;
        }
        .badge-success   { background: #dcfce7; color: #15803d; }
        .badge-warning   { background: #fef9c3; color: #a16207; }
        .badge-danger    { background: #fee2e2; color: #b91c1c; }
        .badge-secondary { background: #f3f4f6; color: #6b7280; }
        .badge-info      { background: #dbeafe; color: #1d4ed8; }

        /* ── Stepper ── */
        .stepper { display: flex; flex-direction: column; gap: 10px; }
        .step {
            display: flex;
            align-items: center;
            gap: 14px;
            padding: 14px 16px;
            border-radius: 12px;
            border: 1px solid transparent;
            transition: background 0.15s;
        }
        .step.done    { background: #f0fdf4; border-color: #bbf7d0; }
        .step.active  { background: #fffbeb; border-color: #fde68a; }
        .step.pending { background: #f9fafb; border-color: #e5e7eb; }
        .step.fail    { background: #fef2f2; border-color: #fecaca; }

        .step-circle {
            width: 38px; height: 38px;
            border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            font-size: 14px; font-weight: 600;
            flex-shrink: 0;
            color: #fff;
        }
        .step.done    .step-circle { background: #16a34a; }
        .step.active  .step-circle { background: #d97706; }
        .step.pending .step-circle { background: #9ca3af; }
        .step.fail    .step-circle { background: #dc2626; }

        .step-body { flex: 1; }
        .step-body h4 { font-size: 14px; font-weight: 500; color: #1a1a2e; margin-bottom: 3px; }
        .step-body p  { font-size: 13px; color: #6b7280; }
        .step.done    .step-body p { color: #15803d; }
        .step.fail    .step-body p { color: #b91c1c; }

        .btn {
            display: inline-block;
            padding: 8px 18px;
            border-radius: 8px;
            font-size: 13px;
            font-weight: 500;
            text-decoration: none;
            white-space: nowrap;
            flex-shrink: 0;
            transition: opacity 0.15s, transform 0.1s;
        }
        .btn:active { transform: scale(0.97); }
        .btn-primary { background: #1d4ed8; color: #eff6ff; }
        .btn-info    { background: #0284c7; color: #e0f2fe; }
        .btn-success { background: #16a34a; color: #dcfce7; }
        .btn:hover   { opacity: 0.88; }

        /* ── Info card ── */
        .info-card {
            background: #fffbeb;
            border: 1px solid #fcd34d;
            border-radius: 14px;
            padding: 1.25rem 1.5rem;
            margin-top: 1rem;
        }
        .info-title {
            font-size: 13px; font-weight: 600;
            color: #78350f; margin-bottom: 10px;
        }
        .info-list { list-style: none; display: flex; flex-direction: column; gap: 7px; }
        .info-list li {
            font-size: 13px; color: #92400e;
            display: flex; align-items: flex-start; gap: 8px; line-height: 1.55;
        }
        .info-list li::before {
            content: '';
            width: 5px; height: 5px;
            border-radius: 50%;
            background: #d97706;
            margin-top: 7px; flex-shrink: 0;
        }

        @media (max-width: 560px) {
            .grid-2 { grid-template-columns: 1fr; }
            .step { flex-wrap: wrap; }
        }
    </style>
</head>
<body>
<div class="page">

    <!-- Topbar -->
    <div class="topbar">
        <div class="topbar-logo">UNC</div>
        <div>
            <h1>Universitas Nusa Cendekia</h1>
            <p>Sistem Penerimaan Mahasiswa Baru</p>
        </div>
    </div>

    <!-- Nav -->
    <nav class="nav">
        <a href="dashboard.php" class="active">Dashboard</a>
        <a href="test.php">Ujian masuk</a>
        <a href="pengumuman.php">Pengumuman</a>
        <a href="daftar_ulang.php">Daftar ulang</a>
        <a href="logout.php" class="nav-logout">Logout</a>
    </nav>

    <!-- Welcome -->
    <div class="welcome">
        <div class="welcome-avatar">
            <?php echo strtoupper(substr($user['nama_lengkap'], 0, 1)); ?>
        </div>
        <div>
            <h2>Selamat datang, <?php echo htmlspecialchars($user['nama_lengkap']); ?>!</h2>
            <p>Pantau progres pendaftaran Anda di sini</p>
        </div>
    </div>

    <!-- Nomor test + Status -->
    <div class="grid-2">

        <!-- Nomor test -->
        <div class="card nim-card">
            <div class="card-label">Nomor test anda</div>
            <div class="nim-number"><?php echo htmlspecialchars($user['nomor_test']); ?></div>
            <div class="nim-hint">Simpan nomor ini untuk keperluan administrasi</div>
        </div>

        <!-- Status -->
        <div class="card">
            <div class="card-label">Status pendaftaran</div>
            <table class="status-table">
                <tr>
                    <td>Program studi</td>
                    <td><?php echo htmlspecialchars($user['nama_prodi']); ?></td>
                </tr>
                <tr>
                    <td>Status test</td>
                    <td>
                        <?php if ($user['status_test'] == 'sudah'): ?>
                            <span class="badge badge-success">Sudah mengikuti</span>
                        <?php else: ?>
                            <span class="badge badge-warning">Belum mengikuti</span>
                        <?php endif; ?>
                    </td>
                </tr>
                <tr>
                    <td>Kelulusan</td>
                    <td>
                        <?php if ($user['status_kelulusan'] == 'lulus'): ?>
                            <span class="badge badge-success">Lulus</span>
                        <?php elseif ($user['status_kelulusan'] == 'tidak lulus'): ?>
                            <span class="badge badge-danger">Tidak lulus</span>
                        <?php else: ?>
                            <span class="badge badge-secondary">Belum diumumkan</span>
                        <?php endif; ?>
                    </td>
                </tr>
                <tr>
                    <td>Daftar ulang</td>
                    <td>
                        <?php if ($user['status_daftar_ulang'] == 'sudah'): ?>
                            <span class="badge badge-success">Sudah</span>
                        <?php else: ?>
                            <span class="badge badge-secondary">Belum</span>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php if (!empty($user['nim'])): ?>
                <tr>
                    <td>NIM</td>
                    <td><span class="badge badge-info"><?php echo htmlspecialchars($user['nim']); ?></span></td>
                </tr>
                <?php endif; ?>
            </table>
        </div>

    </div>

    <!-- Tahapan -->
    <div class="card">
        <div class="card-label">Tahapan pendaftaran</div>
        <div class="stepper">

            <!-- Step 1: Registrasi -->
            <div class="step done">
                <div class="step-circle">&#10003;</div>
                <div class="step-body">
                    <h4>1. Registrasi akun</h4>
                    <p>Selesai — akun Anda sudah aktif</p>
                </div>
            </div>

            <!-- Step 2: Ujian -->
            <div class="step <?php echo $user['status_test'] == 'sudah' ? 'done' : 'active'; ?>">
                <div class="step-circle">
                    <?php echo $user['status_test'] == 'sudah' ? '&#10003;' : '2'; ?>
                </div>
                <div class="step-body">
                    <h4>2. Ujian masuk</h4>
                    <p>
                        <?php if ($user['status_test'] == 'sudah'): ?>
                            Selesai — Anda telah mengikuti ujian
                        <?php else: ?>
                            Silakan klik "Mulai test" untuk memulai
                        <?php endif; ?>
                    </p>
                </div>
                <?php if ($user['status_test'] != 'sudah'): ?>
                    <a href="test.php" class="btn btn-primary">Mulai test</a>
                <?php endif; ?>
            </div>

            <!-- Step 3: Pengumuman -->
            <?php
                $step3 = 'pending';
                if ($user['status_kelulusan'] == 'lulus') $step3 = 'done';
                elseif ($user['status_kelulusan'] == 'tidak lulus') $step3 = 'fail';
            ?>
            <div class="step <?php echo $step3; ?>">
                <div class="step-circle">
                    <?php echo $user['status_kelulusan'] == 'lulus' ? '&#10003;' : '3'; ?>
                </div>
                <div class="step-body">
                    <h4>3. Pengumuman hasil</h4>
                    <p>
                        <?php if ($user['status_kelulusan'] == 'lulus'): ?>
                            Selamat! Anda dinyatakan lulus
                        <?php elseif ($user['status_kelulusan'] == 'tidak lulus'): ?>
                            Mohon maaf, Anda belum berhasil kali ini
                        <?php else: ?>
                            Menunggu pengumuman dari panitia
                        <?php endif; ?>
                    </p>
                </div>
                <?php if ($user['status_test'] == 'sudah'): ?>
                    <a href="pengumuman.php" class="btn btn-info">Lihat pengumuman</a>
                <?php endif; ?>
            </div>

            <!-- Step 4: Daftar Ulang -->
            <div class="step <?php echo $user['status_daftar_ulang'] == 'sudah' ? 'done' : 'pending'; ?>">
                <div class="step-circle">
                    <?php echo $user['status_daftar_ulang'] == 'sudah' ? '&#10003;' : '4'; ?>
                </div>
                <div class="step-body">
                    <h4>4. Daftar ulang</h4>
                    <p>
                        <?php if ($user['status_daftar_ulang'] == 'sudah'): ?>
                            Selesai — Anda telah melakukan daftar ulang
                        <?php elseif ($user['status_kelulusan'] == 'lulus'): ?>
                            Silakan lakukan daftar ulang untuk mendapatkan NIM
                        <?php else: ?>
                            Hanya untuk peserta yang lulus
                        <?php endif; ?>
                    </p>
                </div>
                <?php if ($user['status_kelulusan'] == 'lulus' && $user['status_daftar_ulang'] != 'sudah'): ?>
                    <a href="daftar_ulang.php" class="btn btn-success">Daftar ulang</a>
                <?php endif; ?>
            </div>

        </div>
    </div>

    <!-- Info penting -->
    <div class="info-card">
        <p class="info-title">Informasi penting</p>
        <ul class="info-list">
            <li>Pastikan Anda mengikuti ujian masuk sebelum batas waktu</li>
            <li>Periksa pengumuman secara berkala untuk mengetahui hasil test</li>
            <li>Jika lulus, segera lakukan daftar ulang untuk mendapatkan NIM</li>
            <li>Simpan nomor test Anda dengan baik</li>
        </ul>
    </div>

</div>
</body>
</html>