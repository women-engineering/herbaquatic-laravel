<?php
session_start();
if (empty($_SESSION['user'])) {
    header('location:../index.php');
    exit;
}

require_once __DIR__ . '/../assets/fungsi.php';
require_once __DIR__ . '/../pdf/fpdf17/fpdf.php';
require_once __DIR__ . '/../pdf/phpqrcode/qrlib.php';

$dna = new dna;
$link = $dna->koneksi();
if (!$link) {
    die('Koneksi database gagal.');
}

$pilihan = $_POST['pilihan_gulma'] ?? [];
if (!is_array($pilihan) || count($pilihan) === 0) {
    echo "<script>alert('Pilih minimal satu tanaman gulma terlebih dahulu.'); window.location.replace('index.php?halaman=cetakgulma');</script>";
    exit;
}

$ids = [];
foreach ($pilihan as $rawId) {
    $id = (int)$rawId;
    if ($id > 0) {
        $ids[] = $id;
    }
}
$ids = array_values(array_unique($ids));
if (count($ids) === 0) {
    echo "<script>alert('Pilihan tanaman gulma tidak valid.'); window.location.replace('index.php?halaman=cetakgulma');</script>";
    exit;
}

$tempdir = __DIR__ . '/temp_gulma/';
if (!is_dir($tempdir)) {
    @mkdir($tempdir, 0777, true);
}

$scheme = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
$host = $_SERVER['HTTP_HOST'] ?? 'localhost';
$scriptDir = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? ''));
// Dari .../aquadmin/login naik dua tingkat ke root aplikasi (mis. /herb2/laravel-herb/public)
$appBase = preg_replace('#/aquadmin/login$#', '', $scriptDir);
$baseUrl = rtrim($scheme . '://' . $host . $appBase, '/');

$pdf = new FPDF('P', 'mm', 'A4');
$pdf->SetAutoPageBreak(false);
$pdf->AddPage();
$pdf->SetFont('Helvetica', 'B', 13);
$pdf->Cell(0, 10, 'LABEL QR CODE - DATA TANAMAN GULMA', 0, 1, 'C');
$pdf->Ln(3);

$idList = implode(',', $ids);
$q = mysqli_query($link, "SELECT id_gulma, nama_gulma, foto FROM `data_gulma` WHERE id_gulma IN ($idList) ORDER BY id_gulma ASC");

$y = 28;
$rowHeight = 48;
$perPageMaxY = 260;

while ($q && ($d = mysqli_fetch_assoc($q))) {
    if ($y > $perPageMaxY) {
        $pdf->AddPage();
        $pdf->SetFont('Helvetica', 'B', 13);
        $pdf->Cell(0, 10, 'LABEL QR CODE - DATA TANAMAN GULMA', 0, 1, 'C');
        $y = 28;
    }

    $idG   = (int)$d['id_gulma'];
    $nama  = trim((string)($d['nama_gulma'] ?? 'Tanaman Gulma'));
    $foto  = trim((string)($d['foto'] ?? ''));

    // Kartu pembatas label
    $pdf->SetDrawColor(210, 216, 212);
    $pdf->Rect(15, $y, 180, 40);

    // Foto spesimen (kiri)
    $fotoPath = __DIR__ . '/../foto/gulma/' . $foto;
    $ext = strtolower(pathinfo($fotoPath, PATHINFO_EXTENSION));
    if ($foto !== '' && file_exists($fotoPath) && in_array($ext, ['jpg', 'jpeg', 'png'], true)) {
        $pdf->Image($fotoPath, 21, $y + 5, 30, 30);
    } else {
        $pdf->SetDrawColor(220, 220, 220);
        $pdf->Rect(21, $y + 5, 30, 30);
        $pdf->SetXY(21, $y + 17);
        $pdf->SetFont('Helvetica', '', 7);
        $pdf->Cell(30, 6, 'Tanpa Foto', 0, 0, 'C');
    }

    // Nama tanaman (tengah)
    $pdf->SetXY(57, $y + 10);
    $pdf->SetFont('Helvetica', 'BI', 12);
    $pdf->SetTextColor(8, 43, 30);
    $pdf->MultiCell(92, 6, iconv('UTF-8', 'ISO-8859-1//TRANSLIT', $nama), 0, 'L');

    $pdf->SetXY(57, $y + 24);
    $pdf->SetFont('Helvetica', '', 9);
    $pdf->SetTextColor(95, 108, 101);
    $pdf->Cell(92, 5, 'Koleksi Gulma - Herbaquatic Indonesia', 0, 0, 'L');

    // QR Code (kanan)
    $qrUrl = $baseUrl . '/database?region=gulma&search=' . urlencode($nama);
    $qrFile = $tempdir . 'gulma_qr_' . $idG . '.png';
    QRCode::png($qrUrl, $qrFile, 'H', 8, 1);

    if (file_exists($qrFile)) {
        $pdf->Image($qrFile, 157, $y + 5, 30, 30);
    }

    $pdf->SetTextColor(0, 0, 0);
    $y += $rowHeight;
}

$pdf->Output('I', 'QR_Code_Gulma.pdf');
