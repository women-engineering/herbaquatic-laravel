<?php
// =============================================
// ADMIN GALERI VIDEO - Herbaquatic
// Mendukung upload MP4 lokal + link YouTube
// =============================================
session_start();

// Koneksi database
$link = mysqli_connect("localhost", "root", "", "herbaqua_kkp");
if (!$link) die("Koneksi database gagal: " . mysqli_connect_error());

// Konfigurasi upload
$upload_dir = __DIR__ . '/videos/';
$max_size   = 500 * 1024 * 1024; // 500 MB
$allowed_ext = ['mp4', 'webm', 'ogg'];

// ---- Pesan Flash ----
$pesan = '';
$pesan_type = '';

// =============================================
// PROSES FORM
// =============================================

// --- TAMBAH VIDEO ---
if (isset($_POST['aksi']) && $_POST['aksi'] === 'tambah') {
    $judul = trim(mysqli_real_escape_string($link, $_POST['judul']));
    $tipe  = $_POST['tipe_video']; // 'youtube' atau 'mp4'

    if (empty($judul)) {
        $pesan = 'Judul tidak boleh kosong!';
        $pesan_type = 'error';
    } else {
        if ($tipe === 'youtube') {
            $video_url = trim(mysqli_real_escape_string($link, $_POST['youtube_url']));
            $thumb_url = '';
            // Ambil YouTube ID untuk thumbnail
            if (preg_match('/(?:youtube\.com\/(?:[^\/]+\/.+\/|(?:v|e(?:mbed)?)\/|.*[?&]v=)|youtu\.be\/)([^"&?\/\s]{11})/', $video_url, $m)) {
                $thumb_url = "https://img.youtube.com/vi/{$m[1]}/hqdefault.jpg";
            }
            $sql = "INSERT INTO galeri (judul, video, url, thumb, tipe) VALUES ('$judul', '$video_url', '$video_url', '$thumb_url', 'youtube')";
            if (mysqli_query($link, $sql)) {
                $pesan = 'Video YouTube berhasil ditambahkan!';
                $pesan_type = 'success';
            } else {
                $pesan = 'Gagal menyimpan: ' . mysqli_error($link);
                $pesan_type = 'error';
            }
        } else {
            // Upload MP4
            if (!isset($_FILES['video_file']) || $_FILES['video_file']['error'] !== UPLOAD_ERR_OK) {
                $err_codes = [
                    UPLOAD_ERR_INI_SIZE   => 'File terlalu besar (limit php.ini)',
                    UPLOAD_ERR_FORM_SIZE  => 'File terlalu besar (limit form)',
                    UPLOAD_ERR_PARTIAL    => 'File hanya terupload sebagian',
                    UPLOAD_ERR_NO_FILE    => 'Tidak ada file yang dipilih',
                    UPLOAD_ERR_NO_TMP_DIR => 'Folder tmp tidak ditemukan',
                    UPLOAD_ERR_CANT_WRITE => 'Gagal menulis file ke disk',
                ];
                $err_code = $_FILES['video_file']['error'] ?? UPLOAD_ERR_NO_FILE;
                $pesan = 'Error upload: ' . ($err_codes[$err_code] ?? 'Unknown error');
                $pesan_type = 'error';
            } else {
                $file_size = $_FILES['video_file']['size'];
                $file_ext  = strtolower(pathinfo($_FILES['video_file']['name'], PATHINFO_EXTENSION));
                $file_mime = mime_content_type($_FILES['video_file']['tmp_name']);

                if ($file_size > $max_size) {
                    $pesan = 'File terlalu besar! Maksimal 500 MB.';
                    $pesan_type = 'error';
                } elseif (!in_array($file_ext, $allowed_ext)) {
                    $pesan = 'Format file tidak didukung! Gunakan: MP4, WebM, atau OGG.';
                    $pesan_type = 'error';
                } else {
                    // Simpan file dengan nama unik
                    $nama_file = time() . '_' . preg_replace('/[^a-zA-Z0-9._-]/', '_', basename($_FILES['video_file']['name']));
                    $dest_path = $upload_dir . $nama_file;

                    if (move_uploaded_file($_FILES['video_file']['tmp_name'], $dest_path)) {
                        $video_path = 'videos/' . $nama_file;
                        $safe_path  = mysqli_real_escape_string($link, $video_path);
                        // Cek apakah ada thumbnail custom
                        $thumb_url = '';
                        if (isset($_FILES['thumb_file']) && $_FILES['thumb_file']['error'] === UPLOAD_ERR_OK) {
                            $t_ext = strtolower(pathinfo($_FILES['thumb_file']['name'], PATHINFO_EXTENSION));
                            if (in_array($t_ext, ['jpg','jpeg','png','webp'])) {
                                $t_name = 'thumb_' . time() . '_' . basename($_FILES['thumb_file']['name']);
                                $t_dest = $upload_dir . $t_name;
                                if (move_uploaded_file($_FILES['thumb_file']['tmp_name'], $t_dest)) {
                                    $thumb_url = 'videos/' . $t_name;
                                }
                            }
                        }
                        $safe_thumb = mysqli_real_escape_string($link, $thumb_url);
                        $sql = "INSERT INTO galeri (judul, video, url, thumb, tipe) VALUES ('$judul', '$safe_path', '$safe_path', '$safe_thumb', 'mp4')";
                        if (mysqli_query($link, $sql)) {
                            $pesan = 'Video MP4 berhasil diupload dan disimpan!';
                            $pesan_type = 'success';
                        } else {
                            // Hapus file yang sudah terupload kalau DB gagal
                            @unlink($dest_path);
                            $pesan = 'Gagal menyimpan ke database: ' . mysqli_error($link);
                            $pesan_type = 'error';
                        }
                    } else {
                        $pesan = 'Gagal memindahkan file ke folder videos/. Periksa permission folder.';
                        $pesan_type = 'error';
                    }
                }
            }
        }
    }
}

