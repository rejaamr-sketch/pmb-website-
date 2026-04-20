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
          WHERE cm.status_test = 'sudah'
          ORDER BY cm.nilai_test DESC, cm.nama_lengkap ASC";
$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hasil Test - Admin</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary: #2563eb;
            --success: #10b981;
            --danger: #ef4444;
            --dark: #1e293b;
            --secondary: #64748b;
            --bg: #f1f5f9;
            --white: #ffffff;
            --shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1);
        }

        body {
            font-family: 'Inter', sans-serif;
            background-color: var(--bg);
            margin: 0;
            color: var(--dark);
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 20px;
        }

        /* Header Section */
        .header {
            background: linear-gradient(135deg, #1e3a8a 0%, #2563eb 100%);
            padding: 50px 30px;
            border-radius: 20px;
            text-align: center;
            margin-bottom: -40px;
            box-shadow: var(--shadow);
        }

        .header h1 {
            color: white;
            margin: 10px 0 5px;
            font-size: 2rem;
            font-weight: 800;
        }

        .header p {
            color: rgba(255, 255, 255, 0.8);
            margin: 0;
        }

        /* Navigation */
        .nav-menu {
            background: var(--white);
            padding: 12px;
            border-radius: 12px;
            display: flex;
            gap: 8px;
            margin: 50px 0 30px;
            box-shadow: var(--shadow);
            overflow-x: auto;
        }

        .nav-menu a {
            text-decoration: none;
            color: var(--secondary);
            padding: 10px 18px;
            border-radius: 8px;
            font-weight: 500;
            font-size: 0.9rem;
            transition: all 0.2s;
        }

        .nav-menu a:hover, .nav-menu a.active {
            background-color: #eff6ff;
            color: var(--primary);
        }

        /* Card Style */
        .card {
            background: var(--white);
            border-radius: 16px;
            box-shadow: var(--shadow);
            overflow: hidden;
            border: 1px solid #e2e8f0;
        }

        .card-header {
            padding: 25px;
            border-bottom: 1px solid #f1f5f9;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .card-title {
            font-size: 1.25rem;
            font-weight: 700;
            margin: 0;
            color: var(--dark);
        }

        /* Table Styling */
        .table-responsive {
            width: 100%;
            overflow-x: auto;
        }

        .table {
            width: 100%;
            border-collapse: collapse;
        }

        .table th {
            background-color: #f8fafc;
            padding: 16px 25px;
            text-align: left;
            font-size: 0.8rem;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            color: var(--secondary);
            border-bottom: 2px solid #f1f5f9;
        }

        .table td {
            padding: 18px 25px;
            border-bottom: 1px solid #f1f5f9;
            font-size: 0.95rem;
        }

        .table tr:hover {
            background-color: #fdfdfd;
        }

        /* Status Badges */
        .badge {
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 0.75rem;
            font-weight: 700;
            display: inline-block;
        }

        .badge-success {
            background-color: #d1fae5;
            color: #065f46;
        }

        .badge-danger {
            background-color: #fee2e2;
            color: #991b1b;
        }

        /* Ranking Circle */
        .rank-circle {
            width: 32px;
            height: 32px;
            background: #f1f5f9;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            font-weight: 700;
            color: var(--primary);
            font-size: 0.85rem;
        }

        .top-3 {
            background: #fef3c7;
            color: #92400e;
        }
    </style>
</head>
<body>

    <div class="container">
        <div class="header">
            <h1>UNIVERSITAS NUSA CENDEKIA</h1>
            <p>Panel Administrasi Hasil Seleksi Mahasiswa Baru</p>
        </div>

        <div class="nav-menu">
            <a href="dashboard.php">Dashboard</a>
            <a href="calon_mahasiswa.php">Calon Mahasiswa</a>
            <a href="soal_test.php">Soal Test</a>
            <a href="hasil_test.php" class="active">Hasil Test</a>
            <a href="daftar_ulang_list.php">Daftar Ulang</a>
            <a href="logout.php" style="margin-left: auto; color: var(--danger);">Logout</a>
        </div>

        <div class="card">
            <div class="card-header">
                <h2 class="card-title">Daftar Hasil Test Calon Mahasiswa</h2>
            </div>

            <div class="table-responsive">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Ranking</th>
                            <th>No. Test</th>
                            <th>Nama Mahasiswa</th>
                            <th>Program Studi</th>
                            <th>Waktu Test</th>
                            <th>Status Kelulusan</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        $no = 1;
                        while ($row = mysqli_fetch_assoc($result)): 
                        ?>
                        <tr>
                            <td>
                                <div class="rank-circle <?php echo ($no <= 3) ? 'top-3' : ''; ?>">
                                    <?php echo $no++; ?>
                                </div>
                            </td>
                            <td><code style="color: var(--primary); font-weight: 600;"><?php echo $row['nomor_test']; ?></code></td>
                            <td>
                                <div style="font-weight: 600;"><?php echo $row['nama_lengkap']; ?></div>
                                <div style="font-size: 0.75rem; color: var(--secondary);">Skor: <?php echo $row['nilai_test']; ?></div>
                            </td>
                            <td><?php echo $row['nama_prodi']; ?></td>
                            <td style="color: var(--secondary); font-size: 0.85rem;">
                                <?php echo date('d M Y', strtotime($row['tanggal_test'])); ?><br>
                                <small><?php echo date('H:i', strtotime($row['tanggal_test'])); ?> WIB</small>
                            </td>
                            <td>
                                <?php if ($row['status_kelulusan'] == 'lulus'): ?>
                                    <span class="badge badge-success">● LULUS</span>
                                <?php else: ?>
                                    <span class="badge badge-danger">● TIDAK LULUS</span>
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