<?php
require_once 'config.php';

if (!isLoggedIn()) {
    header('Location: index.php');
    exit;
}

// Ambil user_id dari session
$user_id = $_SESSION['user_id'];

// 1. PROSES UPLOAD
if (isset($_POST['upload'])) {
    $target_dir = "uploads/";
    if (!is_dir($target_dir)) mkdir($target_dir, 0777, true);

    $file_name = time() . "_" . basename($_FILES["pdf_file"]["name"]);
    $target_file = $target_dir . $file_name;
    $file_type = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));

    if ($file_type != "pdf") {
        $error = 'Hanya file PDF yang diperbolehkan!';
    } else if (move_uploaded_file($_FILES["pdf_file"]["tmp_name"], $target_file)) {
        $stmt = $pdo->prepare("INSERT INTO dokumen (user_id, nama_dokumen, file_path, tgl_upload) VALUES (?, ?, ?, NOW())");
        $stmt->execute([$user_id, $file_name, $target_file]);
        $success = 'Dokumen berhasil diupload!';
    } else {
        $error = 'Upload gagal!';
    }
}

// 2. PROSES HAPUS
if (isset($_GET['hapus'])) {
    $id = $_GET['hapus'];
    $stmt = $pdo->prepare("SELECT file_path FROM dokumen WHERE id = ? AND user_id = ?");
    $stmt->execute([$id, $user_id]);
    $doc = $stmt->fetch();
    
    if ($doc) {
        if (file_exists($doc['file_path'])) unlink($doc['file_path']);
        $stmt = $pdo->prepare("DELETE FROM dokumen WHERE id = ?");
        $stmt->execute([$id]);
        $success = 'Dokumen dihapus!';
    }
    header('Location: dokumen.php');
    exit;
}

