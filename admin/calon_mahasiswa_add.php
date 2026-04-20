<?php
session_start();
require_once '../config/database.php';

if (!isset($_SESSION['admin_id'])) {
    header('Location: login.php');
    exit();
}

$error = '';
$success = '';

$prodi_query = "SELECT * FROM program_studi WHERE status = 'aktif' ORDER BY nama_prodi";
$prodi_result = mysqli_query($conn, $prodi_query);

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username     = mysqli_real_escape_string($conn, $_POST['username']);
    $password     = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $nama_lengkap = mysqli_real_escape_string($conn, $_POST['nama_lengkap']);
    $email        = mysqli_real_escape_string($conn, $_POST['email']);
    $no_telepon   = mysqli_real_escape_string($conn, $_POST['no_telepon']);
    $alamat       = mysqli_real_escape_string($conn, $_POST['alamat']);
    $tanggal_lahir= mysqli_real_escape_string($conn, $_POST['tanggal_lahir']);
    $jenis_kelamin= mysqli_real_escape_string($conn, $_POST['jenis_kelamin']);
    $id_prodi     = mysqli_real_escape_string($conn, $_POST['id_prodi']);

    $check = "SELECT * FROM calon_mahasiswa WHERE username = '$username'";
    if (mysqli_num_rows(mysqli_query($conn, $check)) > 0) {
        $error = 'Username sudah digunakan!';
    } else {
        $query = "INSERT INTO calon_mahasiswa 
                  (username, password, nama_lengkap, email, no_telepon, alamat, tanggal_lahir, jenis_kelamin, id_prodi)
                  VALUES ('$username','$password','$nama_lengkap','$email','$no_telepon','$alamat','$tanggal_lahir','$jenis_kelamin','$id_prodi')";
        if (mysqli_query($conn, $query)) {
            $success = 'Data berhasil ditambahkan!';
        } else {
            $error = 'Gagal menambahkan data: ' . mysqli_error($conn);
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Calon Mahasiswa - Admin</title>
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: system-ui, -apple-system, sans-serif;
            background: #f5f5f4;
            color: #1c1c1a;
            min-height: 100vh;
        }

        .page-wrap { max-width: 680px; margin: 0 auto; padding: 2.5rem 1rem 4rem; }

        /* Header */
        .page-header { text-align: center; margin-bottom: 2rem; }
        .logo-circle {
            width: 52px; height: 52px; border-radius: 50%;
            background: #4f46e5; display: inline-flex;
            align-items: center; justify-content: center; margin-bottom: 12px;
        }
        .logo-circle svg { width: 24px; height: 24px; }
        .page-header h1 { font-size: 19px; font-weight: 600; }
        .page-header p  { font-size: 13px; color: #888780; margin-top: 3px; }

        /* Card */
        .form-card {
            background: #fff; border: 1px solid #e4e4e2;
            border-radius: 14px; padding: 28px;
        }

        /* Section titles */
        .section-title {
            font-size: 11px; font-weight: 600;
            text-transform: uppercase; letter-spacing: .6px;
            color: #888780; margin: 0 0 14px;
            padding-bottom: 10px; border-bottom: 1px solid #f0f0ee;
        }
        .section-title + * { margin-top: 0; }
        .mt-section { margin-top: 22px; }

        /* Grid & form */
        .grid-2 { display: grid; grid-template-columns: 1fr 1fr; gap: 14px; }
        .form-group { margin-bottom: 14px; }
        .form-label { display: block; font-size: 13px; font-weight: 500; color: #4a4a48; margin-bottom: 6px; }

        .form-control {
            width: 100%; border: 1px solid #e4e4e2; border-radius: 8px;
            padding: 9px 13px; font-size: 14px; color: #1c1c1a;
            background: #fff; outline: none;
            transition: border-color .15s, box-shadow .15s;
            font-family: inherit;
        }
        .form-control:focus {
            border-color: #4f46e5;
            box-shadow: 0 0 0 3px rgba(79,70,229,.1);
        }
        textarea.form-control { resize: vertical; min-height: 88px; }
        select.form-control {
            appearance: none;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 24 24' fill='none' stroke='%23888780' stroke-width='2'%3E%3Cpath d='M6 9l6 6 6-6'/%3E%3C/svg%3E");
            background-repeat: no-repeat;
            background-position: right 12px center;
        }

        /* Alerts */
        .alert { border-radius: 9px; padding: 12px 16px; font-size: 13px; margin-bottom: 20px; line-height: 1.6; }
        .alert-danger  { background: #fff1f0; border: 1px solid #fecaca; color: #b91c1c; }
        .alert-success { background: #f0fdf4; border: 1px solid #bbf7d0; color: #15803d; }
        .alert a { color: inherit; font-weight: 500; }

        /* Actions */
        .footer-actions {
            display: flex; justify-content: flex-end; gap: 10px;
            margin-top: 24px; padding-top: 20px;
            border-top: 1px solid #f0f0ee;
        }
        .btn-submit {
            background: #4f46e5; color: #fff; border: none;
            border-radius: 8px; padding: 10px 28px;
            font-size: 14px; font-weight: 500; cursor: pointer;
        }
        .btn-submit:hover { background: #4338ca; }
        .btn-back {
            background: transparent; border: 1px solid #e4e4e2;
            border-radius: 8px; padding: 10px 22px;
            font-size: 14px; color: #888780;
            cursor: pointer; text-decoration: none; display: inline-block;
        }
        .btn-back:hover { background: #f5f5f4; }

        @media (max-width: 480px) { .grid-2 { grid-template-columns: 1fr; } }
    </style>
</head>
<body>

<div class="page-wrap">

    <!-- HEADER -->
    <div class="page-header">
        <div class="logo-circle">
            <svg viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="1.8">
                <path d="M12 2L2 7l10 5 10-5-10-5z"/>
                <path d="M2 17l10 5 10-5"/>
                <path d="M2 12l10 5 10-5"/>
            </svg>
        </div>
        <h1>Universitas Nusa Cendekia</h1>
        <p>Panel Admin — Tambah Calon Mahasiswa</p>
    </div>

    <div class="form-card">

        <?php if ($error): ?>
            <div class="alert alert-danger"><?php echo $error; ?></div>
        <?php endif; ?>

        <?php if ($success): ?>
            <div class="alert alert-success">
                <?php echo $success; ?>
                &nbsp;—&nbsp;<a href="calon_mahasiswa.php">Lihat Daftar Calon Mahasiswa</a>
            </div>
        <?php endif; ?>

        <form method="POST">

            <!-- Akun -->
            <p class="section-title">Akun</p>
            <div class="grid-2">
                <div class="form-group">
                    <label class="form-label">Username</label>
                    <input type="text" name="username" class="form-control" placeholder="Masukkan username" required>
                </div>
                <div class="form-group">
                    <label class="form-label">Password</label>
                    <input type="password" name="password" class="form-control" placeholder="••••••••" required>
                </div>
            </div>

            <!-- Data Pribadi -->
            <p class="section-title mt-section">Data Pribadi</p>
            <div class="form-group">
                <label class="form-label">Nama Lengkap</label>
                <input type="text" name="nama_lengkap" class="form-control" placeholder="Nama sesuai KTP" required>
            </div>

            <div class="grid-2">
                <div class="form-group">
                    <label class="form-label">Email</label>
                    <input type="email" name="email" class="form-control" placeholder="nama@email.com" required>
                </div>
                <div class="form-group">
                    <label class="form-label">No. Telepon</label>
                    <input type="text" name="no_telepon" class="form-control" placeholder="08xx-xxxx-xxxx" required>
                </div>
            </div>

            <div class="form-group">
                <label class="form-label">Alamat</label>
                <textarea name="alamat" class="form-control" placeholder="Alamat lengkap" required></textarea>
            </div>

            <div class="grid-2">
                <div class="form-group">
                    <label class="form-label">Tanggal Lahir</label>
                    <input type="date" name="tanggal_lahir" class="form-control" required>
                </div>
                <div class="form-group">
                    <label class="form-label">Jenis Kelamin</label>
                    <select name="jenis_kelamin" class="form-control" required>
                        <option value="">Pilih</option>
                        <option value="L">Laki-laki</option>
                        <option value="P">Perempuan</option>
                    </select>
                </div>
            </div>

            <!-- Akademik -->
            <p class="section-title mt-section">Akademik</p>
            <div class="form-group">
                <label class="form-label">Program Studi</label>
                <select name="id_prodi" class="form-control" required>
                    <option value="">Pilih Program Studi</option>
                    <?php while ($prodi = mysqli_fetch_assoc($prodi_result)): ?>
                        <option value="<?php echo $prodi['id_prodi']; ?>"><?php echo $prodi['nama_prodi']; ?></option>
                    <?php endwhile; ?>
                </select>
            </div>

            <div class="footer-actions">
                <a href="calon_mahasiswa.php" class="btn-back">Kembali</a>
                <button type="submit" class="btn-submit">Tambah Data</button>
            </div>

        </form>
    </div>
</div>

</body>
</html>