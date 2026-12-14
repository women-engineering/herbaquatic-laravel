<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');

include "aset/fungsi.php";
$dnaObj = new dna;
$link   = $dnaObj->koneksi();

// Parameter
$keyword    = isset($_GET['keyword']) ? trim($_GET['keyword']) : '';
$id_spesies = isset($_GET['spesies']) ? intval($_GET['spesies']) : 0;
$warna      = isset($_GET['warna'])   ? trim($_GET['warna'])    : '';
$has_dna    = isset($_GET['has_dna']) ? $_GET['has_dna']        : '';

// Build WHERE
$conditions = [];
$params     = [];
$types      = '';

if ($keyword !== '') {
    $conditions[] = "(d.nama_daun LIKE ? OR s.nama_spesies LIKE ?)";
    $kw = "%$keyword%";
    $params[] = $kw;
    $params[] = $kw;
    $types   .= 'ss';
}

if ($id_spesies > 0) {
    $conditions[] = "d.id_spesies = ?";
    $params[] = $id_spesies;
    $types   .= 'i';
}

if ($warna !== '') {
    $conditions[] = "(d.warna_tua LIKE ? OR d.warna_muda LIKE ?)";
    $wn = "%$warna%";
    $params[] = $wn;
    $params[] = $wn;
    $types   .= 'ss';
}

if ($has_dna === '1') {
    $conditions[] = "(d.dna IS NOT NULL AND d.dna != '')";
}

$where = count($conditions) > 0 ? 'WHERE ' . implode(' AND ', $conditions) : '';

$sql = "SELECT d.id, d.nama_daun, d.warna_tua, d.warna_muda,
               d.ukuran_panjang, d.ukuran_lebar, d.foto,
               d.panjang_dna, d.dna,
               s.nama_spesies
        FROM data d
        LEFT JOIN spesies s ON d.id_spesies = s.id_spesies
        $where
        ORDER BY d.nama_daun ASC
        LIMIT 60";

$stmt = $link->prepare($sql);

if (count($params) > 0) {
    $stmt->bind_param($types, ...$params);
}

$stmt->execute();
$result = $stmt->get_result();

$data = [];
while ($row = $result->fetch_assoc()) {
    $data[] = [
        'id'           => $row['id'],
        'nama_daun'    => $row['nama_daun'],
        'spesies'      => $row['nama_spesies'],
        'warna_tua'    => $row['warna_tua'],
        'warna_muda'   => $row['warna_muda'],
        'panjang'      => $row['ukuran_panjang'],
        'lebar'        => $row['ukuran_lebar'],
        'foto'         => $row['foto'],
        'has_dna'      => (!empty($row['dna'])) ? 1 : 0,
        'panjang_dna'  => $row['panjang_dna'],
    ];
}

$stmt->close();

echo json_encode([
    'status' => 'ok',
    'count'  => count($data),
    'data'   => $data
]);
?>
