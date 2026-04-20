<?php
session_start();
require_once '../config/database.php';

if (!isset($_SESSION['admin_id'])) {
    header('Location: login.php');
    exit();
}

// Statistik
$total_pendaftar = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM calon_mahasiswa"))['total'];
$total_lulus = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM calon_mahasiswa WHERE status_kelulusan = 'lulus'"))['total'];
$total_tidak_lulus = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM calon_mahasiswa WHERE status_kelulusan = 'tidak lulus'"))['total'];
$total_daftar_ulang = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM calon_mahasiswa WHERE status_daftar_ulang = 'sudah'"))['total'];
$total_soal = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM soal_test WHERE status = 'aktif'"))['total'];
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - Universitas Nusa Cendekia</title>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <script src="https://cdn.tailwindcss.com"></script>
    
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <style>
        body { font-family: 'Inter', sans-serif; }
    </style>
</head>
<body class="bg-slate-50 text-slate-800 antialiased">

    <nav class="bg-indigo-700 shadow-md sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16">
                <div class="flex items-center">
                    <img src="../user/University Logo.png" class="h-10 w-auto mr-3 bg-white p-1 rounded" alt="Logo">
                    <span class="font-bold text-white text-lg tracking-wide hidden sm:block">UNIV. NUSA CENDEKIA</span>
                </div>
                <div class="flex items-center space-x-1">
                    <a href="dashboard.php" class="px-3 py-2 rounded-md text-sm font-medium bg-indigo-800 text-white">Dashboard</a>
                    <a href="calon_mahasiswa.php" class="px-3 py-2 rounded-md text-sm font-medium text-indigo-100 hover:bg-indigo-600 hover:text-white transition">Calon Mahasiswa</a>
                    <a href="soal_test.php" class="px-3 py-2 rounded-md text-sm font-medium text-indigo-100 hover:bg-indigo-600 hover:text-white transition">Soal Test</a>
                    <a href="hasil_test.php" class="px-3 py-2 rounded-md text-sm font-medium text-indigo-100 hover:bg-indigo-600 hover:text-white transition">Hasil Test</a>
                    <a href="daftar_ulang_list.php" class="px-3 py-2 rounded-md text-sm font-medium text-indigo-100 hover:bg-indigo-600 hover:text-white transition">Daftar Ulang</a>
                    <a href="logout.php" class="ml-4 px-4 py-2 rounded-md text-sm font-bold bg-rose-500 text-white hover:bg-rose-600 shadow-sm transition"><i class="fa-solid fa-right-from-bracket mr-1"></i> Logout</a>
                </div>
            </div>
        </div>
    </nav>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        
        <div class="mb-8">
            <h1 class="text-3xl font-bold text-slate-800">Selamat Datang, <?php echo htmlspecialchars($_SESSION['admin_nama']); ?>! 👨‍💼</h1>
            <p class="text-slate-500 mt-1">Berikut adalah ringkasan data penerimaan mahasiswa baru saat ini.</p>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-6 mb-10">
            <div class="bg-gradient-to-br from-blue-500 to-indigo-600 rounded-2xl p-6 shadow-lg text-white transform transition hover:-translate-y-1">
                <div class="flex justify-between items-start">
                    <div>
                        <p class="text-blue-100 text-sm font-medium mb-1">Total Pendaftar</p>
                        <h3 class="text-4xl font-bold"><?php echo $total_pendaftar; ?></h3>
                    </div>
                    <div class="bg-white/20 p-3 rounded-lg"><i class="fa-solid fa-users text-2xl"></i></div>
                </div>
            </div>

            <div class="bg-gradient-to-br from-emerald-400 to-emerald-600 rounded-2xl p-6 shadow-lg text-white transform transition hover:-translate-y-1">
                <div class="flex justify-between items-start">
                    <div>
                        <p class="text-emerald-100 text-sm font-medium mb-1">Mahasiswa Lulus</p>
                        <h3 class="text-4xl font-bold"><?php echo $total_lulus; ?></h3>
                    </div>
                    <div class="bg-white/20 p-3 rounded-lg"><i class="fa-solid fa-user-check text-2xl"></i></div>
                </div>
            </div>

            <div class="bg-gradient-to-br from-rose-400 to-rose-600 rounded-2xl p-6 shadow-lg text-white transform transition hover:-translate-y-1">
                <div class="flex justify-between items-start">
                    <div>
                        <p class="text-rose-100 text-sm font-medium mb-1">Tidak Lulus</p>
                        <h3 class="text-4xl font-bold"><?php echo $total_tidak_lulus; ?></h3>
                    </div>
                    <div class="bg-white/20 p-3 rounded-lg"><i class="fa-solid fa-user-xmark text-2xl"></i></div>
                </div>
            </div>

            <div class="bg-gradient-to-br from-amber-400 to-orange-500 rounded-2xl p-6 shadow-lg text-white transform transition hover:-translate-y-1">
                <div class="flex justify-between items-start">
                    <div>
                        <p class="text-amber-100 text-sm font-medium mb-1">Daftar Ulang</p>
                        <h3 class="text-4xl font-bold"><?php echo $total_daftar_ulang; ?></h3>
                    </div>
                    <div class="bg-white/20 p-3 rounded-lg"><i class="fa-solid fa-clipboard-check text-2xl"></i></div>
                </div>
            </div>

            <div class="bg-gradient-to-br from-cyan-400 to-cyan-600 rounded-2xl p-6 shadow-lg text-white transform transition hover:-translate-y-1">
                <div class="flex justify-between items-start">
                    <div>
                        <p class="text-cyan-100 text-sm font-medium mb-1">Soal Aktif</p>
                        <h3 class="text-4xl font-bold"><?php echo $total_soal; ?></h3>
                    </div>
                    <div class="bg-white/20 p-3 rounded-lg"><i class="fa-solid fa-book-open text-2xl"></i></div>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-6 mb-10">
            <h3 class="text-lg font-bold text-slate-800 mb-5 flex items-center"><i class="fa-solid fa-bars-progress text-indigo-600 mr-2"></i> Menu Administrasi Cepat</h3>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                <a href="calon_mahasiswa.php" class="flex items-center justify-center py-3 px-4 border-2 border-indigo-100 text-indigo-700 rounded-xl hover:bg-indigo-50 hover:border-indigo-300 font-medium transition">
                    <i class="fa-solid fa-user-graduate mr-2"></i> Kelola Pendaftar
                </a>
                <a href="soal_test.php" class="flex items-center justify-center py-3 px-4 border-2 border-cyan-100 text-cyan-700 rounded-xl hover:bg-cyan-50 hover:border-cyan-300 font-medium transition">
                    <i class="fa-solid fa-file-pen mr-2"></i> Kelola Soal
                </a>
                <a href="hasil_test.php" class="flex items-center justify-center py-3 px-4 border-2 border-emerald-100 text-emerald-700 rounded-xl hover:bg-emerald-50 hover:border-emerald-300 font-medium transition">
                    <i class="fa-solid fa-square-poll-vertical mr-2"></i> Hasil Test
                </a>
                <a href="daftar_ulang_list.php" class="flex items-center justify-center py-3 px-4 border-2 border-amber-100 text-amber-700 rounded-xl hover:bg-amber-50 hover:border-amber-300 font-medium transition">
                    <i class="fa-solid fa-id-card-clip mr-2"></i> Data Daftar Ulang
                </a>
            </div>
        </div>

        <div class="bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden">
            <div class="p-6 border-b border-slate-100 flex justify-between items-center">
                <h3 class="text-lg font-bold text-slate-800"><i class="fa-solid fa-clock-rotate-left text-indigo-600 mr-2"></i> 5 Pendaftar Terbaru</h3>
                <a href="calon_mahasiswa.php" class="text-sm font-medium text-indigo-600 hover:text-indigo-800">Lihat Semua &rarr;</a>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm text-slate-600">
                    <thead class="bg-slate-50 text-slate-800 uppercase font-semibold text-xs">
                        <tr>
                            <th class="px-6 py-4">No</th>
                            <th class="px-6 py-4">Nama Lengkap</th>
                            <th class="px-6 py-4">Email</th>
                            <th class="px-6 py-4">Program Studi</th>
                            <th class="px-6 py-4">Status Test</th>
                            <th class="px-6 py-4">Waktu Daftar</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        <?php
                        $query_terbaru = "SELECT cm.*, ps.nama_prodi 
                                        FROM calon_mahasiswa cm 
                                        LEFT JOIN program_studi ps ON cm.id_prodi = ps.id_prodi 
                                        ORDER BY cm.created_at DESC 
                                        LIMIT 5";
                        $result_terbaru = mysqli_query($conn, $query_terbaru);
                        $no = 1;
                        
                        if(mysqli_num_rows($result_terbaru) > 0):
                            while ($row = mysqli_fetch_assoc($result_terbaru)):
                        ?>
                        <tr class="hover:bg-slate-50 transition">
                            <td class="px-6 py-4 font-medium text-slate-800"><?php echo $no++; ?></td>
                            <td class="px-6 py-4 font-medium text-slate-800"><?php echo htmlspecialchars($row['nama_lengkap']); ?></td>
                            <td class="px-6 py-4"><?php echo htmlspecialchars($row['email']); ?></td>
                            <td class="px-6 py-4">
                                <span class="bg-slate-100 text-slate-700 py-1 px-3 rounded-full text-xs font-medium">
                                    <?php echo htmlspecialchars($row['nama_prodi']); ?>
                                </span>
                            </td>
                            <td class="px-6 py-4">
                                <?php if ($row['status_test'] == 'sudah'): ?>
                                    <span class="bg-emerald-100 text-emerald-700 py-1 px-3 rounded-full text-xs font-bold flex w-max items-center">
                                        <i class="fa-solid fa-circle-check mr-1"></i> Sudah
                                    </span>
                                <?php else: ?>
                                    <span class="bg-amber-100 text-amber-700 py-1 px-3 rounded-full text-xs font-bold flex w-max items-center">
                                        <i class="fa-solid fa-clock mr-1"></i> Belum
                                    </span>
                                <?php endif; ?>
                            </td>
                            <td class="px-6 py-4 text-slate-500"><?php echo date('d/m/Y H:i', strtotime($row['created_at'])); ?></td>
                        </tr>
                        <?php 
                            endwhile; 
                        else:
                        ?>
                        <tr>
                            <td colspan="6" class="px-6 py-8 text-center text-slate-500">Belum ada data pendaftar.</td>
                        </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

    </div>
</body>
</html>