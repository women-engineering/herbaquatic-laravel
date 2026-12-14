<?php
include "aset/fungsi.php";
$dnaObj = new dna;
$link   = $dnaObj->koneksi();

// Ambil semua spesies untuk dropdown filter
$qSpesies = mysqli_query($link, "SELECT id_spesies, nama_spesies FROM spesies ORDER BY nama_spesies ASC");
$listSpesies = [];
while ($r = mysqli_fetch_row($qSpesies)) {
    $listSpesies[] = ['id' => $r[0], 'nama' => $r[1]];
}

// Hitung total tanaman
$totalRow = mysqli_fetch_row(mysqli_query($link, "SELECT COUNT(*) FROM data"));
$totalTanaman = $totalRow[0];

// Ambil warna unik
$qWarna = mysqli_query($link, "SELECT DISTINCT warna_tua FROM data WHERE warna_tua != '' ORDER BY warna_tua ASC");
$listWarna = [];
while ($r = mysqli_fetch_row($qWarna)) { $listWarna[] = $r[0]; }
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Cari dan filter tumbuhan akuatik Kalimantan — Herbaquatic Indonesia">
    <title>Pencarian Tumbuhan Akuatik — Herbaquatic</title>
    <link rel="shortcut icon" type="image/x-icon" href="aquadmin/images/favicon1.ico">

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&family=Playfair+Display:ital,wght@1,600&display=swap" rel="stylesheet">

    <!-- Ionicons -->
    <script type="module" src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.esm.js"></script>
    <script nomodule src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.js"></script>

<style>
/* ─── Reset & Base ─── */
*, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

:root {
    --green-800: #065f46;
    --green-700: #047857;
    --green-600: #059669;
    --green-500: #10b981;
    --green-400: #34d399;
    --green-300: #6ee7b7;
    --green-100: #d1fae5;
    --green-50:  #ecfdf5;
    --slate-900: #0f172a;
    --slate-800: #1e293b;
    --slate-700: #334155;
    --slate-600: #475569;
    --slate-400: #94a3b8;
    --slate-200: #e2e8f0;
    --white:     #ffffff;
    --glass-bg:  rgba(255,255,255,0.05);
    --glass-border: rgba(255,255,255,0.10);
    --radius-xl: 20px;
    --radius-lg: 14px;
    --radius-md: 10px;
}

html { scroll-behavior: smooth; }

