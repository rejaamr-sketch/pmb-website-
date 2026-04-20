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
    mysqli_query($conn, "DELETE FROM soal_test WHERE id_soal = $id");
    $message = '<div class="alert success">Soal berhasil dihapus dari sistem!</div>';
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $pertanyaan = mysqli_real_escape_string($conn, $_POST['pertanyaan']);
    $pilihan_a = mysqli_real_escape_string($conn, $_POST['pilihan_a']);
    $pilihan_b = mysqli_real_escape_string($conn, $_POST['pilihan_b']);
    $pilihan_c = mysqli_real_escape_string($conn, $_POST['pilihan_c']);
    $pilihan_d = mysqli_real_escape_string($conn, $_POST['pilihan_d']);
    $jawaban_benar = mysqli_real_escape_string($conn, $_POST['jawaban_benar']);
    
    if (isset($_POST['id_soal']) && !empty($_POST['id_soal'])) {
        $id = (int)$_POST['id_soal'];
        $query = "UPDATE soal_test SET pertanyaan='$pertanyaan', pilihan_a='$pilihan_a', pilihan_b='$pilihan_b', pilihan_c='$pilihan_c', pilihan_d='$pilihan_d', jawaban_benar='$jawaban_benar' WHERE id_soal=$id";
        $msg = 'updated';
    } else {
        $query = "INSERT INTO soal_test (pertanyaan, pilihan_a, pilihan_b, pilihan_c, pilihan_d, jawaban_benar) VALUES ('$pertanyaan', '$pilihan_a', '$pilihan_b', '$pilihan_c', '$pilihan_d', '$jawaban_benar')";
        $msg = 'added';
    }
    
    if (mysqli_query($conn, $query)) {
        $message = '<div class="alert success">Soal berhasil ' . ($msg == 'added' ? 'ditambahkan' : 'diupdate') . '!</div>';
    }
}

$edit_data = null;
if (isset($_GET['edit'])) {
    $id = (int)$_GET['edit'];
    $edit_result = mysqli_query($conn, "SELECT * FROM soal_test WHERE id_soal = $id");
    $edit_data = mysqli_fetch_assoc($edit_result);
}