// --- HAPUS VIDEO ---
if (isset($_GET['hapus'])) {
    $id_hapus = (int) $_GET['hapus'];
    // Ambil info file dulu
    $q = mysqli_query($link, "SELECT video, thumb, tipe FROM galeri WHERE id_galeri=$id_hapus");
    if ($d = mysqli_fetch_assoc($q)) {
        // Hapus file fisik jika MP4
        if ($d['tipe'] === 'mp4') {
            $fpath = __DIR__ . '/' . $d['video'];
            if (file_exists($fpath)) @unlink($fpath);
            if (!empty($d['thumb'])) {
                $tpath = __DIR__ . '/' . $d['thumb'];
                if (file_exists($tpath)) @unlink($tpath);
            }
        }
        mysqli_query($link, "DELETE FROM galeri WHERE id_galeri=$id_hapus");
        $pesan = 'Video berhasil dihapus.';
        $pesan_type = 'success';
    }
}

// --- EDIT VIDEO (GET form) ---
$edit_data = null;
if (isset($_GET['edit'])) {
    $id_edit = (int) $_GET['edit'];
    $q = mysqli_query($link, "SELECT * FROM galeri WHERE id_galeri=$id_edit");
    $edit_data = mysqli_fetch_assoc($q);
}

// --- SIMPAN EDIT ---
if (isset($_POST['aksi']) && $_POST['aksi'] === 'edit') {
    $id_edit = (int) $_POST['id_edit'];
    $judul   = trim(mysqli_real_escape_string($link, $_POST['judul']));
    mysqli_query($link, "UPDATE galeri SET judul='$judul' WHERE id_galeri=$id_edit");
    $pesan = 'Judul video berhasil diperbarui!';
    $pesan_type = 'success';
}

// Ambil semua video
$videos = [];
$q = mysqli_query($link, "SELECT * FROM galeri ORDER BY id_galeri DESC");
while ($r = mysqli_fetch_assoc($q)) $videos[] = $r;