body {
    font-family: 'Inter', sans-serif;
    background: linear-gradient(135deg, #020d07 0%, #041a0e 50%, #062b18 100%);
    min-height: 100vh;
    color: var(--white);
}

body::before {
    content: '';
    position: fixed; top: -150px; right: -150px;
    width: 500px; height: 500px;
    background: radial-gradient(circle, rgba(16,185,129,0.10) 0%, transparent 70%);
    pointer-events: none; z-index: 0;
}

/* ─── Topbar ─── */
.topbar {
    position: sticky; top: 0; z-index: 100;
    display: flex; align-items: center; gap: 12px;
    padding: 14px 32px;
    background: rgba(2,13,7,0.88);
    backdrop-filter: blur(16px);
    border-bottom: 1px solid var(--glass-border);
}
.back-btn {
    display: inline-flex; align-items: center; gap: 7px;
    padding: 7px 16px;
    background: var(--glass-bg);
    border: 1px solid var(--glass-border);
    border-radius: 50px;
    color: var(--green-300);
    text-decoration: none;
    font-size: 13px; font-weight: 500;
    transition: all 0.3s ease;
}
.back-btn:hover {
    background: rgba(52,211,153,0.12);
    border-color: var(--green-400);
    transform: translateX(-3px);
}
.topbar-title {
    font-size: 15px; font-weight: 700;
    color: var(--white); margin-left: 4px;
}
.topbar-title span { color: var(--green-400); }

/* ─── Layout ─── */
.page-wrap {
    position: relative; z-index: 1;
    max-width: 1280px;
    margin: 0 auto;
    padding: 40px 24px 80px;
}

/* ─── Hero Header ─── */
.search-hero {
    text-align: center;
    margin-bottom: 40px;
}
.search-hero h1 {
    font-size: clamp(2rem, 5vw, 3.2rem);
    font-weight: 800; line-height: 1.2;
    margin-bottom: 10px;
}
.search-hero h1 span { color: var(--green-400); }
.search-hero p {
    color: var(--slate-400); font-size: 15px;
}
.stat-chips {
    display: flex; gap: 10px; justify-content: center;
    margin-top: 16px; flex-wrap: wrap;
}
.stat-chip {
    display: inline-flex; align-items: center; gap: 6px;
    padding: 5px 14px;
    background: rgba(16,185,129,0.1);
    border: 1px solid rgba(52,211,153,0.2);
    border-radius: 50px;
    font-size: 12px; color: var(--green-300); font-weight: 600;
}

/* ─── Search Box ─── */
.search-wrap {
    position: relative; max-width: 720px; margin: 0 auto 32px;
}
.search-input-box {
    display: flex; align-items: center;
    background: rgba(255,255,255,0.07);
    border: 1.5px solid rgba(52,211,153,0.3);
    border-radius: 50px;
    padding: 6px 6px 6px 22px;
    transition: all 0.3s ease;
    box-shadow: 0 4px 24px rgba(16,185,129,0.1);
}
.search-input-box:focus-within {
    border-color: var(--green-400);
    background: rgba(255,255,255,0.09);
    box-shadow: 0 0 0 4px rgba(52,211,153,0.12);
}
.search-input-box ion-icon {
    font-size: 20px; color: var(--green-400); flex-shrink: 0;
}
#searchInput {
    flex: 1;
    background: none; border: none; outline: none;
    color: var(--white);
    font-size: 16px; font-family: inherit;
    padding: 8px 14px;
}
#searchInput::placeholder { color: var(--slate-600); }
.search-btn {
    padding: 11px 26px;
    background: linear-gradient(135deg, var(--green-600), var(--green-700));
    border: none; border-radius: 40px;
    color: var(--white); font-weight: 700; font-size: 14px;
    cursor: pointer; transition: all 0.3s ease; white-space: nowrap;
}
.search-btn:hover {
    background: linear-gradient(135deg, var(--green-500), var(--green-600));
    transform: translateY(-1px);
    box-shadow: 0 6px 20px rgba(16,185,129,0.35);
}
.search-clear {
    position: absolute; right: 120px; top: 50%;
    transform: translateY(-50%);
    background: none; border: none;
    color: var(--slate-400); cursor: pointer; font-size: 18px;
    display: none;
    transition: color 0.2s;
}
.search-clear:hover { color: var(--white); }
.search-clear.show { display: flex; }

/* ─── Filter Bar ─── */
.filter-bar {
    display: flex; gap: 10px; flex-wrap: wrap;
    align-items: center; margin-bottom: 28px;
}
.filter-label {
    font-size: 12px; font-weight: 600;
    color: var(--slate-400); text-transform: uppercase;
    letter-spacing: 0.5px; white-space: nowrap;
}
.filter-select {
    padding: 8px 14px;
    background: var(--glass-bg);
    border: 1px solid var(--glass-border);
    border-radius: var(--radius-md);
    color: var(--white);
    font-size: 13px; font-family: inherit;
    cursor: pointer; transition: all 0.3s ease;
    outline: none;
}
.filter-select:focus, .filter-select:hover {
    border-color: rgba(52,211,153,0.4);
    background: rgba(255,255,255,0.08);
}
.filter-select option {
    background: #1e293b; color: var(--white);
}
.filter-toggle {
    display: inline-flex; align-items: center; gap: 7px;
    padding: 8px 16px;
    background: var(--glass-bg);
    border: 1px solid var(--glass-border);
    border-radius: var(--radius-md);
    color: var(--slate-400); font-size: 13px; font-weight: 500;
    cursor: pointer; transition: all 0.3s ease;
}
.filter-toggle.active {
    background: rgba(16,185,129,0.15);
    border-color: var(--green-600);
    color: var(--green-400);
}
.filter-toggle ion-icon { font-size: 16px; }
.reset-filter {
    margin-left: auto;
    padding: 8px 16px;
    background: rgba(239,68,68,0.08);
    border: 1px solid rgba(239,68,68,0.2);
    border-radius: var(--radius-md);
    color: #f87171; font-size: 13px; font-weight: 500;
    cursor: pointer; transition: all 0.3s ease;
    display: none;
}
.reset-filter.show { display: inline-flex; align-items: center; gap: 6px; }
.reset-filter:hover { background: rgba(239,68,68,0.15); }

