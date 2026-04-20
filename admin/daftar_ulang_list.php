<?php
session_start();
require_once '../config/database.php';

if (!isset($_SESSION['admin_id'])) {
    header('Location: login.php');
    exit();
}

$query = "SELECT cm.*, ps.nama_prodi 
          FROM calon_mahasiswa cm 
          LEFT JOIN program_studi ps ON cm.id_prodi = ps.id_prodi 
          WHERE cm.status_daftar_ulang = 'sudah'
          ORDER BY cm.tanggal_daftar_ulang DESC";
$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Ulang - Admin</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary: #2563eb;
            --secondary: #64748b;
            --success: #22c55e;
            --dark: #1e293b;
            --light: #f8fafc;
            --white: #ffffff;
            --shadow: 0 4px 6px -1px rgb(0 0 0 / 0.1), 0 2px 4px -2px rgb(0 0 0 / 0.1);
        }

        body {
            font-family: 'Inter', sans-serif;
            background-color: #f1f5f9;
            margin: 0;
            color: var(--dark);
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 20px;
        }

        /* Header Modern */
        .header {
            background: linear-gradient(135deg, #1e3a8a 0%, #2563eb 100%);
            padding: 40px 30px;
            border-radius: 16px;
            text-align: center;
            margin-bottom: -50px; /* Overlap effect */
            box-shadow: var(--shadow);
        }

        .header h1 {
            margin: 10px 0 5px;
            font-size: 1.8rem;
            letter-spacing: 1px;
            text-transform: uppercase;
        }

        .header p {
            opacity: 0.9;
            font-weight: 300;
        }

        /* Navigation */
        .nav-menu {
            background: var(--white);
            padding: 10px;
            border-radius: 12px;
            display: flex;
            gap: 10px;
            margin: 60px 0 30px;
            box-shadow: var(--shadow);
            overflow-x: auto;
        }

        .nav-menu a {
            text-decoration: none;
            color: var(--secondary);
            padding: 10px 20px;
            border-radius: 8px;
            font-weight: 500;
            transition: all 0.3s;
            white-space: nowrap;
        }

        .nav-menu a:hover, .nav-menu a.active {
            background-color: #eff6ff;
            color: var(--primary);
        }

        /* Card & Table */
        .card {
            background: var(--white);
            border-radius: 16px;
            box-shadow: var(--shadow);
            overflow: hidden;
            border: 1px solid #e2e8f0;
        }

        .card-header {
            background: var(--white);
            padding: 20px 25px;
            border-bottom: 1px solid #e2e8f0;
        }

        .card-title {
            color: var(--dark) !important;
            margin: 0;
            font-size: 1.25rem;
            font-weight: 700;
        }

        .table-responsive {
            overflow-x: auto;
        }

        .table {
            width: 100%;
            border-collapse: collapse;
            text-align: left;
        }

        .table th {
            background-color: #f8fafc;
            padding: 15px 25px;
            color: var(--secondary);
            font-weight: 600;
            font-size: 0.85rem;
            text-transform: uppercase;
        }

        .table td {
            padding: 15px 25px;
            border-bottom: 1px solid #f1f5f9;
            font-size: 0.9rem;
        }

        .table tr:hover {
            background-color: #f8fafc;
        }

        /* Components */
        .btn-view {
            background-color: var(--primary);
            color: white;
            padding: 6px 16px;
            border-radius: 6px;
            text-decoration: none;
            font-size: 0.8rem;
            font-weight: 500;
            transition: opacity 0.3s;
        }

        .btn-view:hover {
            opacity: 0.8;
        }

        .badge-none {
            background-color: #fee2e2;
            color: #ef4444;
            padding: 4px 10px;
            border-radius: 4px;
            font-size: 0.75rem;
        }

        .nim-tag {
            background: #f1f5f9;
            padding: 4px 8px;
            border-radius: 4px;
            font-family: monospace;
            color: var(--primary);
        }
    </style>
</head>
<body>

    <div class="container">
        <div class="header">
            <h1 style="color:white;">UNIVERSITAS NUSA CENDEKIA</h1>
            <p style="color:white;">Sistem Informasi Administrasi Data Mahasiswa</p>
        </div>

        <div class="nav-menu">
            <a href="dashboard.php">Dashboard</a>
            <a href="calon_mahasiswa.php">Calon Mahasiswa</a>
            <a href="soal_test.php">Soal Test</a>
            <a href="hasil_test.php">Hasil Test</a>
            <a href="daftar_ulang_list.php" class="active">Daftar Ulang</a>
            <a href="logout.php" style="margin-left: auto; color: #ef4444;">Logout</a>
        </div>

        <div class="card">
            <div class="card-header">
                <h2 class="card-title">Daftar Mahasiswa Daftar Ulang</h2>
            </div>

            <div class="table-responsive">
                <table class="table">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>NIM</th>
                            <th>Nama Lengkap</th>
                            <th>Program Studi</th>
                            <th>Kontak</th>
                            <th>Waktu Daftar</th>
                            <th>Berkas</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        $no = 1;
                        while ($row = mysqli_fetch_assoc($result)): 
                        ?>
                        <tr>
                            <td><?php echo $no++; ?></td>
                            <td><span class="nim-tag"><?php echo $row['nim']; ?></span></td>
                            <td style="font-weight: 500;"><?php echo $row['nama_lengkap']; ?></td>
                            <td><?php echo $row['nama_prodi']; ?></td>
                            <td>
                                <div style="font-size: 0.8rem; color: var(--secondary);"><?php echo $row['email']; ?></div>
                                <div style="font-size: 0.8rem;"><?php echo $row['no_telepon']; ?></div>
                            </td>
                            <td style="color: var(--secondary);">
                                <?php echo date('d M Y', strtotime($row['tanggal_daftar_ulang'])); ?><br>
                                <small><?php echo date('H:i', strtotime($row['tanggal_daftar_ulang'])); ?> WIB</small>
                            </td>
                            <td>
                                <?php if ($row['foto_ktp']): ?>
                                    <a href="../uploads/ktp/<?php echo $row['foto_ktp']; ?>" target="_blank" class="btn-view">Lihat KTP</a>
                                <?php else: ?>
                                    <span class="badge-none">Tidak ada</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</body>
</html>