// Cek kolom 'tipe' & 'thumb' — tambah jika belum ada
$col_check = mysqli_query($link, "SHOW COLUMNS FROM galeri LIKE 'tipe'");
if (mysqli_num_rows($col_check) === 0) {
    mysqli_query($link, "ALTER TABLE galeri ADD COLUMN tipe VARCHAR(20) DEFAULT 'youtube'");
    mysqli_query($link, "ALTER TABLE galeri ADD COLUMN thumb TEXT");
    // Set semua data lama sebagai youtube
    mysqli_query($link, "UPDATE galeri SET tipe='youtube' WHERE tipe IS NULL OR tipe=''");
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin Galeri Video — Herbaquatic</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <style>
    *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
    :root {
      --bg:        #0a0f1a;
      --surface:   #111827;
      --surface2:  #1e293b;
      --green:     #10b981;
      --green-d:   #059669;
      --green-l:   #34d399;
      --red:       #ef4444;
      --yellow:    #f59e0b;
      --text:      #f1f5f9;
      --text-muted:#94a3b8;
      --border:    rgba(255,255,255,0.08);
      --radius:    14px;
    }
    body { font-family: 'Inter', sans-serif; background: var(--bg); color: var(--text); min-height: 100vh; padding: 0; }

    /* ===== TOP BAR ===== */
    .topbar {
      background: var(--surface);
      border-bottom: 1px solid var(--border);
      padding: 16px 32px;
      display: flex;
      align-items: center;
      justify-content: space-between;
      position: sticky;
      top: 0;
      z-index: 100;
      backdrop-filter: blur(10px);
    }
    .topbar-brand { display: flex; align-items: center; gap: 12px; }
    .topbar-brand .icon { width: 38px; height: 38px; background: linear-gradient(135deg, var(--green), var(--green-d)); border-radius: 10px; display: flex; align-items: center; justify-content: center; font-size: 1.6rem; }
    .topbar-brand h1 { font-size: 1.6rem; font-weight: 700; color: var(--text); }
    .topbar-brand span { font-size: 1.3rem; color: var(--text-muted); font-weight: 400; }
    .topbar-back { display: inline-flex; align-items: center; gap: 8px; background: var(--surface2); color: var(--text-muted); text-decoration: none; padding: 8px 18px; border-radius: 8px; font-size: 1.3rem; font-weight: 500; border: 1px solid var(--border); transition: all 0.2s; }
    .topbar-back:hover { color: var(--text); border-color: var(--green); background: rgba(16,185,129,0.1); }

    /* ===== MAIN LAYOUT ===== */
    .main-wrap { max-width: 1200px; margin: 0 auto; padding: 32px 24px; }

    /* ===== ALERT ===== */
    .alert { padding: 14px 20px; border-radius: 10px; font-size: 1.4rem; font-weight: 500; margin-bottom: 28px; display: flex; align-items: center; gap: 12px; }
    .alert-success { background: rgba(16,185,129,0.15); border: 1px solid rgba(16,185,129,0.3); color: #6ee7b7; }
    .alert-error   { background: rgba(239,68,68,0.15);  border: 1px solid rgba(239,68,68,0.3);  color: #fca5a5; }

    /* ===== CARD ===== */
    .card { background: var(--surface); border: 1px solid var(--border); border-radius: var(--radius); padding: 28px; margin-bottom: 32px; }
    .card-title { font-size: 1.7rem; font-weight: 700; color: var(--green-l); margin-bottom: 24px; display: flex; align-items: center; gap: 10px; }

    /* ===== TAB SWITCH ===== */
    .tab-switch { display: flex; gap: 0; border: 1px solid var(--border); border-radius: 10px; overflow: hidden; margin-bottom: 24px; width: fit-content; }
    .tab-btn { padding: 10px 24px; font-size: 1.4rem; font-weight: 600; cursor: pointer; background: transparent; color: var(--text-muted); border: none; transition: all 0.25s; }
    .tab-btn.active { background: var(--green); color: #fff; }

    /* ===== FORM ===== */
    .form-group { margin-bottom: 20px; }
    .form-label { display: block; font-size: 1.3rem; font-weight: 600; color: var(--text-muted); margin-bottom: 8px; }
    .form-control {
      width: 100%;
      background: var(--surface2);
      border: 1px solid var(--border);
      border-radius: 10px;
      padding: 12px 16px;
      font-size: 1.4rem;
      color: var(--text);
      font-family: 'Inter', sans-serif;
      transition: border-color 0.2s;
    }
    .form-control:focus { outline: none; border-color: var(--green); box-shadow: 0 0 0 3px rgba(16,185,129,0.15); }
    .form-hint { font-size: 1.2rem; color: var(--text-muted); margin-top: 6px; }

    /* File drop zone */
    .drop-zone {
      border: 2px dashed rgba(52, 211, 153, 0.35);
      border-radius: 12px;
      padding: 32px 20px;
      text-align: center;
      background: rgba(16,185,129,0.04);
      cursor: pointer;
      transition: all 0.3s;
      position: relative;
    }
    .drop-zone:hover, .drop-zone.dragover { border-color: var(--green); background: rgba(16,185,129,0.1); }
    .drop-zone input[type="file"] { position: absolute; inset: 0; opacity: 0; cursor: pointer; width: 100%; height: 100%; }
    .drop-icon { font-size: 3.2rem; margin-bottom: 12px; }
    .drop-title { font-size: 1.5rem; font-weight: 600; color: var(--text); margin-bottom: 6px; }
    .drop-sub   { font-size: 1.3rem; color: var(--text-muted); }
    .drop-filename { font-size: 1.3rem; color: var(--green-l); margin-top: 10px; font-weight: 500; }

    /* Progress bar */
    .progress-wrap { display: none; margin-top: 16px; }
    .progress-bar-bg { background: var(--surface2); border-radius: 100px; height: 8px; overflow: hidden; }
    .progress-bar-fill { height: 100%; background: linear-gradient(90deg, var(--green), var(--green-l)); border-radius: 100px; width: 0%; transition: width 0.3s; }
    .progress-label { font-size: 1.2rem; color: var(--text-muted); margin-top: 6px; text-align: center; }

    /* Buttons */
    .btn { display: inline-flex; align-items: center; gap: 8px; padding: 11px 24px; border-radius: 10px; font-size: 1.4rem; font-weight: 600; cursor: pointer; border: none; transition: all 0.25s; text-decoration: none; }
    .btn-green { background: linear-gradient(135deg, var(--green), var(--green-d)); color: #fff; }
    .btn-green:hover { transform: translateY(-2px); box-shadow: 0 8px 20px rgba(16,185,129,0.4); }
    .btn-red { background: rgba(239,68,68,0.15); color: #fca5a5; border: 1px solid rgba(239,68,68,0.3); }
    .btn-red:hover { background: var(--red); color: #fff; }
    .btn-yellow { background: rgba(245,158,11,0.15); color: #fcd34d; border: 1px solid rgba(245,158,11,0.3); }
    .btn-yellow:hover { background: var(--yellow); color: #000; }
    .btn-sm { padding: 6px 14px; font-size: 1.2rem; border-radius: 7px; }

    /* ===== VIDEO TABLE ===== */
    .table-wrap { overflow-x: auto; }
    table { width: 100%; border-collapse: collapse; font-size: 1.3rem; }
    thead tr { background: var(--surface2); }
    th, td { padding: 14px 16px; text-align: left; border-bottom: 1px solid var(--border); }
    th { font-weight: 600; color: var(--text-muted); font-size: 1.2rem; text-transform: uppercase; letter-spacing: 0.05em; }
    tr:hover td { background: rgba(255,255,255,0.02); }
    .badge { display: inline-block; padding: 3px 10px; border-radius: 100px; font-size: 1.1rem; font-weight: 600; }
    .badge-yt  { background: rgba(239,68,68,0.2);  color: #fca5a5; }
    .badge-mp4 { background: rgba(16,185,129,0.2); color: #6ee7b7; }

    /* Video thumbnail in table */
    .thumb-wrap { width: 90px; height: 54px; border-radius: 6px; overflow: hidden; background: #000; position: relative; flex-shrink: 0; }
    .thumb-wrap img { width: 100%; height: 100%; object-fit: cover; }
    .thumb-wrap video { width: 100%; height: 100%; object-fit: cover; }
    .td-title { display: flex; align-items: center; gap: 12px; }

    /* ===== MODAL EDIT ===== */
    .modal-overlay { position: fixed; inset: 0; background: rgba(5,10,20,0.8); backdrop-filter: blur(8px); z-index: 1000; display: flex; align-items: center; justify-content: center; }
    .modal-box { background: var(--surface); border: 1px solid var(--border); border-radius: var(--radius); padding: 32px; width: 90%; max-width: 500px; }
    .modal-title { font-size: 1.7rem; font-weight: 700; margin-bottom: 20px; }
    .modal-actions { display: flex; gap: 12px; justify-content: flex-end; margin-top: 24px; }

    /* ===== EMPTY STATE ===== */
    .empty-state { text-align: center; padding: 60px 20px; color: var(--text-muted); }
    .empty-state .icon { font-size: 4rem; margin-bottom: 16px; opacity: 0.4; }
    .empty-state p { font-size: 1.5rem; }

    /* ===== RESPONSIVE ===== */
    @media (max-width: 768px) {
      .topbar { padding: 14px 16px; }
      .main-wrap { padding: 20px 16px; }
      .card { padding: 20px; }
      .topbar-brand h1 { font-size: 1.4rem; }
    }
  </style>
</head>
<body>

<!-- TOP BAR -->
<div class="topbar">
  <div class="topbar-brand">
    <div class="icon">🎬</div>
    <div>
      <h1>Admin Galeri Video</h1>
      <span>Herbaquatic — Manajemen Video</span>
    </div>
  </div>
  <a href="index.php" class="topbar-back">← Kembali ke Website</a>
</div>

<div class="main-wrap">

  <?php if (!empty($pesan)): ?>
  <div class="alert alert-<?php echo $pesan_type; ?>">
    <?php echo $pesan_type === 'success' ? '✅' : '❌'; ?>
    <?php echo htmlspecialchars($pesan); ?>
  </div>
  <?php endif; ?>

  <!-- ==================== FORM TAMBAH VIDEO ==================== -->
  <?php if (!$edit_data): ?>
  <div class="card">
    <div class="card-title">
      ➕ Tambah Video Baru
    </div>

    <!-- Tab Switch: YouTube vs MP4 -->
    <div class="tab-switch">
      <button class="tab-btn active" id="btn-yt"  onclick="switchTab('youtube')">📺 Link YouTube</button>
      <button class="tab-btn"       id="btn-mp4" onclick="switchTab('mp4')">🎥 Upload MP4</button>
    </div>

    <form method="POST" action="" enctype="multipart/form-data" id="form-tambah">
      <input type="hidden" name="aksi" value="tambah">
      <input type="hidden" name="tipe_video" id="tipe_video" value="youtube">

      <!-- Judul -->
      <div class="form-group">
        <label class="form-label">Judul Video *</label>
        <input type="text" name="judul" class="form-control" placeholder="Contoh: Webinar Aquatic Plant Talk 2024" required>
      </div>

      <!-- Panel YouTube -->
      <div id="panel-youtube">
        <div class="form-group">
          <label class="form-label">URL YouTube</label>
          <input type="text" name="youtube_url" class="form-control" placeholder="https://www.youtube.com/watch?v=XXXXXXXXXXX">
          <p class="form-hint">Mendukung format: youtube.com/watch?v=... atau youtu.be/...</p>
        </div>
      </div>

      <!-- Panel MP4 -->
      <div id="panel-mp4" style="display:none;">
        <div class="form-group">
          <label class="form-label">File Video (MP4) *</label>
          <div class="drop-zone" id="drop-zone-video">
            <input type="file" name="video_file" id="input-video" accept=".mp4,.webm,.ogg">
            <div class="drop-icon">🎥</div>
            <div class="drop-title">Klik atau drag & drop file video ke sini</div>
            <div class="drop-sub">Format: MP4, WebM, OGG — Maks. 500 MB</div>
            <div class="drop-filename" id="video-filename"></div>
          </div>
          <!-- Progress Bar -->
          <div class="progress-wrap" id="progress-wrap">
            <div class="progress-bar-bg">
              <div class="progress-bar-fill" id="progress-fill"></div>
            </div>
            <div class="progress-label" id="progress-label">Mengupload... 0%</div>
          </div>
        </div>
        <div class="form-group">
          <label class="form-label">Thumbnail / Cover Video (Opsional)</label>
          <div class="drop-zone" id="drop-zone-thumb">
            <input type="file" name="thumb_file" id="input-thumb" accept=".jpg,.jpeg,.png,.webp">
            <div class="drop-icon">🖼️</div>
            <div class="drop-title">Upload gambar thumbnail (opsional)</div>
            <div class="drop-sub">Format: JPG, PNG, WebP</div>
            <div class="drop-filename" id="thumb-filename"></div>
          </div>
          <p class="form-hint">Jika tidak diupload, akan tampil icon play saja.</p>
        </div>
      </div>

      <button type="submit" class="btn btn-green" id="submit-btn">
        💾 Simpan Video
      </button>
    </form>
  </div>
  <?php endif; ?>

  <!-- ==================== FORM EDIT ==================== -->
  <?php if ($edit_data): ?>
  <div class="card">
    <div class="card-title">✏️ Edit Video</div>
    <form method="POST" action="">
      <input type="hidden" name="aksi"    value="edit">
      <input type="hidden" name="id_edit" value="<?php echo (int)$edit_data['id_galeri']; ?>">
      <div class="form-group">
        <label class="form-label">Judul Video</label>
        <input type="text" name="judul" class="form-control" value="<?php echo htmlspecialchars($edit_data['judul']); ?>" required>
      </div>
      <div style="display:flex;gap:12px;">
        <button type="submit" class="btn btn-green">✅ Simpan Perubahan</button>
        <a href="admin_galeri.php" class="btn btn-red">✖ Batal</a>
      </div>
    </form>
  </div>
  <?php endif; ?>

  <!-- ==================== DAFTAR VIDEO ==================== -->
  <div class="card">
    <div class="card-title">
      🎬 Daftar Video (<?php echo count($videos); ?> video)
    </div>

    <?php if (empty($videos)): ?>
    <div class="empty-state">
      <div class="icon">🎥</div>
      <p>Belum ada video. Tambahkan video pertama di atas!</p>
    </div>
    <?php else: ?>
    <div class="table-wrap">
      <table>
        <thead>
          <tr>
            <th>#</th>
            <th>Thumbnail</th>
            <th>Judul</th>
            <th>Tipe</th>
            <th>Sumber</th>
            <th>Aksi</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($videos as $i => $v):
            $tipe  = !empty($v['tipe']) ? $v['tipe'] : 'youtube';
            $judul = htmlspecialchars($v['judul']);
            $video = htmlspecialchars($v['video']);
            $thumb = !empty($v['thumb']) ? $v['thumb'] : '';

            // Generate thumbnail
            if ($tipe === 'youtube') {
              preg_match('/(?:youtube\.com\/(?:[^\/]+\/.+\/|(?:v|e(?:mbed)?)\/|.*[?&]v=)|youtu\.be\/)([^"&?\/\s]{11})/', $video, $m);
              $thumb_src = !empty($m[1]) ? "https://img.youtube.com/vi/{$m[1]}/hqdefault.jpg" : '';
            } else {
              $thumb_src = !empty($thumb) ? $thumb : '';
            }
          ?>
          <tr>
            <td><?php echo $i + 1; ?></td>
            <td>
              <div class="thumb-wrap">
                <?php if ($tipe === 'mp4' && !empty($thumb_src)): ?>
                  <img src="<?php echo htmlspecialchars($thumb_src); ?>" alt="thumb" onerror="this.style.display='none'">
                <?php elseif ($tipe === 'mp4'): ?>
                  <video src="<?php echo htmlspecialchars($video); ?>" muted preload="metadata" style="pointer-events:none;"></video>
                <?php else: ?>
                  <img src="<?php echo htmlspecialchars($thumb_src); ?>" alt="thumb" onerror="this.style.display='none'">
                <?php endif; ?>
              </div>
            </td>
            <td>
              <strong><?php echo $judul; ?></strong>
            </td>
            <td>
              <?php if ($tipe === 'mp4'): ?>
                <span class="badge badge-mp4">🎥 MP4 Lokal</span>
              <?php else: ?>
                <span class="badge badge-yt">📺 YouTube</span>
              <?php endif; ?>
            </td>
            <td style="max-width:220px; overflow:hidden; text-overflow:ellipsis; white-space:nowrap; color: var(--text-muted); font-size:1.2rem;">
              <?php echo $video; ?>
            </td>
            <td>
              <div style="display:flex;gap:8px;flex-wrap:wrap;">
                <a href="admin_galeri.php?edit=<?php echo $v['id_galeri']; ?>" class="btn btn-yellow btn-sm">✏️ Edit</a>
                <a href="admin_galeri.php?hapus=<?php echo $v['id_galeri']; ?>"
                   class="btn btn-red btn-sm"
                   onclick="return confirm('Hapus video \'<?php echo addslashes($judul); ?>\'? File video juga akan dihapus.')">
                  🗑️ Hapus
                </a>
              </div>
            </td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
    <?php endif; ?>
  </div>

</div><!-- /.main-wrap -->

<script>
  // =============================================
  // TAB SWITCH: YouTube vs MP4
  // =============================================
  function switchTab(tipe) {
    document.getElementById('tipe_video').value = tipe;
    if (tipe === 'youtube') {
      document.getElementById('panel-youtube').style.display = 'block';
      document.getElementById('panel-mp4').style.display     = 'none';
      document.getElementById('btn-yt').classList.add('active');
      document.getElementById('btn-mp4').classList.remove('active');
      // Remove required dari video_file
      document.getElementById('input-video').removeAttribute('required');
    } else {
      document.getElementById('panel-youtube').style.display = 'none';
      document.getElementById('panel-mp4').style.display     = 'block';
      document.getElementById('btn-yt').classList.remove('active');
      document.getElementById('btn-mp4').classList.add('active');
    }
  }

  // =============================================
  // FILE DROP ZONE
  // =============================================
  function setupDropZone(zoneId, inputId, labelId) {
    const zone  = document.getElementById(zoneId);
    const input = document.getElementById(inputId);
    const label = document.getElementById(labelId);

    if (!zone || !input) return;

    input.addEventListener('change', function() {
      if (this.files[0]) {
        const size = (this.files[0].size / (1024*1024)).toFixed(1);
        label.textContent = '✅ ' + this.files[0].name + ' (' + size + ' MB)';
      }
    });

    zone.addEventListener('dragover', e => { e.preventDefault(); zone.classList.add('dragover'); });
    zone.addEventListener('dragleave', () => zone.classList.remove('dragover'));
    zone.addEventListener('drop', e => {
      e.preventDefault();
      zone.classList.remove('dragover');
      if (e.dataTransfer.files[0]) {
        input.files = e.dataTransfer.files;
        const size = (e.dataTransfer.files[0].size / (1024*1024)).toFixed(1);
        label.textContent = '✅ ' + e.dataTransfer.files[0].name + ' (' + size + ' MB)';
      }
    });
  }

  setupDropZone('drop-zone-video', 'input-video', 'video-filename');
  setupDropZone('drop-zone-thumb', 'input-thumb', 'thumb-filename');

  // =============================================
  // AJAX UPLOAD dengan Progress Bar
  // =============================================
  const form = document.getElementById('form-tambah');
  if (form) {
    form.addEventListener('submit', function(e) {
      const tipe = document.getElementById('tipe_video').value;
      if (tipe !== 'mp4') return; // Biarkan form submit biasa untuk YouTube

      e.preventDefault();

      const progressWrap = document.getElementById('progress-wrap');
      const progressFill = document.getElementById('progress-fill');
      const progressLabel = document.getElementById('progress-label');
      const submitBtn = document.getElementById('submit-btn');

      const formData = new FormData(form);
      const xhr = new XMLHttpRequest();

      progressWrap.style.display = 'block';
      submitBtn.disabled = true;
      submitBtn.textContent = '⏳ Mengupload...';

      xhr.upload.addEventListener('progress', function(e) {
        if (e.lengthComputable) {
          const pct = Math.round((e.loaded / e.total) * 100);
          progressFill.style.width = pct + '%';
          const loaded = (e.loaded / (1024*1024)).toFixed(1);
          const total  = (e.total  / (1024*1024)).toFixed(1);
          progressLabel.textContent = `Mengupload... ${pct}% (${loaded} MB / ${total} MB)`;
        }
      });

      xhr.addEventListener('load', function() {
        if (xhr.status === 200) {
          progressFill.style.width = '100%';
          progressLabel.textContent = '✅ Upload selesai! Memuat ulang...';
          setTimeout(() => location.reload(), 1200);
        } else {
          progressLabel.textContent = '❌ Upload gagal. Coba lagi.';
          submitBtn.disabled = false;
          submitBtn.textContent = '💾 Simpan Video';
        }
      });

      xhr.addEventListener('error', function() {
        progressLabel.textContent = '❌ Koneksi gagal.';
        submitBtn.disabled = false;
        submitBtn.textContent = '💾 Simpan Video';
      });

      xhr.open('POST', 'admin_galeri.php');
      xhr.send(formData);
    });
  }
</script>

</body>
</html>
