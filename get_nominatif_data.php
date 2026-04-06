<?php
// get_nominatif_data.php - AJAX endpoint for nominatif lookup
require_once 'config.php';

// Download PhpSpreadsheet manually if not installed:
// https://github.com/PHPOffice/PhpSpreadsheet/archive/refs/heads/main.zip
// Extract to vendor/phpoffice/phpspreadsheet/
// require_once 'vendor/phpoffice/phpspreadsheet/src/Bootstrap.php'; // Extract first
echo json_encode(['found' => false, 'error' => 'Setup PhpSpreadsheet: https://github.com/PHPOffice/PhpSpreadsheet/archive/refs/heads/main.zip → PhpSpreadsheet-main/src/ to vendor/phpoffice/phpspreadsheet/src/']);
exit;

use PhpOffice\PhpSpreadsheet\IOFactory;

header('Content-Type: application/json');

if (isset($_GET['nama'])) {
    $query = trim($_GET['nama']);
    if (strlen($query) < 1) {
        echo json_encode(['found' => false]);
        exit;
    }

    $file = 'nominatif/NOMINATIF YON TP 859 terbaru.xlsx';
    if (!file_exists($file)) {
        echo json_encode(['found' => false, 'error' => 'Excel file not found: ' . $file]);
        exit;
    }

    try {
        $spreadsheet = IOFactory::load($file);
        $sheet = $spreadsheet->getActiveSheet();
        $data = $sheet->toArray(null, true, true, true); // Better handling

        $headers = array_map('trim', $data[1] ?? []); // Assume row 1 headers
        $namaCol = false;
        $pangkatCol = false;
        $jabatanCol = false;

        foreach ($headers as $colIdx => $header) {
            $upper = strtoupper(trim($header ?? ''));
            if ($upper === 'NAMA') $namaCol = $colIdx;
            if ($upper === 'PANGKAT') $pangkatCol = $colIdx;
            if ($upper === 'JABATAN' || $upper === 'KOMPI') $jabatanCol = $colIdx;
        }

        if ($namaCol === false) {
            echo json_encode(['found' => false, 'error' => 'NAMA column not found']);
            exit;
        }

        $bestMatch = null;
        $bestScore = 0;

        foreach ($data as $rowIdx => $row) {
            if ($rowIdx <= 1) continue; // Skip headers
            $nama = trim((string)($row[$namaCol] ?? ''));
            if (empty($nama)) continue;

            // Fuzzy score: exact (10), starts with (7), contains (5), levenshtein <=3 (3+)
            $score = 0;
            if (strcasecmp($nama, $query) === 0) $score = 10;
            elseif (stripos($nama, $query) === 0) $score = 7;
            elseif (stripos($nama, $query) !== false) $score = 5;
            elseif (levenshtein(strtolower($nama), strtolower($query)) <= 3) $score = 3 + (strlen($query) / 10);

            if ($score > $bestScore) {
                $pangkat = trim((string)($row[$pangkatCol] ?? ''));
                $jabatan = trim((string)($row[$jabatanCol] ?? ''));
                $bestMatch = [
                    'nama' => $nama,
                    'pangkat' => $pangkat,
                    'jabatan' => $jabatan,
                    'score' => $score
                ];
                $bestScore = $score;
            }
        }

        if ($bestMatch && $bestScore >= 3) {
            echo json_encode(['found' => true, 'data' => $bestMatch]);
        } else {
            echo json_encode(['found' => false, 'message' => 'No good match found']);
        }
    } catch (Exception $e) {
        echo json_encode(['found' => false, 'error' => $e->getMessage()]);
    }
} else {
    echo json_encode(['found' => false]);
}
?>