/* ─── Result Info Bar ─── */
.result-bar {
    display: flex; align-items: center; justify-content: space-between;
    margin-bottom: 20px; flex-wrap: wrap; gap: 10px;
}
.result-count {
    font-size: 14px; color: var(--slate-400);
}
.result-count strong { color: var(--green-400); font-weight: 700; }
.view-toggle { display: flex; gap: 6px; }
.view-btn {
    width: 36px; height: 36px;
    background: var(--glass-bg);
    border: 1px solid var(--glass-border);
    border-radius: var(--radius-md);
    display: flex; align-items: center; justify-content: center;
    color: var(--slate-400); cursor: pointer; transition: all 0.3s ease;
    font-size: 18px;
}
.view-btn.active, .view-btn:hover {
    background: rgba(52,211,153,0.12);
    border-color: var(--green-500);
    color: var(--green-400);
}

/* ─── Grid Results ─── */
#resultsGrid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(240px, 1fr));
    gap: 20px;
    transition: all 0.3s ease;
}
#resultsGrid.list-view {
    grid-template-columns: 1fr;
    gap: 12px;
}

/* ─── Plant Card (Grid) ─── */
.plant-card {
    background: var(--glass-bg);
    border: 1px solid var(--glass-border);
    border-radius: var(--radius-xl);
    overflow: hidden;
    transition: all 0.35s ease;
    cursor: pointer;
    animation: fadeCard 0.4s ease both;
    text-decoration: none;
    display: block;
    color: inherit;
}
@keyframes fadeCard {
    from { opacity: 0; transform: translateY(12px); }
    to   { opacity: 1; transform: translateY(0); }
}
.plant-card:hover {
    transform: translateY(-6px);
    border-color: rgba(52,211,153,0.35);
    box-shadow: 0 16px 40px rgba(16,185,129,0.2);
}
.card-img-wrap {
    position: relative;
    width: 100%; padding-top: 65%;
    overflow: hidden; background: #0a1a10;
}
.card-img-wrap img {
    position: absolute; inset: 0;
    width: 100%; height: 100%;
    object-fit: cover;
    transition: transform 0.5s ease;
}
.plant-card:hover .card-img-wrap img { transform: scale(1.07); }
.card-img-overlay {
    position: absolute; inset: 0;
    background: linear-gradient(to top, rgba(2,13,7,0.75) 0%, transparent 55%);
}
.card-dna-badge {
    position: absolute; top: 10px; right: 10px;
    padding: 4px 10px;
    background: rgba(16,185,129,0.85);
    backdrop-filter: blur(4px);
    border-radius: 50px;
    font-size: 10px; font-weight: 700;
    color: var(--white); letter-spacing: 0.5px;
}
.card-body {
    padding: 16px;
}
.card-name {
    font-size: 15px; font-weight: 700;
    color: var(--white); margin-bottom: 4px;
    line-height: 1.3;
}
.card-species {
    font-size: 12px;
    font-style: italic;
    color: var(--green-400);
    margin-bottom: 10px;
    display: -webkit-box;
    -webkit-line-clamp: 1;
    -webkit-box-orient: vertical;
    overflow: hidden;
}
.card-tags {
    display: flex; flex-wrap: wrap; gap: 5px;
}
.card-tag {
    padding: 3px 9px;
    background: rgba(255,255,255,0.06);
    border: 1px solid var(--glass-border);
    border-radius: 50px;
    font-size: 10px; color: var(--slate-400);
    display: flex; align-items: center; gap: 4px;
}
.card-tag ion-icon { font-size: 11px; color: var(--green-500); }

/* ─── Plant Card (List View) ─── */
#resultsGrid.list-view .plant-card {
    display: flex; flex-direction: row;
    border-radius: var(--radius-lg);
}
#resultsGrid.list-view .card-img-wrap {
    width: 120px; padding-top: 0;
    flex-shrink: 0; height: 100px;
}
#resultsGrid.list-view .card-img-wrap img {
    position: static; height: 100%;
}
#resultsGrid.list-view .card-body {
    flex: 1; display: flex; flex-direction: column; justify-content: center;
}
#resultsGrid.list-view .card-name { font-size: 16px; }

