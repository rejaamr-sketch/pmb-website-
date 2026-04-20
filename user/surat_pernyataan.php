<?php
session_start();
require_once '../config/database.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

$user_id = $_SESSION['user_id'];

$query = "SELECT cm.*, ps.nama_prodi, ps.kode_prodi, ps.fakultas 
          FROM calon_mahasiswa cm 
          LEFT JOIN program_studi ps ON cm.id_prodi = ps.id_prodi 
          WHERE cm.id_calon = $user_id";
$result = mysqli_query($conn, $query);
$user = mysqli_fetch_assoc($result);

if ($user['status_daftar_ulang'] != 'sudah') {
    header('Location: daftar_ulang.php');
    exit();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Surat Pernyataan - Universitas Nusa Cendekia</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Playfair+Display:wght@700&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary: #4f46e5;
            --primary-dark: #3730a3;
            --primary-light: #eef2ff;
            --success: #059669;
            --success-light: #d1fae5;
            --text-main: #111827;
            --text-muted: #6b7280;
            --border: #e5e7eb;
            --bg: #f9fafb;
            --white: #ffffff;
            --shadow-lg: 0 8px 32px rgba(79,70,229,.12);
        }

        * { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: 'Inter', sans-serif;
            background: var(--bg);
            color: var(--text-main);
            min-height: 100vh;
        }

        /* ── TOP BAR ── */
        .topbar {
            background: var(--white);
            border-bottom: 1px solid var(--border);
            padding: 14px 24px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            position: sticky;
            top: 0;
            z-index: 100;
        }
        .topbar-left { display: flex; align-items: center; gap: 12px; }
        .topbar-title { font-weight: 600; font-size: .95rem; }
        .topbar-sub { font-size: .78rem; color: var(--text-muted); }

        .btn {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            padding: 9px 18px;
            border-radius: 8px;
            font-size: .875rem;
            font-weight: 500;
            cursor: pointer;
            border: none;
            text-decoration: none;
            transition: all .18s ease;
        }
        .btn-ghost {
            background: transparent;
            color: var(--text-muted);
            border: 1px solid var(--border);
        }
        .btn-ghost:hover { background: var(--bg); color: var(--text-main); }
        .btn-primary {
            background: var(--primary);
            color: var(--white);
            box-shadow: 0 2px 8px rgba(79,70,229,.25);
        }
        .btn-primary:hover { background: var(--primary-dark); transform: translateY(-1px); }
        .btn-success {
            background: var(--success);
            color: var(--white);
        }
        .btn-success:hover { background: #047857; transform: translateY(-1px); }

        /* ── PAGE ── */
        .page-wrapper {
            max-width: 900px;
            margin: 36px auto;
            padding: 0 20px 60px;
        }

        /* ── DOC CARD ── */
        .doc-card {
            background: var(--white);
            border-radius: 16px;
            box-shadow: var(--shadow-lg);
            overflow: hidden;
        }

        /* ── KOP ── */
        .kop {
            background: linear-gradient(135deg, #312e81 0%, #4f46e5 60%, #7c3aed 100%);
            padding: 40px 48px 36px;
            display: flex;
            align-items: center;
            gap: 28px;
            color: var(--white);
        }
        .kop-logo img { width: 72px; filter: brightness(0) invert(1); opacity: .95; }
        .kop-divider { width: 1px; height: 64px; background: rgba(255,255,255,.3); }
        .kop-info h1 { font-family: 'Playfair Display', serif; font-size: 1.55rem; }
        .kop-info p { font-size: .8rem; opacity: .82; margin-top: 4px; line-height: 1.7; }
        .kop-info .contact { margin-top: 6px; font-size: .75rem; opacity: .7; }

        /* ── DOC BODY ── */
        .doc-body { padding: 48px; }

        /* ── TITLE ── */
        .doc-title-wrap { text-align: center; margin-bottom: 36px; }
        .doc-title-label {
            display: inline-block;
            font-size: .7rem;
            font-weight: 600;
            letter-spacing: 2px;
            text-transform: uppercase;
            color: var(--primary);
            background: var(--primary-light);
            padding: 4px 14px;
            border-radius: 20px;
            margin-bottom: 12px;
        }
        .doc-title { font-size: 1.5rem; font-weight: 700; letter-spacing: .5px; }
        .doc-nomor { font-size: .82rem; color: var(--text-muted); margin-top: 6px; }

        .doc-intro { font-size: .92rem; color: var(--text-muted); margin-bottom: 20px; }

        /* ── IDENTITY ── */
        .identity-card {
            background: var(--bg);
            border: 1px solid var(--border);
            border-radius: 12px;
            padding: 24px 28px;
            margin: 20px 0 28px;
        }
        .identity-row {
            display: grid;
            grid-template-columns: 190px 1fr;
            padding: 9px 0;
            border-bottom: 1px dashed var(--border);
            font-size: .88rem;
        }
        .identity-row:last-child { border-bottom: none; }
        .identity-label { color: var(--text-muted); font-weight: 500; }
        .identity-value { font-weight: 500; }

        /* ── DECLARATIONS ── */
        .decl-heading { font-weight: 600; font-size: .92rem; margin: 28px 0 12px; }
        .decl-list { list-style: none; display: flex; flex-direction: column; gap: 10px; margin-bottom: 24px; }
        .decl-list li {
            display: flex;
            align-items: flex-start;
            gap: 12px;
            font-size: .88rem;
            color: #374151;
            line-height: 1.65;
        }
        .decl-num {
            min-width: 26px;
            height: 26px;
            border-radius: 50%;
            background: var(--primary-light);
            color: var(--primary);
            font-size: .75rem;
            font-weight: 700;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            margin-top: 1px;
        }
        .nim-badge {
            display: inline-block;
            background: var(--primary-light);
            color: var(--primary);
            font-weight: 700;
            font-size: 1rem;
            padding: 2px 10px;
            border-radius: 6px;
        }

        .closing { font-size: .88rem; color: #374151; margin: 20px 0 40px; line-height: 1.8; }

        /* ── SIGNATURES ── */
        .signature-row { display: flex; justify-content: space-between; gap: 24px; margin-top: 20px; }
        .sig-box { text-align: center; flex: 1; }
        .sig-role { font-size: .8rem; color: var(--text-muted); margin-bottom: 6px; }
        .sig-place { font-size: .82rem; color: var(--text-muted); margin-bottom: 4px; }
        .sig-space {
            height: 72px;
            border-bottom: 2px solid var(--border);
            margin: 12px 0;
            position: relative;
        }
        .sig-space::after {
            content: '';
            position: absolute;
            bottom: -1px;
            left: 50%;
            transform: translateX(-50%);
            width: 40px;
            height: 2px;
            background: var(--primary);
            border-radius: 2px;
        }
        .sig-name { font-weight: 700; font-size: .9rem; }
        .sig-id { font-size: .78rem; color: var(--text-muted); margin-top: 3px; }

        /* ── VERIFIED ── */
        .verified-banner {
            margin: 40px 0 0;
            padding: 18px 24px;
            background: var(--success-light);
            border: 1px solid #6ee7b7;
            border-radius: 12px;
            display: flex;
            align-items: center;
            gap: 14px;
        }
        .verified-icon {
            width: 40px;
            height: 40px;
            background: var(--success);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 1.1rem;
            flex-shrink: 0;
        }
        .verified-text strong { display: block; font-size: .9rem; color: #065f46; }
        .verified-text span { font-size: .8rem; color: #047857; }

        /* ── INFO CARD ── */
        .info-card {
            margin-top: 28px;
            background: var(--white);
            border: 1px solid var(--border);
            border-radius: 16px;
            padding: 32px;
            box-shadow: 0 1px 3px rgba(0,0,0,.08);
            text-align: center;
        }
        .info-card-icon { font-size: 2rem; margin-bottom: 12px; }
        .info-card h3 { font-size: 1.05rem; font-weight: 700; margin-bottom: 10px; }
        .info-card p { font-size: .875rem; color: var(--text-muted); line-height: 1.75; }
        .action-row { display: flex; gap: 12px; justify-content: center; margin-top: 20px; flex-wrap: wrap; }

        /* ── PRINT ── */
        @media print {
            .no-print { display: none !important; }
            body { background: white; }
            .topbar { display: none; }
            .page-wrapper { margin: 0; padding: 0; max-width: 100%; }
            .doc-card { box-shadow: none; border-radius: 0; }
            .kop { print-color-adjust: exact; -webkit-print-color-adjust: exact; }
        }

        /* ── RESPONSIVE ── */
        @media (max-width: 620px) {
            .kop { flex-direction: column; text-align: center; padding: 28px 24px; }
            .kop-divider { width: 60px; height: 1px; }
            .doc-body { padding: 28px 20px; }
            .identity-row { grid-template-columns: 1fr; gap: 2px; }
            .signature-row { flex-direction: column; gap: 36px; }
        }
    </style>
</head>
<body>

    <!-- TOP BAR -->
    <div class="topbar no-print">
        <div class="topbar-left">
            <a href="dashboard.php" class="btn btn-ghost">← Kembali</a>
            <div>
                <div class="topbar-title">Surat Pernyataan</div>
                <div class="topbar-sub">Universitas Nusa Cendekia</div>
            </div>
        </div>
        <button onclick="window.print()" class="btn btn-primary">🖨️ Cetak Surat</button>
    </div>

    <div class="page-wrapper">

        <div class="doc-card">

            <!-- KOP SURAT -->
            <div class="kop">
                <div class="kop-logo">
                    <img src="Universitas Logo.png" alt="Logo Universitas Nusa Cendekia" onerror="this.style.display='none';this.parentNode.innerHTML='🎓';">
                </div>
                <div class="kop-divider"></div>
                <div class="kop-info">
                    <h1>UNIVERSITAS NUSA CENDEKIA</h1>
                    <p>Jl. Hj. Sulaiman No. 44, Indonesia</p>
                    <p class="contact">Telp: (021) 1234567 &nbsp;|&nbsp; info@universitasnusacendekia.ac.id &nbsp;|&nbsp; www.universitasnusacendekia.ac.id</p>
                </div>
            </div>

            <!-- BODY -->
            <div class="doc-body">

                <div class="doc-title-wrap">
                    <div class="doc-title-label">Dokumen Resmi</div>
                    <div class="doc-title">SURAT PERNYATAAN</div>
                    <div class="doc-nomor">Nomor: <?php echo $user['nim']; ?>/SP/<?php echo date('Y'); ?></div>
                </div>

                <p class="doc-intro">Yang bertanda tangan di bawah ini:</p>

                <div class="identity-card">
                    <div class="identity-row">
                        <span class="identity-label">Nama Lengkap</span>
                        <span class="identity-value"><strong><?php echo $user['nama_lengkap']; ?></strong></span>
                    </div>
                    <div class="identity-row">
                        <span class="identity-label">Tempat, Tanggal Lahir</span>
                        <span class="identity-value"><?php echo date('d F Y', strtotime($user['tanggal_lahir'])); ?></span>
                    </div>
                    <div class="identity-row">
                        <span class="identity-label">Alamat</span>
                        <span class="identity-value"><?php echo $user['alamat']; ?></span>
                    </div>
                    <div class="identity-row">
                        <span class="identity-label">No. Telepon</span>
                        <span class="identity-value"><?php echo $user['no_telepon']; ?></span>
                    </div>
                    <div class="identity-row">
                        <span class="identity-label">Email</span>
                        <span class="identity-value"><?php echo $user['email']; ?></span>
                    </div>
                </div>

                <p class="decl-heading">Dengan ini menyatakan bahwa:</p>
                <ul class="decl-list">
                    <li><span class="decl-num">1</span><span>Telah diterima sebagai Mahasiswa Baru di <strong>Universitas Nusa Cendekia</strong></span></li>
                    <li><span class="decl-num">2</span><span>Program Studi: <strong><?php echo $user['nama_prodi']; ?></strong></span></li>
                    <li><span class="decl-num">3</span><span>Fakultas: <strong><?php echo $user['fakultas']; ?></strong></span></li>
                    <li><span class="decl-num">4</span><span>Nomor Induk Mahasiswa (NIM): <span class="nim-badge"><?php echo $user['nim']; ?></span></span></li>
                    <li><span class="decl-num">5</span><span>Tahun Akademik: <strong><?php echo date('Y'); ?>/<?php echo date('Y') + 1; ?></strong></span></li>
                </ul>

                <p class="decl-heading">Saya menyatakan bahwa:</p>
                <ul class="decl-list">
                    <li><span class="decl-num">1</span><span>Semua data dan dokumen yang saya berikan adalah benar dan dapat dipertanggungjawabkan</span></li>
                    <li><span class="decl-num">2</span><span>Bersedia mengikuti seluruh peraturan dan tata tertib yang berlaku di Universitas Nusa Cendekia</span></li>
                    <li><span class="decl-num">3</span><span>Bersedia mengikuti proses perkuliahan sesuai dengan ketentuan yang berlaku</span></li>
                    <li><span class="decl-num">4</span><span>Apabila di kemudian hari ditemukan pemalsuan data atau dokumen, saya bersedia menerima sanksi sesuai peraturan yang berlaku</span></li>
                    <li><span class="decl-num">5</span><span>Bersedia membayar biaya pendidikan sesuai dengan ketentuan yang berlaku</span></li>
                </ul>

                <p class="closing">Demikian surat pernyataan ini dibuat dengan sebenarnya untuk dapat dipergunakan sebagaimana mestinya.</p>

                <div class="signature-row">
                    <div class="sig-box">
                        <p class="sig-role">Mengetahui,<br>Kepala Bagian Akademik</p>
                        <div class="sig-space"></div>
                        <p class="sig-name">Dr. H. Ahmad Susanto, M.Kom</p>
                        <p class="sig-id">NIP. 196512251990031001</p>
                    </div>
                    <div class="sig-box">
                        <p class="sig-place">Jakarta, <?php echo date('d F Y'); ?></p>
                        <p class="sig-role">Yang Menyatakan,</p>
                        <div class="sig-space"></div>
                        <p class="sig-name"><?php echo $user['nama_lengkap']; ?></p>
                        <p class="sig-id">NIM. <?php echo $user['nim']; ?></p>
                    </div>
                </div>

                <div class="verified-banner">
                    <div class="verified-icon">✓</div>
                    <div class="verified-text">
                        <strong>Dokumen ini telah diverifikasi secara digital oleh sistem Universitas Nusa Cendekia</strong>
                        <span>Tanggal Daftar Ulang: <?php echo date('d F Y, H:i', strtotime($user['tanggal_daftar_ulang'])); ?> WIB</span>
                    </div>
                </div>

            </div>
        </div>

        <!-- INFO CARD -->
        <div class="info-card no-print">
            <div class="info-card-icon">🎓</div>
            <h3>Informasi Selanjutnya</h3>
            <p>
                Selamat! Anda resmi menjadi mahasiswa Universitas Nusa Cendekia.<br>
                Simpan dan cetak surat pernyataan ini sebagai bukti pendaftaran Anda.<br>
                Informasi jadwal perkuliahan akan dikirimkan melalui email.
            </p>
            <div class="action-row">
                <button onclick="window.print()" class="btn btn-primary">🖨️ Cetak Surat Pernyataan</button>
                <a href="dashboard.php" class="btn btn-success">✓ Selesai — Kembali ke Dashboard</a>
            </div>
        </div>

    </div>
</body>
</html>