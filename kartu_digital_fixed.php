<?php
require_once 'config.php';
if (!isLoggedIn()) { header('Location: index.php'); exit; }

$user_id = $_SESSION['user_id'];
$stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$user_id]);
$user = $stmt->fetch();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>KTA Digital | <?= htmlspecialchars($user['nama']) ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@400;700&family=Roboto+Mono:wght@400;700&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@400;700&family=Roboto+Mono:wght@400;700&display=swap" rel="stylesheet">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Orbitron:wght@400;700&family=Roboto+Mono:wght@400;700&display=swap');
        /* Enhanced styles */
        .font-military {
            font-family: 'Orbitron', monospace;
            font-weight: 700;
            letter-spacing: 0.05em;
        }
        .font-mono {
            font-family: 'Roboto Mono', monospace;
            font-weight: 500;
        }
        /* Stronger gold glow */
        .gold-glow {
            text-shadow: 0 0 15px rgba(241, 196, 15, 0.8), 0 0 30px rgba(241, 196, 15, 0.4);
        }
        /* Responsive card */
        @media (max-width: 480px) {
            .card-container {
                width: 95vw;
                height: 60vw;
                max-height: 250px;
            }
        }
        /* Better print */
        @page { size: A6; margin: 0; }
        @media print {
            body { background: white !important; }
            .card-container { box-shadow: none !important; border: 2px solid #000 !important; }
        }
        /* Button polish */
        .print-btn {
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }
        .print-btn:hover {
            transform: translateY(-2px) scale(1.05);
            box-shadow: 0 10px 25px rgba(241, 196, 15, 0.4);
        }
    </style>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"></script>
    <style>
        body {
            background: #0d0f05;
            font-family: 'Roboto Mono', monospace;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            margin: 0;
        }

        /* Container Kartu */
        .card-container {
            width: 400px;
            height: 250px;
            position: relative;
            background: linear-gradient(135deg, #1a3c1a 0%, #0d0f05 100%);
            border-radius: 15px;
            border: 1px solid rgba(241, 196, 15, 0.3);
            overflow: hidden;
            box-shadow: 0 20px 50px rgba(0,0,0,0.5), inset 0 0 20px rgba(241, 196, 15, 0.1);
        }

        /* Efek Garis HUD */
        .card-container::before {
            content: "";
            position: absolute;
            top: 0; left: 0; right: 0; bottom: 0;
            background: repeating-linear-gradient(0deg, transparent, transparent 2px, rgba(241, 196, 15, 0.03) 3px);
            pointer-events: none;
        }


        /* Layer Logo Background */
        .bg-logo {
            position: absolute;
            right: -20px;
            bottom: -20px;
            height: 180px;
            opacity: 0.1;
            filter: grayscale(1) brightness(2);
            transform: rotate(-15deg);
        }

        /* Shapes Background */
        .shape-bg1 {
            position: absolute;
            top: 10px;
            left: 10px;
            width: 60px;
            height: 60px;
            background: radial-gradient(circle, rgba(241, 196, 15, 0.1) 0%, transparent 70%);
            border-radius: 50% 20% 50% 20% / 20% 50% 20% 50%;
            z-index: 0;
        }

        .shape-bg2 {
            position: absolute;
            bottom: 20px;
            left: 20px;
            width: 40px;
            height: 40px;
            background: radial-gradient(ellipse, rgba(34, 197, 94, 0.08) 0%, transparent 70%);
            border-radius: 50%;
            transform: rotate(45deg);
            z-index: 0;
        }

        .shape-bg3 {
            position: absolute;
            top: 20px;
            right: 20px;
            width: 30px;
            height: 30px;
            background: radial-gradient(circle, rgba(239, 68, 68, 0.06) 0%, transparent 70%);
            clip-path: polygon(50% 0%, 0% 100%, 100% 100%);
            z-index: 0;
        }


        .gold-glow {
            text-shadow: 0 0 10px rgba(241, 196, 15, 0.5);
        }

        .photo-frame {
            border: 2px solid #f1c40f;
            box-shadow: 0 0 15px rgba(241, 196, 15, 0.3);
        }

        @media print {
            body * { visibility: hidden; }
            .card-container, .card-container * { visibility: visible; }
            .card-container { position: absolute; left: 0; top: 0; width: 100%; }
            .print-buttons { display: none; }
        }
    </style>
</head>
<body>

    <div class="flex flex-col items-center gap-8 print:gap-4">

        <div class="card-container p-5 flex flex-col justify-between relative">
            <div class="shape-bg1"></div>
            <div class="shape-bg2"></div>
            <div class="shape-bg3"></div>

            <div class="flex justify-between items-start z-10">
                <div class="flex items-center gap-2">
                    <img src="IMG_2984.PNG" class="h-10 w-auto">
                    <div>
                        <div class="text-[10px] font-bold text-yellow-500 font-military leading-none gold-glow">YONIF 859/RBK</div>
                        <div class="text-[7px] text-white opacity-70 tracking-tighter">IDENTITAS DIGITAL PRAJURIT</div>
                    </div>
                </div>
                <div class="text-right">
                    <div class="text-[8px] text-gray-500 uppercase">Status Personel</div>
                    <div class="text-[10px] text-emerald-400 font-bold bg-emerald-500/20 px-2 py-0.5 rounded">AKTIF</div>
                </div>
            </div>

            <div class="flex gap-4 items-center z-10">
                <div class="photo-frame rounded-lg overflow-hidden h-28 w-24 bg-zinc-900 flex-shrink-0">
                    <?php if($user['foto_profil']): ?>
                        <img src="<?= htmlspecialchars($user['foto_profil']) ?>" class="w-full h-full object-cover">
                    <?php else: ?>
                        <div class="w-full h-full flex items-center justify-center text-gray-700 bg-gradient-to-br from-yellow-600 to-orange-500">
                            <i class="fas fa-user text-xl text-white"></i>
                        </div>
                    <?php endif; ?>
                </div>
                <div class="flex-1 min-w-0">
                    <div class="text-[8px] text-yellow-500 font-bold uppercase tracking-widest mb-1 gold-glow">Nama Lengkap</div>
<div class="text-xs text-white font-bold font-military uppercase mb-2 truncate gold-glow"><?= htmlspecialchars($user['nama'] ?? 'PERSONEL') ?></div>
                    

                    <div class="grid grid-cols-2 gap-2 text-xs">
                        <div>
                            <div class="text-[7px] text-gray-500 uppercase">Pangkat</div>
<div class="text-[10px] text-white font-bold uppercase font-military gold-glow"><?= htmlspecialchars($user['pangkat'] ?? 'Serda') ?></div>
                        </div>
                        <div>
                            <div class="text-[7px] text-gray-500 uppercase">NRP</div>
<div class="text-[10px] text-white font-bold font-mono gold-glow"><?= htmlspecialchars($user['username'] ?? 'markas') ?></div>
                        </div>
                    </div>

                    <?php if(isset($user['jabatan'])): ?>
                    <div class="mt-1">
                        <div class="text-[7px] text-emerald-400 uppercase font-bold"><?= htmlspecialchars($user['jabatan']) ?></div>
                    </div>
                    <?php endif; ?>
                </div>
            </div>

            <div class="flex justify-between items-end z-10 pb-1">
                <div class="text-[7px] text-gray-500 leading-tight max-w-[160px]">
                    Diterbitkan secara digital oleh<br>
                    <span class="text-white font-bold text-[8px]">STAF OPS YONIF 859/RBK</span>
                </div>
                <div class="h-12 w-12 bg-white p-0.5 rounded shadow-md">
                    <img src="https://api.qrserver.com/v1/create-qr-code/?size=150x150&data=http://localhost/LOGIN.PHP/dashboard.php?scan=<?= htmlspecialchars($user['username']) ?>" class="w-full h-full rounded">
                </div>
            </div>

            <img src="IMG_2984.PNG" class="bg-logo" alt="Watermark">
        </div>

        <div class="flex gap-4 print:hidden">
            <button onclick="generatePDF()" class="print-btn bg-gradient-to-r from-yellow-500 to-yellow-400 hover:from-yellow-400 hover:to-yellow-300 text-black px-8 py-3 rounded-full font-bold text-sm shadow-2xl hover:shadow-2xl download-btn flex items-center gap-2">
                <i class="fas fa-download mr-2"></i>
                DOWNLOAD PDF
            </button>
            <a href="dashboard.php" class="print-btn bg-gradient-to-r from-yellow-500 to-yellow-400 hover:from-yellow-400 hover:to-yellow-300 text-black px-8 py-3 rounded-full font-bold text-sm shadow-2xl hover:shadow-2xl flex items-center gap-2 border border-yellow-400/30 hover:border-yellow-500/50 transition-all duration-300">
                <i class="fas fa-arrow-left"></i>
                KEMBALI
            </a>
        </div>

        <script>
        function generatePDF() {
            const element = document.querySelector('.card-container');
            html2pdf(element, {
                filename: 'KTA_<?= htmlspecialchars($user['username'] ?? 'personel') ?>.pdf',
                margin: 0,
                jsPDF: { 
                    unit: 'mm', 
                    format: 'a6', 
                    orientation: 'portrait' 
                },
                html2canvas: { 
                    scale: 2,
                    useCORS: true 
                }
            });
        }
        </script>

</body>
</html>