/* ─── Loading Skeleton ─── */
.skeleton {
    background: linear-gradient(90deg, rgba(255,255,255,0.04) 25%, rgba(255,255,255,0.09) 50%, rgba(255,255,255,0.04) 75%);
    background-size: 200% 100%;
    animation: shimmer 1.5s infinite;
    border-radius: var(--radius-lg);
}
@keyframes shimmer {
    0% { background-position: 200% 0; }
    100% { background-position: -200% 0; }
}
.skeleton-card {
    border: 1px solid var(--glass-border);
    border-radius: var(--radius-xl);
    overflow: hidden;
}
.skeleton-img { height: 160px; }
.skeleton-body { padding: 16px; }
.skeleton-line { height: 14px; margin-bottom: 8px; border-radius: 4px; }
.skeleton-line.short { width: 60%; }

/* ─── Empty State ─── */
.empty-state {
    text-align: center;
    padding: 80px 20px;
    grid-column: 1/-1;
}
.empty-icon {
    font-size: 56px; color: var(--slate-700);
    display: block; margin-bottom: 16px;
}
.empty-state h3 { font-size: 1.3rem; color: var(--slate-400); margin-bottom: 8px; }
.empty-state p { font-size: 14px; color: var(--slate-600); }

/* ─── Autocomplete Dropdown ─── */
.autocomplete-box {
    position: absolute; top: calc(100% + 8px); left: 0; right: 0;
    background: #0f1f14;
    border: 1px solid rgba(52,211,153,0.25);
    border-radius: var(--radius-lg);
    overflow: hidden;
    box-shadow: 0 20px 50px rgba(0,0,0,0.5);
    z-index: 200; display: none;
    max-height: 280px; overflow-y: auto;
}
.autocomplete-box.open { display: block; }
.autocomplete-item {
    display: flex; align-items: center; gap: 12px;
    padding: 11px 18px; cursor: pointer;
    transition: background 0.2s ease;
    border-bottom: 1px solid rgba(255,255,255,0.04);
}
.autocomplete-item:hover, .autocomplete-item.focused {
    background: rgba(52,211,153,0.1);
}
.autocomplete-item img {
    width: 40px; height: 40px;
    object-fit: cover; border-radius: 8px;
    flex-shrink: 0;
}
.ac-info { min-width: 0; }
.ac-name { font-size: 14px; font-weight: 600; color: var(--white); }
.ac-species { font-size: 11px; color: var(--green-400); font-style: italic; }
.ac-name mark {
    background: transparent; color: var(--green-400); font-weight: 700;
}

/* ─── Footer ─── */
.page-footer {
    text-align: center; padding: 32px 0 0;
    border-top: 1px solid var(--glass-border);
    color: var(--slate-600); font-size: 13px; margin-top: 60px;
}
.page-footer a { color: var(--green-500); text-decoration: none; }
</style>
</head>
<body>

<!-- Topbar -->
<nav class="topbar">
    <a href="index.php" class="back-btn">
        <ion-icon name="arrow-back-outline"></ion-icon>
        Beranda
    </a>
    <a href="compare.php" class="back-btn" style="background: rgba(16,185,129,0.15); color: var(--green-400); border-color: rgba(52,211,153,0.3);">
        <ion-icon name="git-compare-outline"></ion-icon>
        Bandingkan Spesimen
    </a>
    <span class="topbar-title" style="margin-left: auto;">Herbaquatic — <span>Tumbuhan Akuatik</span></span>
</nav>

