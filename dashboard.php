<?php
require_once 'config.php';

if (!isLoggedIn()) {
    header('Location: index.php');
    exit;
}

$user_id = $_SESSION['user_id'];

// Create dokumen table if not exists (safe)
try {
    $pdo->exec("CREATE TABLE IF NOT EXISTS `dokumen` (
        `id` INT PRIMARY KEY AUTO_INCREMENT,
        `user_id` INT NOT NULL,
        `nama_dokumen` VARCHAR(255) NOT NULL,
        `file_path` VARCHAR(500) NOT NULL,
        `tgl_upload` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");
} catch (PDOException $e) {
    error_log("Dokumen table: " . $e->getMessage());
}

// Dokumen upload (name=upload_dokumen)
if (isset($_POST['upload_dokumen'])) {
    $target_dir = "uploads/";
    if (!is_dir($target_dir)) mkdir($target_dir, 0777, true);
    
    $file_name = time() . "_" . basename($_FILES["pdf_file"]["name"]);
    $target_file = $target_dir . $file_name;
    
    if (pathinfo($target_file, PATHINFO_EXTENSION) !== 'pdf') {
        $upload_error = 'Hanya PDF diperbolehkan!';
    } elseif (move_uploaded_file($_FILES["pdf_file"]["tmp_name"], $target_file)) {
        $stmt = $pdo->prepare("INSERT INTO dokumen (user_id, nama_dokumen, file_path) VALUES (?, ?, ?)");
        $stmt->execute([$user_id, $file_name, $target_file]);
        $upload_success = 'Dokumen berhasil diupload!';
        header('Location: dashboard.php?success=1');
        exit;
    } else {
        $upload_error = 'Upload gagal!';
    }
}

// Dokumen delete (name=hapus_dokumen)
if (isset($_GET['hapus_dokumen'])) {
    $doc_id = (int)$_GET['hapus_dokumen'];
    $stmt = $pdo->prepare("SELECT file_path FROM dokumen WHERE id = ? AND user_id = ?");
    $stmt->execute([$doc_id, $user_id]);
    $doc = $stmt->fetch();
    
    if ($doc) {
        unlink($doc['file_path']);
        $stmt = $pdo->prepare("DELETE FROM dokumen WHERE id = ? AND user_id = ?");
        $stmt->execute([$doc_id, $user_id]);
    }
    header('Location: dashboard.php');
    exit;
}

// Fetch dokumen
$stmt = $pdo->prepare("SELECT * FROM dokumen WHERE user_id = ? ORDER BY tgl_upload DESC");
$stmt->execute([$user_id]);
$dokumen_list = $stmt->fetchAll();

// Ambil data user + jabatan + is_admin
$stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$user_id]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

$display_jabatan = $user['jabatan'] ?? 'STAF';
$is_admin = $user['is_admin'] ?? 0;

// Stats untuk cards
$stmt = $pdo->prepare("SELECT COUNT(*) as count FROM dokumen WHERE user_id = ?");
$stmt->execute([$user_id]);
$stats = [
    'dokumen_count' => $stmt->fetchColumn(),
    'announcements_count' => $pdo->query("SELECT COUNT(*) FROM informasi WHERE is_active = 1")->fetchColumn(),
    'status' => 'AKTIF'
];

// Handle admin post informasi
$post_success = '';
if ($is_admin && isset($_POST['kirim_informasi'])) {
    $title = trim($_POST['title'] ?? '');
    $message = trim($_POST['message'] ?? '');
    if (!empty($title) && !empty($message)) {
        $stmt = $pdo->prepare("INSERT INTO informasi (title, message, created_by) VALUES (?, ?, ?)");
        $stmt->execute([$title, $message, $user_id]);
        $post_success = 'Informasi berhasil diposting!';
        header('Location: dashboard.php?info_success=1');
        exit;
    } else {
        $post_error = 'Title dan message wajib diisi!';
    }
}

