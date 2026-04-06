<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Input DRH Personel | YONIF 859/RBK</title>
    <?php session_start(); if (!isset($_SESSION['user_id'])) { header('Location: index.php'); exit; } ?>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@400;700&family=Roboto+Mono:wght@300;500&display=swap" rel="stylesheet">
    <style>
        :root {
            --army-dark: #0d0f05;
            --glass: rgba(255, 255, 255, 0.03);
            --glass-border: rgba(255, 255, 255, 0.1);
        }
        body {
            background: radial-gradient(circle at top right, #1e291e, var(--army-dark));
            color: #e2e8f0;
            font-family: 'Roboto Mono', monospace;
            min-height: 100vh;
            padding-top: 6rem;
        }
        .glass-card {
            background: var(--glass);
            backdrop-filter: blur(12px);
            border: 1px solid var(--glass-border);
        }
        .form-container { 
            max-width: 1200px; 
            margin: auto; 
            background: white; 
            padding: 40px; 
            border: 2px solid #000; 
            box-shadow: 0 0 20px rgba(0,0,0,0.3); 
            position: relative;
        }
        .section-header { 
            background: linear-gradient(45deg, #333, #555); 
            color: white; 
            padding: 12px 20px; 
            font-weight: bold; 
            margin-top: 30px; 
            border: 2px solid #000; 
            text-transform: uppercase;
            letter-spacing: 1px;
            font-family: 'Orbitron', sans-serif;
        }
        table { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
        table, th, td { border: 2px solid #000; }
        th { background: linear-gradient(to bottom, #f2f2f2, #e0e0e0); padding: 12px 8px; font-weight: bold; color: #000; }
        td { padding: 10px 8px; vertical-align: middle; color: #333; }
        input[type="text"], input[type="date"], input[type="file"], select, textarea {
            width: 100%; padding: 8px; box-sizing: border-box; border: 2px solid #ccc; font-size: 13px; color: #333;
            transition: all 0.3s;
        }
        input::placeholder, textarea::placeholder { color: #999 !important; }
        input:focus, select:focus, textarea:focus { 
            background-color: #fff9c4; 
            outline: none; 
            border: 2px solid #f39c12; 
            transform: scale(1.02);
        }
        .btn-group { margin-top: 40px; text-align: center; }
        .btn-print { 
            background: linear-gradient(45deg, #2c3e50, #34495e); 
            color: white; 
            padding: 15px 40px; 
            border: none; 
            cursor: pointer; 
            font-weight: bold; 
            font-size: 16px; 
            border-radius: 25px;
            text-transform: uppercase;
            letter-spacing: 2px;
            transition: all 0.3s;
            box-shadow: 0 5px 15px rgba(0,0,0,0.3);
        }
        .btn-print:hover { 
            background: linear-gradient(45deg, #000, #2c3e50); 
            transform: translateY(-3px);
            box-shadow: 0 10px 25px rgba(0,0,0,0.5);
        }
        .photo-upload { 
            border: 3px dashed #666; 
            padding: 20px; 
            text-align: center; 
            margin-bottom: 20px;
            transition: all 0.3s;
            cursor: pointer;
            border-radius: 12px;
            background: rgba(255,255,255,0.05);
        }
        .photo-upload.dragover {
            border-color: #f39c12;
            background: rgba(243, 156, 18, 0.1);
        }
        .photo-upload:hover { 
            border-color: #f39c12; 
            background: #f9f9f9; 
        }
        .back-btn {
            position: fixed;
            top: 90px;
            left: 20px;
            z-index: 100;
        }
        @media (max-width: 768px) {
            .form-container { padding: 20px; margin: 10px; }
            table { font-size: 11px; }
            th, td { padding: 6px 4px; }
        }
    </style>
</head>
<body>
    <!-- Fixed Back Button -->
    <a href="dashboard.php" class="back-btn glass-card px-6 py-3 rounded-2xl font-bold text-yellow-400 hover:text-white transition-all shadow-xl flex items-center gap-3 text-lg">
        <i class="fas fa-arrow-left"></i> DASHBOARD
    </a>

    <div class="form-container">
        <!-- Header row with logos aligned to title level -->
        <div style="display: flex; justify-content: space-between; align-items: flex-end; margin-bottom: 20px; height: auto; padding-bottom: 10px; border-bottom: 2px solid #ddd;">
            <!-- Left Logo -->
            <img src="IMG_2984.PNG" alt="Logo" style="height: 120px; width: auto; flex-shrink: 0;">
            <h2 style="font-family: 'Orbitron', sans-serif; font-size: 30px; color: #2c3e50; margin: 0; white-space: nowrap; line-height: 1; flex-grow: 1; text-align: center;">DAFTAR RIWAYAT HIDUP PERSONEL</h2>
            <!-- Right Profile PNG aligned same level -->
            <img src="channels4_profile-removebg-preview.png" alt="Profile Logo" style="height: 120px; width: auto; flex-shrink: 0;">
        </div>
        <p style="text-align: center; color: #666; margin-top: 10px; font-size: 14px;">
            Input Data Pribadi User: <strong><?php echo htmlspecialchars($_SESSION['username'] ?? 'Guest'); ?></strong>
        </p>

        <form action="preview_drh.php" method="POST" enctype="multipart/form-data">
            
            <div class="section-header">
                <i class="fas fa-user-shield mr-3"></i>I. DATA PRIBADI
            </div>
            <div style="display: flex; flex-wrap: wrap; gap: 20px; margin-bottom: 20px;">
                <div style="flex: 0 0 280px; display: flex; justify-content: center; margin-top: 20px;">
                    <div class="photo-upload" id="photo-upload-zone" style="height: 180px; display: flex; flex-direction: column; justify-content: center; align-items: center; width: 250px;">
                        <i class="fas fa-image fa-2x mb-2" style="color: #666;"></i>
                        <p style="margin: 5px 0; color: #666; font-size: 11px; text-align: center;">Klik atau drag<br>foto 3x4 (max 2MB)</p>
                        <input type="file" name="foto" id="foto_profil" accept="image/*" required style="display: none;">
                        <div id="preview-container" style="display: none; margin-top: 10px; text-align: center;">
<img id="foto-preview" style="width: 165px; height: auto; object-fit: cover; border: 2px solid #ccc; border-radius: 5px; margin-top: 5px;">
                        </div>
                    </div>
                </div>
                <table style="flex: 1; min-width: 600px;">


                    <tr>
                        <td><strong>Nama Lengkap</strong></td>
                        <td><input type="text" name="nama" required placeholder="Masukkan Nama Lengkap Anda"></td>
                        <td><strong>Pangkat</strong></td>
                        <td><input type="text" name="pangkat" required placeholder="Serda"></td>
                    </tr>
                    <tr>
                        <td><strong>Tempat / Tgl Lahir</strong></td>
                        <td><input type="text" name="ttl" required placeholder="JAKARTA, 01 JANUARI 1990"></td>
                        <td><strong>Suku Bangsa</strong></td>
                        <td><input type="text" name="suku" required placeholder="JAWA / SUNDA / BATAK"></td>
                    </tr>
                    <tr>
                        <td><strong>Alamat Tinggal</strong></td>
                        <td><input type="text" name="AlamatTinggal" required placeholder="Alamat Sesuai KTP"></td>
                        <td><strong>NRP</strong></td>
                        <td><input type="text" name="NRP" required placeholder="NRP Anggota"></td>
                    </tr>
                    <tr>
                        <td><strong>Agama</strong></td>
                        <td>
                            <select name="agama" required>
                                <option value="">Pilih Agama</option>
                                <option value="ISLAM">ISLAM</option>
                                <option value="PROTESTAN">PROTESTAN</option>
                                <option value="KATOLIK">KATOLIK</option>
                                <option value="HINDU">HINDU</option>
                                <option value="BUDHA">BUDHA</option>
                                <option value="KHONGHUCU">KHONGHUCU</option>
                            </select>
                        </td>
                        <td><strong>Jenis Kelamin</strong></td>
                        <td>
                            <select name="jk" required>
                                <option value="">Pilih Jenis Kelamin</option>
                                <option value="PRIA">PRIA</option>
                                <option value="WANITA">WANITA</option>
                            </select>
                        </td>
                    </tr>
                </table>
            </div>

            <div class="section-header">
                <i class="fas fa-graduation-cap mr-3"></i>II. PENDIDIKAN UMUM
            </div>
            <table>
                <thead>
                    <tr>
                        <th width="5%">NO</th>
                        <th width="25%">TINGKAT</th>
                        <th>NAMA SEKOLAH / UNIVERSITAS</th>
                        <th width="15%">TAHUN LULUS</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $p_umum = ['SD/MI', 'SMP/MTs', 'SMA/SMK', 'D3 / S1']; 
                    foreach($p_umum as $i => $tingkat): ?>
                    <tr>
                        <td align="center" style="background: #e8f4f8; font-weight: bold;"><?= $i+1 ?></td>
                        <td><input type="text" name="p_umum_tingkat[]" value="<?= $tingkat ?>"></td>
                        <td><input type="text" name="p_umum_nama[]" placeholder="Sekolah Sesuai Data personel"></td>
                        <td><input type="text" name="p_umum_tahun[]" placeholder="2000"></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>

            <div class="section-header">
                <i class="fas fa-medal mr-3"></i>III. PENDIDIKAN MILITER (DIKMA/DIKBANGTI)
            </div>
            <table>
                <thead>
                    <tr>
                        <th width="5%">NO</th>
                        <th>NAMA PENDIDIKAN</th>
                        <th width="15%">TAHUN</th>
                        <th width="25%">KETERANGAN/PRESTASI</th>
                    </tr>
                </thead>
                <tbody>
                    <?php for($i=1; $i<=4; $i++): ?>
                    <tr>
                        <td align="center" style="background: #e8f4f8; font-weight: bold;"><?= $i ?></td>
                        <td><input type="text" name="p_mil_nama[]" placeholder="Dikma Secapa Inf / Dikbangti Kopassus"></td>
                        <td><input type="text" name="p_mil_tahun[]" placeholder="2010"></td>
                        <td><input type="text" name="p_mil_ket[]" placeholder="Lulus / Sanggup / Istimewa"></td>
                    </tr>
                    <?php endfor; ?>
                </tbody>
            </table>

            <div class="section-header">
                <i class="fas fa-briefcase mr-3"></i>IV. RIWAYAT JABATAN / DINAS
            </div>
            <table>
                <thead>
                    <tr>
                        <th width="5%">NO</th>
                        <th width="40%">JABATAN</th>
                        <th width="30%">KESATUAN/LEMBAGA</th>
                        <th width="20%">TAHUN (DARI-SAMPAI)</th>
                    </tr>
                </thead>
                <tbody>
                    <?php for($i=1; $i<=6; $i++): ?>
                    <tr>
                        <td align="center" style="background: #e8f4f8; font-weight: bold;"><?= $i ?></td>
                        <td><input type="text" name="jab_nama[]" placeholder="Komandan Pleton / S-3 / Pembina"></td>
                        <td><input type="text" name="jab_satuan[]" placeholder="Yonif 859 / Mabrigif / Pusdikif"></td>
                        <td><input type="text" name="jab_tahun[]" placeholder="2015-2018"></td>
                    </tr>
                    <?php endfor; ?>
                </tbody>
            </table>

            <div class="section-header">
                <i class="fas fa-award mr-3"></i>V. TANDA JASA / SATYALANCANA YANG DIMILIKI
            </div>
            <table>
                <tr>
                    <td colspan="2">
                        <textarea name="jasa[]" rows="3" placeholder="1. Satya Lencana Kesetiaan VIII Tahun&#10;2. Satya Lencana Kesetiaan XVI Tahun&#10;3. Satya Dharma Nusa&#10;4. Bintang Yudha Dharma Utama..."></textarea>
                    </td>
                </tr>
            </table>

            <div class="btn-group">
                <button type="submit" class="btn-print">
                    <i class="fas fa-file-pdf mr-3"></i>GENERATE PREVIEW & CETAK PDF
                </button>
            </div>
        </form>
    </div>

    <script>
        // Auto-fill nama dari session jika ada
        document.querySelector('input[name="nama"]').value = '<?php echo htmlspecialchars($_SESSION['nama'] ?? ''); ?>';
        
        // Photo upload logic (unchanged)
        const fotoInput = document.getElementById('foto_profil');
        const uploadZone = document.getElementById('photo-upload-zone');
        const previewContainer = document.getElementById('preview-container');
        const previewImg = document.getElementById('foto-preview');
        
        function resizeTo3x4(file, callback) {
            const canvas = document.createElement('canvas');
            const ctx = canvas.getContext('2d');
            const img = new Image();
            
            img.onload = function() {
                const targetWidth = 170;
                const targetHeight = 226;
                const ratio = Math.min(targetWidth / img.width, targetHeight / img.height);
                const newWidth = img.width * ratio;
                const newHeight = img.height * ratio;
                
                canvas.width = targetWidth;
                canvas.height = targetHeight;
                
                const x = (targetWidth - newWidth) / 2;
                const y = (targetHeight - newHeight) / 2;
                ctx.drawImage(img, x, y, newWidth, newHeight);
                
                canvas.toBlob(callback, 'image/jpeg', 0.9);
            };
            img.src = URL.createObjectURL(file);
        }
        
function handleFile(file) {
            if (file.size > 2 * 1024 * 1024) {
                alert('File terlalu besar! Maksimal 2MB');
                return;
            }
            resizeTo3x4(file, function(blob) {
                const url = URL.createObjectURL(blob);
                previewImg.src = url;
                previewContainer.style.display = 'block';
                document.querySelector('#photo-upload-zone i').style.display = 'none';
                document.querySelector('#photo-upload-zone p').style.display = 'none';
                uploadZone.style.border = 'none';
                uploadZone.style.background = 'transparent';
                // Keep original file for server upload
            });
        }
        
        uploadZone.addEventListener('click', () => fotoInput.click());
        fotoInput.addEventListener('change', (e) => {
            if (e.target.files[0]) handleFile(e.target.files[0]);
        });
        
        ['dragenter', 'dragover', 'dragleave', 'drop'].forEach(event => {
            uploadZone.addEventListener(event, (e) => {
                e.preventDefault();
                e.stopPropagation();
            });
        });
        
        uploadZone.addEventListener('dragenter', () => uploadZone.classList.add('dragover'));
        uploadZone.addEventListener('dragleave', () => uploadZone.classList.remove('dragover'));
        uploadZone.addEventListener('drop', (e) => {
            uploadZone.classList.remove('dragover');
            const file = e.dataTransfer.files[0];
            if (file && file.type.startsWith('image/')) {
                fotoInput.files = e.dataTransfer.files;
                handleFile(file);
            }
        });
    </script>

</body>
</html>