<div class="page-wrap">

    <!-- Hero -->
    <div class="search-hero">
        <h1>Jelajahi <span>Tumbuhan Akuatik</span> Indonesia</h1>
        <p>Temukan spesies, morfologi, dan data DNA tumbuhan air endemik Kalimantan</p>
        <div class="stat-chips">
            <span class="stat-chip">
                <ion-icon name="leaf-outline"></ion-icon>
                <?php echo $totalTanaman; ?> Spesies Tersedia
            </span>
            <span class="stat-chip">
                <ion-icon name="flask-outline"></ion-icon>
                Database DNA Terbarukan
            </span>
            <span class="stat-chip">
                <ion-icon name="location-outline"></ion-icon>
                Kalimantan, Indonesia
            </span>
        </div>
    </div>

    <!-- Search Box -->
    <div class="search-wrap">
        <div class="search-input-box">
            <ion-icon name="search-outline"></ion-icon>
            <input type="text" id="searchInput"
                   placeholder="Cari nama tanaman atau spesies..."
                   autocomplete="off" spellcheck="false">
            <button class="search-clear" id="clearBtn" title="Hapus pencarian">
                <ion-icon name="close-circle-outline"></ion-icon>
            </button>
            <button class="search-btn" onclick="doSearch()">Cari</button>
        </div>
        <!-- Autocomplete -->
        <div class="autocomplete-box" id="autocompleteBox"></div>
    </div>

    <!-- Filter Bar -->
    <div class="filter-bar">
        <span class="filter-label">Filter:</span>

        <select class="filter-select" id="filterSpesies" onchange="doSearch()">
            <option value="">Semua Spesies</option>
            <?php foreach ($listSpesies as $sp): ?>
            <option value="<?php echo $sp['id']; ?>"><?php echo htmlspecialchars($sp['nama']); ?></option>
            <?php endforeach; ?>
        </select>

        <select class="filter-select" id="filterWarna" onchange="doSearch()">
            <option value="">Semua Warna</option>
            <?php foreach ($listWarna as $w): ?>
            <option value="<?php echo htmlspecialchars($w); ?>"><?php echo htmlspecialchars($w); ?></option>
            <?php endforeach; ?>
        </select>

        <button class="filter-toggle" id="dnaToggle" onclick="toggleDNA(this)">
            <ion-icon name="flask-outline"></ion-icon>
            Ada Data DNA
        </button>

        <button class="reset-filter" id="resetBtn" onclick="resetAll()">
            <ion-icon name="refresh-outline"></ion-icon>
            Reset Filter
        </button>
    </div>

    <!-- Result Info -->
    <div class="result-bar">
        <div class="result-count" id="resultCount">
            Memuat data...
        </div>
        <div class="view-toggle">
            <button class="view-btn active" id="gridViewBtn" onclick="setView('grid')" title="Grid view">
                <ion-icon name="grid-outline"></ion-icon>
            </button>
            <button class="view-btn" id="listViewBtn" onclick="setView('list')" title="List view">
                <ion-icon name="list-outline"></ion-icon>
            </button>
        </div>
    </div>

    <!-- Results Grid -->
    <div id="resultsGrid">
        <!-- Skeleton loading -->
        <?php for($i=0;$i<8;$i++): ?>
        <div class="skeleton-card">
            <div class="skeleton skeleton-img"></div>
            <div class="skeleton-body">
                <div class="skeleton skeleton-line" style="width:80%;"></div>
                <div class="skeleton skeleton-line short"></div>
            </div>
        </div>
        <?php endfor; ?>
    </div>

    <footer class="page-footer">
        <p>© 2024 <a href="index.php">Herbaquatic Indonesia</a> — Pusat Informasi Tumbuhan Air</p>
    </footer>
</div>

<script>
let hasDNA = 0;
let searchTimer = null;
let currentKeyword = '';
let currentView = 'grid';
let acFocusIndex = -1;

// ─── Init: load all on page ready ───
window.addEventListener('DOMContentLoaded', () => {
    doSearch();
    document.getElementById('searchInput').addEventListener('input', onInputChange);
    document.getElementById('searchInput').addEventListener('keydown', onKeyDown);
});

// ─── Input handler ───
function onInputChange() {
    const val = this.value || document.getElementById('searchInput').value;
    const input = document.getElementById('searchInput').value;
    document.getElementById('clearBtn').classList.toggle('show', input.length > 0);
    clearTimeout(searchTimer);
    searchTimer = setTimeout(() => {
        fetchAutocomplete(input);
        doSearch();
    }, 300);
    checkResetBtn();
}

