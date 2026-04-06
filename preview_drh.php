<?php
require_once 'config.php';
requireLogin();

$user_id = $_SESSION['user_id'];

// Handle form
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $errors = [];
    $upload_success = false;
    $form_data = [];

    // Photo upload - now original file
    if (isset($_FILES['foto']) && $_FILES['foto']['error'] === UPLOAD_ERR_OK) {
        $file = $_FILES['foto'];
        $upload_dir = 'uploads/';
        $file_extension = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        $allowed = ['jpg', 'jpeg', 'png'];
        
        if (in_array($file_extension, $allowed) && $file['size'] <= 2*1024*1024) {
            if (extension_loaded('gd')) {
                // Server-side resize to 3x4 if GD available
                $img = imagecreatefromstring(file_get_contents($file['tmp_name']));
                if ($img) {
                    $target_w = 170;
                    $target_h = 226;
                    $src_w = imagesx($img);
                    $src_h = imagesy($img);
                    $ratio = min($target_w / $src_w, $target_h / $src_h);
                    $new_w = $src_w * $ratio;
                    $new_h = $src_h * $ratio;
                    
                    $canvas = imagecreatetruecolor($target_w, $target_h);
                    $bg = imagecolorallocate($canvas, 255, 255, 255);
                    imagefill($canvas, 0, 0, $bg);
                    imagecopyresampled($canvas, $img, ($target_w-$new_w)/2, ($target_h-$new_h)/2, 0, 0, $new_w, $new_h, $src_w, $src_h);
                    
                    $new_filename = $upload_dir . time() . '_' . $user_id . '.jpg';
                    imagejpeg($canvas, $new_filename, 90);
                    imagedestroy($img);
                    imagedestroy($canvas);
                    $foto_path = $new_filename;
                } else {
                    $foto_path = null;
                    $errors[] = 'GD error: Cannot process image';
                }
            } else {
                // Fallback: upload original if no GD
                $new_filename = $upload_dir . time() . '_' . $user_id . '.' . $file_extension;
                move_uploaded_file($file['tmp_name'], $new_filename);
                $foto_path = $new_filename;
            }
        } else {
            $errors[] = 'Foto harus JPG/PNG <2MB';
        }
    } else {
        $errors[] = 'Upload foto wajib. Error code: ' . ($_FILES['foto']['error'] ?? 'NO FILE') . ' | Size: ' . ($_FILES['foto']['size'] ?? 0);
    }

    // Form data
    $form_data = [
        'nama' => $_POST['nama'] ?? '',
        'pangkat' => $_POST['pangkat'] ?? '',
        'ttl' => $_POST['ttl'] ?? '',
        'suku' => $_POST['suku'] ?? '',
        'AlamatTinggal' => $_POST['AlamatTinggal'] ?? '',
        'NRP' => $_POST['NRP'] ?? '',
        'agama' => $_POST['agama'] ?? '',
        'jk' => $_POST['jk'] ?? '',
        'p_umum_tingkat' => $_POST['p_umum_tingkat'] ?? [],
        'p_umum_nama' => $_POST['p_umum_nama'] ?? [],
        'p_umum_tahun' => $_POST['p_umum_tahun'] ?? [],
        'p_mil_nama' => $_POST['p_mil_nama'] ?? [],
        'p_mil_tahun' => $_POST['p_mil_tahun'] ?? [],
        'p_mil_ket' => $_POST['p_mil_ket'] ?? [],
        'jab_nama' => $_POST['jab_nama'] ?? [],
        'jab_satuan' => $_POST['jab_satuan'] ?? [],
        'jab_tahun' => $_POST['jab_tahun'] ?? [],
        'jasa' => $_POST['jasa'] ?? []
    ];

    if (empty($errors)) {
        try {
            $stmt = $pdo->prepare('INSERT INTO drh (user_id, foto_path, data) VALUES (?, ?, ?)');
            $stmt->execute([$user_id, $foto_path, json_encode($form_data)]);
        } catch (Exception $e) {
            $errors[] = 'DB error: ' . $e->getMessage();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Preview DRH Personel | YONIF 859</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@400;700&family=Roboto+Mono:wght@300;500&display=swap" rel="stylesheet">
    <style>
        @media print { body {-webkit-print-color-adjust:exact;} .no-print{display:none;} }
        body { font-family: 'Roboto Mono', monospace; background: #f8f9fa; color: #333; }
        .preview-container { max-width: 1200px; margin: 10px auto; background: white; padding: 20px; border: 1px solid #ccc; box-shadow: 0 0 10px rgba(0,0,0,0.1); }
        .section-header { background: linear-gradient(45deg, #333, #555); color: white; padding: 8px 12px; margin: 15px 0 10px 0; border: 1px solid #000; text-transform: uppercase; font-family: 'Orbitron', sans-serif; letter-spacing: 0.5px; font-size: 13px; }
        @page { size: A4 portrait; margin: 0.5cm; }
@media print {
            body { -webkit-print-color-adjust: exact !important; print-color-adjust: exact !important; font-family: 'Roboto Mono', monospace !important; margin: 0; padding: 0; font-size: 11px !important; line-height: 1.1 !important; }
            .preview-container { max-width: 19.5cm !important; padding: 0.5cm 0.3cm !important; margin: 0 !important; box-shadow: none !important; border: none !important; height: 27cm !important; page-break-inside: avoid; }
            .no-print { display: none !important; }
            table { width: 100% !important; margin-bottom: 6px !important; border-collapse: collapse !important; table-layout: fixed !important; font-size: 11px !important; }
            th, td { border: 2px solid #000 !important; padding: 4px 3px !important; vertical-align: top !important; height: 18px !important; }
            th { background: #d0d0d0 !important; font-weight: bold !important; font-size: 10px !important; padding: 3px 2px !important; text-align: center !important; }
            td { font-size: 11px !important; }
            .section-header { margin: 4px 0 3px 0 !important; padding: 4px 6px !important; font-size: 12px !important; border: 2px solid #000 !important; font-weight: bold !important; }
            .long-box { height: 55px !important; white-space: pre-line !important; }
            img { max-width: none !important; max-height: none !important; }
            td[style*="background"] { background: #e0f0ff !important; font-weight: bold !important; text-align: center !important; }
        }
        table { width: 100%; border-collapse: collapse; margin-bottom: 8px; border: 2px solid #000; table-layout: fixed; font-family: 'Roboto Mono', monospace; }
        th, td { border: 2px solid #000; padding: 5px 3px; vertical-align: top; }
        th { background: linear-gradient(to bottom, #e0e0e0, #d0d0d0); font-weight: bold; font-size: 11px; text-align: center; }
        td.no-bg { background: white !important; }
        .long-box { height: 60px; white-space: pre-line; font-size: 10px; }
        .photo-preview { border: 2px solid #ccc; border-radius: 5px; }
        .btn-print { background: linear-gradient(45deg, #2c3e50, #34495e); color: white; padding: 15px 30px; border: none; font-weight: bold; border-radius: 25px; text-decoration: none; display: inline-block; margin: 10px; }
        .btn-print:hover { background: linear-gradient(45deg, #000, #2c3e50); transform: translateY(-2px); }
        .error, .success { padding: 15px; margin: 20px 0; border-radius: 8px; font-weight: bold; }
        .error { color: #721c24; background: #f8d7da; border: 1px solid #f5c6cb; }
        .success { color: #155724; background: #d4edda; border: 1px solid #c3e6cb; }
    </style>
</head>
<body>
    <div class="preview-container">
        <div style="display: flex; justify-content: space-between; align-items: flex-end; margin-bottom: 20px; border-bottom: 2px solid #ddd; padding-bottom: 10px;">
            <img src="IMG_2984.PNG" alt="Logo" style="height: 120px;">
            <h1 style="font-family: 'Orbitron', sans-serif; font-size: 30px; color: #2c3e50; margin: 0; text-align: center;">DAFTAR RIWAYAT HIDUP PERSONEL</h1>
            <img src="channels4_profile-removebg-preview.png" alt="Profile" style="height: 120px;">
        </div>
        

        <?php if ($errors): ?><div class="error">Error: <ul><?php foreach($errors as $e): ?><li><?= htmlspecialchars($e) ?></li><?php endforeach; ?></ul></div><?php endif; ?>

        <?php if (empty($errors)): ?>
            <div style="display: flex; gap: 20px; margin-bottom: 30px;">
                <div style="flex: 0 0 280px; display: flex; justify-content: center; margin-top: 40px;">
                    <?php if (isset($foto_path)): ?>
                        <img src="<?= htmlspecialchars($foto_path) ?>" class="photo-preview" alt="Foto 3x4" style="width: 170px; height: 226px; object-fit: cover; border: 2px solid #000;">
                    <?php endif; ?>
                </div>
                <table style="flex: 1; min-width: 600px; table-layout: fixed;">
                    <tr><td style="width: 20%;"><strong>Nama Lengkap</strong></td><td style="width: 30%;"><?= htmlspecialchars($form_data['nama']) ?></td><td style="width: 15%;"><strong>Pangkat</strong></td><td style="width: 35%;"><?= htmlspecialchars($form_data['pangkat']) ?></td></tr>
                    <tr><td style="width: 20%;"><strong>Tempat/Tgl Lahir</strong></td><td style="width: 30%;"><?= htmlspecialchars($form_data['ttl']) ?></td><td style="width: 15%;"><strong>Suku Bangsa</strong></td><td style="width: 35%;"><?= htmlspecialchars($form_data['suku']) ?></td></tr>
                    <tr><td style="width: 20%;"><strong>Alamat Tinggal</strong></td><td style="width: 30%;"><?= htmlspecialchars($form_data['AlamatTinggal']) ?></td><td style="width: 15%;"><strong>NRP</strong></td><td style="width: 35%;"><?= htmlspecialchars($form_data['NRP']) ?></td></tr>
                    <tr><td style="width: 20%;"><strong>Agama</strong></td><td style="width: 30%;"><?= htmlspecialchars($form_data['agama']) ?></td><td style="width: 15%;"><strong>Jenis Kelamin</strong></td><td style="width: 35%;"><?= htmlspecialchars($form_data['jk']) ?></td></tr>
                </table>
            </div>

            <div class="section-header"><i class="fas fa-graduation-cap mr-3"></i>II. PENDIDIKAN UMUM</div>
            <table>
                <thead>
                    <tr><th width="5%">NO</th><th width="25%">TINGKAT</th><th width="55%">NAMA SEKOLAH / UNIVERSITAS</th><th width="15%">TAHUN LULUS</th></tr>
                </thead>
                <tbody>
                <?php 
                $pum = $form_data['p_umum_tingkat'] ?? [];
                for($i=0; $i<4; $i++): ?>
                    <tr><td align="center"><?= $i+1 ?></td><td><?= htmlspecialchars($pum[$i] ?? '') ?></td><td><?= htmlspecialchars($form_data['p_umum_nama'][$i] ?? '') ?></td><td align="center"><?= htmlspecialchars($form_data['p_umum_tahun'][$i] ?? '') ?></td></tr>
                <?php endfor; ?>
                </tbody>
            </table>

            <div class="section-header"><i class="fas fa-medal mr-3"></i>III. PENDIDIKAN MILITER (DIKMA/DIKBANGTI)</div>
            <table>
                <thead><tr><th width="5%">NO</th><th width="50%">NAMA PENDIDIKAN</th><th width="15%">TAHUN</th><th width="30%">KETERANGAN/PRESTASI</th></tr></thead>
                <?php for($i=0; $i<4; $i++): ?>
                    <tr><td align="center" style="background: #e8f4f8; font-weight: bold;"><?= $i+1 ?></td><td><?= htmlspecialchars($form_data['p_mil_nama'][$i] ?? '') ?></td><td><?= htmlspecialchars($form_data['p_mil_tahun'][$i] ?? '') ?></td><td><?= htmlspecialchars($form_data['p_mil_ket'][$i] ?? '') ?></td></tr>
                <?php endfor; ?>
            </table>

            <div class="section-header"><i class="fas fa-briefcase mr-3"></i>IV. RIWAYAT JABATAN / DINAS</div>
            <table>
                <thead><tr><th width="5%">NO</th><th width="40%">JABATAN</th><th width="30%">KESATUAN/LEMBAGA</th><th width="25%">TAHUN (DARI-SAMPAI)</th></tr></thead>
                <?php for($i=0; $i<6; $i++): ?>
                    <tr><td align="center" style="background: #e8f4f8; font-weight: bold;"><?= $i+1 ?></td><td><?= htmlspecialchars($form_data['jab_nama'][$i] ?? '') ?></td><td><?= htmlspecialchars($form_data['jab_satuan'][$i] ?? '') ?></td><td><?= htmlspecialchars($form_data['jab_tahun'][$i] ?? '') ?></td></tr>
                <?php endfor; ?>
            </table>

            <div class="section-header"><i class="fas fa-award mr-3"></i>V. TANDA JASA / SATYALANCANA YANG DIMILIKI</div>
            <table>
                <thead><tr><th width="5%">NO</th><th width="95%">TANDA JASA / SATYALANCANA YANG DIMILIKI</th></tr></thead>
                <tr>
                    <td colspan="2" class="long-box"><?= nl2br(htmlspecialchars($form_data['jasa'][0] ?? '')) ?></td>
                </tr>
            </table>

            <div style="text-align: center; margin-top: 50px;">
                <a href="#" onclick="window.print()" class="btn-print no-print"><i class="fas fa-print mr-3"></i>CETAK PDF</a>
                <a href="rh.php" class="btn-print no-print">Input Baru</a>
                <a href="dashboard.php" class="btn-print no-print">Dashboard</a>
            </div>
        <?php else: ?>
            <a href="rh.php" class="btn-print">← Coba Lagi</a>
        <?php endif; ?>
    </div>
</body>
</html>