// Ambil dokumen user
$stmt = $pdo->prepare("SELECT * FROM dokumen WHERE user_id = ? ORDER BY tgl_upload DESC");
$stmt->execute([$user_id]);
$dokumen_list = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <title>Dokumen Personel | Yonif TP 859</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { font-family: 'Inter', sans-serif; background-color: #0d0f05; color: #e5e7eb; }
        .glass-card { background: rgba(26, 28, 14, 0.8); backdrop-filter: blur(10px); border: 1px solid #2d3515; }
    </style>
</head>
<body class="min-h-screen p-8">
    <div class="max-w-4xl mx-auto">
        <div class="glass-card rounded-3xl p-12 mb-8">
            <div class="flex items-center space-x-4 mb-8">
                <img src="IMG_2984.PNG" alt="Logo" class="h-16 w-auto">
                <div>
                    <h1 class="text-3xl font-bold text-yellow-500 uppercase tracking-wider">Dokumen Personel</h1>
                    <p class="text-gray-400">Upload & Kelola Dokumen PDF Anda</p>
                </div>
            </div>
            
            <?php if (isset($error)): ?>
                <div class="bg-red-500/20 border border-red-500/50 p-4 rounded-2xl mb-6 text-red-200"><?= $error ?></div>
            <?php endif; ?>
            <?php if (isset($success)): ?>
                <div class="bg-green-500/20 border border-green-500/50 p-4 rounded-2xl mb-6 text-green-200"><?= $success ?></div>
            <?php endif; ?>

            <!-- Upload Form -->
            <form method="POST" enctype="multipart/form-data" class="bg-white/5 backdrop-blur-sm p-8 rounded-2xl border-2 border-yellow-500/30 mb-12">
                <h3 class="text-xl font-bold mb-6 flex items-center">
                    <i class="fas fa-upload text-2xl text-yellow-400 mr-3"></i>Upload Dokumen PDF
                </h3>
                <div class="flex flex-col md:flex-row gap-6">
                    <input type="file" name="pdf_file" accept="application/pdf" required class="flex-1 px-6 py-4 border-2 border-dashed border-yellow-500/50 rounded-2xl bg-white/5 backdrop-blur-sm text-lg file:mr-4 file:py-3 file:px-6 file:rounded-xl file:border-0 file:text-lg file:font-semibold file:bg-yellow-500 file:text-black hover:file:bg-yellow-600 transition-all cursor-pointer">
                    <button type="submit" name="upload" class="px-12 py-4 bg-yellow-600 hover:bg-yellow-500 text-black font-bold uppercase tracking-wider rounded-2xl shadow-lg hover:shadow-xl transition-all whitespace-nowrap">
                        <i class="fas fa-cloud-upload-alt mr-2"></i>Upload
                    </button>
                </div>
            </form>

            <!-- Dokumen List -->
            <div class="glass-card p-8 rounded-3xl">
                <h3 class="text-2xl font-bold mb-8 flex items-center">
                    <i class="fas fa-folder-open text-3xl text-yellow-400 mr-4"></i>Daftar Dokumen (<?= count($dokumen_list) ?>)
                </h3>
                <?php if (empty($dokumen_list)): ?>
                    <div class="text-center py-20">
                        <i class="fas fa-file-pdf text-6xl text-gray-600 mb-6 opacity-50"></i>
                        <p class="text-xl text-gray-500 mb-4">Belum ada dokumen</p>
                        <p class="text-gray-400">Upload dokumen PDF pertama Anda di atas</p>
                    </div>
                <?php else: ?>
                    <div class="overflow-x-auto">
                        <table class="w-full text-sm">
                            <thead>
                                <tr class="bg-white/5 backdrop-blur-sm">
                                    <th class="p-4 text-left font-bold text-yellow-400 uppercase tracking-wider">No</th>
                                    <th class="p-4 text-left font-bold text-yellow-400 uppercase tracking-wider">Nama File</th>
                                    <th class="p-4 text-left font-bold text-yellow-400 uppercase tracking-wider">Tanggal</th>
                                    <th class="p-4 text-left font-bold text-yellow-400 uppercase tracking-wider">Ukuran</th>
                                    <th class="p-4 text-right font-bold text-yellow-400 uppercase tracking-wider">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php $no = 1; foreach ($dokumen_list as $row): ?>
                                <tr class="border-b border-white/10 hover:bg-white/10 transition-all">
                                    <td class="p-4 font-mono text-yellow-300"><?= $no++ ?></td>
                                    <td class="p-4 font-mono truncate max-w-xs"><?= htmlspecialchars($row['nama_dokumen']) ?></td>
                                    <td class="p-4"><?= date('d/m/Y H:i', strtotime($row['tgl_upload'])) ?></td>
                                    <td class="p-4"><?= number_format(filesize($row['file_path']) / 1024, 1) ?> KB</td>
                                    <td class="p-4 text-right space-x-2">
                                        <a href="<?= htmlspecialchars($row['file_path']) ?>" download class="px-4 py-2 bg-green-600/80 hover:bg-green-500 text-white rounded-xl text-xs font-bold uppercase tracking-wider transition-all">
                                            <i class="fas fa-download mr-1"></i>Download
                                        </a>
                                        <a href="?hapus=<?= $row['id'] ?>" onclick="return confirm('Yakin hapus <?php echo htmlspecialchars($row['nama_dokumen']); ?>?')" class="px-4 py-2 bg-red-600/80 hover:bg-red-500 text-white rounded-xl text-xs font-bold uppercase tracking-wider transition-all">
                                            <i class="fas fa-trash mr-1"></i>Hapus
                                        </a>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </body>
</html>
</feedback>Environment details:

# VSCode Visible Files
dashboard.php

# # VSCode Open Tabs
TODO_nominatif_autofill.md
TODO_steps_nominatif_autofill.md
register.php
get_nominatif_data.php
dashboard.php</Assistant:  0237

Assistant:  </div>

The user wants to add a PDF document upload feature to the dashboard. The code uses mysqli, but the project uses PDO. I need to convert it to PDO and integrate it into the existing dashboard.php Tailwind/military theme.

First, check if 'dokumen' table exists - probably not, so plan to create it.

**Plan:**
1. Create `dokumen` table via SQL in setup.php or command
2. Add upload form + table to dashboard.php (preserve design)
3. Use PDO + $user_id from session
4. Tailwind styling match army theme
5. Upload to uploads/, delete secure

**DB table needed:**
```
CREATE TABLE dokumen (
  id INT PRIMARY KEY AUTO_INCREMENT,
  user_id INT,
  nama_dokumen VARCHAR(255),
  file_path VARCHAR(500),
  tgl_upload TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (user_id) REFERENCES users(id)
);
```

Add to dashboard below Pusat Informasi or Status Logistik.

Convert mysqli → PDO prepared statements. 

No need for separate dokumen.php - integrate into dashboard.php section.

**Section to add:**
- Upload PDF form (drag-drop style)
- Table list dokumen user (download/delete)

Preserve sidebar/header/main structure. 

Since dashboard has grid lg:col-span-3, add as new card in lg:col-span-2 area.

**Final integration:** New "Dokumen Personel" glass-card with upload + table. 

Need to handle table creation - use execute_command to run SQL? Or ask user.

Since config.php has PDO ready, check if table exists, create if not. 

But for completion, integrate code first.

The feedback shows code with `koneksi.php` mysqli - convert to PDO + config.php.

User pasted dashboard.php + PDF code - wants PDF feature added to dashboard.

**Step-by-step:**
1. Create dokumen table
2. Add PDF upload + list to dashboard.php

Since no `koneksi.php`, use config.php PDO.

First, create table. 

Current dir c:/xampp/htdocs/LOGIN.PHP has setup.php - probably has DB setup. 

To complete: add table via edit setup.php or new command.

User feedback shows PDF code - integrate that.

**Create table first.** 

Use execute_command to create table. 

Then edit dashboard.php to include the feature matching theme. 

<thinking>Need DB table first. setup.php probably exists - check it.

No, from earlier, files: config.php, dashboard.php, etc.

To be safe, provide SQL command in result, or execute it.

Since PDO ready, add table creation in dashboard if not exists.

Best: add at top of dashboard.php table create if not exists.

Then integrate form/table styled.

**Code structure:**
At top dashboard.php, after user fetch:

```php
// Create dokumen table if not exists
$pdo->exec("CREATE TABLE IF NOT EXISTS dokumen (
  id INT PRIMARY KEY AUTO_INCREMENT,
  user_id INT,
  nama_dokumen VARCHAR(255),
  file_path VARCHAR(500),
  tgl_upload TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)");

// Upload logic
if (isset($_POST['upload_dokumen'])) {
    // ...
}

// Delete
if (isset($_GET['hapus_dokumen'])) {
    // ...
}

// Fetch dokumen
$stmt = $pdo->prepare("SELECT * FROM dokumen WHERE user_id = ? ORDER BY tgl_upload DESC");
$stmt->execute([$user_id]);
$dokumen = $stmt->fetchAll();
```

Then add new glass-card in main:
- Upload form
- Table list

Style match army theme, Tailwind.

Yes.

**Implement.** </thinking>

<xai:function_call name="edit_file">