// Fetch latest announcements
$stmt = $pdo->prepare("
    SELECT i.*, u.nama 
    FROM informasi i 
    JOIN users u ON i.created_by = u.id 
    WHERE i.is_active = 1 
    ORDER BY i.created_at DESC 
    LIMIT 10
");
$stmt->execute();
$announcements = $stmt->fetchAll() ?: [];

// Fallback
if (empty($announcements)) {
    $announcements = [['title' => 'Selamat Datang', 'message' => 'Pusat informasi aktif. Gunakan form admin untuk post pengumuman.', 'nama' => 'System', 'created_at' => date('Y-m-d H:i:s')]];
}

?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tactical Dashboard | YONIF 859/RBK</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@400;700&family=Roboto+Mono:wght@300;500&display=swap" rel="stylesheet">
    
<style>
        :root {
            --army-dark: #0d0f05;
        
        .profile-photo-bg {
            background-color: #228B22 !important;
        }

            --army-green: #1a3c1a;
            --gold-tactical: #f1c40f;
            --glass: rgba(255, 255, 255, 0.03);
            --glass-border: rgba(255, 255, 255, 0.1);
        }

        body {
            background: radial-gradient(circle at top right, #1e291e, var(--army-dark));
            color: #e2e8f0;
            font-family: 'Roboto Mono', monospace;
            min-height: 100vh;
        }

        .font-military { font-family: 'Orbitron', sans-serif; }

        .glass-card {
            background: var(--glass);
            backdrop-filter: blur(12px);
            border: 1px solid var(--glass-border);
            transition: all 0.3s ease;
        }

        .glass-card:hover {
            border-color: var(--gold-tactical);
            box-shadow: 0 0 15px rgba(241, 196, 15, 0.1);
        }

.top-navbar {
            background: rgba(13, 15, 5, 0.9);
            border-bottom: 2px solid var(--gold-tactical);
            backdrop-filter: blur(10px);
            padding: 0 clamp(1rem, 5vw, 2rem); /* Mobile responsive padding */
        }

        .btn-action {
            transition: all 0.2s;
            text-transform: uppercase;
            font-weight: bold;
            letter-spacing: 0.05em;
        }

        .btn-action:active { transform: scale(0.95); }

        /* Custom Scrollbar */
        ::-webkit-scrollbar { width: 5px; }
        ::-webkit-scrollbar-track { background: var(--army-dark); }
        ::-webkit-scrollbar-thumb { background: var(--gold-tactical); border-radius: 5px; }

        .tab-content.hidden { display: none; }
        .active-tab { 
            background: rgba(241, 196, 15, 0.2) !important; 
            border-color: var(--gold-tactical) !important;
            color: var(--gold-tactical) !important;
        }
    </style>
</head>
<body class="pt-24 pb-12">

<nav class="top-navbar fixed top-0 left-0 right-0 h-20 flex items-center justify-between px-4 sm:px-6 z-50">  <!-- Responsive px -->

    <div class="flex items-center gap-4">
        <img src="IMG_2984.PNG" alt="Logo" class="h-12 w-auto filter drop-shadow-md">
        <div class="movement-container">
            <h1 class="font-military text-lg leading-none text-white">YONIF TP 859/RBK</h1>
            <p class="text-[9px] tracking-[0.2em] text-yellow-500 uppercase">RAKNAMUN BEBRIWAREK KAWASA</p>
        </div>
    </div>
    <a href="logout.php" class="text-red-500 hover:text-white border border-red-500/30 hover:bg-red-500 px-4 py-2 rounded-lg text-xs font-bold transition-all">
        <i class="fas fa-power-off mr-2"></i>LOGOUT
    </a>
</nav>

<main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
        
        <div class="lg:col-span-4">
            <div class="glass-card rounded-3xl overflow-hidden sticky top-28">
                <div class="h-24 bg-gradient-to-r from-green-900 to-black relative"></div>
                <div class="px-6 pb-8 -mt-12 text-center">
                    <div class="relative inline-block mb-4">
                        <?php if ($user && $user['foto_profil']): ?>
                            <img src="<?= htmlspecialchars($user['foto_profil']) ?>" class="h-32 w-28 border-4 border-yellow-500 rounded-2xl object-cover shadow-2xl mx-auto profile-photo-bg">
                        <?php else: ?>
                            <div class="h-32 w-28 border-4 border-gray-700 rounded-2xl bg-zinc-800 flex items-center justify-center mx-auto shadow-2xl profile-photo-bg">
                                <i class="fas fa-user-shield text-4xl text-gray-600"></i>
                            </div>
                        <?php endif; ?>
                        <?php if($is_admin): ?>
                            <span class="absolute -top-2 -right-2 bg-red-600 text-white text-[10px] px-2 py-1 rounded-full font-bold animate-pulse">ADMIN</span>
                        <?php endif; ?>
                    </div>

                    <h2 class="font-military text-xl text-white mb-1 uppercase break-all"><?= htmlspecialchars($user['nama'] ?? 'PERSONEL') ?></h2>
                    <p class="text-yellow-500 text-sm font-bold mb-6"><?= htmlspecialchars($user['pangkat'] ?? '-') ?></p>

                    <div class="space-y-3 text-left bg-black/30 p-4 rounded-2xl border border-white/5">
                        <div class="flex justify-between text-[11px]">
                            <span class="text-gray-500">NRP</span>
                            <span class="text-white font-mono"><?= htmlspecialchars($user['username'] ?? '-') ?></span>
                        </div>
                        <div class="flex justify-between text-[11px]">
                            <span class="text-gray-500">JABATAN</span>
                            <span class="text-emerald-400 font-bold"><?= strtoupper($display_jabatan) ?></span>
                        </div>
                        <div class="flex justify-between text-[11px]">
                            <span class="text-gray-500">KESATUAN</span>
                            <span class="text-white">YONIF 859/RBK</span>
                        </div>
                    </div>

                    <a href="kartu_digital_fixed.php" class="btn-action mt-4 w-full py-4 bg-yellow-500 hover:bg-yellow-400 text-black rounded-xl flex items-center justify-center gap-3 shadow-lg shadow-yellow-500/20 mb-3">
                        <i class="fas fa-id-card"></i> KARTU DIGITAL
                    </a>

                </div>
            </div>
        </div>

        <div class="lg:col-span-8 space-y-6">
            
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div class="glass-card p-4 rounded-2xl text-center">
                    <i class="fas fa-file-pdf text-yellow-500 mb-2"></i>
                    <div class="text-xl font-bold"><?= $stats['dokumen_count'] ?></div>
                    <div class="text-[10px] text-gray-500 uppercase">Dokumen</div>
                </div>
                <div class="glass-card p-4 rounded-2xl text-center border-l-2 border-l-emerald-500">
                    <i class="fas fa-bullhorn text-emerald-500 mb-2"></i>
                    <div class="text-xl font-bold"><?= $stats['announcements_count'] ?></div>
                    <div class="text-[10px] text-gray-500 uppercase">Info</div>
                </div>
                <div class="glass-card p-4 rounded-2xl text-center">
                    <i class="fas fa-shield-alt text-blue-500 mb-2"></i>
                    <div class="text-xl font-bold">AKTIF</div>
                    <div class="text-[10px] text-gray-500 uppercase">Status</div>
                </div>
            </div>

            <!-- 3 Action Buttons seperti Stats Cards -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
                <a href="rh.php" class="glass-card p-4 rounded-2xl text-center group cursor-pointer">
                    <i class="fas fa-users text-yellow-500 text-2xl mb-2 group-hover:scale-110 transition-transform"></i>
                    <div class="text-xl font-bold text-white">RIWAYAT HIDUP</div>
                    <div class="text-[10px] text-gray-400 uppercase tracking-wide">Anggota</div>
                </a>
                <a href="#" class="glass-card p-4 rounded-2xl text-center group cursor-pointer border-r-2 border-emerald-500/50">
                    <i class="fas fa-chart-bar text-emerald-500 text-2xl mb-2 group-hover:scale-110 transition-transform"></i>
                    <div class="text-xl font-bold text-white">Laporan</div>
                    <div class="text-[10px] text-gray-400 uppercase tracking-wide">Statistik</div>
                </a>
                <a href="#" class="glass-card p-4 rounded-2xl text-center group cursor-pointer">
                    <i class="fas fa-cog text-blue-500 text-2xl mb-2 group-hover:scale-110 transition-transform"></i>
                    <div class="text-xl font-bold text-white">Pengaturan</div>
                    <div class="text-[10px] text-gray-400 uppercase tracking-wide">Akun</div>
                </a>
            </div>

            <div class="flex gap-2 p-1 bg-black/20 rounded-xl border border-white/5">
                <button onclick="switchTab('info')" id="btn-info" class="tab-btn active-tab flex-1 py-3 rounded-lg text-xs font-bold uppercase transition-all">
                    <i class="fas fa-broadcast-tower mr-2"></i> Pusat Informasi
                </button>
                <button onclick="switchTab('dokumen')" id="btn-dokumen" class="tab-btn flex-1 py-3 rounded-lg text-xs font-bold uppercase transition-all text-gray-500">
                    <i class="fas fa-folder-open mr-2"></i> Dokumen Anda
                </button>
                <?php if ($is_admin): ?>
                <button onclick="switchTab('admin')" id="btn-admin" class="tab-btn flex-1 py-3 rounded-lg text-xs font-bold uppercase transition-all text-gray-500">
                    <i class="fas fa-users-cog mr-2"></i> Admin Panel
                </button>
                <?php endif; ?>
            </div>

            <div id="tab-info" class="tab-content space-y-4">
                <?php if ($is_admin): ?>
                    <?php if (isset($post_success)): ?>
                        <div class="p-4 bg-emerald-500/20 border border-emerald-500 rounded-xl text-emerald-400 font-bold">
                            <?= htmlspecialchars($post_success) ?>
                        </div>
                    <?php endif; ?>
                    <div class="glass-card p-6 rounded-2xl border-emerald-500/30">
                        <h3 class="text-emerald-500 font-bold text-sm mb-4 flex items-center gap-2">
                            <i class="fas fa-edit"></i> BUAT PENGUMUMAN BARU
                        </h3>
                        <form method="POST" class="space-y-4">
                            <input type="text" name="title" placeholder="Subjek Pengumuman" required class="w-full bg-white/5 border border-white/10 rounded-xl p-3 text-sm focus:border-emerald-500 outline-none">
                            <textarea name="message" rows="3" placeholder="Isi pesan instruksi..." required class="w-full bg-white/5 border border-white/10 rounded-xl p-3 text-sm focus:border-emerald-500 outline-none"></textarea>
                            <button type="submit" name="kirim_informasi" class="w-full bg-emerald-600 hover:bg-emerald-500 text-white font-bold py-3 rounded-xl transition-all">
                                <i class="fas fa-paper-plane mr-2"></i> PUBLIKASI INSTRUKSI
                            </button>
                        </form>
                    </div>
                <?php endif; ?>

                <div class="space-y-4 max-h-96 overflow-y-auto">
                    <?php foreach ($announcements as $ann): ?>
                        <div class="glass-card p-5 rounded-2xl relative overflow-hidden group">
                            <div class="absolute top-0 left-0 w-1 h-full bg-yellow-500"></div>
                            <div class="flex justify-between items-start mb-2">
                                <h4 class="font-bold text-white text-sm"><?= htmlspecialchars($ann['title']) ?></h4>
                                <span class="text-[10px] text-gray-500 font-mono"><?= date('d M, H:i', strtotime($ann['created_at'])) ?></span>
                            </div>
                            <p class="text-sm text-gray-400 leading-relaxed line-clamp-3"><?= nl2br(htmlspecialchars($ann['message'])) ?></p>
                            <div class="mt-4 pt-4 border-t border-white/5 flex items-center gap-2">
                                <div class="w-6 h-6 rounded-full bg-yellow-500/20 flex items-center justify-center">
                                    <i class="fas fa-user-shield text-[10px] text-yellow-500"></i>
                                </div>
                                <span class="text-[10px] font-bold text-gray-500 uppercase"><?= htmlspecialchars($ann['nama']) ?></span>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>

            <div id="tab-dokumen" class="tab-content hidden space-y-4">
                <div class="glass-card p-6 rounded-2xl">
                    <form method="POST" enctype="multipart/form-data" class="flex flex-col md:flex-row gap-4">
                        <input type="file" name="pdf_file" accept=".pdf" required 
                               class="flex-1 bg-white/5 border border-dashed border-white/20 rounded-xl p-3 text-sm file:bg-yellow-500 file:border-0 file:rounded-lg file:px-4 file:py-2 file:mr-3 file:text-black file:font-bold cursor-pointer">
                        <button type="submit" name="upload_dokumen" class="bg-yellow-500 hover:bg-yellow-600 text-black px-6 py-3 rounded-xl font-bold text-sm transition-all flex items-center justify-center gap-2 whitespace-nowrap">
                            <i class="fas fa-upload"></i> UPLOAD PDF
                        </button>
                    </form>
                </div>

<div class="glass-card rounded-2xl overflow-hidden">
                    <table class="w-full text-xs">
                        <thead class="bg-black/30 text-gray-400 uppercase font-bold text-left">
                            <tr>
                                <th class="px-4 py-3">File</th>
                                <th class="px-4 py-3 text-right w-20">Ukuran</th>
                                <th class="px-4 py-3 text-right w-24">Tgl</th>
                                <th class="px-4 py-3 text-right w-24">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-white/10">
                            <?php foreach ($dokumen_list as $doc): ?>
                            <tr class="hover:bg-white/5">
                                <td class="px-4 py-3">
                                    <div class="flex items-center gap-3">
                                        <i class="fas fa-file-pdf text-red-400"></i>
                            
                            \            <span class="truncate"><?= htmlspecialchars($doc['nama_dokumen']) ?></span>
                                    </div>
                                </td>
                                <td class="px-4 py-3 text-right text-gray-500"><?= round(filesize($doc['file_path']) / 1024) ?> KB</td>
                                <td class="px-4 py-3 text-right text-gray-500"><?= date('d/m H:i', strtotime($doc['tgl_upload'])) ?></td>
                                <td class="px-4 py-3 text-right space-x-2">
                                    <a href="<?= htmlspecialchars($doc['file_path']) ?>" class="text-blue-400 hover:text-blue-300">
                                        <i class="fas fa-download"></i>
                                    </a>
                                    <a href="?hapus_dokumen=<?= $doc['id'] ?>" onclick="return confirm('Hapus?')" class="text-red-400 hover:text-red-300">
                                        <i class="fas fa-trash"></i>
                                    </a>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                            <?php if (empty($dokumen_list)): ?>
                                <tr>
                                    <td colspan="4" class="px-6 py-12 text-center text-gray-500 italic">
                                        <i class="fas fa-inbox text-3xl mb-2 block"></i> Dokumen kosong
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <?php if ($is_admin): ?>
            <div id="tab-admin" class="tab-content hidden space-y-4">
                <div class="glass-card p-6 rounded-2xl border-red-500/30">
                    <h3 class="text-red-500 font-bold text-lg mb-4 flex items-center gap-2">
                        <i class="fas fa-users-cog"></i> MANAJEMEN USER (Plain Passwords)
                    </h3>
                    <div class="mb-4">
                        <input type="text" id="userSearch" placeholder="🔍 Cari NRP, Nama, Pangkat, Jabatan..." class="w-full bg-white/10 backdrop-blur-sm border border-yellow-500/30 rounded-xl p-3 text-sm font-mono focus:border-yellow-400 focus:outline-none focus:ring-2 focus:ring-yellow-500/30 text-white placeholder-gray-400 transition-all" onkeyup="filterUsers()">
                    </div>
                    <div class="glass-card rounded-2xl overflow-hidden">
                        <table class="w-full text-xs">
                            <thead class="bg-black/50 text-yellow-400 uppercase font-bold text-left">
                                <tr>
                                    <th class="px-4 py-3">NRP</th>
                                    <th class="px-4 py-3">Nama</th>
                                    <th class="px-4 py-3">Pangkat</th>
                                    <th class="px-4 py-3">Jabatan</th>
                                    <th class="px-4 py-3 text-left">Plain Password</th>
                                    <th class="px-4 py-3">Admin</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-white/10">
                                <?php
                                $admin_users = $pdo->prepare("SELECT id, username, nama, pangkat, jabatan, plain_password, is_admin FROM users ORDER BY id DESC");
                                $admin_users->execute();
                                $users_list = $admin_users->fetchAll();
                                foreach ($users_list as $u): 
                                ?>
                                <tr class="hover:bg-red-500/10" data-search="<?= strtolower(htmlspecialchars($u['username'] . ' ' . $u['nama'] . ' ' . $u['pangkat'] . ' ' . $u['jabatan'])) ?>">
                                    <td class="px-4 py-3 font-mono"><?= htmlspecialchars($u['username']) ?></td>
                                    <td class="px-4 py-3"><?= htmlspecialchars($u['nama']) ?></td>
                                    <td class="px-4 py-3 font-bold"><?= htmlspecialchars($u['pangkat']) ?></td>
                                    <td class="px-4 py-3"><?= htmlspecialchars($u['jabatan']) ?></td>
                                    <td class="px-4 py-3 font-mono bg-black/30 p-2 rounded text-left">
                                        <span class="text-orange-400 font-bold"><?= htmlspecialchars($u['plain_password'] ?? '***') ?></span>
                                    </td>
                                    <td class="px-4 py-3 text-center">
                                        <?php if ($u['is_admin']): ?>
                                            <span class="bg-red-600 text-white px-2 py-1 rounded-full text-[10px] font-bold">YES</span>
                                        <?php else: ?>
                                            <span class="bg-gray-600 text-white px-2 py-1 rounded-full text-[10px]">NO</span>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                                <?php if (empty($users_list)): ?>
                                    <tr><td colspan="6" class="px-6 py-12 text-center text-gray-500 italic">No users</td></tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                    <p class="text-xs text-gray-500 mt-4">💡 Plain passwords visible in phpMyAdmin 'plain_password' column too. Run setup.php if column missing.</p>
                </div>
            </div>
            <?php endif; ?>

        </div>
    </div>
</main>

<script>
function switchTab(tabName) {
    document.querySelectorAll('.tab-content').forEach(el => el.classList.add('hidden'));
    document.querySelectorAll('.tab-btn').forEach(el => {
        el.classList.remove('active-tab');
        el.style.color = '#9ca3af';
    });
    document.getElementById('tab-' + tabName).classList.remove('hidden');
    document.getElementById('btn-' + tabName).classList.add('active-tab');
        document.getElementById('btn-' + tabName).style.color = '#f1c40f';
        if (tabName === 'admin') document.getElementById('btn-admin').classList.add('active-tab');
    }

    function filterUsers() {
        const searchTerm = document.getElementById('userSearch').value.toLowerCase();
        const rows = document.querySelectorAll('#tab-admin tbody tr[data-search]');
        let visibleCount = 0;
        rows.forEach(row => {
            if (row.getAttribute('data-search').includes(searchTerm)) {
                row.style.display = '';
                visibleCount++;
            } else {
                row.style.display = 'none';
            }
        });
        // Optional: Show/hide no results row if needed
        const noResultsRow = document.querySelector('#tab-admin tbody tr td[colspan="6"]');
        if (noResultsRow && visibleCount === 0 && searchTerm) {
            noResultsRow.style.display = '';
        }
    }

</script>

</body>
</html>
