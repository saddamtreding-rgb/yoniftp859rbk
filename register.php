<?php
require_once 'config.php';

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = trim($_POST['nama'] ?? '');
    $nrp = trim($_POST['nrp'] ?? '');
    $pangkat = trim($_POST['pangkat'] ?? '');
    $jabatan = trim($_POST['jabatan'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm = $_POST['confirm'] ?? '';

    if (empty($nama) || empty($nrp) || empty($pangkat) || empty($jabatan) || empty($password)) {
        $error = 'Semua field wajib diisi!';
    } elseif ($password !== $confirm) {
        $error = 'Konfirmasi kata sandi tidak cocok!';
    } elseif (strlen($password) < 6) {
        $error = 'Kata sandi minimal 6 karakter!';
    } else {
        try {
            $stmt = $pdo->prepare('SELECT id FROM users WHERE username = ?');
            $stmt->execute([$nrp]);
            if ($stmt->fetch()) {
                $error = 'NRP sudah terdaftar!';
            } else {
                $hashed_password = password_hash($password, PASSWORD_DEFAULT);
                $stmt = $pdo->prepare('INSERT INTO users (username, email, nama, pangkat, jabatan, password, plain_password) VALUES (?, ?, ?, ?, ?, ?, ?)');
                $stmt->execute([$nrp, $nama.'@yonif859.rbk', $nama, $pangkat, $jabatan, $hashed_password, $password]);
                $user_id = $pdo->lastInsertId();

                // Handle photo upload after successful insert
                $foto_profil = null;
                if (isset($_FILES['foto_profil']) && $_FILES['foto_profil']['error'] === 0) {
                    $foto_dir = 'uploads/';
                    if (!is_dir($foto_dir)) mkdir($foto_dir, 0777, true);
                    $foto_name = $nrp . '_' . time() . '.' . pathinfo($_FILES['foto_profil']['name'], PATHINFO_EXTENSION);
                    $foto_path = $foto_dir . $foto_name;
                    if (move_uploaded_file($_FILES['foto_profil']['tmp_name'], $foto_path)) {
                        $foto_profil = $foto_path;
                        $update_stmt = $pdo->prepare('UPDATE users SET foto_profil = ? WHERE id = ?');
                        $update_stmt->execute([$foto_profil, $user_id]);
                    }
                }
                $success = 'Data berhasil dikirim! Akan diverifikasi admin.';
            }

        } catch (PDOException $e) {
            $error = 'Error: ' . $e->getMessage();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registrasi Personel - Profile Integrated</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="style.css">
    <style>
        body { background-color: #0f1108; color: #e2e8f0; }
        .input-field {
            background: rgba(20, 23, 12, 0.8);
            border: 1px solid #3f4a1d;
            transition: all 0.3s;
        }
        .input-field:focus {
            border-color: #fbbf24;
            box-shadow: 0 0 8px rgba(251, 191, 36, 0.2);
            outline: none;
        }
        .profile-frame {
            width: 150px;
            height: 180px;
            border: 3px solid #3f4a1d;
            position: relative;
            overflow: hidden;
            background: #1a1d0f;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .profile-frame img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: none;
        }
        .tni-logo { height: 2.5rem; width: auto; }
    </style>
</head>
<body class="min-h-screen flex items-center justify-center p-4">
    <div class="w-full max-w-4xl bg-[#161a0d] rounded-xl border border-[#2d3515] shadow-2xl overflow-hidden">
        <div class="bg-[#242b14] px-8 py-6 border-b border-[#3f4a1d] flex justify-between items-center">
            <h2 class="font-black tracking-tighter text-yellow-500 text-xl uppercase italic">Formulir Pendaftaran Personel</h2>
            <img src="IMG_2984.PNG" alt="Logo Yonif TP 859/RBK" class="tni-logo">
        </div>

        <?php if ($error): ?>
            <div class="mx-8 mt-6 p-6 bg-red-900/20 border border-red-900/50 rounded-xl">
                <i class="fas fa-exclamation-triangle text-red-400 text-xl mr-3 float-left"></i>
                <strong class="text-red-200"><?= htmlspecialchars($error) ?></strong>
            </div>
        <?php endif; ?>
        <?php if ($success): ?>
            <div class="mx-8 mt-6 p-8 bg-green-900/20 border border-green-900/50 rounded-xl text-center">
                <div class="text-5xl mb-4">✅</div>
                <h3 class="text-2xl font-black text-green-200 mb-4 uppercase tracking-wide">Berhasil Terkirim!</h3>
                <p class="text-lg text-green-300 mb-8"><?= htmlspecialchars($success) ?></p>
                <a href="login.php" class="bg-green-600 hover:bg-green-500 text-white font-black py-3 px-8 rounded-xl uppercase tracking-wider inline-block transition-colors">
                    Login
                </a>
            </div>
        <?php else: ?>
            <form method="POST" enctype="multipart/form-data" class="p-8">
                <div class="flex flex-col lg:flex-row gap-10">
                    <div class="flex flex-col items-center space-y-6 flex-shrink-0">
                        <div class="profile-frame shadow-2xl" id="imagePreview">
                            <i class="fas fa-user-tie text-6xl text-[#3f4a1d]" id="placeholderIcon"></i>
                            <img src="" alt="Preview" id="previewImg">
                        </div>
    <label class="cursor-pointer bg-[#3f4a1d] hover:bg-yellow-600 text-white text-xs font-bold py-3 px-6 rounded-lg uppercase tracking-wider transition-all shadow-md hover:shadow-lg">
                            Pilih Foto Seragam (Opsional)
                            <input type="file" name="foto_profil" class="hidden" id="fileInput" accept="image/*" onchange="previewFile()">
                        </label>
                        <p class="text-[11px] text-gray-500 text-center uppercase tracking-widest leading-tight">Format: JPG/PNG (Opsional)<br>Max: 2MB</p>
                    </div>

                    <div class="flex-1 grid grid-cols-1 lg:grid-cols-2 gap-5">
                        <div class="space-y-2">
    <label class="text-[11px] font-bold text-yellow-500 uppercase tracking-wider">Nama Lengkap <span id="autoFillStatus" class="text-green-400 hidden">(Auto Terisi!)</span></label>
                            <input type="text" name="nama" id="namaInput" value="<?= htmlspecialchars($_POST['nama'] ?? '') ?>" required class="input-field w-full px-5 py-3 rounded-lg text-base placeholder-gray-400" placeholder="Sesuai Ijazah/RH (Auto-fill dari Nominatif)">
                        </div>
                        <div class="space-y-2">
                            <label class="text-[11px] font-bold text-yellow-500 uppercase tracking-wider">NRP</label>
                            <input type="text" name="nrp" value="<?= htmlspecialchars($_POST['nrp'] ?? '') ?>" required class="input-field w-full px-5 py-3 rounded-lg text-base font-mono tracking-wider placeholder-gray-400" placeholder="Contoh: 1109XXXX">
                        </div>
                        <div class="space-y-2">
    <label class="text-[11px] font-bold text-yellow-500 uppercase tracking-wider">Pangkat</label>
                            <input type="text" name="pangkat" id="pangkatInput" value="<?= htmlspecialchars($_POST['pangkat'] ?? '') ?>" class="input-field w-full px-5 py-3 rounded-lg text-base placeholder-gray-400" placeholder="Contoh: Letda Inf (Auto)">
                        </div>
                        <div class="space-y-2">
    <label class="text-[11px] font-bold text-yellow-500 uppercase tracking-wider">KOMPI SAAT INI</label>
                            <input type="text" name="jabatan" id="jabatanInput" value="<?= htmlspecialchars($_POST['jabatan'] ?? '') ?>" class="input-field w-full px-5 py-3 rounded-lg text-base placeholder-gray-400" placeholder="KOMPI ANGGOTA (Auto)">
                        </div>
                        <div class="space-y-2">
                            <label class="text-[11px] font-bold text-yellow-500 uppercase tracking-wider">Kata Sandi</label>
                            <input type="password" name="password" required class="input-field w-full px-5 py-3 rounded-lg text-base placeholder-gray-400" placeholder="********">
                        </div>
                        <div class="space-y-2">
                            <label class="text-[11px] font-bold text-yellow-500 uppercase tracking-wider">Konfirmasi Sandi</label>
                            <input type="password" name="confirm" required class="input-field w-full px-5 py-3 rounded-lg text-base placeholder-gray-400" placeholder="********">
                        </div>
                    </div>
                </div>

                <div class="mt-12 pt-8 border-t border-[#2d3515] flex flex-col lg:flex-row items-center justify-between gap-6">
                    <div class="flex items-center space-x-4 text-gray-400 text-sm leading-tight">
                        <i class="fas fa-shield-alt text-xl text-yellow-600"></i>
                        <p>Data ini akan diverifikasi oleh <strong>Admin Satuan</strong><br>sebelum akun diaktifkan secara penuh.</p>
                    </div>
                    <button type="submit" class="w-full lg:w-auto px-16 py-4 bg-yellow-600 hover:bg-yellow-500 text-black font-black uppercase tracking-[0.05em] rounded-xl shadow-2xl hover:shadow-3xl transition-all duration-300 active:scale-[0.98] text-lg border-2 border-yellow-500/50">
                        <i class="fas fa-paper-plane mr-2"></i>Kirim Data Personel
                    </button>
                </div>
            </form>
        <?php endif; ?>
    </div>

    <script>
        function previewFile() {
            const preview = document.getElementById('previewImg');
            const file = document.getElementById('fileInput').files[0];
            const icon = document.getElementById('placeholderIcon');
            const reader = new FileReader();

            reader.addEventListener("load", function () {
                preview.src = reader.result;
                preview.style.display = 'block';
                icon.style.display = 'none';
            }, false);

            if (file) {
                reader.readAsDataURL(file);
            }
        }

// Manual input - nominatif autofill removed per user request

    </script>
</body>
</html>
