<?php
session_start();
require_once '../config/database.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

$user_id = $_SESSION['user_id'];

$user_query = "SELECT * FROM calon_mahasiswa WHERE id_calon = $user_id";
$user_result = mysqli_query($conn, $user_query);
$user = mysqli_fetch_assoc($user_result);

if ($user['status_test'] == 'sudah') {
    header('Location: pengumuman.php');
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $total_benar = 0;
    $total_soal = 0;

    $soal_query = "SELECT * FROM soal_test WHERE status = 'aktif' ORDER BY id_soal";
    $soal_result = mysqli_query($conn, $soal_query);

    while ($soal = mysqli_fetch_assoc($soal_result)) {
        $total_soal++;
        $id_soal = $soal['id_soal'];
        $jawaban_user = isset($_POST['jawaban_' . $id_soal]) ? $_POST['jawaban_' . $id_soal] : '';

        $is_correct = ($jawaban_user == $soal['jawaban_benar']) ? 1 : 0;
        if ($is_correct) $total_benar++;

        $insert_jawaban = "INSERT INTO jawaban_test (id_calon, id_soal, jawaban, is_correct) 
                          VALUES ($user_id, $id_soal, '$jawaban_user', $is_correct)";
        mysqli_query($conn, $insert_jawaban);
    }

    $nilai = ($total_soal > 0) ? round(($total_benar / $total_soal) * 100) : 0;
    $status_kelulusan = ($nilai >= $user['nilai_minimum']) ? 'lulus' : 'tidak lulus';
    $tanggal_test = date('Y-m-d H:i:s');

    $update_query = "UPDATE calon_mahasiswa SET 
                     status_test = 'sudah', 
                     nilai_test = $nilai, 
                     status_kelulusan = '$status_kelulusan',
                     tanggal_test = '$tanggal_test'
                     WHERE id_calon = $user_id";

    if (mysqli_query($conn, $update_query)) {
        header('Location: pengumuman.php');
        exit();
    }
}