// ─── Keyboard navigation for autocomplete ───
function onKeyDown(e) {
    const box = document.getElementById('autocompleteBox');
    const items = box.querySelectorAll('.autocomplete-item');
    if (e.key === 'ArrowDown') {
        e.preventDefault();
        acFocusIndex = Math.min(acFocusIndex + 1, items.length - 1);
        updateAcFocus(items);
    } else if (e.key === 'ArrowUp') {
        e.preventDefault();
        acFocusIndex = Math.max(acFocusIndex - 1, -1);
        updateAcFocus(items);
    } else if (e.key === 'Enter') {
        if (acFocusIndex >= 0 && items[acFocusIndex]) {
            items[acFocusIndex].click();
        } else {
            closeAutocomplete();
            doSearch();
        }
    } else if (e.key === 'Escape') {
        closeAutocomplete();
    }
}
function updateAcFocus(items) {
    items.forEach((el, i) => el.classList.toggle('focused', i === acFocusIndex));
}

// ─── Autocomplete ───
function fetchAutocomplete(kw) {
    if (kw.length < 2) { closeAutocomplete(); return; }
    fetch(`search_api.php?keyword=${encodeURIComponent(kw)}`)
        .then(r => r.json())
        .then(res => {
            const box = document.getElementById('autocompleteBox');
            if (!res.data || res.data.length === 0) { closeAutocomplete(); return; }
            const top5 = res.data.slice(0, 5);
            box.innerHTML = top5.map(item => {
                const nameHL = item.nama_daun.replace(new RegExp(`(${escapeRegex(kw)})`, 'gi'), '<mark>$1</mark>');
                const imgSrc = item.foto ? `aquadmin/foto/${item.foto}` : 'adex/assets/images/hero-slide-1.jpg';
                return `<div class="autocomplete-item" onclick="selectAutocomplete('${escapeHtml(item.nama_daun)}', ${item.id})">
                    <img src="${imgSrc}" onerror="this.src='adex/assets/images/hero-slide-1.jpg'">
                    <div class="ac-info">
                        <div class="ac-name">${nameHL}</div>
                        <div class="ac-species">${item.spesies || ''}</div>
                    </div>
                </div>`;
            }).join('');
            box.classList.add('open');
            acFocusIndex = -1;
        });
}
function selectAutocomplete(name, id) {
    document.getElementById('searchInput').value = name;
    document.getElementById('clearBtn').classList.add('show');
    closeAutocomplete();
    window.location.href = `leaf.php?p=leaf&pk=${id}`;
}
function closeAutocomplete() {
    document.getElementById('autocompleteBox').classList.remove('open');
    acFocusIndex = -1;
}
document.addEventListener('click', (e) => {
    if (!e.target.closest('.search-wrap')) closeAutocomplete();
});

// ─── Main Search ───
function doSearch() {
    const kw      = document.getElementById('searchInput').value.trim();
    const spesies = document.getElementById('filterSpesies').value;
    const warna   = document.getElementById('filterWarna').value;

    currentKeyword = kw;
    showSkeleton();

    const params = new URLSearchParams();
    if (kw)      params.set('keyword', kw);
    if (spesies) params.set('spesies', spesies);
    if (warna)   params.set('warna', warna);
    if (hasDNA)  params.set('has_dna', '1');

    fetch(`search_api.php?${params.toString()}`)
        .then(r => r.json())
        .then(res => {
            renderResults(res.data || [], res.count || 0, kw);
            checkResetBtn();
        })
        .catch(() => {
            document.getElementById('resultsGrid').innerHTML =
                '<div class="empty-state"><ion-icon name="warning-outline" class="empty-icon"></ion-icon><h3>Gagal memuat data</h3><p>Periksa koneksi server XAMPP kamu.</p></div>';
        });
}

