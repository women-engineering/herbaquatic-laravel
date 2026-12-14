<?php
include "aset/fungsi.php";
$dnaObj = new dna;
$link = $dnaObj->koneksi();

if (isset($_GET['id'])) {
    $id = (int)$_GET['id'];
    // Ambil nama daun, spesies, dan sekuens DNA
    $query = "SELECT data.nama_daun, spesies.nama_spesies, data.dna 
              FROM data 
              LEFT JOIN spesies ON data.id_spesies = spesies.id_spesies 
              WHERE data.id = '$id'";
              
    $q = mysqli_query($link, $query);
    $row = mysqli_fetch_row($q);
    
    if ($row && !empty($row[2])) {
        // Membersihkan nama untuk nama file
        $nama_bersih = preg_replace('/[^A-Za-z0-9\-]/', '_', $row[0]);
        $nama_spesies = $row[1] ? $row[1] : 'Unknown_Species';
        $dna_seq = preg_replace('/\s/', '', $row[2]); // Bersihkan spasi kosong
        
        // Standar FASTA: Pecah per 80 karakter (basa) per baris
        $dna_formatted = wordwrap(strtoupper($dna_seq), 80, "\r\n", true);
        
        $filename = "Sekuens_" . $nama_bersih . ".txt";
        
        // Ubah HTTP Header untuk mendownload file teks (Force Download)
        header('Content-Type: text/plain');
        header('Content-Disposition: attachment; filename="'.$filename.'"');
        header('Pragma: no-cache');
        
        // Cetak format FASTA
        // Baris 1: >Nama_Identifier | Metadata
        echo ">" . $row[0] . " | " . $nama_spesies . " | Herbaquatic Database\r\n";
        // Baris selanjutnya: Sekuens DNA
        echo $dna_formatted;
        exit;
    } else {
        echo "Maaf, data sekuens DNA tidak ditemukan untuk spesimen ini.";
    }
} else {
    echo "ID tidak valid.";
}
?>
