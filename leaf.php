<?php
    include "aset/fungsi.php";
    $dna = new dna;
    $link = $dna->koneksi();

    // Deteksi base URL folder induk herb2 & route kembali ke laravel-herb
    $scriptDir = dirname($_SERVER['SCRIPT_NAME'] ?? '');
    $basePath = ($scriptDir === '/' || $scriptDir === '\\' || empty($scriptDir)) ? '' : rtrim(str_replace('\\', '/', $scriptDir), '/');
    
    // URL kembali ke Laravel
    $laravelBaseUrl = $basePath . '/laravel-herb/public';
    $laravelHomeUrl = $laravelBaseUrl . '/';
    $laravelDbUrl   = $laravelBaseUrl . '/database';

    // Ambil data berdasarkan parameter
    $plantData = null;
    $pageType  = '';

    if (isset($_GET['p']) && isset($_GET['pk'])) {
        $p  = $_GET['p'];
        $pk = intval($_GET['pk']);

        if ($link) {
            if ($p == 'leaf') {
                $pageType = 'leaf';
                $q = mysqli_query($link, "SELECT id,nama_daun,id_spesies,id_ujungdaun,id_tepidaun,warna_tua,warna_muda,ukuran_panjang,ukuran_lebar,id_permukaan,id_dudukan,id_pangkal,id_bentuk,id_tulang,nama,panjang_dna,dna,foto FROM data WHERE id='$pk'");
                if ($q) $plantData = mysqli_fetch_row($q);
            } elseif ($p == 'tnm') {
                $pageType = 'tnm';
                $q = mysqli_query($link, "SELECT id_sulawesi,no_kol,jenis,suku,foto_sulawesi FROM data_sulawesi WHERE id_sulawesi='$pk'");
                if ($q) $plantData = mysqli_fetch_row($q);
            } elseif ($p == 'plant') {
                $pageType = 'plant';
                $q = mysqli_query($link, "SELECT id_dunia,commoname,kingdom,ordo,family,genus,species,foto FROM dunia WHERE id_dunia='$pk'");
                if ($q) $plantData = mysqli_fetch_row($q);
            } elseif ($p == 'gulma') {
                $pageType = 'gulma';
                $q = mysqli_query($link, "SELECT id_gulma,nama_gulma,foto,deskripsi,atribut_dinamis FROM data_gulma WHERE id_gulma='$pk'");
                if ($q) $plantData = mysqli_fetch_row($q);
            }
        }
    }

    // Tentukan URL kembali (prioritas referer jika dari laravel-herb, atau fallback ke database sesuai kategori)
    $referer = $_SERVER['HTTP_REFERER'] ?? '';
    $backUrl = $laravelHomeUrl;
    if (!empty($referer) && strpos($referer, 'laravel-herb') !== false) {
        $backUrl = $referer;
    } elseif ($pageType == 'leaf') {
        $backUrl = $laravelDbUrl . '?region=kalimantan';
    } elseif ($pageType == 'tnm') {
        $backUrl = $laravelDbUrl . '?region=sulawesi';
    } elseif ($pageType == 'plant') {
        $backUrl = $laravelDbUrl . '?region=komersial';
    } elseif ($pageType == 'gulma') {
        $backUrl = $laravelDbUrl . '?region=gulma';
    }

    // Siapkan data morfologi untuk tipe 'leaf'
    if ($pageType == 'leaf' && $plantData) {
        $dnaObj       = new dna;
        $spesies      = $dnaObj->spesies($plantData[2]);
        $ujungdaun    = $dnaObj->ujungdaun($plantData[3]);
        $tepidaun     = $dnaObj->tepidaun($plantData[4]);
        $permukaan    = $dnaObj->permukaandaun($plantData[9]);
        $dudukan      = $dnaObj->dudukandaun($plantData[10]);
        $pangkal      = $dnaObj->pangkaldaun($plantData[11]);
        $bentuk       = $dnaObj->bentukdaun($plantData[12]);
        $tulang       = $dnaObj->tulangdaun($plantData[13]);
        $dnaStr       = $plantData[16] ?? '';
        $pageTitle    = $plantData[1] ?: 'Spesimen Bucephalandra';
        $regionName   = 'Kalimantan';
        $badgeText    = 'ENDEMIK KALIMANTAN';
    } elseif ($pageType == 'tnm' && $plantData) {
        $pageTitle    = $plantData[2] ?: 'Spesimen Sulawesi';
        $regionName   = 'Sulawesi';
        $badgeText    = 'ENDEMIK SULAWESI';
        $dnaStr       = '';
    } elseif ($pageType == 'plant' && $plantData) {
        $pageTitle    = $plantData[1] ?: 'Tanaman Komersial';
        $regionName   = 'Komersial Dunia';
        $badgeText    = 'POTENSI KOMERSIAL';
        $dnaStr       = '';
    } elseif ($pageType == 'gulma' && $plantData) {
        $pageTitle    = $plantData[1] ?: 'Tanaman Gulma';
        $regionName   = 'Gulma';
        $badgeText    = 'KOLEKSI GULMA';
        $dnaStr       = '';
    } else {
        $pageTitle    = 'Detail Spesies';
        $regionName   = 'Nusantara';
        $badgeText    = 'HERBARIUM DIGITAL';
        $dnaStr       = '';
    }

    // Helper untuk resolve warna visual
    function getSwatchColorHex($val) {
        if (empty($val) || $val === '-') return '#4D7358';
        $v = trim($val);
        if (preg_match('/^[0-9a-fA-F]{6}$/', $v)) return '#' . $v;
        if (preg_match('/^[0-9a-fA-F]{3}$/', $v)) return '#' . $v;
        $vLower = strtolower($v);
        if (str_contains($vLower, 'hijau')) return '#2D6A4F';
        if (str_contains($vLower, 'merah')) return '#BD532A';
        if (str_contains($vLower, 'coklat')) return '#8B5A2B';
        if (str_contains($vLower, 'kuning')) return '#DDA15E';
        if (str_contains($vLower, 'ungu')) return '#6A4C93';
        return '#4D7358';
    }

    // Helper untuk memformat teks botani dan morfologi tanpa mengekspos tag HTML mentah
    function formatBotanicalText($str) {
        if (empty($str) || trim((string)$str) === '') return '-';
        return strip_tags(trim((string)$str), '<em><i><b><strong><small><span>');
    }

    // Helper untuk resolve file foto secara akurat dari database
    $fotoRaw = '';
    if ($pageType == 'leaf' && !empty($plantData[17])) $fotoRaw = trim($plantData[17]);
    elseif ($pageType == 'tnm' && !empty($plantData[4])) $fotoRaw = trim($plantData[4]);
    elseif ($pageType == 'plant' && !empty($plantData[7])) $fotoRaw = trim($plantData[7]);
    elseif ($pageType == 'gulma' && !empty($plantData[2])) $fotoRaw = trim($plantData[2]);

    $hasPhoto = false;
    $photoSrc = '';
    if (!empty($fotoRaw)) {
        if ($pageType == 'gulma' && file_exists(__DIR__ . '/aquadmin/foto/gulma/' . $fotoRaw)) {
            $hasPhoto = true;
            $photoSrc = $basePath . '/aquadmin/foto/gulma/' . rawurlencode($fotoRaw) . '?v=' . filemtime(__DIR__ . '/aquadmin/foto/gulma/' . $fotoRaw);
        } elseif (file_exists(__DIR__ . '/aquadmin/foto/' . $fotoRaw)) {
            $photoSrc = 'aquadmin/foto/' . $fotoRaw;
            $hasPhoto = true;
        } elseif (file_exists(__DIR__ . '/adex/assets/images/' . $fotoRaw)) {
            $photoSrc = 'adex/assets/images/' . $fotoRaw;
            $hasPhoto = true;
        } elseif (file_exists(__DIR__ . '/laravel-herb/public/aquadmin/foto/' . $fotoRaw)) {
            $photoSrc = 'laravel-herb/public/aquadmin/foto/' . $fotoRaw;
            $hasPhoto = true;
        } elseif (file_exists(__DIR__ . '/laravel-herb/public/images/' . $fotoRaw)) {
            $photoSrc = 'laravel-herb/public/images/' . $fotoRaw;
            $hasPhoto = true;
        }
    }
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    
    <title><?php echo htmlspecialchars($pageTitle); ?> — Herbaquatic Indonesia</title>
    <meta name="description" content="Lembar herbarium botani dan profil morfologi <?php echo htmlspecialchars($pageTitle); ?> | Herbaquatic Indonesia.">
    <meta name="keywords" content="tumbuhan akuatik, <?php echo htmlspecialchars($pageTitle); ?>, herbaquatic, herbarium digital, biosistematika">
    
    <link rel="shortcut icon" type="image/x-icon" href="aquadmin/images/favicon1.ico">

    <!-- Google Fonts: Playfair Display & Plus Jakarta Sans (Sesuai Portal Laravel) -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,500;0,600;0,700;0,800;1,500;1,600;1,700&family=Plus+Jakarta+Sans:ital,wght@0,400;0,500;0,600;0,700;0,800;1,400;1,600;1,700&display=swap" rel="stylesheet">

    <!-- Ionicons -->
    <script type="module" src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.esm.js"></script>
    <script nomodule src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.js"></script>

    <!-- Design System Portal Laravel Herbaquatic -->
    <link rel="stylesheet" href="laravel-herb/public/css/herbaquatic.css">

    <style>
        /* ═════════════════════════════════════════════════════════════════════
           DETAIL SPECIMEN PAGE STYLES — HERBAQUATIC BOTANICAL LIGHT THEME
           ═════════════════════════════════════════════════════════════════════ */
        body {
            background-color: var(--color-bg-main, #FBF9F6);
            color: var(--color-text-main, #161B18);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        /* ─── Breadcrumb Bar ─── */
        .leaf-breadcrumb-bar {
            background: #FFFFFF;
            border-bottom: 1px solid rgba(8, 43, 30, 0.06);
            padding: 14px 0;
            font-size: 13px;
        }
        .leaf-breadcrumb {
            display: flex;
            align-items: center;
            gap: 8px;
            color: var(--color-text-muted, #727F77);
            flex-wrap: wrap;
        }
        .leaf-breadcrumb a {
            color: var(--color-forest, #134230);
            font-weight: 600;
            text-decoration: none;
            transition: var(--transition-smooth);
        }
        .leaf-breadcrumb a:hover {
            color: var(--color-terracotta, #BD532A);
        }
        .leaf-breadcrumb .bc-sep {
            color: rgba(8, 43, 30, 0.25);
        }
        .leaf-breadcrumb .bc-active {
            color: var(--color-forest-dark, #0E0F0E);
            font-weight: 700;
        }

        /* ─── Page Container ─── */
        .specimen-page-wrapper {
            flex: 1;
            padding: 40px 0 80px;
        }

        /* ─── Top Return Bar ─── */
        .specimen-nav-actions {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 32px;
            gap: 16px;
            flex-wrap: wrap;
        }
        .btn-leaf-back {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 9px 20px;
            background: #FFFFFF;
            border: 1px solid rgba(8, 43, 30, 0.12);
            border-radius: var(--radius-full, 9999px);
            color: var(--color-forest, #134230);
            font-size: 13.5px;
            font-weight: 600;
            text-decoration: none;
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.03);
            transition: var(--transition-smooth);
        }
        .btn-leaf-back:hover {
            background: var(--color-forest, #134230);
            color: #FFFFFF;
            border-color: var(--color-forest, #134230);
            transform: translateX(-3px);
            box-shadow: 0 4px 12px rgba(19, 66, 48, 0.2);
        }

        .btn-leaf-home {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 9px 20px;
            background: var(--color-terracotta, #BD532A);
            border: 1px solid var(--color-terracotta, #BD532A);
            border-radius: var(--radius-full, 9999px);
            color: #FFFFFF;
            font-size: 13.5px;
            font-weight: 600;
            text-decoration: none;
            box-shadow: var(--shadow-terracotta);
            transition: var(--transition-smooth);
        }
        .btn-leaf-home:hover {
            background: var(--color-terracotta-dark, #A23F17);
            color: #FFFFFF;
            transform: translateY(-1px);
        }

        /* ─── Hero Specimen Grid ─── */
        .specimen-hero-grid {
            display: grid;
            grid-template-columns: 1fr;
            gap: 32px;
            margin-bottom: 44px;
            align-items: start;
        }
        @media (min-width: 992px) {
            .specimen-hero-grid {
                grid-template-columns: 460px 1fr;
                gap: 40px;
                align-items: start;
            }
        }

        /* ─── Specimen Photo Card ─── */
        .specimen-photo-card {
            background: #FFFFFF;
            border-radius: var(--radius-xl, 20px);
            border: 1px solid var(--color-border-card, #E4E2DF);
            box-shadow: var(--shadow-card);
            overflow: hidden;
            display: flex;
            flex-direction: column;
            position: relative;
            align-self: start;
            height: auto;
            max-width: 100%;
        }
        @media (min-width: 992px) {
            .specimen-photo-card {
                position: sticky;
                top: 96px;
            }
        }
        .photo-card-topbar {
            padding: 12px 18px;
            background: #FFFFFF;
            display: flex;
            align-items: center;
            justify-content: space-between;
            border-bottom: 1px solid rgba(8, 43, 30, 0.06);
            gap: 12px;
        }
        .photo-card-kicker {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 0.05em;
            color: var(--color-forest, #134230);
            text-transform: uppercase;
        }
        .photo-badge-chip {
            background: rgba(19, 66, 48, 0.08);
            color: var(--color-forest, #134230);
            font-size: 11px;
            font-weight: 700;
            padding: 4px 11px;
            border-radius: var(--radius-full, 9999px);
            display: inline-flex;
            align-items: center;
            gap: 5px;
            letter-spacing: 0.02em;
        }
        .photo-img-box {
            position: relative;
            background: #FAF8F5;
            width: 100%;
            padding: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            box-sizing: border-box;
        }
        .photo-frame-inner {
            position: relative;
            width: 100%;
            background: #FFFFFF;
            border-radius: var(--radius-md, 10px);
            padding: 6px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.04);
            border: 1px solid rgba(8, 43, 30, 0.08);
            display: flex;
            align-items: center;
            justify-content: center;
            box-sizing: border-box;
        }
        .photo-frame-inner img {
            width: 100%;
            height: auto;
            max-height: 420px;
            object-fit: contain;
            display: block;
            border-radius: 6px;
            transition: transform 0.35s ease;
        }
        .photo-no-img {
            width: 100%;
            min-height: 280px;
            background: linear-gradient(135deg, #F4F2EC 0%, #E8E4DB 100%);
            border-radius: var(--radius-md, 10px);
            border: 1px dashed rgba(8, 43, 30, 0.2);
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 36px 20px;
            color: var(--color-forest-muted, #4E6557);
            text-align: center;
            box-sizing: border-box;
        }
        .photo-no-img svg {
            color: var(--color-sage, #789280);
            margin-bottom: 10px;
            opacity: 0.85;
        }
        .specimen-photo-card:hover .photo-frame-inner img {
            transform: scale(1.02);
        }
        .photo-zoom-btn {
            position: absolute;
            bottom: 12px;
            right: 12px;
            width: 36px;
            height: 36px;
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(6px);
            border: 1px solid rgba(8, 43, 30, 0.12);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--color-forest, #134230);
            cursor: pointer;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
            transition: var(--transition-smooth);
            z-index: 2;
        }
        .photo-zoom-btn:hover {
            background: var(--color-forest, #134230);
            color: #FFFFFF;
            transform: scale(1.08);
        }

        .photo-action-bar {
            padding: 12px 18px;
            background: #FFFFFF;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            border-top: 1px solid rgba(8, 43, 30, 0.06);
            flex-wrap: wrap;
        }
        .btn-photo-action {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 8px 14px;
            background: var(--color-bg-alt, #FAF8F5);
            border: 1px solid rgba(8, 43, 30, 0.08);
            border-radius: var(--radius-md, 8px);
            color: var(--color-forest, #134230);
            font-size: 12.5px;
            font-weight: 600;
            cursor: pointer;
            transition: var(--transition-smooth);
            flex: 1;
            justify-content: center;
        }
        .btn-photo-action:hover {
            background: var(--color-forest, #134230);
            color: #FFFFFF;
            border-color: var(--color-forest, #134230);
        }

        /* ─── Specimen Info Column ─── */
        .specimen-info-card {
            display: flex;
            flex-direction: column;
            justify-content: flex-start;
        }
        .specimen-header-box {
            margin-bottom: 24px;
            border-bottom: 1px solid rgba(8, 43, 30, 0.08);
            padding-bottom: 24px;
        }
        .specimen-title {
            font-family: var(--font-serif, 'Playfair Display', serif);
            font-size: 38px;
            font-weight: 700;
            color: var(--color-forest-dark, #0E0F0E);
            line-height: 1.2;
            margin: 10px 0 6px;
        }
        .specimen-scientific {
            font-family: var(--font-serif, 'Playfair Display', serif);
            font-style: italic;
            font-size: 19px;
            color: var(--color-forest, #134230);
            margin-bottom: 16px;
        }
        .specimen-meta-pills {
            display: flex;
            gap: 12px;
            flex-wrap: wrap;
        }
        .meta-pill {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 6px 14px;
            background: #FFFFFF;
            border: 1px solid rgba(8, 43, 30, 0.1);
            border-radius: var(--radius-full);
            font-size: 12.5px;
            font-weight: 600;
            color: var(--color-text-body, #556059);
            box-shadow: 0 1px 3px rgba(0,0,0,0.02);
        }
        .meta-pill svg, .meta-pill ion-icon {
            color: var(--color-forest, #134230);
        }

        /* ─── Metric Dimensions Cards ─── */
        .specimen-section-title {
            font-size: 16px;
            font-weight: 700;
            color: var(--color-forest-dark, #0E0F0E);
            letter-spacing: -0.01em;
            margin-bottom: 12px;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        .specimen-section-title::before {
            content: '';
            display: inline-block;
            width: 4px;
            height: 16px;
            background: var(--color-forest, #134230);
            border-radius: 2px;
        }

        .metric-cards-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 14px;
            margin-bottom: 24px;
        }
        .metric-card {
            background: #FFFFFF;
            border: 1px solid var(--color-border-card, #E4E2DF);
            border-radius: var(--radius-lg, 12px);
            padding: 16px;
            text-align: center;
            box-shadow: 0 2px 8px rgba(0,0,0,0.02);
            transition: var(--transition-smooth);
        }
        .metric-card:hover {
            border-color: var(--color-forest, #134230);
            transform: translateY(-2px);
        }
        .metric-val {
            font-family: var(--font-serif, 'Playfair Display', serif);
            font-size: 32px;
            font-weight: 700;
            color: var(--color-forest, #134230);
            line-height: 1;
            display: block;
            margin-bottom: 4px;
        }
        .metric-unit {
            font-size: 11px;
            font-weight: 600;
            color: var(--color-text-muted, #727F77);
            margin-bottom: 4px;
            display: block;
        }
        .metric-lbl {
            font-size: 11.5px;
            font-weight: 700;
            color: var(--color-text-main, #161B18);
            letter-spacing: 0.05em;
            text-transform: uppercase;
        }

        /* ─── Color Swatches Grid ─── */
        .color-swatches-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 14px;
            margin-bottom: 28px;
        }
        .color-card {
            background: #FFFFFF;
            border: 1px solid var(--color-border-card, #E4E2DF);
            border-radius: var(--radius-lg, 12px);
            padding: 14px 16px;
            display: flex;
            align-items: center;
            gap: 14px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.02);
        }
        .color-dot-large {
            width: 38px;
            height: 38px;
            border-radius: 50%;
            border: 2px solid #FFFFFF;
            box-shadow: 0 2px 8px rgba(0,0,0,0.15);
            flex-shrink: 0;
        }
        .color-card-info {
            display: flex;
            flex-direction: column;
        }
        .color-card-label {
            font-size: 11px;
            font-weight: 700;
            color: var(--color-text-muted, #727F77);
            text-transform: uppercase;
            letter-spacing: 0.05em;
        }
        .color-card-val {
            font-size: 14px;
            font-weight: 700;
            color: var(--color-forest-dark, #0E0F0E);
        }

        /* ─── Morphology Botanical Grid ─── */
        .morphology-section {
            background: #FFFFFF;
            border: 1px solid var(--color-border-card, #E4E2DF);
            border-radius: var(--radius-xl, 20px);
            padding: 32px;
            box-shadow: var(--shadow-card);
            margin-bottom: 40px;
        }
        .morphology-header {
            margin-bottom: 24px;
        }
        .morphology-header h2 {
            font-family: var(--font-serif, 'Playfair Display', serif);
            font-size: 26px;
            font-weight: 700;
            color: var(--color-forest-dark, #0E0F0E);
            margin-bottom: 4px;
        }
        .morphology-header p {
            color: var(--color-text-body, #556059);
            font-size: 14px;
        }

        .morph-cards-grid {
            display: grid;
            grid-template-columns: repeat(1, 1fr);
            gap: 16px;
        }
        @media (min-width: 640px) {
            .morph-cards-grid { grid-template-columns: repeat(2, 1fr); }
        }
        @media (min-width: 1024px) {
            .morph-cards-grid { grid-template-columns: repeat(4, 1fr); }
        }

        .morph-cell-card {
            background: var(--color-bg-alt, #FAF8F5);
            border: 1px solid rgba(8, 43, 30, 0.06);
            border-radius: var(--radius-lg, 12px);
            padding: 18px;
            transition: var(--transition-smooth);
            display: flex;
            flex-direction: column;
            gap: 8px;
        }
        .morph-cell-card:hover {
            background: #FFFFFF;
            border-color: rgba(19, 66, 48, 0.25);
            box-shadow: 0 6px 18px rgba(0, 0, 0, 0.04);
            transform: translateY(-2px);
        }
        .morph-cell-top {
            display: flex;
            align-items: center;
            gap: 8px;
        }
        .morph-icon-circle {
            width: 28px;
            height: 28px;
            border-radius: 50%;
            background: #E8F0EC;
            color: var(--color-forest, #134230);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 14px;
        }
        .morph-cell-label {
            font-size: 11px;
            font-weight: 700;
            color: var(--color-sage, #4D7358);
            text-transform: uppercase;
            letter-spacing: 0.05em;
        }
        .morph-cell-value {
            font-size: 15px;
            font-weight: 700;
            color: var(--color-forest-dark, #0E0F0E);
            line-height: 1.35;
        }
        .morph-cell-value em,
        .morph-cell-value i {
            font-style: italic;
            color: var(--color-forest, #134230);
            font-weight: 600;
        }

        /* ─── Genomic DNA Section ─── */
        .dna-genomic-card {
            background: #FFFFFF;
            border: 1px solid var(--color-border-card, #E4E2DF);
            border-radius: var(--radius-xl, 20px);
            padding: 32px;
            box-shadow: var(--shadow-card);
            margin-bottom: 40px;
        }
        .dna-card-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 16px;
            flex-wrap: wrap;
            margin-bottom: 24px;
            border-bottom: 1px solid rgba(8, 43, 30, 0.06);
            padding-bottom: 20px;
        }
        .dna-stats-row {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 12px;
            margin-bottom: 20px;
        }
        @media (min-width: 640px) {
            .dna-stats-row { grid-template-columns: repeat(6, 1fr); }
        }
        .dna-stat-cell {
            background: var(--color-bg-alt, #FAF8F5);
            border: 1px solid rgba(8, 43, 30, 0.08);
            border-radius: var(--radius-md, 8px);
            padding: 10px 14px;
            text-align: center;
        }
        .dna-stat-num {
            font-size: 18px;
            font-weight: 800;
            color: var(--color-forest-dark, #0E0F0E);
            display: block;
        }
        .dna-stat-lbl {
            font-size: 10.5px;
            font-weight: 700;
            color: var(--color-text-muted, #727F77);
            text-transform: uppercase;
            letter-spacing: 0.04em;
        }

        .dna-viewer-box {
            background: #082B1E;
            color: #A3E635;
            border-radius: var(--radius-lg, 12px);
            padding: 20px;
            font-family: "Courier New", Courier, monospace;
            font-size: 13px;
            line-height: 2;
            letter-spacing: 1.2px;
            word-break: break-all;
            max-height: 220px;
            overflow-y: auto;
            border: 1px solid rgba(255, 255, 255, 0.1);
            scrollbar-width: thin;
            scrollbar-color: #134230 transparent;
        }
        .dna-A { color: #4ADE80; font-weight: 700; }
        .dna-T { color: #F87171; font-weight: 700; }
        .dna-C { color: #60A5FA; font-weight: 700; }
        .dna-G { color: #FACC15; font-weight: 700; }

        .dna-legend-bar {
            display: flex;
            gap: 20px;
            flex-wrap: wrap;
            margin-top: 16px;
            font-size: 12px;
            color: var(--color-text-body, #556059);
        }
        .dna-legend-item {
            display: flex;
            align-items: center;
            gap: 6px;
            font-weight: 600;
        }
        .dna-legend-dot {
            width: 10px;
            height: 10px;
            border-radius: 50%;
        }


        /* ─── Lightbox Modal ─── */
        .specimen-lightbox-overlay {
            position: fixed;
            inset: 0;
            background: rgba(8, 43, 30, 0.85);
            backdrop-filter: blur(8px);
            display: none;
            align-items: center;
            justify-content: center;
            z-index: 9999;
            padding: 20px;
        }
        .specimen-lightbox-overlay.active {
            display: flex;
        }
        .lightbox-modal-content {
            position: relative;
            max-width: 90vw;
            max-height: 85vh;
        }
        .lightbox-modal-content img {
            max-width: 90vw;
            max-height: 85vh;
            border-radius: var(--radius-xl);
            box-shadow: 0 24px 60px rgba(0,0,0,0.4);
            border: 2px solid rgba(255, 255, 255, 0.2);
        }
        .lightbox-close-btn {
            position: absolute;
            top: -16px;
            right: -16px;
            width: 40px;
            height: 40px;
            padding: 0;
            line-height: 1;
            background: var(--color-terracotta, #BD532A);
            border: 2px solid #FFFFFF;
            color: #FFFFFF;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            font-size: 20px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.2);
        }

        /* ─── Print Stylesheet ─── */
        @media print {
            * {
                -webkit-print-color-adjust: exact !important;
                print-color-adjust: exact !important;
                color-adjust: exact !important;
            }
            .site-header, .leaf-breadcrumb-bar, .specimen-nav-actions, .photo-action-bar, .bottom-return-card, .site-footer {
                display: none !important;
            }
            body {
                background: #FFFFFF !important;
                color: #000000 !important;
            }
            .specimen-photo-card, .morphology-section, .dna-genomic-card {
                border: 1px solid #CCCCCC !important;
                box-shadow: none !important;
            }
        }
    </style>
</head>
<body>

  <!-- ==========================================================================
       SITE HEADER / NAVBAR (SESUAI DENGAN PORTAL LARAVEL)
       ========================================================================== -->
  <header class="site-header">
    <div class="container header-inner">
      
      <!-- Brand Logo -->
      <a href="<?php echo htmlspecialchars($laravelHomeUrl); ?>" class="brand-wrapper" aria-label="Herbaquatic Indonesia Beranda">
        <div class="brand-icon-box">
          <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <path d="M11 20A7 7 0 0 1 9.8 6.1C15.5 5 17 4.48 19 2c1 2 2 4.18 2 8 0 5.5-4.78 10-10 10Z"/>
            <path d="M2 21c0-3 1.85-5.36 5.08-6C9.5 14.52 12 13 13 12"/>
          </svg>
        </div>
        <div class="brand-text">
          <span class="brand-title">Herbaquatic Indonesia</span>
          <span class="brand-subtitle">Pusat Studi & Konservasi Tumbuhan Air Nusantara</span>
        </div>
      </a>

      <!-- Desktop Navigation -->
      <nav class="desktop-nav" aria-label="Navigasi Utama">
        <a href="<?php echo htmlspecialchars($laravelHomeUrl); ?>#beranda" class="nav-link">Beranda</a>
        <a href="<?php echo htmlspecialchars($laravelHomeUrl); ?>#tentang" class="nav-link">Tentang</a>
        <a href="<?php echo htmlspecialchars($laravelDbUrl); ?>" class="nav-link active">Jelajahi</a>
        <a href="<?php echo htmlspecialchars($laravelHomeUrl); ?>#galeri" class="nav-link">Galeri</a>
        <a href="<?php echo htmlspecialchars($laravelHomeUrl); ?>#berita" class="nav-link">Berita</a>
        <a href="<?php echo htmlspecialchars($laravelHomeUrl); ?>#kontak" class="nav-link">Kontak</a>
      </nav>

      <!-- Action Buttons -->
      <div class="header-actions">
        <a href="<?php echo htmlspecialchars($backUrl); ?>" class="btn-leaf-back" title="Kembali ke halaman sebelumnya">
          <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.3">
            <line x1="19" y1="12" x2="5" y2="12"></line>
            <polyline points="12 19 5 12 12 5"></polyline>
          </svg>
          <span>Kembali</span>
        </a>

        <a href="<?php echo htmlspecialchars($laravelHomeUrl); ?>" class="btn-header-cta" title="Kembali ke portal utama Laravel">
          <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2">
            <path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path>
            <polyline points="9 22 9 12 15 12 15 22"></polyline>
          </svg>
          <span>Portal Utama</span>
        </a>
      </div>

    </div>
  </header>

  <!-- ==========================================================================
       BREADCRUMB BAR
       ========================================================================== -->
  <div class="leaf-breadcrumb-bar">
    <div class="container">
      <div class="leaf-breadcrumb">
        <a href="<?php echo htmlspecialchars($laravelHomeUrl); ?>">Beranda</a>
        <span class="bc-sep">/</span>
        <span>Herbarium & Taksonomi Digital</span>
        <span class="bc-sep">/</span>
        <a href="<?php echo htmlspecialchars($laravelDbUrl); ?>">Database Spesies</a>
        <span class="bc-sep">/</span>
        <span class="bc-active"><?php echo htmlspecialchars($pageTitle); ?></span>
      </div>
    </div>
  </div>

  <!-- ==========================================================================
       MAIN CONTENT CONTAINER
       ========================================================================== -->
  <main class="specimen-page-wrapper">
    <div class="container">

      <!-- Navigation Top Row -->
      <div class="specimen-nav-actions">
        <div style="display: flex; gap: 10px; align-items: center; flex-wrap: wrap;">
          <a href="<?php echo htmlspecialchars($backUrl); ?>" class="btn-leaf-back">
            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4"><line x1="19" y1="12" x2="5" y2="12"></line><polyline points="12 19 5 12 12 5"></polyline></svg>
            <span>Kembali ke Database</span>
          </a>
          <a href="<?php echo htmlspecialchars($laravelDbUrl . '?region=' . strtolower($regionName)); ?>" class="btn-leaf-back" style="background: var(--color-bg-alt);">
            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="7" height="7"></rect><rect x="14" y="3" width="7" height="7"></rect><rect x="14" y="14" width="7" height="7"></rect><rect x="3" y="14" width="7" height="7"></rect></svg>
            <span>Koleksi Wilayah <?php echo htmlspecialchars($regionName); ?></span>
          </a>
        </div>

        <div>
          <a href="<?php echo htmlspecialchars($laravelHomeUrl); ?>" class="btn-leaf-home">
            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path><polyline points="9 22 9 12 15 12 15 22"></polyline></svg>
            <span>Ke Portal Utama (Laravel)</span>
          </a>
        </div>
      </div>

<?php if ($pageType == 'leaf' && $plantData): ?>

      <!-- ══════════════════════════════════════════════════════════════════
           SPECIMEN HERO: MEDIA & TAXONOMY OVERVIEW (KALIMANTAN)
           ══════════════════════════════════════════════════════════════════ -->
      <div class="specimen-hero-grid">

        <!-- Photo Specimen Card -->
        <div class="specimen-photo-card">
          <div class="photo-card-topbar">
            <div class="photo-card-kicker">
              <span class="dot dot-green"></span>
              <span>Dokumentasi Herbarium</span>
            </div>
            <span class="photo-badge-chip">
              <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path><circle cx="12" cy="10" r="3"></circle></svg>
              Kalimantan, ID
            </span>
          </div>

          <div class="photo-img-box">
            <?php if ($hasPhoto): ?>
              <div class="photo-frame-inner">
                <img src="<?php echo htmlspecialchars($photoSrc); ?>" alt="<?php echo htmlspecialchars($pageTitle); ?>" id="mainPhoto" onerror="this.style.display='none'; if(this.nextElementSibling) this.nextElementSibling.style.display='none'; if(this.parentElement.nextElementSibling) this.parentElement.nextElementSibling.style.display='flex';">
                <button class="photo-zoom-btn" onclick="openLightbox()" title="Perbesar foto spesimen">
                  <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.3"><polyline points="15 3 21 3 21 9"></polyline><polyline points="9 21 3 21 3 15"></polyline><line x1="21" y1="3" x2="14" y2="10"></line><line x1="3" y1="21" x2="10" y2="14"></line></svg>
                </button>
              </div>
              <div class="photo-no-img" style="display: none;">
                <svg width="44" height="44" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><rect x="3" y="3" width="18" height="18" rx="2" ry="2"/><circle cx="8.5" cy="8.5" r="1.5"/><polyline points="21 15 16 10 5 21"/></svg>
                <span style="font-weight: 600; font-size: 14px;">Foto Belum Tersedia di Database</span>
                <small style="opacity: 0.75; font-size: 11.5px; margin-top: 4px;">Spesimen ini belum memiliki file dokumentasi foto pada basis data</small>
              </div>
            <?php else: ?>
              <div class="photo-no-img">
                <svg width="44" height="44" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><rect x="3" y="3" width="18" height="18" rx="2" ry="2"/><circle cx="8.5" cy="8.5" r="1.5"/><polyline points="21 15 16 10 5 21"/></svg>
                <span style="font-weight: 600; font-size: 14px;">Foto Belum Tersedia di Database</span>
                <small style="opacity: 0.75; font-size: 11.5px; margin-top: 4px;">Spesimen ini belum memiliki file dokumentasi foto pada basis data</small>
              </div>
            <?php endif; ?>
          </div>

          <div class="photo-action-bar">
            <?php if ($hasPhoto): ?>
            <button type="button" class="btn-photo-action" onclick="openLightbox()">
              <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="8"></circle><line x1="21" y1="21" x2="16.65" y2="16.65"></line><line x1="11" y1="8" x2="11" y2="14"></line><line x1="8" y1="11" x2="14" y2="11"></line></svg>
              <span>Perbesar Foto</span>
            </button>
            <?php endif; ?>
            <button type="button" class="btn-photo-action" onclick="window.print()">
              <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="6 9 6 2 18 2 18 9"></polyline><path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"></path><rect x="6" y="14" width="12" height="8"></rect></svg>
              <span>Cetak Lembar PDF</span>
            </button>
          </div>
        </div>

        <!-- Info Specimen Column -->
        <div class="specimen-info-card">
          <div class="specimen-header-box">
            <div class="tag-badge" style="margin-bottom: 10px;">
              <span class="dot dot-green"></span>
              <span>HERBARIUM & TAKSONOMI DIGITAL</span>
            </div>
            <h1 class="specimen-title"><?php echo htmlspecialchars($plantData[1]); ?></h1>
            <div class="specimen-scientific"><?php echo formatBotanicalText($spesies ?: 'Bucephalandra sp.'); ?></div>

            <div class="specimen-meta-pills">
              <span class="meta-pill">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path><circle cx="12" cy="10" r="3"></circle></svg>
                Asal: Kalimantan, Indonesia
              </span>
              <span class="meta-pill">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 2.69l5.66 5.66a8 8 0 1 1-11.31 0z"></path></svg>
                Habitat: Sungai Berarus Deras (Rheophytic)
              </span>
              <span class="meta-pill" style="border-color: rgba(189, 83, 42, 0.3); color: var(--color-terracotta);">
                <span class="dot dot-terracotta"></span>
                Status: Endemik Terlindungi
              </span>
            </div>
          </div>

          <!-- Ukuran Daun Metrics -->
          <div style="margin-bottom: 24px;">
            <h3 class="specimen-section-title">Ukuran Daun</h3>
            <div class="metric-cards-grid">
              <div class="metric-card">
                <span class="metric-val"><?php echo htmlspecialchars($plantData[7] ?: '-'); ?></span>
                <span class="metric-unit">cm</span>
                <span class="metric-lbl">Panjang</span>
              </div>
              <div class="metric-card">
                <span class="metric-val"><?php echo htmlspecialchars($plantData[8] ?: '-'); ?></span>
                <span class="metric-unit">cm</span>
                <span class="metric-lbl">Lebar</span>
              </div>
              <?php
                $panjang = floatval($plantData[7] ?? 0);
                $lebar   = floatval($plantData[8] ?? 0);
                $ratio   = ($lebar > 0) ? round($panjang / $lebar, 1) : '-';
              ?>
              <div class="metric-card">
                <span class="metric-val"><?php echo $ratio; ?></span>
                <span class="metric-unit">rasio</span>
                <span class="metric-lbl">P : L</span>
              </div>
            </div>
          </div>

          <!-- Warna Daun Swatches -->
          <div>
            <h3 class="specimen-section-title">Karakteristik Warna Daun</h3>
            <div class="color-swatches-grid">
              <div class="color-card">
                <div class="color-dot-large" style="background-color: <?php echo getSwatchColorHex($plantData[5] ?? ''); ?>;"></div>
                <div class="color-card-info">
                  <span class="color-card-label">Daun Tua</span>
                  <span class="color-card-val"><?php echo htmlspecialchars($plantData[5] ?: '-'); ?></span>
                </div>
              </div>
              <div class="color-card">
                <div class="color-dot-large" style="background-color: <?php echo getSwatchColorHex($plantData[6] ?? ''); ?>;"></div>
                <div class="color-card-info">
                  <span class="color-card-label">Daun Muda</span>
                  <span class="color-card-val"><?php echo htmlspecialchars($plantData[6] ?: '-'); ?></span>
                </div>
              </div>
            </div>
          </div>

        </div>

      </div>

      <!-- ══════════════════════════════════════════════════════════════════
           BOTANICAL MORPHOLOGY GRID (8 SPESIFIKASI DAUN)
           ══════════════════════════════════════════════════════════════════ -->
      <section class="morphology-section">
        <div class="morphology-header">
          <div class="tag-badge" style="margin-bottom: 8px;">
            <span class="dot dot-green"></span>
            <span>DIAGNOSIS BOTANI</span>
          </div>
          <h2>Karakteristik & Morfologi Komparatif Daun</h2>
          <p>Parameter morfologi teridentifikasi berdasarkan data taksonomi laboratorium Herbaquatic.</p>
        </div>

        <div class="morph-cards-grid">
          <div class="morph-cell-card">
            <div class="morph-cell-top">
              <div class="morph-icon-circle"><ion-icon name="git-commit-outline"></ion-icon></div>
              <span class="morph-cell-label">Ujung Daun</span>
            </div>
            <div class="morph-cell-value"><?php echo formatBotanicalText($ujungdaun); ?></div>
          </div>

          <div class="morph-cell-card">
            <div class="morph-cell-top">
              <div class="morph-icon-circle"><ion-icon name="scan-outline"></ion-icon></div>
              <span class="morph-cell-label">Tepi Daun</span>
            </div>
            <div class="morph-cell-value"><?php echo formatBotanicalText($tepidaun); ?></div>
          </div>

          <div class="morph-cell-card">
            <div class="morph-cell-top">
              <div class="morph-icon-circle"><ion-icon name="layers-outline"></ion-icon></div>
              <span class="morph-cell-label">Permukaan Daun</span>
            </div>
            <div class="morph-cell-value"><?php echo formatBotanicalText($permukaan); ?></div>
          </div>

          <div class="morph-cell-card">
            <div class="morph-cell-top">
              <div class="morph-icon-circle"><ion-icon name="git-branch-outline"></ion-icon></div>
              <span class="morph-cell-label">Dudukan Daun</span>
            </div>
            <div class="morph-cell-value"><?php echo formatBotanicalText($dudukan); ?></div>
          </div>

          <div class="morph-cell-card">
            <div class="morph-cell-top">
              <div class="morph-icon-circle"><ion-icon name="radio-button-off-outline"></ion-icon></div>
              <span class="morph-cell-label">Pangkal Daun</span>
            </div>
            <div class="morph-cell-value"><?php echo formatBotanicalText($pangkal); ?></div>
          </div>

          <div class="morph-cell-card">
            <div class="morph-cell-top">
              <div class="morph-icon-circle"><ion-icon name="shapes-outline"></ion-icon></div>
              <span class="morph-cell-label">Bentuk Daun</span>
            </div>
            <div class="morph-cell-value"><?php echo formatBotanicalText($bentuk); ?></div>
          </div>

          <div class="morph-cell-card">
            <div class="morph-cell-top">
              <div class="morph-icon-circle"><ion-icon name="analytics-outline"></ion-icon></div>
              <span class="morph-cell-label">Tulang Daun</span>
            </div>
            <div class="morph-cell-value"><?php echo formatBotanicalText($tulang); ?></div>
          </div>

          <div class="morph-cell-card">
            <div class="morph-cell-top">
              <div class="morph-icon-circle"><ion-icon name="flask-outline"></ion-icon></div>
              <span class="morph-cell-label">Spesies / Takson</span>
            </div>
            <div class="morph-cell-value" style="color: var(--color-forest);"><?php echo formatBotanicalText($spesies); ?></div>
          </div>
        </div>
      </section>

      <!-- ══════════════════════════════════════════════════════════════════
           GENOMIC DNA SECTION
           ══════════════════════════════════════════════════════════════════ -->
      <?php if (!empty($dnaStr)): ?>
      <section class="dna-genomic-card">
        <div class="dna-card-header">
          <div>
            <div class="tag-badge" style="margin-bottom: 6px;">
              <span class="dot dot-green"></span>
              <span>BIOSISTEMATIKA & GENOMIK</span>
            </div>
            <h2 style="font-family: var(--font-serif); font-size: 24px; color: var(--color-forest-dark); margin: 0;">Sekuens DNA Terverifikasi</h2>
          </div>

          <div style="display: flex; gap: 10px; align-items: center; flex-wrap: wrap;">
            <a href="export_fasta.php?id=<?php echo $pk; ?>" class="btn-leaf-back" style="background: var(--color-bg-alt); text-decoration: none;">
              <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path><polyline points="7 10 12 15 17 10"></polyline><line x1="12" y1="15" x2="12" y2="3"></line></svg>
              <span>Download FASTA</span>
            </a>
            <button type="button" class="btn-leaf-back" id="copyBtn" onclick="copyDNA()" style="background: var(--color-forest); color: #FFFFFF; border-color: var(--color-forest);">
              <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg>
              <span>Salin Sekuens</span>
            </button>
          </div>
        </div>

        <?php
          $totalLen = strlen(preg_replace('/\s/', '', $dnaStr));
          $countA = substr_count(strtoupper($dnaStr), 'A');
          $countT = substr_count(strtoupper($dnaStr), 'T');
          $countC = substr_count(strtoupper($dnaStr), 'C');
          $countG = substr_count(strtoupper($dnaStr), 'G');
          $gcContent = ($totalLen > 0) ? round(($countG + $countC) / $totalLen * 100, 1) : 0;
        ?>

        <div class="dna-stats-row">
          <div class="dna-stat-cell">
            <span class="dna-stat-num"><?php echo htmlspecialchars($plantData[15] ?: ($totalLen . ' bp')); ?></span>
            <span class="dna-stat-lbl">Panjang DNA</span>
          </div>
          <div class="dna-stat-cell">
            <span class="dna-stat-num" style="color: #16A34A;"><?php echo $countA; ?></span>
            <span class="dna-stat-lbl">Adenin (A)</span>
          </div>
          <div class="dna-stat-cell">
            <span class="dna-stat-num" style="color: #DC2626;"><?php echo $countT; ?></span>
            <span class="dna-stat-lbl">Timin (T)</span>
          </div>
          <div class="dna-stat-cell">
            <span class="dna-stat-num" style="color: #2563EB;"><?php echo $countC; ?></span>
            <span class="dna-stat-lbl">Sitosin (C)</span>
          </div>
          <div class="dna-stat-cell">
            <span class="dna-stat-num" style="color: #D97706;"><?php echo $countG; ?></span>
            <span class="dna-stat-lbl">Guanin (G)</span>
          </div>
          <div class="dna-stat-cell">
            <span class="dna-stat-num" style="color: var(--color-forest);"><?php echo $gcContent; ?>%</span>
            <span class="dna-stat-lbl">GC Content</span>
          </div>
        </div>

        <div class="dna-viewer-box" id="dnaSequence"><?php
            $dnaClean = strtoupper(preg_replace('/\s/', '', $dnaStr));
            $colored  = '';
            $len = strlen($dnaClean);
            for ($i = 0; $i < $len; $i++) {
                $ch = $dnaClean[$i];
                if ($ch === 'A') $colored .= "<span class='dna-A'>A</span>";
                elseif ($ch === 'T') $colored .= "<span class='dna-T'>T</span>";
                elseif ($ch === 'C') $colored .= "<span class='dna-C'>C</span>";
                elseif ($ch === 'G') $colored .= "<span class='dna-G'>G</span>";
                else $colored .= htmlspecialchars($ch);
                if (($i + 1) % 10 == 0) $colored .= ' ';
            }
            echo $colored;
        ?></div>

        <div class="dna-legend-bar">
          <div class="dna-legend-item"><span class="dna-legend-dot" style="background:#4ADE80;"></span><span>Adenin (A)</span></div>
          <div class="dna-legend-item"><span class="dna-legend-dot" style="background:#F87171;"></span><span>Timin (T)</span></div>
          <div class="dna-legend-item"><span class="dna-legend-dot" style="background:#60A5FA;"></span><span>Sitosin (C)</span></div>
          <div class="dna-legend-item"><span class="dna-legend-dot" style="background:#FACC15;"></span><span>Guanin (G)</span></div>
        </div>
      </section>
      <?php endif; ?>

<?php elseif ($pageType == 'tnm' && $plantData): ?>

      <!-- ══════════════════════════════════════════════════════════════════
           SPECIMEN HERO: SULAWESI TYPE
           ══════════════════════════════════════════════════════════════════ -->
      <div class="specimen-hero-grid">
        <div class="specimen-photo-card">
          <div class="photo-card-topbar">
            <div class="photo-card-kicker">
              <span class="dot dot-green"></span>
              <span>Foto Spesimen Danau</span>
            </div>
            <span class="photo-badge-chip">
              <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path><circle cx="12" cy="10" r="3"></circle></svg>
              Sulawesi, ID
            </span>
          </div>
          <div class="photo-img-box">
            <?php if ($hasPhoto): ?>
              <div class="photo-frame-inner">
                <img src="<?php echo htmlspecialchars($photoSrc); ?>" alt="<?php echo htmlspecialchars($plantData[2]); ?>" id="mainPhoto" onerror="this.style.display='none'; if(this.nextElementSibling) this.nextElementSibling.style.display='none'; if(this.parentElement.nextElementSibling) this.parentElement.nextElementSibling.style.display='flex';">
                <button class="photo-zoom-btn" onclick="openLightbox()" title="Perbesar foto spesimen"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.3"><polyline points="15 3 21 3 21 9"></polyline><polyline points="9 21 3 21 3 15"></polyline><line x1="21" y1="3" x2="14" y2="10"></line><line x1="3" y1="21" x2="10" y2="14"></line></svg></button>
              </div>
              <div class="photo-no-img" style="display: none;">
                <svg width="44" height="44" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><rect x="3" y="3" width="18" height="18" rx="2" ry="2"/><circle cx="8.5" cy="8.5" r="1.5"/><polyline points="21 15 16 10 5 21"/></svg>
                <span style="font-weight: 600; font-size: 14px;">Foto Belum Tersedia di Database</span>
                <small style="opacity: 0.75; font-size: 11.5px; margin-top: 4px;">Spesimen ini belum memiliki file dokumentasi foto pada basis data</small>
              </div>
            <?php else: ?>
              <div class="photo-no-img">
                <svg width="44" height="44" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><rect x="3" y="3" width="18" height="18" rx="2" ry="2"/><circle cx="8.5" cy="8.5" r="1.5"/><polyline points="21 15 16 10 5 21"/></svg>
                <span style="font-weight: 600; font-size: 14px;">Foto Belum Tersedia di Database</span>
                <small style="opacity: 0.75; font-size: 11.5px; margin-top: 4px;">Spesimen ini belum memiliki file dokumentasi foto pada basis data</small>
              </div>
            <?php endif; ?>
          </div>
          <div class="photo-action-bar">
            <?php if ($hasPhoto): ?>
            <button type="button" class="btn-photo-action" onclick="openLightbox()">
              <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="8"></circle><line x1="21" y1="21" x2="16.65" y2="16.65"></line><line x1="11" y1="8" x2="11" y2="14"></line><line x1="8" y1="11" x2="14" y2="11"></line></svg>
              <span>Perbesar Foto</span>
            </button>
            <?php endif; ?>
            <button type="button" class="btn-photo-action" onclick="window.print()">
              <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="6 9 6 2 18 2 18 9"></polyline><path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"></path><rect x="6" y="14" width="12" height="8"></rect></svg>
              <span>Cetak Lembar PDF</span>
            </button>
          </div>
        </div>

        <div class="specimen-info-card">
          <div class="specimen-header-box">
            <div class="tag-badge" style="margin-bottom: 10px;"><span class="dot dot-green"></span><span>ENDEMIK DANAU SULAWESI</span></div>
            <h1 class="specimen-title"><?php echo htmlspecialchars($plantData[2] ?: 'Spesimen Sulawesi'); ?></h1>
            <div class="specimen-scientific"><?php echo htmlspecialchars($plantData[3] ?: 'Hydrocharitaceae'); ?></div>
            <div class="specimen-meta-pills">
              <span class="meta-pill">Asal: Danau Purba Malili & Matano, Sulawesi Selatan</span>
              <span class="meta-pill">Nomor Koleksi: No. <?php echo htmlspecialchars($plantData[1] ?: '-'); ?></span>
            </div>
          </div>

          <section class="morphology-section" style="padding: 24px; margin-bottom: 0;">
            <div class="morph-cards-grid" style="grid-template-columns: repeat(2, 1fr);">
              <div class="morph-cell-card">
                <span class="morph-cell-label">Nomor Koleksi</span>
                <div class="morph-cell-value">No. <?php echo htmlspecialchars($plantData[1] ?: '-'); ?></div>
              </div>
              <div class="morph-cell-card">
                <span class="morph-cell-label">Jenis / Spesies</span>
                <div class="morph-cell-value" style="font-style: italic;"><?php echo htmlspecialchars($plantData[2] ?: '-'); ?></div>
              </div>
              <div class="morph-cell-card">
                <span class="morph-cell-label">Suku (Famili)</span>
                <div class="morph-cell-value"><?php echo htmlspecialchars($plantData[3] ?: '-'); ?></div>
              </div>
              <div class="morph-cell-card">
                <span class="morph-cell-label">Habitat Danau</span>
                <div class="morph-cell-value">Danau Oligotrofik Sulawesi</div>
              </div>
            </div>
          </section>
        </div>
      </div>

<?php elseif ($pageType == 'plant' && $plantData): ?>

      <!-- ══════════════════════════════════════════════════════════════════
           SPECIMEN HERO: KOMERSIAL / DUNIA TYPE
           ══════════════════════════════════════════════════════════════════ -->
      <div class="specimen-hero-grid">
        <div class="specimen-photo-card">
          <div class="photo-card-topbar">
            <div class="photo-card-kicker">
              <span class="dot dot-terracotta"></span>
              <span>Foto Koleksi Flora</span>
            </div>
            <span class="photo-badge-chip">
              <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path><circle cx="12" cy="10" r="3"></circle></svg>
              Global / Komersial
            </span>
          </div>
          <div class="photo-img-box">
            <?php if ($hasPhoto): ?>
              <div class="photo-frame-inner">
                <img src="<?php echo htmlspecialchars($photoSrc); ?>" alt="<?php echo htmlspecialchars($plantData[1]); ?>" id="mainPhoto" onerror="this.style.display='none'; if(this.nextElementSibling) this.nextElementSibling.style.display='none'; if(this.parentElement.nextElementSibling) this.parentElement.nextElementSibling.style.display='flex';">
                <button class="photo-zoom-btn" onclick="openLightbox()" title="Perbesar foto spesimen"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.3"><polyline points="15 3 21 3 21 9"></polyline><polyline points="9 21 3 21 3 15"></polyline><line x1="21" y1="3" x2="14" y2="10"></line><line x1="3" y1="21" x2="10" y2="14"></line></svg></button>
              </div>
              <div class="photo-no-img" style="display: none;">
                <svg width="44" height="44" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><rect x="3" y="3" width="18" height="18" rx="2" ry="2"/><circle cx="8.5" cy="8.5" r="1.5"/><polyline points="21 15 16 10 5 21"/></svg>
                <span style="font-weight: 600; font-size: 14px;">Foto Belum Tersedia di Database</span>
                <small style="opacity: 0.75; font-size: 11.5px; margin-top: 4px;">Spesimen ini belum memiliki file dokumentasi foto pada basis data</small>
              </div>
            <?php else: ?>
              <div class="photo-no-img">
                <svg width="44" height="44" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><rect x="3" y="3" width="18" height="18" rx="2" ry="2"/><circle cx="8.5" cy="8.5" r="1.5"/><polyline points="21 15 16 10 5 21"/></svg>
                <span style="font-weight: 600; font-size: 14px;">Foto Belum Tersedia di Database</span>
                <small style="opacity: 0.75; font-size: 11.5px; margin-top: 4px;">Spesimen ini belum memiliki file dokumentasi foto pada basis data</small>
              </div>
            <?php endif; ?>
          </div>
          <div class="photo-action-bar">
            <?php if ($hasPhoto): ?>
            <button type="button" class="btn-photo-action" onclick="openLightbox()">
              <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="8"></circle><line x1="21" y1="21" x2="16.65" y2="16.65"></line><line x1="11" y1="8" x2="11" y2="14"></line><line x1="8" y1="11" x2="14" y2="11"></line></svg>
              <span>Perbesar Foto</span>
            </button>
            <?php endif; ?>
            <button type="button" class="btn-photo-action" onclick="window.print()">
              <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="6 9 6 2 18 2 18 9"></polyline><path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"></path><rect x="6" y="14" width="12" height="8"></rect></svg>
              <span>Cetak Lembar PDF</span>
            </button>
          </div>
        </div>

        <div class="specimen-info-card">
          <div class="specimen-header-box">
            <div class="tag-badge" style="margin-bottom: 10px;"><span class="dot dot-terracotta"></span><span>FLORA KOMERSIAL & BUDIDAYA</span></div>
            <h1 class="specimen-title"><?php echo htmlspecialchars($plantData[1] ?: 'Tanaman Komersial'); ?></h1>
            <div class="specimen-scientific"><?php echo htmlspecialchars(($plantData[5] ?? '') . ' ' . ($plantData[6] ?? '')); ?></div>
            <div class="specimen-meta-pills">
              <span class="meta-pill">Famili: <?php echo htmlspecialchars($plantData[4] ?: '-'); ?></span>
              <span class="meta-pill">Budidaya Florikultura & Aquascape Global</span>
            </div>
          </div>

          <section class="morphology-section" style="padding: 24px; margin-bottom: 0;">
            <div class="morph-cards-grid" style="grid-template-columns: repeat(2, 1fr);">
              <div class="morph-cell-card"><span class="morph-cell-label">Kingdom</span><div class="morph-cell-value"><?php echo htmlspecialchars($plantData[2] ?: 'Plantae'); ?></div></div>
              <div class="morph-cell-card"><span class="morph-cell-label">Ordo</span><div class="morph-cell-value"><?php echo htmlspecialchars($plantData[3] ?: '-'); ?></div></div>
              <div class="morph-cell-card"><span class="morph-cell-label">Family</span><div class="morph-cell-value"><?php echo htmlspecialchars($plantData[4] ?: '-'); ?></div></div>
              <div class="morph-cell-card"><span class="morph-cell-label">Genus</span><div class="morph-cell-value"><?php echo htmlspecialchars($plantData[5] ?: '-'); ?></div></div>
              <div class="morph-cell-card"><span class="morph-cell-label">Species</span><div class="morph-cell-value" style="font-style: italic;"><?php echo htmlspecialchars($plantData[6] ?: '-'); ?></div></div>
              <div class="morph-cell-card"><span class="morph-cell-label">Potensi Pasar</span><div class="morph-cell-value">Akuakultur & Ekspor Internasional</div></div>
            </div>
          </section>
        </div>
      </div>

<?php elseif ($pageType == 'gulma' && $plantData): ?>

      <?php
        $gulmaNama = $plantData[1] ?: 'Tanaman Gulma';
        $gulmaDesc = trim((string)($plantData[3] ?? ''));
        $gulmaAttrs = json_decode($plantData[4] ?? '[]', true);
        if (!is_array($gulmaAttrs)) $gulmaAttrs = [];
      ?>
      <!-- ══════════════════════════════════════════════════════════════════
           SPECIMEN HERO: KOLEKSI GULMA
           ══════════════════════════════════════════════════════════════════ -->
      <div class="specimen-hero-grid">
        <div class="specimen-photo-card">
          <div class="photo-card-topbar">
            <div class="photo-card-kicker">
              <span class="dot dot-terracotta"></span>
              <span>Foto Koleksi Gulma</span>
            </div>
            <span class="photo-badge-chip">
              <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path><circle cx="12" cy="10" r="3"></circle></svg>
              Koleksi Gulma
            </span>
          </div>
          <div class="photo-img-box">
            <?php if ($hasPhoto): ?>
              <div class="photo-frame-inner">
                <img src="<?php echo htmlspecialchars($photoSrc); ?>" alt="<?php echo htmlspecialchars($gulmaNama); ?>" id="mainPhoto" onerror="this.style.display='none'; if(this.nextElementSibling) this.nextElementSibling.style.display='none'; if(this.parentElement.nextElementSibling) this.parentElement.nextElementSibling.style.display='flex';">
                <button class="photo-zoom-btn" onclick="openLightbox()" title="Perbesar foto spesimen"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.3"><polyline points="15 3 21 3 21 9"></polyline><polyline points="9 21 3 21 3 15"></polyline><line x1="21" y1="3" x2="14" y2="10"></line><line x1="3" y1="21" x2="10" y2="14"></line></svg></button>
              </div>
              <div class="photo-no-img" style="display: none;">
                <svg width="44" height="44" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><rect x="3" y="3" width="18" height="18" rx="2" ry="2"/><circle cx="8.5" cy="8.5" r="1.5"/><polyline points="21 15 16 10 5 21"/></svg>
                <span style="font-weight: 600; font-size: 14px;">Foto Belum Tersedia</span>
              </div>
            <?php else: ?>
              <div class="photo-no-img">
                <svg width="44" height="44" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><rect x="3" y="3" width="18" height="18" rx="2" ry="2"/><circle cx="8.5" cy="8.5" r="1.5"/><polyline points="21 15 16 10 5 21"/></svg>
                <span style="font-weight: 600; font-size: 14px;">Foto Belum Tersedia</span>
              </div>
            <?php endif; ?>
          </div>
          <div class="photo-action-bar">
            <?php if ($hasPhoto): ?>
            <button type="button" class="btn-photo-action" onclick="openLightbox()">
              <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="8"></circle><line x1="21" y1="21" x2="16.65" y2="16.65"></line><line x1="11" y1="8" x2="11" y2="14"></line><line x1="8" y1="11" x2="14" y2="11"></line></svg>
              <span>Perbesar Foto</span>
            </button>
            <?php endif; ?>
            <button type="button" class="btn-photo-action" onclick="window.print()">
              <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="6 9 6 2 18 2 18 9"></polyline><path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"></path><rect x="6" y="14" width="12" height="8"></rect></svg>
              <span>Cetak Lembar PDF</span>
            </button>
          </div>
        </div>

        <div class="specimen-info-card">
          <div class="specimen-header-box">
            <div class="tag-badge" style="margin-bottom: 10px;"><span class="dot dot-terracotta"></span><span>KOLEKSI GULMA</span></div>
            <h1 class="specimen-title" style="font-style: italic;"><?php echo htmlspecialchars($gulmaNama); ?></h1>
            <div class="specimen-meta-pills">
              <span class="meta-pill">Kategori: Gulma</span>
              <span class="meta-pill">Koleksi Inventarisasi Gulma</span>
            </div>
          </div>

          <section class="morphology-section" style="padding: 24px; margin-bottom: 0;">
            <?php if ($gulmaDesc !== ''): ?>
              <div style="margin-bottom: 18px; font-size: 14.5px; line-height: 1.7; color: var(--color-text-body);">
                <?php echo $gulmaDesc; ?>
              </div>
            <?php endif; ?>
            <div class="morph-cards-grid" style="grid-template-columns: repeat(2, 1fr);">
              <div class="morph-cell-card"><span class="morph-cell-label">Kategori</span><div class="morph-cell-value">Gulma</div></div>
              <?php foreach ($gulmaAttrs as $attr):
                $lbl = trim((string)($attr['label'] ?? ''));
                $val = trim((string)($attr['value'] ?? ''));
                if ($lbl === '') continue;
              ?>
                <div class="morph-cell-card">
                  <span class="morph-cell-label"><?php echo htmlspecialchars($lbl); ?></span>
                  <div class="morph-cell-value"><?php echo htmlspecialchars($val !== '' ? $val : '-'); ?></div>
                </div>
              <?php endforeach; ?>
            </div>
          </section>
        </div>
      </div>

<?php else: ?>

      <!-- ══════════════════════════════════════════════════════════════════
           EMPTY / NOT FOUND STATE
           ══════════════════════════════════════════════════════════════════ -->
      <div style="background: #FFFFFF; border-radius: var(--radius-xl); padding: 70px 24px; text-align: center; border: 1px dashed rgba(8, 43, 30, 0.15); box-shadow: var(--shadow-card);">
        <div style="width: 68px; height: 68px; margin: 0 auto 16px; background: rgba(19, 66, 48, 0.08); color: var(--color-forest); border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 32px;">
          <ion-icon name="leaf-outline"></ion-icon>
        </div>
        <h2 style="font-family: var(--font-serif); font-size: 26px; color: var(--color-forest-dark); margin-bottom: 8px;">Spesimen Tidak Ditemukan</h2>
        <p style="color: var(--color-text-body); font-size: 14.5px; max-width: 480px; margin: 0 auto 24px;">Data lembar spesimen yang Anda minta tidak tersedia atau telah dipindahkan ke repositori lain.</p>
        <div style="display: inline-flex; gap: 12px; flex-wrap: wrap; justify-content: center;">
          <a href="<?php echo htmlspecialchars($laravelDbUrl); ?>" class="btn-leaf-back" style="background: var(--color-forest); color: #FFFFFF; border-color: var(--color-forest);">
            <span>Kembali ke Database Spesies</span>
          </a>
          <a href="<?php echo htmlspecialchars($laravelHomeUrl); ?>" class="btn-leaf-home">
            <span>Ke Portal Utama (Laravel)</span>
          </a>
        </div>
      </div>

<?php endif; ?>

    </div>
  </main>

  <!-- ==========================================================================
       SITE FOOTER (SESUAI DENGAN PORTAL LARAVEL)
       ========================================================================== -->
  <footer class="site-footer" id="kontak">
    <div class="container">
      <div class="footer-top-grid">
        
        <!-- Brand Column -->
        <div class="footer-brand-col">
          <div class="brand-wrapper">
            <div class="brand-icon-box">
              <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path d="M11 20A7 7 0 0 1 9.8 6.1C15.5 5 17 4.48 19 2c1 2 2 4.18 2 8 0 5.5-4.78 10-10 10Z"/>
                <path d="M2 21c0-3 1.85-5.36 5.08-6C9.5 14.52 12 13 13 12"/>
              </svg>
            </div>
            <span class="brand-title" style="font-size: 19px;">Herbaquatic Indonesia</span>
          </div>
          <p class="footer-brand-desc">
            Repositori data keanekaragaman hayati dan studi biosistematika flora perairan darat Nusantara, berfokus pada pelestarian habitat ripari, danau vulkanik, rawa gambut, serta tumbuhan endemik seperti <em>Bucephalandra</em>.
          </p>
          <div class="footer-social-row">
            <a href="https://mail.google.com/mail/?view=cm&fs=1&to=herbaquaticindonesia@gmail.com" target="_blank" rel="noopener noreferrer" class="footer-icon-link" title="Kirim Email ke herbaquaticindonesia@gmail.com" aria-label="Surel Sekretariat">
              <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z" />
                <polyline points="22,6 12,13 2,6" />
              </svg>
            </a>
            <a href="https://youtube.com/@herbaquatic.indonesia?si=KG9p9rOuZ8jM9VLx" target="_blank" rel="noopener noreferrer" class="footer-icon-link" title="YouTube Herbaquatic Indonesia" aria-label="YouTube Herbaquatic Indonesia">
              <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M22.54 6.42a2.78 2.78 0 0 0-1.94-2C18.88 4 12 4 12 4s-6.88 0-8.6.46a2.78 2.78 0 0 0-1.94 2A29 29 0 0 0 1 11.75a29 29 0 0 0 .46 5.33A2.78 2.78 0 0 0 3.4 19c1.72.46 8.6.46 8.6.46s6.88 0 8.6-.46a2.78 2.78 0 0 0 1.94-2 29 29 0 0 0 .46-5.25 29 29 0 0 0-.46-5.33z" />
                <polygon points="9.75 15.02 15.5 11.75 9.75 8.48 9.75 15.02" fill="currentColor" />
              </svg>
            </a>
          </div>
        </div>

        <!-- Taxonomy & Regions -->
        <div>
          <h4 class="footer-col-title">Taksonomi & Wilayah</h4>
          <ul class="footer-link-list">
            <li><a href="<?php echo htmlspecialchars($laravelDbUrl); ?>?region=kalimantan">Endemik Kalimantan (<em>Bucephalandra</em>)</a></li>
            <li><a href="<?php echo htmlspecialchars($laravelDbUrl); ?>?region=sulawesi">Danau Kuno Sulawesi (Matano & Towuti)</a></li>
            <li><a href="<?php echo htmlspecialchars($laravelDbUrl); ?>?region=komersial">Koleksi Akuakultur & Spesies Komersial</a></li>
            <li><a href="<?php echo htmlspecialchars($laravelDbUrl); ?>">Herbaria Digital & Tipe Spesimen</a></li>
          </ul>
        </div>

        <!-- Quick Links -->
        <div>
          <h4 class="footer-col-title">Tautan Singkat</h4>
          <ul class="footer-link-list">
            <li><a href="<?php echo htmlspecialchars($laravelHomeUrl); ?>#peneliti">Direktori Peneliti</a></li>
            <li><a href="<?php echo htmlspecialchars($laravelDbUrl); ?>">Katalog Spesies Lengkap</a></li>
            <li><a href="<?php echo htmlspecialchars($laravelHomeUrl); ?>#galeri">Laporan Ekspedisi</a></li>
            <li><a href="<?php echo htmlspecialchars($laravelHomeUrl); ?>#berita">Publikasi Riset</a></li>
          </ul>
        </div>

        <!-- Research Consortium -->
        <div>
          <h4 class="footer-col-title">Konsorsium Riset</h4>
          <p style="font-size: 12.5px; color: var(--color-text-body); line-height: 1.5; margin-bottom: 12px;">
            Dukungan riset bersama institusi limnologi dan universitas mitra nasional:
          </p>
          <div class="consortium-tags-container">
            <span class="consortium-tag">BRIN Biosistematika</span>
            <span class="consortium-tag">Universitas Indonesia</span>
            <span class="consortium-tag">Polines</span>
            <span class="consortium-tag">Politani Pangkep</span>
          </div>
        </div>

      </div>

      <!-- Bottom Bar -->
      <div class="footer-bottom-row">
        <div>
          &copy; <?php echo date('Y'); ?> Herbaquatic Indonesia. Seluruh hak cipta dilindungi undang-undang.
        </div>
        <div class="footer-bottom-links">
          <a href="#">Kebijakan Data Spesimen</a>
          <a href="#">Etika Penelitian Lapangan</a>
          <a href="#">Akses Terbuka & Sitasi</a>
        </div>
      </div>
    </div>
  </footer>

  <!-- ==========================================================================
       PHOTO LIGHTBOX MODAL
       ========================================================================== -->
  <div class="specimen-lightbox-overlay" id="lightboxModal" onclick="closeLightbox()">
    <div class="lightbox-modal-content" onclick="event.stopPropagation()">
      <button class="lightbox-close-btn" onclick="closeLightbox()" aria-label="Tutup gambar"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg></button>
      <img src="" alt="Foto Perbesar Spesimen" id="lightboxImg">
    </div>
  </div>

  <!-- Interactive Client-side Scripts -->
  <script>
    function openLightbox() {
      const mainPhoto = document.getElementById('mainPhoto');
      if (!mainPhoto) return;
      document.getElementById('lightboxImg').src = mainPhoto.src;
      document.getElementById('lightboxModal').classList.add('active');
      document.body.style.overflow = 'hidden';
    }

    function closeLightbox() {
      document.getElementById('lightboxModal').classList.remove('active');
      document.body.style.overflow = '';
    }

    document.addEventListener('keydown', function(e) {
      if (e.key === 'Escape') closeLightbox();
    });

    function copyDNA() {
      const box = document.getElementById('dnaSequence');
      if (!box) return;
      const text = box.innerText || box.textContent;
      navigator.clipboard.writeText(text.replace(/\s/g, '')).then(() => {
        const btn = document.getElementById('copyBtn');
        const originalHtml = btn.innerHTML;
        btn.innerHTML = '<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"></polyline></svg> <span>Tersalin!</span>';
        btn.style.background = '#059669';
        btn.style.borderColor = '#059669';
        setTimeout(() => {
          btn.innerHTML = originalHtml;
          btn.style.background = '';
          btn.style.borderColor = '';
        }, 2200);
      });
    }
  </script>

</body>
</html>