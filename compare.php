<?php
    include "aset/fungsi.php";
    $dna = new dna;
    $link = $dna->koneksi();

    // Ambil semua daftar tanaman untuk dropdown pilihan
    $allPlants = [];
    $q_all = mysqli_query($link, "SELECT id, nama_daun FROM data ORDER BY nama_daun ASC");
    if($q_all){
        while($row = mysqli_fetch_assoc($q_all)){
            $allPlants[] = $row;
        }
    }

    $id1 = isset($_GET['id1']) ? (int)$_GET['id1'] : 0;
    $id2 = isset($_GET['id2']) ? (int)$_GET['id2'] : 0;

    $plant1 = null;
    $plant2 = null;

    if ($id1 > 0) {
        $q1 = mysqli_query($link, "SELECT id,nama_daun,id_spesies,id_ujungdaun,id_tepidaun,warna_tua,warna_muda,ukuran_panjang,ukuran_lebar,id_permukaan,id_dudukan,id_pangkal,id_bentuk,id_tulang,nama,panjang_dna,dna,foto FROM data WHERE id='$id1'");
        $plant1 = mysqli_fetch_row($q1);
    }
    if ($id2 > 0) {
        $q2 = mysqli_query($link, "SELECT id,nama_daun,id_spesies,id_ujungdaun,id_tepidaun,warna_tua,warna_muda,ukuran_panjang,ukuran_lebar,id_permukaan,id_dudukan,id_pangkal,id_bentuk,id_tulang,nama,panjang_dna,dna,foto FROM data WHERE id='$id2'");
        $plant2 = mysqli_fetch_row($q2);
    }

    // Fungsi kecil untuk memproses data tanaman
    function processPlantData($plant, $dnaObj) {
        if(!$plant) return null;
        $data = [];
        $data['nama']      = $plant[1];
        $data['spesies']   = $dnaObj->spesies($plant[2]);
        $data['ujung']     = $dnaObj->ujungdaun($plant[3]);
        $data['tepi']      = $dnaObj->tepidaun($plant[4]);
        $data['permukaan'] = $dnaObj->permukaandaun($plant[9]);
        $data['pangkal']   = $dnaObj->pangkaldaun($plant[11]);
        $data['bentuk']    = $dnaObj->bentukdaun($plant[12]);
        $data['tulang']    = $dnaObj->tulangdaun($plant[13]);
        $data['foto']      = $plant[17];
        
        $data['p'] = floatval($plant[7]);
        $data['l'] = floatval($plant[8]);
        
        $dnaStr = $plant[16];
        $len = strlen(preg_replace('/\s/', '', $dnaStr));
        $countG = substr_count(strtoupper($dnaStr), 'G');
        $countC = substr_count(strtoupper($dnaStr), 'C');
        $data['gc']  = ($len > 0) ? round(($countG + $countC) / $len * 100, 1) : 0;
        $data['len'] = $plant[15];
        return $data;
    }

    $data1 = processPlantData($plant1, $dna);
    $data2 = processPlantData($plant2, $dna);

    // Fungsi untuk membandingkan teks
    function renderDiff($val1, $val2) {
        if(!$val1 || !$val2) return '';
        if($val1 === $val2) {
            return '<span class="badge match"><ion-icon name="checkmark-circle"></ion-icon> SAMA</span>';
        } else {
            return '<span class="badge diff"><ion-icon name="close-circle"></ion-icon> BEDA</span>';
        }
    }

    // Fungsi untuk membandingkan angka (ukuran)
    function renderSizeDiff($val1, $val2) {
        if(!$val1 || !$val2) return '';
        if($val1 > $val2) {
            return '<span class="badge win"><ion-icon name="arrow-up-circle"></ion-icon> LEBIH BESAR</span>';
        } elseif($val1 < $val2) {
            return '<span class="badge lose"><ion-icon name="arrow-down-circle"></ion-icon> LEBIH KECIL</span>';
        } else {
            return '<span class="badge match"><ion-icon name="checkmark-circle"></ion-icon> SAMA</span>';
        }
    }
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Komparasi Cerdas — Herbaquatic</title>
    <link rel="shortcut icon" type="image/x-icon" href="aquadmin/images/favicon1.ico">

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&family=Playfair+Display:ital,wght@0,700;1,600&display=swap" rel="stylesheet">
    <!-- Ionicons -->
    <script type="module" src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.esm.js"></script>
    <script nomodule src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.js"></script>

    <style>
        :root {
            --green-900: #052e16; --green-800: #065f46; --green-700: #047857;
            --green-600: #059669; --green-500: #10b981; --green-400: #34d399;
            --green-300: #6ee7b7; --slate-800: #1e293b; --slate-700: #334155;
            --slate-400: #94a3b8; --white: #ffffff;
            --glass-bg: rgba(255,255,255,0.06);
            --glass-border: rgba(255,255,255,0.12);
        }
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: 'Inter', sans-serif;
            background: linear-gradient(135deg, #020d07 0%, #041a0e 40%, #062b18 100%);
            min-height: 100vh; color: var(--white);
        }
        /* Topbar */
        .topbar {
            position: sticky; top: 0; z-index: 1000;
            display: flex; align-items: center; justify-content: space-between;
            padding: 14px 32px;
            background: rgba(5, 15, 10, 0.85); backdrop-filter: blur(16px);
            border-bottom: 1px solid var(--glass-border);
        }
        .back-btn {
            display: inline-flex; align-items: center; gap: 8px;
            padding: 8px 18px; background: var(--glass-bg);
            border: 1px solid var(--glass-border); border-radius: 50px;
            color: var(--green-300); text-decoration: none; font-size: 14px; font-weight: 500;
        }
        .back-btn:hover { background: rgba(52,211,153,0.15); border-color: var(--green-400); color: var(--green-400); }
        
        .container { max-width: 1200px; margin: 40px auto; padding: 0 24px; }
        .page-title { text-align: center; font-family: 'Playfair Display', serif; font-size: 2.5rem; margin-bottom: 10px; color: var(--green-400); }
        .page-subtitle { text-align: center; color: var(--slate-400); margin-bottom: 40px; }
        
        /* Form Pemilihan */
        .select-form {
            display: flex; gap: 20px; justify-content: center; align-items: flex-end;
            margin-bottom: 50px; background: var(--glass-bg); padding: 24px;
            border-radius: 20px; border: 1px solid var(--glass-border);
        }
        .form-group { display: flex; flex-direction: column; gap: 8px; flex: 1; max-width: 300px; }
        .form-group label { font-size: 13px; font-weight: 600; color: var(--green-300); }
        .form-group select {
            padding: 12px; border-radius: 10px; border: 1px solid var(--glass-border);
            background: rgba(0,0,0,0.5); color: white; font-family: 'Inter', sans-serif;
            outline: none;
        }
        .form-group select option { background: var(--green-900); }
        .btn-compare {
            padding: 12px 24px; border-radius: 10px; border: none;
            background: var(--green-600); color: white; font-weight: 600; cursor: pointer;
            height: 44px; display: inline-flex; align-items: center; gap: 8px; transition: 0.3s;
        }
        .btn-compare:hover { background: var(--green-500); transform: translateY(-2px); }

        /* Area Komparasi */
        .compare-grid {
            display: grid; grid-template-columns: 1fr 1fr; gap: 30px;
        }
        .compare-card {
            background: var(--glass-bg); border: 1px solid var(--glass-border);
            border-radius: 20px; overflow: hidden; display: flex; flex-direction: column;
            position: relative;
        }
        .img-box { width: 100%; height: 250px; background: #000; position: relative; }
        .img-box img { width: 100%; height: 100%; object-fit: cover; opacity: 0.8; }
        .plant-title { padding: 20px; text-align: center; border-bottom: 1px solid var(--glass-border); }
        .plant-title h2 { font-family: 'Playfair Display', serif; font-size: 1.8rem; }
        .plant-title p { color: var(--green-400); font-style: italic; font-size: 1.1rem; }
        
        .compare-table { width: 100%; border-collapse: collapse; }
        .compare-table th {
            text-align: left; padding: 12px 20px; font-size: 11px;
            text-transform: uppercase; letter-spacing: 1px; color: var(--green-500);
            background: rgba(0,0,0,0.3); border-bottom: 1px solid var(--glass-border);
        }
        .compare-table td {
            padding: 14px 20px; border-bottom: 1px solid rgba(255,255,255,0.05);
            font-size: 15px; font-weight: 500;
            display: flex; align-items: center; justify-content: space-between;
        }
        .td-label { flex-shrink:0; width: 120px; color: var(--slate-400); font-size: 13px; }
        .td-value { flex-grow: 1; text-align: right; }
        
        /* Badges for Smart Diff */
        .badge {
            display: inline-flex; align-items: center; gap: 4px;
            padding: 4px 8px; border-radius: 6px; font-size: 10px; font-weight: 700;
            margin-left: 10px; letter-spacing: 0.5px;
        }
        .badge.match { background: rgba(16,185,129,0.15); color: #4ade80; border: 1px solid rgba(74,222,128,0.3); }
        .badge.diff { background: rgba(239,68,68,0.15); color: #f87171; border: 1px solid rgba(248,113,113,0.3); }
        .badge.win { background: rgba(59,130,246,0.15); color: #60a5fa; border: 1px solid rgba(96,165,250,0.3); }
        .badge.lose { background: rgba(156,163,175,0.15); color: #9ca3af; border: 1px solid rgba(156,163,175,0.3); }

        /* Empty State */
        .empty-state { text-align: center; padding: 60px 20px; color: var(--slate-400); font-style: italic; }
        .empty-state ion-icon { font-size: 48px; color: var(--slate-700); margin-bottom: 10px; }
    </style>
</head>
<body>

<nav class="topbar">
    <a href="plannt.php" class="back-btn">
        <ion-icon name="arrow-back-outline"></ion-icon> Kembali ke Katalog
    </a>
    <div style="font-size: 14px; color: var(--slate-400); display: flex; align-items: center; gap: 8px;">
        <ion-icon name="hardware-chip-outline" style="color: var(--green-500); font-size: 18px;"></ion-icon>
        Analisis Komparasi Cerdas
    </div>
</nav>

<div class="container">
    <h1 class="page-title">Analisis Komparasi</h1>
    <p class="page-subtitle">Sistem otomatis mendeteksi perbedaan morfologi dan ukuran secara cerdas (Smart Diff).</p>

    <!-- Form Pemilihan -->
    <form action="" method="GET" class="select-form">
        <div class="form-group">
            <label>Spesimen Kiri</label>
            <select name="id1" required>
                <option value="">-- Pilih Tanaman 1 --</option>
                <?php foreach($allPlants as $p): ?>
                    <option value="<?= $p['id'] ?>" <?= ($id1 == $p['id']) ? 'selected' : '' ?>>
                        <?= htmlspecialchars($p['nama_daun']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="form-group">
            <label>Spesimen Kanan</label>
            <select name="id2" required>
                <option value="">-- Pilih Tanaman 2 --</option>
                <?php foreach($allPlants as $p): ?>
                    <option value="<?= $p['id'] ?>" <?= ($id2 == $p['id']) ? 'selected' : '' ?>>
                        <?= htmlspecialchars($p['nama_daun']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        <button type="submit" class="btn-compare">
            <ion-icon name="search-outline"></ion-icon> Analisis Sekarang
        </button>
    </form>

    <?php if($id1 > 0 && $id2 > 0): ?>
        <div class="compare-grid">
            <!-- Kolom Tanaman 1 -->
            <div class="compare-card">
                <?php if($data1): ?>
                    <div class="img-box">
                        <img src="aquadmin/foto/<?= htmlspecialchars($data1['foto']) ?>" onerror="this.src='adex/assets/images/hero-slide-1.jpg'">
                    </div>
                    <div class="plant-title">
                        <h2><?= htmlspecialchars($data1['nama']) ?></h2>
                        <p><?= $data1['spesies'] ?></p>
                    </div>
                    
                    <table class="compare-table">
                        <tr><th colspan="2"><ion-icon name="resize-outline"></ion-icon> Dimensi Fisik</th></tr>
                        <tr>
                            <td class="td-label">Panjang Daun</td>
                            <td class="td-value">
                                <?= $data1['p'] ?> cm
                                <?= ($data2) ? renderSizeDiff($data1['p'], $data2['p']) : '' ?>
                            </td>
                        </tr>
                        <tr>
                            <td class="td-label">Lebar Daun</td>
                            <td class="td-value">
                                <?= $data1['l'] ?> cm
                                <?= ($data2) ? renderSizeDiff($data1['l'], $data2['l']) : '' ?>
                            </td>
                        </tr>

                        <tr><th colspan="2"><ion-icon name="leaf-outline"></ion-icon> Analisis Morfologi</th></tr>
                        <tr>
                            <td class="td-label">Ujung Daun</td>
                            <td class="td-value"><?= $data1['ujung'] ?> <?= ($data2) ? renderDiff($data1['ujung'], $data2['ujung']) : '' ?></td>
                        </tr>
                        <tr>
                            <td class="td-label">Tepi Daun</td>
                            <td class="td-value"><?= $data1['tepi'] ?> <?= ($data2) ? renderDiff($data1['tepi'], $data2['tepi']) : '' ?></td>
                        </tr>
                        <tr>
                            <td class="td-label">Bentuk Daun</td>
                            <td class="td-value"><?= $data1['bentuk'] ?> <?= ($data2) ? renderDiff($data1['bentuk'], $data2['bentuk']) : '' ?></td>
                        </tr>
                        <tr>
                            <td class="td-label">Pangkal Daun</td>
                            <td class="td-value"><?= $data1['pangkal'] ?> <?= ($data2) ? renderDiff($data1['pangkal'], $data2['pangkal']) : '' ?></td>
                        </tr>
                        <tr>
                            <td class="td-label">Permukaan</td>
                            <td class="td-value"><?= $data1['permukaan'] ?> <?= ($data2) ? renderDiff($data1['permukaan'], $data2['permukaan']) : '' ?></td>
                        </tr>
                        
                        <tr><th colspan="2"><ion-icon name="flask-outline"></ion-icon> Analisis Genetik (DNA)</th></tr>
                        <tr>
                            <td class="td-label">Panjang DNA</td>
                            <td class="td-value">
                                <?= $data1['len'] ?> bp
                                <?= ($data2) ? renderSizeDiff($data1['len'], $data2['len']) : '' ?>
                            </td>
                        </tr>
                        <tr>
                            <td class="td-label">Kandungan GC</td>
                            <td class="td-value">
                                <span style="color:#c084fc; font-weight:700;"><?= $data1['gc'] ?>%</span>
                                <?= ($data2) ? renderSizeDiff($data1['gc'], $data2['gc']) : '' ?>
                            </td>
                        </tr>
                    </table>
                    <div style="padding: 20px; text-align: center;">
                        <a href="leaf.php?p=leaf&pk=<?= $id1 ?>" class="back-btn" style="background:var(--green-600); color:white; border:none; width: 100%; justify-content: center;">Buka Lembar Spesimen</a>
                    </div>
                <?php else: ?>
                    <div class="empty-state"><ion-icon name="alert-circle-outline"></ion-icon><p>Data tanaman 1 tidak ditemukan.</p></div>
                <?php endif; ?>
            </div>

            <!-- Kolom Tanaman 2 -->
            <div class="compare-card">
                <?php if($data2): ?>
                    <div class="img-box">
                        <img src="aquadmin/foto/<?= htmlspecialchars($data2['foto']) ?>" onerror="this.src='adex/assets/images/hero-slide-1.jpg'">
                    </div>
                    <div class="plant-title">
                        <h2><?= htmlspecialchars($data2['nama']) ?></h2>
                        <p><?= $data2['spesies'] ?></p>
                    </div>

                    <table class="compare-table">
                        <tr><th colspan="2"><ion-icon name="resize-outline"></ion-icon> Dimensi Fisik</th></tr>
                        <tr>
                            <td class="td-label">Panjang Daun</td>
                            <td class="td-value">
                                <?= $data2['p'] ?> cm
                                <?= ($data1) ? renderSizeDiff($data2['p'], $data1['p']) : '' ?>
                            </td>
                        </tr>
                        <tr>
                            <td class="td-label">Lebar Daun</td>
                            <td class="td-value">
                                <?= $data2['l'] ?> cm
                                <?= ($data1) ? renderSizeDiff($data2['l'], $data1['l']) : '' ?>
                            </td>
                        </tr>

                        <tr><th colspan="2"><ion-icon name="leaf-outline"></ion-icon> Analisis Morfologi</th></tr>
                        <tr>
                            <td class="td-label">Ujung Daun</td>
                            <td class="td-value"><?= $data2['ujung'] ?> <?= ($data1) ? renderDiff($data2['ujung'], $data1['ujung']) : '' ?></td>
                        </tr>
                        <tr>
                            <td class="td-label">Tepi Daun</td>
                            <td class="td-value"><?= $data2['tepi'] ?> <?= ($data1) ? renderDiff($data2['tepi'], $data1['tepi']) : '' ?></td>
                        </tr>
                        <tr>
                            <td class="td-label">Bentuk Daun</td>
                            <td class="td-value"><?= $data2['bentuk'] ?> <?= ($data1) ? renderDiff($data2['bentuk'], $data1['bentuk']) : '' ?></td>
                        </tr>
                        <tr>
                            <td class="td-label">Pangkal Daun</td>
                            <td class="td-value"><?= $data2['pangkal'] ?> <?= ($data1) ? renderDiff($data2['pangkal'], $data1['pangkal']) : '' ?></td>
                        </tr>
                        <tr>
                            <td class="td-label">Permukaan</td>
                            <td class="td-value"><?= $data2['permukaan'] ?> <?= ($data1) ? renderDiff($data2['permukaan'], $data1['permukaan']) : '' ?></td>
                        </tr>
                        
                        <tr><th colspan="2"><ion-icon name="flask-outline"></ion-icon> Analisis Genetik (DNA)</th></tr>
                        <tr>
                            <td class="td-label">Panjang DNA</td>
                            <td class="td-value">
                                <?= $data2['len'] ?> bp
                                <?= ($data1) ? renderSizeDiff($data2['len'], $data1['len']) : '' ?>
                            </td>
                        </tr>
                        <tr>
                            <td class="td-label">Kandungan GC</td>
                            <td class="td-value">
                                <span style="color:#c084fc; font-weight:700;"><?= $data2['gc'] ?>%</span>
                                <?= ($data1) ? renderSizeDiff($data2['gc'], $data1['gc']) : '' ?>
                            </td>
                        </tr>
                    </table>
                    <div style="padding: 20px; text-align: center;">
                        <a href="leaf.php?p=leaf&pk=<?= $id2 ?>" class="back-btn" style="background:var(--green-600); color:white; border:none; width: 100%; justify-content: center;">Buka Lembar Spesimen</a>
                    </div>
                <?php else: ?>
                    <div class="empty-state"><ion-icon name="alert-circle-outline"></ion-icon><p>Data tanaman 2 tidak ditemukan.</p></div>
                <?php endif; ?>
            </div>
        </div>
    <?php else: ?>
        <div class="empty-state">
            <ion-icon name="hardware-chip-outline"></ion-icon>
            <p>Silakan pilih Spesimen 1 dan Spesimen 2 pada kotak di atas lalu klik "Analisis Sekarang".</p>
        </div>
    <?php endif; ?>

</div>

</body>
</html>
