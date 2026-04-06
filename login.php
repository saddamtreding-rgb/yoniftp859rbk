<?php
require_once '../config.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if (empty($username) || empty($password)) {
        $error = 'Username dan kata sandi harus diisi!';
    } else {
        try {
            $stmt = $pdo->prepare('SELECT id, username, nama, pangkat, jabatan, foto_profil, password FROM users WHERE username = ? OR email LIKE ?');
            $stmt->execute([$username, '%' . $username . '%']); 
            $user = $stmt->fetch();

            if ($user && password_verify($password, $user['password'])) {
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['username'] = $user['username'];
                $_SESSION['nama'] = $user['nama'];
                $_SESSION['pangkat'] = $user['pangkat'];
                $_SESSION['jabatan'] = $user['jabatan'];
                $_SESSION['foto_profil'] = $user['foto_profil'];
                header('Location: dashboard.php');
                exit;
            } else {
                $error = 'NRP atau kata sandi salah!';
            }
        } catch (PDOException $e) {
            $error = 'Error database: ' . $e->getMessage();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Personel - Tactical UI</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="style.css">
    <style>
body {
    background: linear-gradient(45deg, #0f1108 0%, #1a1d0f 25%, #0f1108 50%, #2a2d19 75%, #0f1108 100%);
    background-size: 400% 400%;
    animation: tniGradientShift 10s ease infinite;
    color: #e2e8f0; 
}
@keyframes tniGradientShift {
    0% { background-position: 0% 50%; }
    50% { background-position: 100% 50%; }
    100% { background-position: 0% 50%; }
}
.bg-army-dark { background-color: #12140a; }
        .card-dark { background: #1c1f11; border: 1px solid #32381a; }
.tni-logo { height: 20rem; width: auto; }
.logo-container { position: relative; }
    </style>
</head>
<body class="bg-army-dark text-gray-200 min-h-screen flex items-center justify-center p-4">
    <div class="w-full max-w-3xl card-dark rounded-3xl overflow-hidden shadow-2xl flex flex-col md:flex-row">
        <div class="md:w-1/3 bg-[#252a14] p-12 flex flex-col justify-center items-center text-center">
<div class="logo-container"><img src="IMG_2984.PNG"  alt="Logo Yonif TP 859/RBK" class="tni-logo mb-6 drop-shadow-lg" loading="lazy"></div>
<class="font-black army-text-main animate-slide-left animate-glow text-yellow-400 uppercase tracking-wider leading-tight mb-4 font-military text-xl md:text-2xl>YONIF TP 859/<br>RBK</h3>
            <p class="text-xs text-gray-400 italic leading-relaxed">"Gunakan username aktif dan kata sandi yang telah ANGGOTA REGISTRASI."</p>
        </div>

        <div class="md:w-2/3 p-10 md:p-12 bg-[#1c1f11]">
            <?php if ($error): ?>
                <div class="bg-red-500/20 border-2 border-red-500/50 p-6 rounded-2xl mb-8 backdrop-blur-sm text-center text-red-200 animate-pulse">
                    <i class="fas fa-exclamation-triangle text-2xl mb-3 block"></i>
                    <strong><?= htmlspecialchars($error) ?></strong>
                </div>
            <?php endif; ?>
            
            <form method="POST" class="space-y-8">
 <div class="grid grid-cols-1 gap-8">
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-widest text-gray-400 mb-3 flex items-center">
                            <i class="fas fa-id-badge mr-2 text-yellow-400 text-lg"></i>Username
                        </label>
                        <input type="text" name="username" value="<?= htmlspecialchars($_POST['username'] ?? '') ?>" required 
                               class="w-full bg-[#0d0f06] border border-[#32381a] rounded-2xl px-6 py-5 focus:border-yellow-500 outline-none transition-all duration-300 text-xl font-mono tracking-wider placeholder-gray-500" placeholder="NRP & USERNAME ANGGOTA">
                    </div>
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-widest text-gray-400 mb-3 flex items-center">
                            <i class="fas fa-lock mr-2 text-yellow-400 text-lg"></i>Kata Sandi
                        </label> 
                        <input type="password" name="password" required 
                               class="w-full bg-[#0d0f06] border border-[#32381a] rounded-2xl px-6 py-5 focus:border-yellow-500 outline-none transition-all duration-300 text-xl font-mono tracking-wider placeholder-gray-500" placeholder="Kata Sandi">
                    </div>
                </div>

                <div class="flex items-center space-x-4 text-xs bg-yellow-900/30 p-4 rounded-xl border border-yellow-900/50">
                    <i class="fas fa-info-circle text-yellow-400 flex-shrink-0 text-lg"></i>
                    <p class="text-yellow-200 leading-tight">Hubungi <strong>STAF OPS </strong> jika mengalami kendala akses atau lupa kata sandi.</p>
                </div>

                <button type="submit" class="w-full bg-yellow-600 hover:bg-yellow-500 text-black font-black py-5 px-8 rounded-2xl uppercase tracking-[0.1em] text-xl shadow-[0_10px_30px_rgba(251,191,36,0.4)] hover:shadow-[0_15px_40px_rgba(251,191,36,0.6)] transition-all duration-300 border-2 border-yellow-500/50">
                    <i class="fas fa-shield-alt mr-3"></i>LOGIN
                </button>
            </form>

    <div class="text-center pt-12 border-t border-[#32381a] mt-12">
                <p class="text-xs text-gray-500 uppercase tracking-wider mb-6">Personel Baru?</p>
                <a href="register.php" class="block w-full py-4 px-8 border-2 border-yellow-500/50 text-yellow-300 font-bold uppercase tracking-wide rounded-2xl hover:bg-yellow-500/10 hover:border-yellow-500/80 hover:text-yellow-200 transition-all duration-300 text-lg">
                    <i class="fas fa-user-plus mr-3"></i>Registrasi
                </a>
            </div>
        </div>
    </div>

    <script>
        // Add eye toggle if needed
        const passwordInput = document.querySelector('input[type="password"]');
        if (passwordInput) {
            passwordInput.addEventListener('focus', function() {
                this.parentElement.style.borderColor = '#fbbf24';
            });
            passwordInput.addEventListener('blur', function() {
                this.parentElement.style.borderColor = '#32381a';
            });
        }
    </script>
</body>
</html>
