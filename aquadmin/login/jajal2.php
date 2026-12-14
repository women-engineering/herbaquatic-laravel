<?php
// Enable error reporting for debugging
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// Database connection
$link = mysqli_connect("localhost", "root", "", "herbaqua_kkp");
if (!$link) {
    die("Connection failed: " . mysqli_connect_error());
}

// Include necessary libraries
require_once("../pdf/fpdf17/fpdf.php");
require_once("../pdf/phpqrcode/qrlib.php");

// Extend FPDF class for custom functionality
class PDF extends FPDF
{
    function SetDash($black = false, $white = false)
    {
        if ($black && $white) {
            $s = sprintf('[%.3f %.3f] 0 d', $black * $this->k, $white * $this->k);
        } else {
            $s = '[] 0 d';
        }
        $this->_out($s);
    }
}

// Create temporary directory for storing QR codes
$tempdir = "temp3/";
if (!file_exists($tempdir)) {
    if (!mkdir($tempdir, 0777, true)) {
        die('Failed to create folders...');
    }
}

// Retrieve selected options from form submission
$pilihan = $_POST['pilihan2'] ?? [];
if (!is_array($pilihan) || count($pilihan) === 0) {
    echo "<script>alert('Pilih minimal satu tanaman Dunia terlebih dahulu.'); window.location.replace('index.php?halaman=cetakkk');</script>";
    exit;
}
$c = count($pilihan);

// Generate QR codes for selected options
for ($i = 0; $i < $c; $i++) {
    $q = mysqli_query($link, "SELECT id_dunia, commoname, kingdom, ordo, family, genus, species, foto FROM dunia WHERE id_dunia='$pilihan[$i]'");
    if (!$q) {
        die('Error: ' . mysqli_error($link));
    }
    $d = mysqli_fetch_row($q);
    if (!$d) {
        die('Error fetching row: ' . mysqli_error($link));
    }

    // Generate QR code for each entry
    $isi_teks1 = 'http://herbaquatic.id/leaf.php?p=plant&pk=' . $d[0];
    $namafile1 = $d[1] . ".png";
    $quality1 = 'H';
    $ukuran1 = 10;
    $padding1 = 0;

    QRCode::png($isi_teks1, $tempdir . $namafile1, $quality1, $ukuran1, $padding1);
}

// Create PDF document
$pdf = new PDF('p', 'mm', 'A4');
$pdf->AddPage();
$pdf->SetFont('Helvetica', '', 11);
$k = 17;
$j = 17;
$h = 35;

// Populate PDF with fetched data and QR codes
for ($i = 0; $i < $c; $i++) {
    $q = mysqli_query($link, "SELECT id_dunia, commoname, kingdom, ordo, family, genus, species, foto FROM dunia WHERE id_dunia='$pilihan[$i]'");
    if (!$q) {
        die('Error: ' . mysqli_error($link));
    }

    while ($d = mysqli_fetch_row($q)) {
        $pdf->Cell(47);
        $pdf->Cell(40, 10, $d[1], 0, 1, 'C');

        $qrImagePath = $tempdir . $d[1] . '.png';
        if (file_exists($qrImagePath)) {
            $pdf->Image($qrImagePath, 65, $k, 25, 25);
        } else {
            die('QR image not found: ' . $qrImagePath);
        }

        $fotoPath = '../foto/' . $d[7];
        if (file_exists($fotoPath) && in_array(pathinfo($fotoPath, PATHINFO_EXTENSION), ['jpg', 'jpeg', 'png'])) {
            $pdf->Image($fotoPath, 20, $j, 25, 25);
        } else {
            $pdf->SetXY(20, $j);
            $pdf->Cell(25, 25, 'Tidak Ada Gambar', 0, 0, 'C');
        }

        $pdf->Ln($h);

        // Adjust positions for the next item
        if ($k <= 210) {
            $k += 45;
            $j += 45;
        } elseif ($k >= 211) {
            $k -= 225;
            $j -= 225;
        }
    }
}

// Output the PDF to the browser
$pdf->Output();
?>
