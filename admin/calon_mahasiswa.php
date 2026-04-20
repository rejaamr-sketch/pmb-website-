<?php
session_start();
require_once '../config/database.php';

if (!isset($_SESSION['admin_id'])) {
    header('Location: login.php');
    exit();
}

$message = '';

if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $delete = "DELETE FROM calon_mahasiswa WHERE id_calon = $id";
    if (mysqli_query($conn, $delete)) {
        $message = '<div class="alert success">Data berhasil dihapus dari sistem!</div>';
    }
}

$query = "SELECT cm.*, ps.nama_prodi, ps.kode_prodi 
          FROM calon_mahasiswa cm 
          LEFT JOIN program_studi ps ON cm.id_prodi = ps.id_prodi 
          ORDER BY cm.created_at DESC";
$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Calon Mahasiswa - Admin</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary: #2563eb;
            --success: #10b981;
            --warning: #f59e0b;
            --danger: #ef4444;
            --dark: #1e293b;
            --secondary: #64748b;
            --light: #f8fafc;
            --shadow: 0 4px 6px -1px rgb(0 0 0 / 0.1);
        }

        body {
            font-family: 'Inter', sans-serif;
            background-color: #f1f5f9;
            margin: 0;
            color: var(--dark);
        }

        .container { max-width: 1300px; margin: 0 auto; padding: 20px; }

        /* Header & Nav */
        .header {
            background: linear-gradient(135deg, #1e3a8a 0%, #2563eb 100%);
            padding: 40px 30px; border-radius: 16px; text-align: center;
            margin-bottom: -40px; box-shadow: var(--shadow);
        }
        .nav-menu {
            background: #fff; padding: 10px; border-radius: 12px;
            display: flex; gap: 8px; margin: 50px 0 30px; box-shadow: var(--shadow);
        }
        .nav-menu a {
            text-decoration: none; color: var(--secondary); padding: 10px 18px;
            border-radius: 8px; font-weight: 500; transition: 0.3s;
        }
        .nav-menu a.active, .nav-menu a:hover { background: #eff6ff; color: var(--primary); }

        /* Card & Table */
        .card { background: #fff; border-radius: 16px; box-shadow: var(--shadow); padding: 25px; border: 1px solid #e2e8f0; }
        .card-header { margin-bottom: 25px; border-bottom: 1px solid #f1f5f9; padding-bottom: 15px; }
        .card-title { font-size: 1.4rem; font-weight: 700; color: var(--dark); margin: 0; }

        /* Alert */
        .alert { padding: 15px; border-radius: 8px; margin-bottom: 20px; font-weight: 500; }
        .alert.success { background: #dcfce7; color: #166534; border-left: 5px solid var(--success); }

        /* Custom Button */
        .btn-add {
            background: var(--primary); color: #fff; padding: 12px 20px;
            border-radius: 10px; text-decoration: none; display: inline-block;
            font-weight: 600; margin-bottom: 20px; transition: 0.3s;
        }
        .btn-add:hover { opacity: 0.9; transform: translateY(-1px); }

        .table-responsive { overflow-x: auto; }
        .table { width: 100%; border-collapse: collapse; }
        .table th { background: #f8fafc; padding: 15px; text-align: left; color: var(--secondary); font-size: 0.75rem; text-transform: uppercase; }
        .table td { padding: 15px; border-bottom: 1px solid #f1f5f9; font-size: 0.9rem; }

        /* Status Pills */
        .badge {
            padding: 4px 10px; border-radius: 6px; font-size: 0.75rem; font-weight: 600;
        }
        .badge-success { background: #dcfce7; color: #15803d; }
        .badge-warning { background: #fef3c7; color: #92400e; }
        .badge-danger { background: #fee2e2; color: #b91c1c; }
        .badge-secondary { background: #f1f5f9; color: #475569; }

        /* Action Buttons */
        .action-btns { display: flex; gap: 5px; }
        .btn-icon {
            padding: 6px 12px; border-radius: 6px; text-decoration: none;
            font-size: 0.8rem; font-weight: 500;
        }
        .edit { background: #e0f2fe; color: #0369a1; }
        .delete { background: #fee2e2; color: #b91c1c; }
        
        .nim-text { font-family: 'Courier New', Courier, monospace; font-weight: 700; color: var(--primary); }
    </style>
</head>
<body>

    <div class="container">
        <div class="header">
            <div class="header-logo">
            <h1 style="color:white;">UNIVERSITAS NUSA CENDEKIA</h1>
            <p style="color:white;">Manajemen Data Penerimaan Mahasiswa Baru</p>
        </div>

        <div class="nav-menu">
            <a href="dashboard.php">Dashboard</a>
            <a href="calon_mahasiswa.php" class="active">Calon Mahasiswa</a>
            <a href="soal_test.php">Soal Test</a>
            <a href="hasil_test.php">Hasil Test</a>
            <a href="daftar_ulang_list.php">Daftar Ulang</a>
            <a href="logout.php" style="margin-left: auto; color: var(--danger);">Logout</a>
        </div>

        <div class="card">
            <div class="card-header">
                <h2 class="card-title">Data Seluruh Calon Mahasiswa</h2>
            </div>

            <?php echo $message; ?>

            <a href="calon_mahasiswa_add.php" class="btn-add">+ Tambah Data Baru</a>

            <div class="table-responsive">
                <table class="table">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>No. Test</th>
                            <th>Nama & Email</th>
                            <th>Program Studi</th>
                            <th>Status Test</th>
                            <th>Lulus?</th>
                            <th>Daftar Ulang</th>
                            <th>NIM</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        $no = 1;
                        while ($row = mysqli_fetch_assoc($result)): 
                        ?>
                        <tr>
                            <td><?php echo $no++; ?></td>
                            <td><strong style="color:var(--secondary)"><?php echo $row['nomor_test']; ?></strong></td>
                            <td>
                                <div style="font-weight: 600;"><?php echo $row['nama_lengkap']; ?></div>
                                <div style="font-size: 0.75rem; color: var(--secondary);"><?php echo $row['email']; ?></div>
                            </td>
                            <td><?php echo $row['nama_prodi']; ?></td>
                            <td>
                                <?php if ($row['status_test'] == 'sudah'): ?>
                                    <span class="badge badge-success">Selesai</span>
                                <?php else: ?>
                                    <span class="badge badge-warning">Proses</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <?php if ($row['status_kelulusan'] == 'lulus'): ?>
                                    <span class="badge badge-success">Lulus</span>
                                <?php elseif ($row['status_kelulusan'] == 'tidak lulus'): ?>
                                    <span class="badge badge-danger">Gagal</span>
                                <?php else: ?>
                                    <span class="badge badge-secondary">Menunggu</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <?php if ($row['status_daftar_ulang'] == 'sudah'): ?>
                                    <span class="badge badge-success">Sudah</span>
                                <?php else: ?>
                                    <span class="badge badge-secondary">Belum</span>
                                <?php endif; ?>
                            </td>
                            <td><span class="nim-text"><?php echo $row['nim'] ?? '-'; ?></span></td>
                            <td>
                                <div class="action-btns">
                                    <a href="calon_mahasiswa_edit.php?id=<?php echo $row['id_calon']; ?>" class="btn-icon edit">Edit</a>
                                    <a href="?delete=<?php echo $row['id_calon']; ?>" class="btn-icon delete" onclick="return confirm('Hapus data ini?')">Hapus</a>
                                </div>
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