$query = "SELECT * FROM soal_test ORDER BY id_soal DESC";
$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Soal Test - Admin</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary: #2563eb;
            --success: #10b981;
            --danger: #ef4444;
            --dark: #1e293b;
            --secondary: #64748b;
            --white: #ffffff;
            --shadow: 0 4px 6px -1px rgb(0 0 0 / 0.1);
        }

        body {
            font-family: 'Inter', sans-serif;
            background-color: #f1f5f9;
            margin: 0;
            color: var(--dark);
        }

        .container { max-width: 1100px; margin: 0 auto; padding: 20px; }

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

        /* Card System */
        .card { background: #fff; border-radius: 16px; box-shadow: var(--shadow); border: 1px solid #e2e8f0; overflow: hidden; margin-bottom: 25px; }
        .card-header { padding: 20px 25px; border-bottom: 1px solid #f1f5f9; background: #fff; }
        .card-title { font-size: 1.25rem; font-weight: 700; color: var(--dark); margin: 0; }
        .card-body { padding: 25px; }

        /* Form Styling */
        .form-group { margin-bottom: 20px; }
        .form-label { display: block; margin-bottom: 8px; font-weight: 600; font-size: 0.9rem; color: var(--secondary); }
        .form-control {
            width: 100%; padding: 12px; border-radius: 10px; border: 1px solid #e2e8f0;
            box-sizing: border-box; font-family: inherit; font-size: 0.95rem; transition: border-color 0.3s;
        }
        .form-control:focus { outline: none; border-color: var(--primary); box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.1); }
        textarea.form-control { min-height: 100px; resize: vertical; }

        .grid-2 { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; }

        /* Buttons */
        .btn {
            padding: 12px 25px; border-radius: 10px; font-weight: 600; cursor: pointer;
            border: none; transition: 0.3s; font-size: 0.9rem; display: inline-block; text-decoration: none;
        }
        .btn-primary { background: var(--primary); color: white; }
        .btn-secondary { background: #f1f5f9; color: var(--secondary); }
        .btn-primary:hover { opacity: 0.9; transform: translateY(-1px); }

        /* Alert */
        .alert { padding: 15px; border-radius: 10px; margin-bottom: 20px; font-weight: 500; font-size: 0.9rem; }
        .alert.success { background: #dcfce7; color: #166534; border-left: 5px solid var(--success); }

        /* Table */
        .table { width: 100%; border-collapse: collapse; }
        .table th { background: #f8fafc; padding: 15px; text-align: left; font-size: 0.75rem; text-transform: uppercase; color: var(--secondary); }
        .table td { padding: 15px; border-bottom: 1px solid #f1f5f9; font-size: 0.9rem; vertical-align: top; }
        
        .badge { padding: 4px 10px; border-radius: 6px; font-size: 0.75rem; font-weight: 600; background: #dcfce7; color: #15803d; }
        .ans-badge { background: #eff6ff; color: var(--primary); padding: 2px 8px; border-radius: 4px; }

        .action-btns a { margin-right: 5px; text-decoration: none; font-size: 0.85rem; font-weight: 600; }
        .edit-link { color: var(--primary); }
        .delete-link { color: var(--danger); }
    </style>
</head>
<body>

    <div class="container">
        <div class="header">
            <h1 style="color:white;">UNIVERSITAS NUSA CENDEKIA</h1>
            <p style="color:white;">Manajemen Bank Soal Ujian Seleksi</p>
        </div>

        <div class="nav-menu">
            <a href="dashboard.php">Dashboard</a>
            <a href="calon_mahasiswa.php">Calon Mahasiswa</a>
            <a href="soal_test.php" class="active">Soal Test</a>
            <a href="hasil_test.php">Hasil Test</a>
            <a href="daftar_ulang_list.php">Daftar Ulang</a>
            <a href="logout.php" style="margin-left: auto; color: var(--danger);">Logout</a>
        </div>

        <div class="card">
            <div class="card-header">
                <h2 class="card-title"><?php echo $edit_data ? '📝 Edit' : '➕ Tambah'; ?> Soal Test</h2>
            </div>
            <div class="card-body">
                <?php echo $message; ?>

                <form method="POST">
                    <?php if ($edit_data): ?>
                        <input type="hidden" name="id_soal" value="<?php echo $edit_data['id_soal']; ?>">
                    <?php endif; ?>
                    
                    <div class="form-group">
                        <label class="form-label">Pertanyaan Soal</label>
                        <textarea name="pertanyaan" class="form-control" placeholder="Tuliskan pertanyaan ujian di sini..." required><?php echo $edit_data['pertanyaan'] ?? ''; ?></textarea>
                    </div>

                    <div class="grid-2">
                        <div class="form-group">
                            <label class="form-label">Pilihan A</label>
                            <input type="text" name="pilihan_a" class="form-control" value="<?php echo $edit_data['pilihan_a'] ?? ''; ?>" required>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Pilihan B</label>
                            <input type="text" name="pilihan_b" class="form-control" value="<?php echo $edit_data['pilihan_b'] ?? ''; ?>" required>
                        </div>
                    </div>

                    <div class="grid-2">
                        <div class="form-group">
                            <label class="form-label">Pilihan C</label>
                            <input type="text" name="pilihan_c" class="form-control" value="<?php echo $edit_data['pilihan_c'] ?? ''; ?>" required>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Pilihan D</label>
                            <input type="text" name="pilihan_d" class="form-control" value="<?php echo $edit_data['pilihan_d'] ?? ''; ?>" required>
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Kunci Jawaban</label>
                        <select name="jawaban_benar" class="form-control" required>
                            <option value="">-- Pilih Jawaban yang Benar --</option>
                            <?php foreach(['A','B','C','D'] as $opt): ?>
                                <option value="<?php echo $opt; ?>" <?php echo ($edit_data['jawaban_benar'] ?? '') == $opt ? 'selected' : ''; ?>>Pilihan <?php echo $opt; ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div style="display: flex; gap: 10px;">
                        <button type="submit" class="btn btn-primary"><?php echo $edit_data ? 'Simpan Perubahan' : 'Terbitkan Soal'; ?></button>
                        <?php if ($edit_data): ?>
                            <a href="soal_test.php" class="btn btn-secondary">Batal Edit</a>
                        <?php endif; ?>
                    </div>
                </form>
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <h2 class="card-title">Daftar Bank Soal</h2>
            </div>
            <div class="table-responsive">
                <table class="table">
                    <thead>
                        <tr>
                            <th width="50">No</th>
                            <th>Pertanyaan</th>
                            <th width="100">Kunci</th>
                            <th width="100">Status</th>
                            <th width="150">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        $no = 1;
                        while ($row = mysqli_fetch_assoc($result)): 
                        ?>
                        <tr>
                            <td><?php echo $no++; ?></td>
                            <td>
                                <div style="line-height: 1.5; color: var(--dark);">
                                    <?php echo (strlen($row['pertanyaan']) > 120) ? substr($row['pertanyaan'], 0, 120).'...' : $row['pertanyaan']; ?>
                                </div>
                            </td>
                            <td><span class="ans-badge"><?php echo $row['jawaban_benar']; ?></span></td>
                            <td><span class="badge">Aktif</span></td>
                            <td>
                                <div class="action-btns">
                                    <a href="?edit=<?php echo $row['id_soal']; ?>" class="edit-link">Edit</a>
                                    <span style="color: #e2e8f0;">|</span>
                                    <a href="?delete=<?php echo $row['id_soal']; ?>" class="delete-link" onclick="return confirm('Hapus soal ini?')">Hapus</a>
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