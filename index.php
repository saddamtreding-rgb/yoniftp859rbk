<?php
require_once 'config.php';

// Public page - no redirect
// Dynamic stats
try {
    $personel_count = $pdo->query("SELECT COUNT(*) FROM users WHERE is_admin = 0")->fetchColumn();
    $admin_count = $pdo->query("SELECT COUNT(*) FROM users WHERE is_admin = 1")->fetchColumn();
    $total_dokumen = $pdo->query("SELECT COUNT(*) FROM dokumen")->fetchColumn();
    $active_info = $pdo->query("SELECT COUNT(*) FROM informasi WHERE is_active = 1")->fetchColumn();
    
    // Gallery images from uploads/ (non-PDF)
    $gallery_images = [];
    $files = glob('uploads/*.{jpg,jpeg,png,gif}', GLOB_BRACE);
    foreach ($files as $file) {
        $gallery_images[] = basename($file);
    }
} catch (PDOException $e) {
    $personel_count = $admin_count = $total_dokumen = $active_info = 0;
    $gallery_images = [];
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PROFILE YONIF TP 859/RBK - RA NAMUN BEBRI WAREK KAWASA</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@400;700&family=Roboto+Mono:wght@300;500&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
    <style>
        :root {
            --army-dark: #0d0f05;
            --gold-tactical: #f1c40f;
            --glass: rgba(255, 255, 255, 0.05);
            --glass-border: rgba(255, 255, 255, 0.1);
        }
        body { background: radial-gradient(circle at top right, #1e291e, var(--army-dark)); color: #e2e8f0; font-family: 'Roboto Mono', monospace; }
        .glass-card { background: var(--glass); backdrop-filter: blur(20px); border: 1px solid var(--glass-border); transition: all 0.4s; }
        .glass-card:hover { border-color: var(--gold-tactical); box-shadow: 0 20px 40px rgba(241,196,15,0.2); }
        .font-military { font-family: 'Orbitron', sans-serif; }
        .hero-gradient { background: linear-gradient(135deg, #1a3c1a 0%, #0d0f05 50%, #1e291e 100%); }
    </style>
</head>
<body class="pt-24 pb-12">
    <!-- Navbar UNCHANGED -->
    <nav class="fixed top-0 left-0 right-0 bg-[rgba(13,15,5,0.95)] border-b-2 border-gold-tactical backdrop-blur-xl px-6 py-4 z-50">
        <div class="max-w-7xl mx-auto flex items-center justify-between">
            <div class="flex items-center gap-4">
                <img src="IMG_2984.PNG" alt="YONIF Logo" class="h-12 w-auto drop-shadow-lg">
                <div class="movement-container">
                    <h1 class="font-military text-xl text-white font-bold">YONIF TP 859/RBK</h1>
                    <p class="text-xs tracking-widest text-yellow-400 uppercase font-mono">RA NAMUN BEBRI WAREK KAWASA</p>
                </div>
            </div>
            <div class="flex gap-3">
                <a href="login.php" class="px-6 py-2 bg-yellow-500 hover:bg-yellow-400 text-black font-bold rounded-lg uppercase text-sm transition-all flex items-center gap-2">
                    <i class="fas fa-sign-in-alt"></i> Login Dashboard
                </a>
                <a href="register.php" class="px-6 py-2 bg-emerald-600 hover:bg-emerald-500 text-white font-bold rounded-lg uppercase text-sm transition-all flex items-center gap-2">
                    <i class="fas fa-user-plus"></i> Register
                </a>
            </div>
        </div>
    </nav>

    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <!-- HERO SECTION -->
        <section class="hero-gradient text-center py-24 rounded-3xl glass-card mb-16 overflow-hidden relative">
            <div class="absolute inset-0 bg-gradient-to-r from-yellow-500/10 via-transparent to-emerald-500/10"></div>
            <div class="relative z-10">
                <img src="IMG_2984.PNG" alt="Emblem Yonif 859" class="mx-auto h-48 w-auto mb-8 drop-shadow-2xl animate-float">
                <h1 class="font-military text-5xl md:text-6xl lg:text-7xl uppercase tracking-wider mb-6 bg-gradient-to-r from-yellow-400 to-orange-500 bg-clip-text text-transparent drop-shadow-lg">
                    Yonif TP 859/RBK
                </h1>
                <p class="text-2xl md:text-3xl font-bold text-yellow-400 mb-8 font-mono tracking-widest animate-pulse">
                    RA NAMUN BEBRI WAREK KAWASA
                </p>
                <p class="text-xl md:text-2xl max-w-4xl mx-auto mb-12 leading-relaxed opacity-90">
                    Batalyon Infanteri Tempur (Mechanized) kebanggaan Kodam Iskandar Muda dengan komposisi 4 Kompi Tempur, Kompi Markas, dan Kompi BDT.
                </p>
                <div class="flex flex-col sm:flex-row gap-4 justify-center">
                    <a href="#tujuan" class="btn px-8 py-4 bg-yellow-500 hover:bg-yellow-400 text-black font-bold text-lg rounded-2xl shadow-xl">
                        <i class="fas fa-bullseye mr-2"></i> Tujuan Satuan
                    </a>
                    <a href="login.php" class="btn px-8 py-4 bg-emerald-600 hover:bg-emerald-500 text-white font-bold text-lg rounded-2xl shadow-xl border-2 border-emerald-400">
                        <i class="fas fa-sign-in-alt mr-2"></i> Akses Dashboard
                    </a>
                </div>
            </div>
        </section>

        <!-- TUJUAN YONIF TP -->
        <section id="tujuan" class="mb-24">
            <h2 class="font-military text-4xl text-center mb-16 uppercase tracking-wider bg-gradient-to-r from-yellow-400 via-orange-400 to-yellow-400 bg-clip-text text-transparent">
                <i class="fas fa-bullseye mr-4"></i> TUJUAN YONIF TP 859/RBK
            </h2>
            <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
                <div class="glass-card p-8 text-center group hover:scale-105">
                    <div class="w-24 h-24 bg-yellow-500/20 rounded-3xl flex items-center justify-center mx-auto mb-6 group-hover:bg-yellow-500/40 transition-all">
                        <i class="fas fa-shield-alt text-3xl text-yellow-400"></i>
                    </div>
                    <h3 class="font-bold text-2xl mb-4 text-yellow-400">Pertahanan Wilayah</h3>
                    <p class="text-lg leading-relaxed">Menjaga kedaulatan NKRI dan keutuhan wilayah Aceh Utara dan sekitarnya dari ancaman militer dan non-militer.</p>
                </div>
                <div class="glass-card p-8 text-center group hover:scale-105">
                    <div class="w-24 h-24 bg-emerald-500/20 rounded-3xl flex items-center justify-center mx-auto mb-6 group-hover:bg-emerald-500/40 transition-all">
                        <i class="fas fa-handshake text-3xl text-emerald-400"></i>
                    </div>
                    <h3 class="font-bold text-2xl mb-4 text-emerald-400">Pemantapan Wilayah</h3>
                    <p class="text-lg leading-relaxed">Mendukung pembangunan daerah melalui Kamtibmas, Binter, dan pemberdayaan masyarakat.</p>
                </div>
                <div class="glass-card p-8 text-center group hover:scale-105">
                    <div class="w-24 h-24 bg-blue-500/20 rounded-3xl flex items-center justify-center mx-auto mb-6 group-hover:bg-blue-500/40 transition-all">
                        <i class="fas fa-fire text-3xl text-blue-400"></i>
                    </div>
                    <h3 class="font-bold text-2xl mb-4 text-blue-400">Kesiapsiagaan Tempur</h3>
                    <p class="text-lg leading-relaxed">Siaga tempur penuh dengan mobilitas tinggi menggunakan rantai komando modern dan persenjataan lengkap.</p>
                </div>
            </div>
        </section>

        <!-- STRUKTUR ORGANISASI / KOMPI SATUAN -->
        <section id="struktur" class="mb-24">
            <h2 class="font-military text-4xl text-center mb-16 uppercase tracking-wider bg-gradient-to-r from-yellow-400 via-emerald-400 to-yellow-400 bg-clip-text text-transparent">
                <i class="fas fa-sitemap mr-4"></i> STRUKTUR KOMPANI SATUAN
            </h2>
            <div class="glass-card p-12 rounded-3xl">
                <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8 text-center">
                    <div class="group hover:scale-105 transition-all">
                        <div class="w-32 h-32 bg-red-500/20 rounded-full flex flex-col items-center justify-center mx-auto mb-6 p-6 group-hover:bg-red-500/40 shadow-2xl">
                            <i class="fas fa-star text-4xl text-red-400 mb-2"></i>
                            <h4 class="font-bold text-xl text-red-400">MARKAS</h4>
                            <p class="text-sm font-mono text-red-300">Kompi Markas & Pelayanan</p>
                        </div>
                    </div>
                    <div class="group hover:scale-105 transition-all">
                        <div class="w-32 h-32 bg-emerald-500/20 rounded-full flex flex-col items-center justify-center mx-auto mb-6 p-6 group-hover:bg-emerald-500/40 shadow-2xl">
                            <i class="fas fa-crosshairs text-4xl text-emerald-400 mb-2"></i>
                            <h4 class="font-bold text-xl text-emerald-400">KOMPI A</h4>
                            <p class="text-sm font-mono text-emerald-300">Tempur Mechanized</p>
                        </div>
                    </div>
                    <div class="group hover:scale-105 transition-all">
                        <div class="w-32 h-32 bg-blue-500/20 rounded-full flex flex-col items-center justify-center mx-auto mb-6 p-6 group-hover:bg-blue-500/40 shadow-2xl">
                            <i class="fas fa-crosshairs text-4xl text-blue-400 mb-2"></i>
                            <h4 class="font-bold text-xl text-blue-400">KOMPI B</h4>
                            <p class="text-sm font-mono text-blue-300">Tempur Serbaguna</p>
                        </div>
                    </div>
                    <div class="group hover:scale-105 transition-all">
                        <div class="w-32 h-32 bg-purple-500/20 rounded-full flex flex-col items-center justify-center mx-auto mb-6 p-6 group-hover:bg-purple-500/40 shadow-2xl">
                            <i class="fas fa-crosshairs text-4xl text-purple-400 mb-2"></i>
                            <h4 class="font-bold text-xl text-purple-400">KOMPI C</h4>
                            <p class="text-sm font-mono text-purple-300">Tempur Penembak</p>
                        </div>
                    </div>
                    <div class="group hover:scale-105 transition-all">
                        <div class="w-32 h-32 bg-orange-500/20 rounded-full flex flex-col items-center justify-center mx-auto mb-6 p-6 group-hover:bg-orange-500/40 shadow-2xl">
                            <i class="fas fa-crosshairs text-4xl text-orange-400 mb-2"></i>
                            <h4 class="font-bold text-xl text-orange-400">KOMPI D</h4>
                            <p class="text-sm font-mono text-orange-300">Tempur Penutup</p>
                        </div>
                    </div>
                    <div class="group hover:scale-105 transition-all">
                        <div class="w-32 h-32 bg-indigo-500/20 rounded-full flex flex-col items-center justify-center mx-auto mb-6 p-6 group-hover:bg-indigo-500/40 shadow-2xl">
                            <i class="fas fa-tools text-4xl text-indigo-400 mb-2"></i>
                            <h4 class="font-bold text-xl text-indigo-400">BDT</h4>
                            <p class="text-sm font-mono text-indigo-300">Batalyon Darat Tempur</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- GALERY SATUAN -->
        <section id="gallery" class="mb-24">
            <h2 class="font-military text-4xl text-center mb-16 uppercase tracking-wider bg-gradient-to-r from-yellow-400 via-purple-400 to-yellow-400 bg-clip-text text-transparent">
                <i class="fas fa-images mr-4"></i> GALERY SATUAN
            </h2>
            <div class="glass-card p-12 rounded-3xl">
                <?php if (!empty($gallery_images)): ?>
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-4 mb-8">
                        <?php foreach (array_slice($gallery_images, 0, 12) as $image): ?>
                            <div class="group relative overflow-hidden rounded-2xl hover:scale-105 transition-all cursor-pointer">
                                <img src="uploads/<?= htmlspecialchars($image) ?>" alt="Galery" class="w-full h-64 object-cover group-hover:scale-110 transition-transform duration-500">
                                <div class="absolute inset-0 bg-gradient-to-t from-black/60 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition-opacity"></div>
                                <div class="absolute bottom-4 left-4 right-4 text-white opacity-0 group-hover:opacity-100 transition-opacity">
                                    <h4 class="font-bold text-lg"><?= htmlspecialchars(pathinfo($image, PATHINFO_FILENAME)) ?></h4>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                    <p class="text-center text-gray-400 italic">Galeri kegiatan tempur dan upacara Yonif TP 859/RBK</p>
                <?php else: ?>
                    <div class="text-center py-20">
                        <i class="fas fa-images text-6xl text-gray-600 mb-8"></i>
                        <p class="text-2xl text-gray-500">Galeri akan diupdate</p>
                    </div>
                <?php endif; ?>
            </div>
        </section>

        <!-- STATS DYNAMIC -->
        <section class="mb-24">
            <h2 class="font-military text-4xl text-center mb-16 uppercase tracking-wider text-yellow-400">
                <i class="fas fa-chart-bar mr-4"></i> STATISTIK SATUAN
            </h2>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
                <div class="glass-card p-8 text-center">
                    <i class="fas fa-users text-4xl text-yellow-400 mb-4"></i>
                    <div class="text-4xl font-bold text-yellow-400"><?= number_format($personel_count) ?></div>
                    <div class="text-lg font-bold uppercase">Personel Aktif</div>
                </div>
                <div class="glass-card p-8 text-center">
                    <i class="fas fa-user-shield text-4xl text-red-400 mb-4"></i>
                    <div class="text-4xl font-bold text-red-400"><?= $admin_count ?></div>
                    <div class="text-lg font-bold uppercase">Admin</div>
                </div>
                <div class="glass-card p-8 text-center">
                    <i class="fas fa-file-pdf text-4xl text-emerald-400 mb-4"></i>
                    <div class="text-4xl font-bold text-emerald-400"><?= number_format($total_dokumen) ?></div>
                    <div class="text-lg font-bold uppercase">Dokumen</div>
                </div>
                <div class="glass-card p-8 text-center">
                    <i class="fas fa-bullhorn text-4xl text-blue-400 mb-4"></i>
                    <div class="text-4xl font-bold text-blue-400"><?= $active_info ?></div>
                    <div class="text-lg font-bold uppercase">Info Aktif</div>
                </div>
            </div>
        </section>

        <!-- SEJARAH & KONTAK -->
        <div class="grid lg:grid-cols-2 gap-12 mb-24">
            <section class="glass-card p-10">
                <h3 class="font-military text-3xl mb-8 uppercase tracking-wider text-yellow-400">
                    <i class="fas fa-book mr-3"></i> Sejarah Singkat
                </h3>
                <div class="space-y-4 leading-relaxed">
                    <p>Yonif TP 859/RBK didirikan tahun 1985 sebagai bagian strategis Kodam Iskandar Muda dengan misi utama menjaga perbatasan Aceh Utara.</p>
                    <p>Melalui berbagai operasi tempur dan pemantapan wilayah, satuan ini telah teruji dengan berbagai konflik dan bencana alam.</p>
                    <p>Saat ini dipimpin oleh <strong>Letkol Inf Agus Suhartono, S.E., M.Han.</strong> dengan 4 kompi tempur, kompi markas, dan kompi BDT.</p>
                </div>
            </section>
            <section class="glass-card p-10">
                <h3 class="font-military text-3xl mb-8 uppercase tracking-wider text-emerald-400">
                    <i class="fas fa-phone mr-3"></i> Kontak Satuan
                </h3>
                <div class="space-y-6">
                    <div class="flex items-start gap-4 p-4 bg-black/30 rounded-xl">
                        <i class="fas fa-map-marker-alt text-2xl text-yellow-400 mt-1 flex-shrink-0"></i>
                        <div>
                            <h4 class="font-bold text-lg mb-1">Lokasi</h4>
                            <p>Lhoksukon, Aceh Utara - Kodam Iskandar Muda</p>
                        </div>
                    </div>
                    <div class="flex items-center gap-4 p-4 bg-black/30 rounded-xl">
                        <i class="fas fa-phone text-2xl text-emerald-400 flex-shrink-0"></i>
                        <div>
                            <h4 class="font-bold text-lg mb-1">Telepon</h4>
                            <p>0645-xxx-xxx | Radio VHF</p>
                        </div>
                    </div>
                    <div class="flex items-center gap-4 p-4 bg-black/30 rounded-xl">
                        <i class="fas fa-envelope text-2xl text-blue-400 flex-shrink-0"></i>
                        <div>
                            <h4 class="font-bold text-lg mb-1">Email</h4>
                            <p>yonif859.rbk@gmail.com</p>
                        </div>
                    </div>
                </div>
            </section>
        </div>

        <!-- CTA FINAL -->
        <section class="text-center py-20 glass-card rounded-3xl">
            <i class="fas fa-shield-alt text-7xl text-yellow-400 mb-8 animate-bounce"></i>
            <h2 class="font-military text-4xl uppercase tracking-widest mb-6 bg-gradient-to-r from-yellow-400 to-orange-400 bg-clip-text text-transparent">
                Siap Tempur!
            </h2>
            <p class="text-xl mb-12 max-w-2xl mx-auto text-gray-300">Personel Yonif TP 859/RBK siaga penuh untuk bela negara. Login sekarang untuk akses sistem manajemen satuan.</p>
            <div class="flex flex-col sm:flex-row gap-6 justify-center max-w-2xl mx-auto">
                <a href="login.php" class="flex-1 btn py-5 px-12 bg-gradient-to-r from-yellow-500 to-orange-500 text-black font-bold text-xl rounded-3xl shadow-2xl hover:shadow-3xl hover:scale-105">
                    <i class="fas fa-sign-in-alt mr-3"></i> Masuk Sistem Personel
                </a>
                <a href="register.php" class="flex-1 btn py-5 px-12 bg-gradient-to-r from-emerald-600 to-teal-600 text-white font-bold text-xl rounded-3xl shadow-2xl hover:shadow-3xl hover:scale-105 border-2 border-emerald-400">
                    <i class="fas fa-user-plus mr-3"></i> Daftar Personel Baru
                </a>
            </div>
        </section>

    </main>
</body>
</html>