// ─── Render Cards ───
function renderResults(data, count, kw) {
    const grid = document.getElementById('resultsGrid');
    const rc   = document.getElementById('resultCount');

    if (kw) {
        rc.innerHTML = `Menampilkan <strong>${count}</strong> hasil untuk "<strong>${escapeHtml(kw)}</strong>"`;
    } else {
        rc.innerHTML = `Menampilkan <strong>${count}</strong> spesies tumbuhan akuatik`;
    }

    if (data.length === 0) {
        grid.innerHTML = `
            <div class="empty-state">
                <ion-icon name="leaf-outline" class="empty-icon"></ion-icon>
                <h3>Tidak ditemukan</h3>
                <p>Coba kata kunci lain atau reset filter.</p>
            </div>`;
        return;
    }

    grid.innerHTML = data.map((item, i) => {
        const imgSrc  = item.foto ? `aquadmin/foto/${item.foto}` : '';
        const dnaBadge = item.has_dna ? `<span class="card-dna-badge">🧬 DNA</span>` : '';
        const delay   = Math.min(i * 0.04, 0.5);

        return `<a href="leaf.php?p=leaf&pk=${item.id}" class="plant-card" style="animation-delay:${delay}s">
            <div class="card-img-wrap">
                <img src="${imgSrc}" alt="${escapeHtml(item.nama_daun)}"
                     onerror="this.src='adex/assets/images/hero-slide-1.jpg'" loading="lazy">
                <div class="card-img-overlay"></div>
                ${dnaBadge}
            </div>
            <div class="card-body">
                <div class="card-name">${highlightText(item.nama_daun, kw)}</div>
                <div class="card-species">${item.spesies || '—'}</div>
                <div class="card-tags">
                    ${item.panjang ? `<span class="card-tag"><ion-icon name="resize-outline"></ion-icon>${item.panjang}cm</span>` : ''}
                    ${item.warna_tua ? `<span class="card-tag"><ion-icon name="color-palette-outline"></ion-icon>${item.warna_tua}</span>` : ''}
                    ${item.has_dna ? `<span class="card-tag" style="color:var(--green-400);border-color:rgba(52,211,153,0.2);"><ion-icon name="flask-outline"></ion-icon>DNA</span>` : ''}
                </div>
            </div>
        </a>`;
    }).join('');
}

// ─── Skeleton Loading ───
function showSkeleton() {
    const grid = document.getElementById('resultsGrid');
    grid.innerHTML = Array(8).fill(`
        <div class="skeleton-card">
            <div class="skeleton skeleton-img"></div>
            <div class="skeleton-body">
                <div class="skeleton skeleton-line" style="width:80%;margin-bottom:8px;"></div>
                <div class="skeleton skeleton-line short"></div>
            </div>
        </div>`).join('');
}

// ─── DNA Toggle ───
function toggleDNA(btn) {
    hasDNA = hasDNA ? 0 : 1;
    btn.classList.toggle('active', hasDNA === 1);
    doSearch();
    checkResetBtn();
}

// ─── Reset ───
function resetAll() {
    document.getElementById('searchInput').value = '';
    document.getElementById('filterSpesies').value = '';
    document.getElementById('filterWarna').value = '';
    document.getElementById('clearBtn').classList.remove('show');
    document.getElementById('dnaToggle').classList.remove('active');
    hasDNA = 0;
    doSearch();
    checkResetBtn();
}
function checkResetBtn() {
    const active =
        document.getElementById('searchInput').value ||
        document.getElementById('filterSpesies').value ||
        document.getElementById('filterWarna').value ||
        hasDNA;
    document.getElementById('resetBtn').classList.toggle('show', !!active);
}

// ─── Clear Search ───
document.getElementById('clearBtn')?.addEventListener('click', () => {
    document.getElementById('searchInput').value = '';
    document.getElementById('clearBtn').classList.remove('show');
    closeAutocomplete();
    doSearch();
    checkResetBtn();
});

// ─── View Toggle ───
function setView(type) {
    currentView = type;
    const grid = document.getElementById('resultsGrid');
    grid.classList.toggle('list-view', type === 'list');
    document.getElementById('gridViewBtn').classList.toggle('active', type === 'grid');
    document.getElementById('listViewBtn').classList.toggle('active', type === 'list');
}

// ─── Helpers ───
function highlightText(text, kw) {
    if (!kw) return escapeHtml(text);
    const re = new RegExp(`(${escapeRegex(kw)})`, 'gi');
    return escapeHtml(text).replace(re, '<mark style="background:transparent;color:var(--green-400);font-weight:700;">$1</mark>');
}
function escapeHtml(str) {
    return String(str).replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;').replace(/"/g,'&quot;');
}
function escapeRegex(str) {
    return str.replace(/[.*+?^${}()|[\]\\]/g, '\\$&');
}
</script>

</body>
</html>