$soal_query = "SELECT * FROM soal_test WHERE status = 'aktif' ORDER BY RAND()";
$soal_result = mysqli_query($conn, $soal_query);
$jumlah_soal = mysqli_num_rows($soal_result);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ujian Masuk - Universitas Nusantara</title>
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: system-ui, -apple-system, sans-serif;
            background: #f5f5f4;
            color: #1c1c1a;
            min-height: 100vh;
        }

        /* --- Timer --- */
        .timer-pill {
            position: fixed; top: 16px; right: 16px; z-index: 999;
            background: #fff; border: 1px solid #e4e4e2;
            border-radius: 40px; padding: 10px 20px;
            display: flex; align-items: center; gap: 10px;
        }
        .timer-dot {
            width: 8px; height: 8px; border-radius: 50%;
            background: #4f46e5; flex-shrink: 0;
        }
        .timer-dot.warn { background: #e24b4a; }
        .timer-label { font-size: 11px; color: #888780; margin-bottom: 1px; }
        #timer {
            font-size: 18px; font-weight: 600; color: #1c1c1a;
            font-variant-numeric: tabular-nums;
        }
        #timer.warn { color: #e24b4a; }

        /* --- Layout --- */
        .page-wrap { max-width: 720px; margin: 0 auto; padding: 2.5rem 1rem 5rem; }

        /* --- Header --- */
        .page-header { text-align: center; margin-bottom: 2rem; }
        .logo-circle {
            width: 56px; height: 56px; border-radius: 50%;
            background: #4f46e5; display: inline-flex;
            align-items: center; justify-content: center; margin-bottom: 14px;
        }
        .logo-circle svg { width: 26px; height: 26px; }
        .page-header h1 { font-size: 20px; font-weight: 600; }
        .page-header p { font-size: 14px; color: #888780; margin-top: 4px; }

        /* --- Info bar --- */
        .info-bar {
            display: grid; grid-template-columns: repeat(3, 1fr);
            gap: 10px; margin-bottom: 1.5rem;
        }
        .info-card {
            background: #fff; border: 1px solid #e4e4e2;
            border-radius: 10px; padding: 14px 16px; text-align: center;
        }
        .info-card .lbl { font-size: 11px; color: #888780; margin-bottom: 4px; text-transform: uppercase; letter-spacing: .4px; }
        .info-card .val { font-size: 20px; font-weight: 600; color: #1c1c1a; }

        /* --- Alert --- */
        .alert-info {
            background: #eff6ff; border: 1px solid #bfdbfe;
            border-radius: 10px; padding: 14px 18px;
            font-size: 13px; color: #1d4ed8; line-height: 1.8;
            margin-bottom: 1.5rem;
        }

        /* --- Question card --- */
        .q-card {
            background: #fff; border: 1px solid #e4e4e2;
            border-radius: 14px; padding: 22px 24px; margin-bottom: 14px;
        }
        .q-badge {
            display: inline-block; font-size: 11px; color: #888780;
            background: #f5f5f4; border: 1px solid #e4e4e2;
            border-radius: 20px; padding: 3px 11px; margin-bottom: 12px;
        }
        .q-text { font-size: 15px; font-weight: 500; line-height: 1.65; margin-bottom: 16px; }

        .options { display: flex; flex-direction: column; gap: 8px; }
        .opt-label {
            display: flex; align-items: center; gap: 12px;
            border: 1px solid #e4e4e2; border-radius: 9px;
            padding: 11px 15px; cursor: pointer;
            font-size: 14px; color: #1c1c1a;
            transition: background .12s, border-color .12s;
        }
        .opt-label:hover {
            background: #f5f5f4; border-color: #c8c7c0;
        }
        .opt-label input[type=radio] { accent-color: #4f46e5; width: 16px; height: 16px; flex-shrink: 0; }
        .opt-key {
            width: 26px; height: 26px; border-radius: 50%;
            border: 1px solid #e4e4e2;
            display: flex; align-items: center; justify-content: center;
            font-size: 12px; font-weight: 500; color: #888780; flex-shrink: 0;
        }

        /* --- Footer actions --- */
        .footer-actions {
            display: flex; flex-direction: column;
            align-items: center; gap: 12px; margin-top: 2.5rem;
        }
        .btn-submit {
            background: #4f46e5; color: #fff; border: none;
            border-radius: 10px; padding: 14px 52px;
            font-size: 15px; font-weight: 500; cursor: pointer;
        }
        .btn-submit:hover { background: #4338ca; }
        .btn-back {
            background: transparent; border: 1px solid #c8c7c0;
            border-radius: 10px; padding: 10px 28px;
            font-size: 14px; color: #888780; cursor: pointer;
            text-decoration: none; display: inline-block;
        }
        .btn-back:hover { background: #f5f5f4; }
    </style>
</head>
<body>

<!-- TIMER -->
<div class="timer-pill no-print">
    <div class="timer-dot" id="tdot"></div>
    <div>
        <div class="timer-label">Waktu tersisa</div>
        <div id="timer">60:00</div>
    </div>
</div>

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
        <h1>Universitas Nusantara</h1>
        <p>Ujian Seleksi Masuk — Tes Pengetahuan IT</p>
    </div>

    <!-- INFO BAR -->
    <div class="info-bar">
        <div class="info-card">
            <div class="lbl">Durasi</div>
            <div class="val">60 mnt</div>
        </div>
        <div class="info-card">
            <div class="lbl">Jumlah soal</div>
            <div class="val"><?php echo $jumlah_soal; ?></div>
        </div>
        <div class="info-card">
            <div class="lbl">Passing grade</div>
            <div class="val"><?php echo $user['nilai_minimum']; ?></div>
        </div>
    </div>

    <!-- INSTRUKSI -->
    <div class="alert-info">
        Pilih salah satu jawaban yang paling tepat untuk setiap soal. Pastikan semua soal terjawab sebelum submit. Jawaban <strong>tidak dapat diubah</strong> setelah di-submit.
    </div>

    <!-- SOAL -->
    <form method="POST" id="testForm" onsubmit="return confirmSubmit()">
        <?php
        $no = 1;
        mysqli_data_seek($soal_result, 0);
        while ($soal = mysqli_fetch_assoc($soal_result)):
        ?>
        <div class="q-card">
            <div class="q-badge">Soal <?php echo $no; ?> dari <?php echo $jumlah_soal; ?></div>
            <div class="q-text"><?php echo $soal['pertanyaan']; ?></div>
            <div class="options">
                <?php foreach (['A','B','C','D'] as $opt): ?>
                <label class="opt-label">
                    <input type="radio" name="jawaban_<?php echo $soal['id_soal']; ?>" value="<?php echo $opt; ?>" required>
                    <span class="opt-key"><?php echo $opt; ?></span>
                    <?php echo $soal['pilihan_' . strtolower($opt)]; ?>
                </label>
                <?php endforeach; ?>
            </div>
        </div>
        <?php $no++; endwhile; ?>

        <div class="footer-actions">
            <button type="submit" class="btn-submit">Submit Jawaban</button>
            <a href="dashboard.php" class="btn-back">Kembali ke Dashboard</a>
        </div>
    </form>
</div>

<script>
    let timeLeft = 60 * 60;

    function updateTimer() {
        let m = Math.floor(timeLeft / 60);
        let s = timeLeft % 60;
        document.getElementById('timer').textContent =
            String(m).padStart(2,'0') + ':' + String(s).padStart(2,'0');

        if (timeLeft <= 300) {
            document.getElementById('timer').classList.add('warn');
            document.getElementById('tdot').classList.add('warn');
        }
        if (timeLeft <= 0) {
            alert('Waktu habis! Jawaban Anda akan otomatis di-submit.');
            document.getElementById('testForm').submit();
        }
        timeLeft--;
    }

    setInterval(updateTimer, 1000);

    function confirmSubmit() {
        return confirm('Apakah Anda yakin ingin submit jawaban? Pastikan semua soal sudah terjawab!');
    }

    window.addEventListener('beforeunload', function(e) {
        e.preventDefault();
        e.returnValue = '';
    });
</script>
</body>
</html>