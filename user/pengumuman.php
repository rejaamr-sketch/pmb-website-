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

if ($user['status_test'] != 'sudah') {
    header('Location: test.php');
    exit();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pengumuman Hasil - Universitas Nusa Cendekia</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
            background: #f4f6f9;
            color: #1a202c;
        }
        .page { padding: 2rem 1rem; max-width: 680px; margin: 0 auto; }

        .univ-header {
            background: #0c2340;
            border-radius: 14px;
            padding: 1.75rem;
            text-align: center;
            margin-bottom: 1.25rem;
        }
        .univ-logo {
            width: 64px; height: 64px; border-radius: 50%;
            background: rgba(255,255,255,0.12);
            border: 1.5px solid rgba(255,255,255,0.25);
            display: flex; align-items: center; justify-content: center;
            margin: 0 auto 0.75rem; overflow: hidden;
        }
        .univ-logo img { width: 100%; height: 100%; object-fit: cover; }
        .univ-name { color: #fff; font-size: 18px; font-weight: 600; }
        .univ-address { color: rgba(255,255,255,0.55); font-size: 12px; margin-top: 6px; line-height: 1.8; }
        .univ-address a { color: #7dd3fc; text-decoration: none; }

        .section-title {
            font-size: 12px; font-weight: 600;
            color: #64748b; text-transform: uppercase;
            letter-spacing: 0.8px; margin-bottom: 0.75rem;
        }

        .result-banner {
            border-radius: 12px; padding: 1.25rem 1.5rem;
            display: flex; align-items: center; gap: 1rem;
            margin-bottom: 1.25rem;
        }
        .result-banner.lulus { background: #EAF3DE; border: 0.5px solid #97C459; }
        .result-banner.gagal  { background: #FCEBEB; border: 0.5px solid #F09595; }
        .result-icon {
            width: 48px; height: 48px; border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            font-size: 22px; font-weight: 700; flex-shrink: 0;
        }
        .result-icon.lulus { background: #639922; color: #fff; }
        .result-icon.gagal  { background: #E24B4A; color: #fff; }
        .result-title { font-size: 16px; font-weight: 600; }
        .result-title.lulus { color: #27500A; }
        .result-title.gagal  { color: #791F1F; }
        .result-sub { font-size: 13px; margin-top: 4px; }
        .result-sub.lulus { color: #3B6D11; }
        .result-sub.gagal  { color: #A32D2D; }

        .info-card {
            background: #fff;
            border: 0.5px solid #e2e8f0;
            border-radius: 12px;
            padding: 1.25rem;
            margin-bottom: 1.25rem;
        }
        .info-row {
            display: flex; justify-content: space-between; align-items: center;
            padding: 10px 0; border-bottom: 0.5px solid #f1f5f9;
        }
        .info-row:last-child { border-bottom: none; }
        .info-label { font-size: 13px; color: #64748b; }
        .info-value { font-size: 13px; color: #1a202c; font-weight: 500; text-align: right; max-width: 55%; }

        .badge { display: inline-block; padding: 4px 14px; border-radius: 20px; font-size: 12px; font-weight: 600; }
        .badge-lulus { background: #EAF3DE; color: #27500A; border: 0.5px solid #97C459; }
        .badge-gagal  { background: #FCEBEB; color: #791F1F; border: 0.5px solid #F09595; }

        .notice-card {
            border-left: 3px solid #BA7517;
            background: #FAEEDA;
            padding: 1rem 1.25rem;
            border-radius: 0 10px 10px 0;
            margin-bottom: 1.25rem;
        }
        .notice-card h4 { color: #633806; font-size: 13px; font-weight: 600; margin-bottom: 8px; }
        .notice-card ul { color: #854F0B; font-size: 13px; line-height: 2; padding-left: 1.1rem; }

        .action-row { display: flex; gap: 10px; flex-wrap: wrap; margin-bottom: 1.25rem; }
        .btn {
            padding: 9px 18px; border-radius: 8px; font-size: 13px;
            font-weight: 500; cursor: pointer; text-decoration: none;
            display: inline-flex; align-items: center; gap: 6px;
        }
        .btn-green { background: #EAF3DE; border: 0.5px solid #97C459; color: #27500A; }
        .btn-print { background: #f1f5f9; border: 0.5px solid #cbd5e1; color: #475569; }
        .btn-back  { background: #fff; border: 0.5px solid #cbd5e1; color: #475569; }

        .official-note {
            background: #f8fafc; border-radius: 10px;
            padding: 0.9rem; text-align: center;
            font-size: 13px; color: #64748b;
            border: 0.5px solid #e2e8f0;
        }

        @media print {
            .no-print { display: none !important; }
            body { background: white; }
            .page { padding: 0; }
        }
    </style>
</head>
<body>
<div class="page">

    <div class="univ-header">
        <div class="univ-logo">
            <img src="Universitas Logo.png" alt="Logo" onerror="this.parentNode.innerHTML='🎓'">
        </div>
        <div class="univ-name">UNIVERSITAS NUSA CENDEKIA</div>
        <div class="univ-address">
            Jl. Hj. Sulaiman No. 44, Indonesia<br>
            info@universitasnusacendekia.com &nbsp;|&nbsp; (021) 1234567<br>
        </div>
    </div>

    <div class="section-title">Pengumuman Hasil Seleksi Ujian Masuk</div>

    <?php if ($user['status_kelulusan'] == 'lulus'): ?>
        <div class="result-banner lulus">
            <div class="result-icon lulus">✓</div>
            <div>
                <div class="result-title lulus">Selamat! Anda dinyatakan lulus</div>
                <div class="result-sub lulus">Terima kasih atas partisipasi Anda dalam mengikuti ujian seleksi masuk</div>
            </div>
        </div>
    <?php else: ?>
        <div class="result-banner gagal">
            <div class="result-icon gagal">✗</div>
            <div>
                <div class="result-title gagal">Mohon maaf, Anda belum berhasil</div>
                <div class="result-sub gagal">Jangan berkecil hati, Anda dapat mencoba lagi di periode berikutnya</div>
            </div>
        </div>
    <?php endif; ?>

    <div class="info-card">
        <div class="info-row">
            <span class="info-label">Nama lengkap</span>
            <span class="info-value"><?php echo htmlspecialchars($user['nama_lengkap']); ?></span>
        </div>
        <div class="info-row">
            <span class="info-label">Email</span>
            <span class="info-value"><?php echo htmlspecialchars($user['email']); ?></span>
        </div>
        <div class="info-row">
            <span class="info-label">Program studi</span>
            <span class="info-value"><?php echo htmlspecialchars($user['nama_prodi']); ?></span>
        </div>
        <div class="info-row">
            <span class="info-label">Nomor test</span>
            <span class="info-value" style="font-size: 15px; color: #185FA5;"><?php echo $user['nomor_test']; ?></span>
        </div>
        <div class="info-row">
            <span class="info-label">Nilai minimum kelulusan</span>
            <span class="info-value"><?php echo $user['nilai_minimum']; ?> / 100</span>
        </div>
        <div class="info-row">
            <span class="info-label">Tanggal ujian</span>
            <span class="info-value">
                <?php if ($user['tanggal_test']): ?>
                    <?php echo date('d F Y, H:i', strtotime($user['tanggal_test'])) . ' WIB'; ?>
                <?php endif; ?>
            </span>
        </div>
        <div class="info-row">
            <span class="info-label">Status kelulusan</span>
            <span class="info-value">
                <?php if ($user['status_kelulusan'] == 'lulus'): ?>
                    <span class="badge badge-lulus">LULUS</span>
                <?php else: ?>
                    <span class="badge badge-gagal">TIDAK LULUS</span>
                <?php endif; ?>
            </span>
        </div>
    </div>

    <?php if ($user['status_kelulusan'] == 'lulus'): ?>
        <div class="notice-card">
            <h4>Informasi penting</h4>
            <ul>
                <li>Simpan dan catat nomor test Anda untuk keperluan administrasi</li>
                <li>Silakan melakukan <strong>daftar ulang</strong> melalui sistem online</li>
                <li>Proses registrasi ulang akan diinformasikan melalui email</li>
                <li>Hubungi bagian akademik untuk informasi lebih lanjut</li>
            </ul>
        </div>
    <?php endif; ?>

    <div class="action-row no-print">
        <?php if ($user['status_kelulusan'] == 'lulus'): ?>
            <a href="daftar_ulang.php" class="btn btn-green">Lakukan daftar ulang</a>
        <?php endif; ?>
        <button onclick="window.print()" class="btn btn-print">Cetak pengumuman</button>
        <a href="dashboard.php" class="btn btn-back">← Kembali ke dashboard</a>
    </div>

    <div class="official-note">
        Dokumen ini adalah bukti resmi kelulusan Anda
    </div>

</div>
</body>
</html>