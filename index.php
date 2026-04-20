<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pendaftaran Mahasiswa - Universitas Nusa Cendekia</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css" integrity="sha512-2SwdPD6INVrV/lHTZbO2nodKhrnDdJK9/kg2XD1r9uGqPo1cUbujc+IYdlYdEErWNu69gVcYgdxlmVmzTWnetw==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:ital,wght@0,400;0,700;0,900;1,400&family=Cabinet+Grotesk:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>
        :root {
            --navy:   #0a1628;
            --navy2:  #112240;
            --teal:   #0ea5a0;
            --teal2:  #14b8b2;
            --gold:   #f5c842;
            --gold2:  #fad94f;
            --cream:  #fdf6ec;
            --text:   #e8edf5;
            --muted:  #8899b4;
            --border: rgba(255,255,255,.08);
        }

        *, *::before, *::after { margin: 0; padding: 0; box-sizing: border-box; }

        html { scroll-behavior: smooth; }

        body {
            font-family: 'Cabinet Grotesk', sans-serif;
            background: var(--navy);
            color: var(--text);
            min-height: 100vh;
            overflow-x: hidden;
        }

        /* ── BACKGROUND MESH ── */
        body::before {
            content: '';
            position: fixed;
            inset: 0;
            background:
                radial-gradient(ellipse 80% 60% at 10% 0%, rgba(14,165,160,.18) 0%, transparent 60%),
                radial-gradient(ellipse 60% 50% at 90% 100%, rgba(245,200,66,.1) 0%, transparent 55%),
                radial-gradient(ellipse 50% 40% at 50% 50%, rgba(17,34,64,.9) 0%, transparent 100%);
            pointer-events: none;
            z-index: 0;
        }

        /* Floating geometric shapes */
        .bg-shapes {
            position: fixed;
            inset: 0;
            pointer-events: none;
            z-index: 0;
            overflow: hidden;
        }
        .shape {
            position: absolute;
            border-radius: 50%;
            opacity: .04;
        }
        .shape-1 {
            width: 500px; height: 500px;
            background: var(--teal);
            top: -150px; left: -150px;
            animation: drift1 18s ease-in-out infinite;
        }
        .shape-2 {
            width: 300px; height: 300px;
            background: var(--gold);
            bottom: 10%; right: -80px;
            animation: drift2 22s ease-in-out infinite;
        }
        .shape-3 {
            width: 200px; height: 200px;
            background: var(--teal);
            bottom: 30%; left: 10%;
            animation: drift1 14s ease-in-out infinite reverse;
            opacity: .06;
        }
        @keyframes drift1 {
            0%,100% { transform: translate(0,0) scale(1); }
            50%      { transform: translate(40px, 30px) scale(1.05); }
        }
        @keyframes drift2 {
            0%,100% { transform: translate(0,0) scale(1); }
            50%      { transform: translate(-30px,-40px) scale(1.08); }
        }

        /* ── WRAPPER ── */
        .wrapper {
            position: relative;
            z-index: 1;
            max-width: 1000px;
            margin: 0 auto;
            padding: 60px 24px 40px;
        }

        /* ── HEADER ── */
        .header {
            text-align: center;
            margin-bottom: 60px;
            animation: slideDown .7s cubic-bezier(.22,.68,0,1.2) both;
        }
        @keyframes slideDown {
            from { opacity:0; transform: translateY(-30px); }
            to   { opacity:1; transform: none; }
        }

        .header-logo {
            margin-bottom: 24px;
        }
        .header-logo img {
            width: 90px;
            height: 90px;
            object-fit: contain;
            filter: drop-shadow(0 0 20px rgba(14,165,160,.5));
        }

        .uni-name {
            font-family: 'Fraunces', serif;
            font-size: clamp(28px, 5vw, 46px);
            font-weight: 900;
            letter-spacing: -1px;
            color: #fff;
            line-height: 1.1;
        }
        .uni-name span {
            color: var(--teal2);
        }

        .header-meta {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 24px;
            margin-top: 16px;
            flex-wrap: wrap;
        }
        .header-meta a,
        .header-meta span {
            font-size: 13px;
            color: var(--muted);
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 7px;
            transition: color .2s;
        }
        .header-meta a:hover { color: var(--teal2); }
        .header-meta i { font-size: 12px; }

        .divider {
            width: 60px;
            height: 3px;
            background: linear-gradient(90deg, var(--teal), var(--gold));
            border-radius: 2px;
            margin: 22px auto 0;
        }

        /* ── WELCOME BAND ── */
        .welcome-band {
            background: linear-gradient(135deg, rgba(14,165,160,.15), rgba(14,184,178,.08));
            border: 1px solid rgba(14,165,160,.25);
            border-radius: 20px;
            padding: 28px 36px;
            text-align: center;
            margin-bottom: 40px;
            animation: fadeUp .6s .15s both;
        }
        .welcome-band h2 {
            font-family: 'Fraunces', serif;
            font-size: clamp(18px, 3vw, 24px);
            font-weight: 700;
            color: #fff;
        }
        .welcome-band p {
            color: var(--muted);
            font-size: 14px;
            margin-top: 6px;
        }

        @keyframes fadeUp {
            from { opacity:0; transform: translateY(20px); }
            to   { opacity:1; transform: none; }
        }

        /* ── LOGIN CARDS GRID ── */
        .login-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
            margin-bottom: 24px;
            animation: fadeUp .6s .25s both;
        }
        @media (max-width: 640px) { .login-grid { grid-template-columns: 1fr; } }

        .login-card {
            background: var(--navy2);
            border: 1px solid var(--border);
            border-radius: 22px;
            padding: 32px 28px;
            position: relative;
            overflow: hidden;
            transition: transform .25s, box-shadow .25s, border-color .25s;
        }
        .login-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 24px 60px rgba(0,0,0,.4);
        }
        .login-card.mahasiswa:hover { border-color: rgba(14,165,160,.4); }
        .login-card.admin:hover     { border-color: rgba(245,200,66,.4); }

        /* card glow accent */
        .login-card::before {
            content: '';
            position: absolute;
            top: -40px; right: -40px;
            width: 160px; height: 160px;
            border-radius: 50%;
            opacity: .07;
            pointer-events: none;
        }
        .login-card.mahasiswa::before { background: var(--teal); }
        .login-card.admin::before     { background: var(--gold); }

        .card-icon {
            width: 54px; height: 54px;
            border-radius: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 22px;
            margin-bottom: 20px;
        }
        .mahasiswa .card-icon {
            background: rgba(14,165,160,.18);
            color: var(--teal2);
            border: 1px solid rgba(14,165,160,.25);
        }
        .admin .card-icon {
            background: rgba(245,200,66,.15);
            color: var(--gold);
            border: 1px solid rgba(245,200,66,.2);
        }

        .login-card h3 {
            font-size: 18px;
            font-weight: 700;
            color: #fff;
            margin-bottom: 10px;
        }
        .login-card p {
            font-size: 13.5px;
            color: var(--muted);
            line-height: 1.65;
            margin-bottom: 24px;
        }

        /* Buttons */
        .btn-main {
            display: block;
            width: 100%;
            text-align: center;
            padding: 13px 20px;
            border-radius: 12px;
            font-family: 'Cabinet Grotesk', sans-serif;
            font-size: 14px;
            font-weight: 700;
            text-decoration: none;
            transition: all .22s;
            letter-spacing: .2px;
        }
        .btn-teal {
            background: linear-gradient(135deg, var(--teal), var(--teal2));
            color: #fff;
            box-shadow: 0 6px 20px rgba(14,165,160,.3);
        }
        .btn-teal:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 28px rgba(14,165,160,.45);
        }
        .btn-gold {
            background: linear-gradient(135deg, var(--gold), var(--gold2));
            color: var(--navy);
            box-shadow: 0 6px 20px rgba(245,200,66,.25);
        }
        .btn-gold:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 28px rgba(245,200,66,.4);
        }

        .register-link {
            display: block;
            text-align: center;
            margin-top: 14px;
            font-size: 13px;
            color: var(--muted);
            text-decoration: none;
            transition: color .2s;
        }
        .register-link:hover { color: var(--teal2); }
        .register-link i { font-size: 11px; margin-right: 4px; }

        /* ── INFO SECTION ── */
        .info-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
            animation: fadeUp .6s .35s both;
        }
        @media (max-width: 640px) { .info-grid { grid-template-columns: 1fr; } }

        .info-card {
            border-radius: 18px;
            padding: 26px 28px;
            border: 1px solid var(--border);
        }

        .info-card.steps {
            background: linear-gradient(135deg, rgba(253,246,236,.04), rgba(253,246,236,.02));
            border-color: rgba(255,255,255,.07);
        }
        .info-card.warning {
            background: linear-gradient(135deg, rgba(245,200,66,.08), rgba(245,200,66,.03));
            border-color: rgba(245,200,66,.2);
        }

        .info-card h3 {
            font-size: 15px;
            font-weight: 700;
            color: #fff;
            margin-bottom: 18px;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .info-card h3 i {
            font-size: 14px;
        }
        .steps h3 i  { color: var(--teal2); }
        .warning h3 i { color: var(--gold); }

        .step-list {
            list-style: none;
            counter-reset: steps;
        }
        .step-list li {
            counter-increment: steps;
            display: flex;
            align-items: flex-start;
            gap: 12px;
            font-size: 13.5px;
            color: var(--muted);
            margin-bottom: 11px;
            line-height: 1.55;
        }
        .step-list li::before {
            content: counter(steps);
            min-width: 22px;
            height: 22px;
            border-radius: 6px;
            background: rgba(14,165,160,.18);
            border: 1px solid rgba(14,165,160,.25);
            color: var(--teal2);
            font-size: 11px;
            font-weight: 700;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            margin-top: 1px;
        }

        .warning-text {
            font-size: 13.5px;
            color: #c9a730;
            line-height: 1.65;
        }
        .warning-text strong { color: var(--gold); }

        /* ── FOOTER ── */
        .footer {
            text-align: center;
            padding: 36px 0 10px;
            font-size: 13px;
            color: var(--muted);
            animation: fadeUp .6s .45s both;
        }

        /* ── DECORATIVE GRID LINES ── */
        .grid-lines {
            position: fixed;
            inset: 0;
            pointer-events: none;
            z-index: 0;
            background-image:
                linear-gradient(rgba(255,255,255,.015) 1px, transparent 1px),
                linear-gradient(90deg, rgba(255,255,255,.015) 1px, transparent 1px);
            background-size: 80px 80px;
        }
    </style>
</head>
<body>

<div class="bg-shapes">
    <div class="shape shape-1"></div>
    <div class="shape shape-2"></div>
    <div class="shape shape-3"></div>
</div>
<div class="grid-lines"></div>

<div class="wrapper">

    <!-- HEADER -->
    <div class="header">
        <div class="header-logo">
            <img src="user/University Logo.png" alt="Logo Universitas Nusantara">
        </div>

        <h1 class="uni-name">UNIVERSITAS <span>NUSA CENDEKIA</span></h1>

        <div class="header-meta">
            <span><i class="fa-solid fa-location-dot"></i> Jl. Hj. Sulaiman No. 44, Indonesia</span>
            <a href="mailto:universitasnusacendekia@gmail.com">
                <i class="fa-solid fa-envelope"></i> universitasnusacendekia@gmail.com
            </a>
            <span><i class="fa-solid fa-phone"></i> (021) 1234567</span>
        </div>

        <div class="divider"></div>
    </div>

    <!-- WELCOME BAND -->
    <div class="welcome-band">
        <h2>Selamat Datang di Portal Penerimaan Mahasiswa Baru</h2>
        <p>Mulai perjalanan akademik Anda bersama kami — pilih akses sesuai peran Anda di bawah ini.</p>
    </div>

    <!-- LOGIN CARDS -->
    <div class="login-grid">

        <!-- Calon Mahasiswa -->
        <div class="login-card mahasiswa">
            <div class="card-icon"><i class="fa-solid fa-user-graduate"></i></div>
            <h3>Login Calon Mahasiswa</h3>
            <p>Akses untuk calon mahasiswa baru yang ingin mendaftar, mengikuti test, dan melihat hasil seleksi.</p>
            <a href="user/login.php" class="btn-main btn-teal">
                <i class="fa-solid fa-right-to-bracket"></i>&ensp;Masuk sebagai Calon Mahasiswa
            </a>
            <a href="user/register.php" class="register-link">
                <i class="fa-solid fa-user-plus"></i> Belum punya akun? Daftar di sini
            </a>
        </div>

        <!-- Administrator -->
        <div class="login-card admin">
            <div class="card-icon"><i class="fa-brands fa-black-tie"></i></div>
            <h3>Login Administrator</h3>
            <p>Akses khusus untuk admin untuk mengelola data calon mahasiswa, soal test, dan pengumuman.</p>
            <a href="admin/login.php" class="btn-main btn-gold">
                <i class="fa-solid fa-shield-halved"></i>&ensp;Masuk sebagai Admin
            </a>
        </div>

    </div>

    <!-- INFO SECTION -->
    <div class="info-grid">

        <!-- Steps -->
        <div class="info-card steps">
            <h3><i class="fa-solid fa-list-check"></i> Informasi Pendaftaran</h3>
            <ul class="step-list">
                <li>Pastikan Anda telah membuat akun terlebih dahulu</li>
                <li>Lengkapi data diri dengan benar</li>
                <li>Ikuti test online yang telah disediakan</li>
                <li>Lihat pengumuman hasil test</li>
                <li>Lakukan daftar ulang jika dinyatakan lulus</li>
                <li>Dapatkan NIM (Nomor Induk Mahasiswa) Anda</li>
            </ul>
        </div>

        <!-- Warning -->
        <div class="info-card warning">
            <h3><i class="fa-solid fa-triangle-exclamation"></i> Penting!</h3>
            <p class="warning-text">
                Simpan <strong>username</strong> dan <strong>password</strong> Anda dengan baik.<br><br>
                Nomor test akan diberikan setelah Anda login untuk pertama kali. Pastikan data yang dimasukkan akurat dan sesuai dengan dokumen resmi Anda.
            </p>
        </div>

    </div>

    <!-- FOOTER -->
    <div class="footer">
        <p>&copy; 2026 Universitas Nusa Cendekia. All rights reserved.</p>
    </div>

</div>

</body>
</html>