<?php
/**
 * Galeri Helper for Aquadmin
 * Herbaquatic Indonesia
 */

// =========================================================================
// 1. DATA GALERI (TABEL DAFTAR VIDEO)
// =========================================================================
function admin_datagaleri() {
    global $link;

    // Pastikan kolom tipe & thumb ada di database
    $col_tipe = mysqli_query($link, "SHOW COLUMNS FROM galeri LIKE 'tipe'");
    if (mysqli_num_rows($col_tipe) === 0) {
        mysqli_query($link, "ALTER TABLE galeri ADD COLUMN tipe VARCHAR(20) DEFAULT 'youtube'");
        mysqli_query($link, "ALTER TABLE galeri ADD COLUMN thumb TEXT");
        mysqli_query($link, "UPDATE galeri SET tipe='youtube' WHERE tipe IS NULL OR tipe=''");
    }

    // Proses Hapus Video
    if (isset($_GET['p']) && $_GET['p'] === 'hapus' && isset($_GET['pk'])) {
        $pk = (int)$_GET['pk'];
        $qd = mysqli_query($link, "SELECT video, thumb, tipe FROM galeri WHERE id_galeri=$pk");
        if ($rd = mysqli_fetch_assoc($qd)) {
            if ($rd['tipe'] === 'mp4' && !empty($rd['video'])) {
                $vpath = realpath(__DIR__ . '/../../') . DIRECTORY_SEPARATOR . str_replace('/', DIRECTORY_SEPARATOR, $rd['video']);
                if (file_exists($vpath)) @unlink($vpath);
            }
            if (!empty($rd['thumb'])) {
                $tpath = realpath(__DIR__ . '/../../') . DIRECTORY_SEPARATOR . str_replace('/', DIRECTORY_SEPARATOR, $rd['thumb']);
                if (file_exists($tpath)) @unlink($tpath);
            }
        }
        mysqli_query($link, "DELETE FROM galeri WHERE id_galeri=$pk");
        echo "<script>window.location.replace('index.php?halaman=datagaleri');</script>";
        return;
    }
?>
<style>
.badge-yt  { background:#d9534f; color:#fff; padding:3px 10px; border-radius:12px; font-size:11px; font-weight:600; display:inline-block; }
.badge-mp4 { background:#5cb85c; color:#fff; padding:3px 10px; border-radius:12px; font-size:11px; font-weight:600; display:inline-block; }
.thumb-cell img, .thumb-cell video { width:90px; height:54px; object-fit:cover; border-radius:4px; box-shadow:0 1px 3px rgba(0,0,0,0.12); }
</style>

<div class="row">
    <div class="col-md-12">
        <h2 style="margin-top:0;">Data Galeri Video</h2>
        <div style="display:flex; flex-wrap:wrap; align-items:center; gap:10px;">
            <a href="index.php?halaman=galeri" class="btn btn-info" style="font-weight:600;">
                <i class="fa fa-plus-circle"></i> TAMBAH VIDEO
            </a>
            <a href="../../#galeri" target="_blank" rel="noopener" class="btn btn-default">
                <i class="fa fa-external-link"></i> Lihat di Website
            </a>
        </div>
    </div>
</div>
<br>
<?php
    require_once __DIR__ . '/section_settings_helper.php';
    admin_render_section_settings_panel($link, [
        'table'       => 'galeri_settings',
        'page'        => 'datagaleri',
        'flash_key'   => 'galeri_flash',
        'panel_title' => 'Pengaturan Judul & Subjudul Bagian Galeri (Tampil di Website)',
        'title_label' => 'Judul Utama Bagian Galeri',
        'submit_name' => 'tombol_header_galeri',
        'defaults'    => [
            'label_bagian'    => 'MULTIMEDIA & DOKUMENTASI',
            'judul_bagian'    => 'Galeri Video Riset',
            'subjudul_bagian' => 'Dokumentasi video ekspedisi habitat perairan liar, webinar, dan biosistematika tanaman air Nusantara.',
        ],
    ]);
?>
<div class="row">
    <div class="col-md-12">
        <div class="panel panel-default">
            <div class="panel-heading" style="font-weight:bold; font-size:14px;">
                DAFTAR VIDEO RISET &amp; DOKUMENTASI
            </div>
            <div class="panel-body">
                <div class="table-responsive">
                    <table class="table table-striped table-bordered table-hover text-center" style="vertical-align:middle;">
                        <thead>
                            <tr style="background:#f8fafc;">
                                <th style="width:50px; text-align:center;">No</th>
                                <th style="width:110px; text-align:center;">Thumbnail</th>
                                <th style="text-align:left;">Judul Video</th>
                                <th style="width:120px; text-align:center;">Tipe</th>
                                <th style="max-width:260px; text-align:left;">Sumber / Path</th>
                                <th style="width:140px; text-align:center;">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                        <?php
                            $nomor = 1;
                            $q = mysqli_query($link, "SELECT id_galeri, judul, video, tipe, thumb FROM galeri ORDER BY id_galeri DESC");
                            while ($d = mysqli_fetch_assoc($q)) {
                                $tipe  = !empty($d['tipe']) ? $d['tipe'] : 'youtube';
                                $judul = htmlspecialchars($d['judul']);
                                $video = htmlspecialchars($d['video']);
                                $thumb = !empty($d['thumb']) ? $d['thumb'] : '';

                                $badge = ($tipe === 'mp4') ? '<span class="badge-mp4"><i class="fa fa-file-video-o"></i> MP4 Lokal</span>' : '<span class="badge-yt"><i class="fa fa-youtube-play"></i> YouTube</span>';

                                if (!empty($thumb)) {
                                    $src = (strpos($thumb, 'http') === 0) ? $thumb : "../../$thumb";
                                    $thumbHtml = "<img src=\"$src\" onerror=\"this.style.display='none'\">";
                                } elseif ($tipe === 'youtube') {
                                    preg_match('/(?:youtube\.com\/(?:[^\/]+\/.+\/|(?:v|e(?:mbed)?)\/|.*[?&]v=)|youtu\.be\/)([^"&?\/\s]{11})/', $d['video'], $m);
                                    $tsrc = !empty($m[1]) ? "https://img.youtube.com/vi/{$m[1]}/default.jpg" : '';
                                    if (!empty($tsrc)) {
                                        $thumbHtml = "<img src=\"$tsrc\">";
                                    } else {
                                        $thumbHtml = '<span style="color:#999;font-size:11px;">No thumb</span>';
                                    }
                                } else {
                                    $thumbHtml = "<video src=\"../../{$d['video']}\" muted preload=\"metadata\"></video>";
                                }

                                echo "
                                <tr>
                                    <td style='vertical-align:middle;'>$nomor</td>
                                    <td class='thumb-cell' style='vertical-align:middle;'>$thumbHtml</td>
                                    <td style='text-align:left; vertical-align:middle; font-weight:600; color:#333;'>$judul</td>
                                    <td style='vertical-align:middle;'>$badge</td>
                                    <td style='max-width:260px; overflow:hidden; text-overflow:ellipsis; white-space:nowrap; font-size:12px; color:#555; text-align:left; vertical-align:middle;'>
                                        <a href='$video' target='_blank' style='color:#337ab7;'>$video</a>
                                    </td>
                                    <td style='vertical-align:middle;'>
                                        <a href='index.php?halaman=galeri&p=edit&pk={$d['id_galeri']}' class='btn btn-success btn-sm'>
                                            <i class='fa fa-edit'></i> Edit
                                        </a>
                                        <a href='index.php?halaman=datagaleri&p=hapus&pk={$d['id_galeri']}'
                                           class='btn btn-danger btn-sm'
                                           onclick=\"return confirm('Hapus video ini? File MP4 fisik juga akan dihapus jika ada.')\">
                                            <i class='fa fa-trash'></i> Hapus
                                        </a>
                                    </td>
                                </tr>";
                                $nomor++;
                            }
                        ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
<?php
}

// =========================================================================
// 2. FORM GALERI (TAMBAH & EDIT LENGKAP)
// =========================================================================
function admin_galeri() {
    global $link;

    // Pastikan kolom tipe & thumb ada
    $col_tipe = mysqli_query($link, "SHOW COLUMNS FROM galeri LIKE 'tipe'");
    if (mysqli_num_rows($col_tipe) === 0) {
        mysqli_query($link, "ALTER TABLE galeri ADD COLUMN tipe VARCHAR(20) DEFAULT 'youtube'");
        mysqli_query($link, "ALTER TABLE galeri ADD COLUMN thumb TEXT");
        mysqli_query($link, "UPDATE galeri SET tipe='youtube' WHERE tipe IS NULL OR tipe=''");
    }

    $judul      = '';
    $video_val  = '';
    $val        = 'save';
    $is_edit    = false;
    $edit_tipe  = 'youtube';
    $edit_thumb = '';
    $pk         = 0;

    // Deteksi Mode Edit
    if (isset($_GET['p']) && $_GET['p'] === 'edit' && isset($_GET['pk'])) {
        $pk = (int)$_GET['pk'];
        $qe = mysqli_query($link, "SELECT * FROM galeri WHERE id_galeri=$pk");
        if ($qe && $ed = mysqli_fetch_assoc($qe)) {
            $judul      = $ed['judul'];
            $video_val  = $ed['video'];
            $edit_tipe  = !empty($ed['tipe']) ? $ed['tipe'] : 'youtube';
            $edit_thumb = !empty($ed['thumb']) ? $ed['thumb'] : '';
            $val        = 'update';
            $is_edit    = true;
        }
    }

    // ==== PROSES SUBMIT FORM ====
    if (isset($_POST['aksi_galeri'])) {
        $aksi  = $_POST['aksi_galeri'];
        $judul = trim(mysqli_real_escape_string($link, $_POST['judul']));
        $tipe  = isset($_POST['tipe_video']) ? $_POST['tipe_video'] : 'youtube';

        $upload_dir = realpath(__DIR__ . '/../../') . DIRECTORY_SEPARATOR . 'videos' . DIRECTORY_SEPARATOR;
        if (!is_dir($upload_dir)) mkdir($upload_dir, 0755, true);

        if ($aksi === 'save') {
            // ================= TAMBAH BARU =================
            if ($tipe === 'youtube') {
                $video_url = trim($_POST['youtube_url']);
                $video_url_esc = mysqli_real_escape_string($link, $video_url);

                $safe_thumb = '';
                if (isset($_FILES['thumb_file']) && $_FILES['thumb_file']['error'] === UPLOAD_ERR_OK) {
                    $text = strtolower(pathinfo($_FILES['thumb_file']['name'], PATHINFO_EXTENSION));
                    if (in_array($text, ['jpg','jpeg','png','webp'])) {
                        $tname = 'thumb_' . time() . '_' . preg_replace('/[^a-zA-Z0-9._-]/', '_', basename($_FILES['thumb_file']['name']));
                        $tdest = $upload_dir . $tname;
                        if (move_uploaded_file($_FILES['thumb_file']['tmp_name'], $tdest)) {
                            $safe_thumb = 'videos/' . $tname;
                        }
                    }
                }
                $safe_thumb_esc = mysqli_real_escape_string($link, $safe_thumb);

                mysqli_query($link, "INSERT INTO galeri (judul, video, tipe, thumb) VALUES ('$judul','$video_url_esc','youtube','$safe_thumb_esc')");
                if (mysqli_affected_rows($link) > 0) {
                    echo "<script>window.location.replace('index.php?halaman=datagaleri');</script>";
                    return;
                } else {
                    echo "<div class='alert alert-danger'>Gagal menyimpan video ke database: " . mysqli_error($link) . "</div>";
                }
            } else {
                // Upload MP4
                if (!isset($_FILES['video_file']) || $_FILES['video_file']['error'] !== UPLOAD_ERR_OK) {
                    echo "<div class='alert alert-danger'>Error upload: mohon pilih file video MP4.</div>";
                } else {
                    $fext = strtolower(pathinfo($_FILES['video_file']['name'], PATHINFO_EXTENSION));
                    if (!in_array($fext, ['mp4','webm','ogg'])) {
                        echo "<div class='alert alert-danger'>Format tidak didukung! Gunakan MP4, WebM, atau OGG.</div>";
                    } elseif ($_FILES['video_file']['size'] > 500 * 1024 * 1024) {
                        echo "<div class='alert alert-danger'>File terlalu besar! Maksimal 500 MB.</div>";
                    } else {
                        $fname = time() . '_' . preg_replace('/[^a-zA-Z0-9._-]/', '_', basename($_FILES['video_file']['name']));
                        $dest  = $upload_dir . $fname;
                        $vpath = 'videos/' . $fname;

                        if (move_uploaded_file($_FILES['video_file']['tmp_name'], $dest)) {
                            $safe_vpath = mysqli_real_escape_string($link, $vpath);

                            $safe_thumb = '';
                            if (isset($_FILES['thumb_file']) && $_FILES['thumb_file']['error'] === UPLOAD_ERR_OK) {
                                $text = strtolower(pathinfo($_FILES['thumb_file']['name'], PATHINFO_EXTENSION));
                                if (in_array($text, ['jpg','jpeg','png','webp'])) {
                                    $tname = 'thumb_' . time() . '_' . preg_replace('/[^a-zA-Z0-9._-]/', '_', basename($_FILES['thumb_file']['name']));
                                    $tdest = $upload_dir . $tname;
                                    if (move_uploaded_file($_FILES['thumb_file']['tmp_name'], $tdest)) {
                                        $safe_thumb = mysqli_real_escape_string($link, 'videos/' . $tname);
                                    }
                                }
                            }
                            mysqli_query($link, "INSERT INTO galeri (judul, video, tipe, thumb) VALUES ('$judul','$safe_vpath','mp4','$safe_thumb')");
                            if (mysqli_affected_rows($link) > 0) {
                                echo "<script>window.location.replace('index.php?halaman=datagaleri');</script>";
                                return;
                            } else {
                                @unlink($dest);
                                echo "<div class='alert alert-danger'>Gagal simpan ke database: " . mysqli_error($link) . "</div>";
                            }
                        } else {
                            echo "<div class='alert alert-danger'>Gagal memindahkan file video. Periksa izin folder videos/.</div>";
                        }
                    }
                }
            }
        } elseif ($aksi === 'update') {
            // ================= UPDATE LENGKAP =================
            $pkEdit = isset($_POST['id_edit']) ? (int)$_POST['id_edit'] : (isset($_GET['pk']) ? (int)$_GET['pk'] : 0);
            $judul_esc = mysqli_real_escape_string($link, $judul);

            $qCur = mysqli_query($link, "SELECT * FROM galeri WHERE id_galeri=$pkEdit");
            $rCur = mysqli_fetch_assoc($qCur);

            if ($tipe === 'youtube') {
                $video_url = trim($_POST['youtube_url']);
                $video_url_esc = mysqli_real_escape_string($link, $video_url);
                $safe_thumb = $rCur ? $rCur['thumb'] : '';

                // Jika sebelumnya MP4 dan ganti ke YouTube, hapus file video fisik MP4
                if ($rCur && $rCur['tipe'] === 'mp4' && !empty($rCur['video'])) {
                    $old_vpath = realpath(__DIR__ . '/../../') . DIRECTORY_SEPARATOR . str_replace('/', DIRECTORY_SEPARATOR, $rCur['video']);
                    if (file_exists($old_vpath)) @unlink($old_vpath);
                }

                // Cek opsi hapus thumbnail kustom
                if (!empty($_POST['hapus_thumb'])) {
                    if (!empty($safe_thumb)) {
                        $old_tpath = realpath(__DIR__ . '/../../') . DIRECTORY_SEPARATOR . str_replace('/', DIRECTORY_SEPARATOR, $safe_thumb);
                        if (file_exists($old_tpath)) @unlink($old_tpath);
                    }
                    $safe_thumb = '';
                }

                // Cek upload thumbnail baru
                if (isset($_FILES['thumb_file']) && $_FILES['thumb_file']['error'] === UPLOAD_ERR_OK) {
                    $text = strtolower(pathinfo($_FILES['thumb_file']['name'], PATHINFO_EXTENSION));
                    if (in_array($text, ['jpg','jpeg','png','webp'])) {
                        $tname = 'thumb_' . time() . '_' . preg_replace('/[^a-zA-Z0-9._-]/', '_', basename($_FILES['thumb_file']['name']));
                        $tdest = $upload_dir . $tname;
                        if (move_uploaded_file($_FILES['thumb_file']['tmp_name'], $tdest)) {
                            if (!empty($safe_thumb)) {
                                $old_tpath = realpath(__DIR__ . '/../../') . DIRECTORY_SEPARATOR . str_replace('/', DIRECTORY_SEPARATOR, $safe_thumb);
                                if (file_exists($old_tpath)) @unlink($old_tpath);
                            }
                            $safe_thumb = 'videos/' . $tname;
                        }
                    }
                }

                $safe_thumb_esc = mysqli_real_escape_string($link, $safe_thumb);
                mysqli_query($link, "UPDATE galeri SET judul='$judul_esc', video='$video_url_esc', tipe='youtube', thumb='$safe_thumb_esc' WHERE id_galeri=$pkEdit");
                echo "<script>window.location.replace('index.php?halaman=datagaleri');</script>";
                return;

            } else {
                // Tipe MP4
                $safe_vpath = $rCur ? $rCur['video'] : '';
                $safe_thumb = $rCur ? $rCur['thumb'] : '';

                // Cek upload file video baru
                if (isset($_FILES['video_file']) && $_FILES['video_file']['error'] === UPLOAD_ERR_OK) {
                    $fext = strtolower(pathinfo($_FILES['video_file']['name'], PATHINFO_EXTENSION));
                    if (!in_array($fext, ['mp4','webm','ogg'])) {
                        echo "<div class='alert alert-danger'>Format video tidak didukung! Gunakan MP4, WebM, atau OGG.</div>";
                    } elseif ($_FILES['video_file']['size'] > 500 * 1024 * 1024) {
                        echo "<div class='alert alert-danger'>File video terlalu besar! Maksimal 500 MB.</div>";
                    } else {
                        $fname = time() . '_' . preg_replace('/[^a-zA-Z0-9._-]/', '_', basename($_FILES['video_file']['name']));
                        $dest  = $upload_dir . $fname;
                        if (move_uploaded_file($_FILES['video_file']['tmp_name'], $dest)) {
                            if ($rCur && $rCur['tipe'] === 'mp4' && !empty($rCur['video'])) {
                                $old_vpath = realpath(__DIR__ . '/../../') . DIRECTORY_SEPARATOR . str_replace('/', DIRECTORY_SEPARATOR, $rCur['video']);
                                if (file_exists($old_vpath)) @unlink($old_vpath);
                            }
                            $safe_vpath = 'videos/' . $fname;
                        }
                    }
                }

                // Cek opsi hapus thumbnail
                if (!empty($_POST['hapus_thumb'])) {
                    if (!empty($safe_thumb)) {
                        $old_tpath = realpath(__DIR__ . '/../../') . DIRECTORY_SEPARATOR . str_replace('/', DIRECTORY_SEPARATOR, $safe_thumb);
                        if (file_exists($old_tpath)) @unlink($old_tpath);
                    }
                    $safe_thumb = '';
                }

                // Cek upload thumbnail baru
                if (isset($_FILES['thumb_file']) && $_FILES['thumb_file']['error'] === UPLOAD_ERR_OK) {
                    $text = strtolower(pathinfo($_FILES['thumb_file']['name'], PATHINFO_EXTENSION));
                    if (in_array($text, ['jpg','jpeg','png','webp'])) {
                        $tname = 'thumb_' . time() . '_' . preg_replace('/[^a-zA-Z0-9._-]/', '_', basename($_FILES['thumb_file']['name']));
                        $tdest = $upload_dir . $tname;
                        if (move_uploaded_file($_FILES['thumb_file']['tmp_name'], $tdest)) {
                            if (!empty($safe_thumb)) {
                                $old_tpath = realpath(__DIR__ . '/../../') . DIRECTORY_SEPARATOR . str_replace('/', DIRECTORY_SEPARATOR, $safe_thumb);
                                if (file_exists($old_tpath)) @unlink($old_tpath);
                            }
                            $safe_thumb = 'videos/' . $tname;
                        }
                    }
                }

                $safe_vpath_esc = mysqli_real_escape_string($link, $safe_vpath);
                $safe_thumb_esc = mysqli_real_escape_string($link, $safe_thumb);

                mysqli_query($link, "UPDATE galeri SET judul='$judul_esc', video='$safe_vpath_esc', tipe='mp4', thumb='$safe_thumb_esc' WHERE id_galeri=$pkEdit");
                echo "<script>window.location.replace('index.php?halaman=datagaleri');</script>";
                return;
            }
        }
    }
?>

<style>
/* ---- Tab switch ---- */
.tab-galeri { display:flex; margin-bottom:18px; border:1px solid #d1d5db; border-radius:6px; overflow:hidden; width:fit-content; }
.tab-galeri .tg-btn { padding:10px 24px; background:#f9fafb; border:none; font-size:13.5px; font-weight:600; cursor:pointer; color:#4b5563; transition:all .2s; }
.tab-galeri .tg-btn.active { background:#337ab7; color:#fff; }
/* ---- Drop zone ---- */
.drop-galeri { border:2px dashed #93c5fd; border-radius:8px; padding:24px 20px; text-align:center; background:#eff6ff; cursor:pointer; position:relative; transition:all .3s; }
.drop-galeri:hover, .drop-galeri.dg-over { border-color:#2563eb; background:#dbeafe; }
.drop-galeri input[type=file] { position:absolute; inset:0; opacity:0; cursor:pointer; width:100%; height:100%; }
.drop-galeri .dg-icon { font-size:32px; margin-bottom:6px; }
.drop-galeri .dg-title { font-size:14px; font-weight:600; color:#1e293b; }
.drop-galeri .dg-sub   { font-size:12px; color:#64748b; }
.drop-galeri .dg-fname { font-size:12px; color:#16a34a; margin-top:6px; font-weight:600; }
/* ---- Progress ---- */
.prog-wrap { display:none; margin-top:14px; }
.prog-bg   { background:#e2e8f0; border-radius:100px; height:12px; overflow:hidden; }
.prog-fill { height:100%; background:#2563eb; border-radius:100px; width:0; transition:width .3s; }
.prog-lbl  { font-size:12px; color:#475569; text-align:center; margin-top:5px; font-weight:600; }
</style>

<div class="row">
    <div class="col-md-12">
        <h2 style="margin-top:0; color:#1e293b;">
            <?php echo $is_edit ? '<i class="fa fa-edit text-success"></i> Edit Data Video Galeri' : '<i class="fa fa-plus-circle text-primary"></i> Tambah Video Baru'; ?>
        </h2>
        <p class="text-muted" style="font-size:13.5px;">
            <?php echo $is_edit ? 'Ubah judul video, tipe sumber (YouTube atau MP4 Lokal), link / file video, serta thumbnail cover sesuai data yang ada di tabel.' : 'Tambahkan video baru melalui tautan YouTube atau unggah file video MP4 lokal.'; ?>
        </p>
        <hr style="margin-top:12px; margin-bottom:24px;">
    </div>
</div>

<form method="post" enctype="multipart/form-data" id="form-galeri-admin">
    <input type="hidden" name="aksi_galeri" value="<?php echo $val; ?>">
    <?php if ($is_edit): ?>
    <input type="hidden" name="id_edit" value="<?php echo (int)$pk; ?>">
    <?php endif; ?>
    <input type="hidden" name="tipe_video" id="adm_tipe_video" value="<?php echo $is_edit ? $edit_tipe : 'youtube'; ?>">

    <!-- 1. JUDUL VIDEO -->
    <div class="form-group" style="margin-bottom:22px;">
        <label style="font-size:14px; font-weight:600; color:#334155;">Judul Video <span style="color:red">*</span></label>
        <input type="text" class="form-control input-lg" name="judul" id="adm-inp-judul"
               placeholder="Contoh: Perjalanan Riset Tumbuhan Akuatik Indonesia"
               value="<?php echo htmlspecialchars($judul); ?>" required>
    </div>

    <!-- 2. PILIHAN TIPE SUMBER VIDEO -->
    <div class="form-group" style="margin-bottom:20px;">
        <label style="font-size:14px; font-weight:600; color:#334155;">Tipe &amp; Sumber Video <span style="color:red">*</span></label><br>
        <div class="tab-galeri">
            <button type="button" class="tg-btn <?php echo ($edit_tipe === 'youtube') ? 'active' : ''; ?>" id="adm-btn-yt" onclick="admSwitchTab('youtube')">
                <i class="fa fa-youtube-play text-danger"></i> Link YouTube
            </button>
            <button type="button" class="tg-btn <?php echo ($edit_tipe === 'mp4') ? 'active' : ''; ?>" id="adm-btn-mp4" onclick="admSwitchTab('mp4')">
                <i class="fa fa-file-video-o text-success"></i> Upload MP4 (File Lokal)
            </button>
        </div>
    </div>

    <!-- 3. PANEL YOUTUBE -->
    <div id="adm-panel-yt" style="display: <?php echo ($edit_tipe === 'youtube') ? 'block' : 'none'; ?>; margin-bottom:24px;">
        <div class="form-group">
            <label style="font-size:14px; font-weight:600; color:#334155;">URL / Tautan YouTube <span style="color:red">*</span></label>
            <input type="text" class="form-control" name="youtube_url" id="adm-inp-yt"
                   placeholder="https://www.youtube.com/watch?v=XXXXXXXXXXX atau https://youtu.be/XXXXXXXXXXX"
                   value="<?php echo htmlspecialchars($edit_tipe === 'youtube' ? $video_val : ''); ?>">
            <p class="help-block" style="font-size:12px;">Format didukung: <code>https://www.youtube.com/watch?v=...</code>, <code>https://youtu.be/...</code>, atau ID video 11 karakter.</p>

            <?php if ($is_edit && $edit_tipe === 'youtube' && !empty($video_val)):
                preg_match('/(?:youtube\.com\/(?:[^\/]+\/.+\/|(?:v|e(?:mbed)?)\/|.*[?&]v=)|youtu\.be\/)([^"&?\/\s]{11})/', $video_val, $mYt);
                $ytThumb = !empty($mYt[1]) ? "https://img.youtube.com/vi/{$mYt[1]}/hqdefault.jpg" : '';
            ?>
            <div style="margin-top:12px; padding:14px 18px; background:#f8fafc; border:1px solid #e2e8f0; border-radius:8px; display:flex; align-items:center; gap:16px;">
                <?php if ($ytThumb): ?>
                <img src="<?php echo $ytThumb; ?>" alt="Thumbnail YouTube" style="width:120px; height:72px; object-fit:cover; border-radius:6px; box-shadow:0 1px 4px rgba(0,0,0,0.15);">
                <?php else: ?>
                <div style="width:120px; height:72px; background:#fee2e2; border-radius:6px; display:flex; align-items:center; justify-content:center; color:#b91c1c; font-size:11px; text-align:center; padding:6px; font-weight:600;">
                    <i class="fa fa-exclamation-triangle"></i> Bukan link YT valid
                </div>
                <?php endif; ?>
                <div>
                    <div style="font-size:11px; font-weight:700; color:#64748b; text-transform:uppercase; letter-spacing:0.5px;">Link Tersimpan di Database:</div>
                    <div style="margin-top:3px;">
                        <a href="<?php echo htmlspecialchars($video_val); ?>" target="_blank" style="font-weight:600; color:#2563eb; font-size:13px; word-break:break-all;">
                            <?php echo htmlspecialchars($video_val); ?> <i class="fa fa-external-link"></i>
                        </a>
                    </div>
                    <div style="font-size:12px; color:#64748b; margin-top:4px;">
                        <?php echo $ytThumb ? '<span class="text-success"><i class="fa fa-check-circle"></i> Thumbnail otomatis terdeteksi dari YouTube.</span>' : '<span class="text-danger"><i class="fa fa-warning"></i> Format URL saat ini belum valid. Silakan ganti dengan link YouTube yang benar.</span>'; ?>
                    </div>
                </div>
            </div>
            <?php endif; ?>
        </div>
    </div>

    <!-- 4. PANEL MP4 -->
    <div id="adm-panel-mp4" style="display: <?php echo ($edit_tipe === 'mp4') ? 'block' : 'none'; ?>; margin-bottom:24px;">
        <?php if ($is_edit && $edit_tipe === 'mp4' && !empty($video_val)): ?>
        <div class="form-group">
            <label style="font-size:14px; font-weight:600; color:#334155;">File Video Saat Ini</label>
            <div style="padding:14px 18px; background:#f0fdf4; border:1px solid #bbf7d0; border-radius:8px; display:flex; align-items:center; gap:16px;">
                <video src="../../<?php echo htmlspecialchars($video_val); ?>" muted preload="metadata" style="width:120px; height:72px; object-fit:cover; border-radius:6px; background:#000; box-shadow:0 1px 4px rgba(0,0,0,0.15);"></video>
                <div>
                    <div style="font-size:11px; font-weight:700; color:#166534; text-transform:uppercase; letter-spacing:0.5px;">Path Video Tersimpan:</div>
                    <code style="display:inline-block; margin-top:3px; font-size:13px; color:#15803d; background:transparent; padding:0;"><?php echo htmlspecialchars($video_val); ?></code>
                    <div style="font-size:12px; color:#16a34a; margin-top:4px;">
                        <i class="fa fa-info-circle"></i> Kosongkan area upload video di bawah jika Anda tidak ingin mengganti file video ini.
                    </div>
                </div>
            </div>
        </div>
        <?php endif; ?>

        <div class="form-group">
            <label style="font-size:14px; font-weight:600; color:#334155;">
                Unggah File Video (MP4) <?php echo $is_edit ? '<span style="font-weight:normal; color:#64748b;">(Kosongkan jika tidak diganti)</span>' : '<span style="color:red">*</span>'; ?>
            </label>
            <div class="drop-galeri" id="adm-dz-video">
                <input type="file" name="video_file" id="adm-inp-video" accept=".mp4,.webm,.ogg">
                <div class="dg-icon">&#127909;</div>
                <div class="dg-title"><?php echo $is_edit ? 'Klik atau drag & drop file video baru ke sini untuk mengganti' : 'Klik atau drag & drop file video ke sini'; ?></div>
                <div class="dg-sub">Format: MP4, WebM, OGG &mdash; Maks. 500 MB</div>
                <div class="dg-fname" id="adm-vfname"></div>
            </div>
            <div class="prog-wrap" id="adm-prog-wrap">
                <div class="prog-bg"><div class="prog-fill" id="adm-prog-fill"></div></div>
                <div class="prog-lbl" id="adm-prog-lbl">Mengupload...</div>
            </div>
        </div>
    </div>

    <!-- 5. THUMBNAIL / COVER -->
    <div class="form-group" style="margin-top:24px; padding-top:20px; border-top:1px solid #e2e8f0; margin-bottom:28px;">
        <label style="font-size:14px; font-weight:600; color:#334155;">
            Thumbnail / Cover Video <span style="font-weight:normal; color:#64748b;">(Opsional)</span>
        </label>

        <?php if ($is_edit && !empty($edit_thumb)): ?>
        <div style="margin-bottom:14px; padding:14px 18px; background:#f8fafc; border:1px solid #e2e8f0; border-radius:8px; display:flex; align-items:center; gap:16px;">
            <img src="../../<?php echo htmlspecialchars($edit_thumb); ?>" style="width:110px; height:68px; object-fit:cover; border-radius:6px; border:1px solid #cbd5e1; box-shadow:0 1px 3px rgba(0,0,0,0.1);" onerror="this.style.display='none'">
            <div>
                <div style="font-size:11px; font-weight:700; color:#475569; text-transform:uppercase; letter-spacing:0.5px;">Thumbnail Cover Kustom Saat Ini:</div>
                <code style="font-size:12px; color:#334155;"><?php echo htmlspecialchars($edit_thumb); ?></code>
                <div style="margin-top:6px;">
                    <label style="font-weight:normal; font-size:12px; color:#dc2626; cursor:pointer;">
                        <input type="checkbox" name="hapus_thumb" value="1"> <strong>Hapus / Reset thumbnail kustom ini</strong>
                    </label>
                </div>
            </div>
        </div>
        <?php endif; ?>

        <div class="drop-galeri" id="adm-dz-thumb">
            <input type="file" name="thumb_file" id="adm-inp-thumb" accept=".jpg,.jpeg,.png,.webp">
            <div class="dg-icon">&#128444;</div>
            <div class="dg-title"><?php echo (!empty($edit_thumb)) ? 'Klik atau drag & drop gambar baru untuk mengganti cover' : 'Upload gambar cover / thumbnail kustom'; ?></div>
            <div class="dg-sub">Format: JPG, JPEG, PNG, WebP <?php echo ($edit_tipe === 'youtube' && empty($edit_thumb)) ? '&mdash; Otomatis menggunakan thumbnail dari YouTube jika dikosongkan' : ''; ?></div>
            <div class="dg-fname" id="adm-tfname"></div>
        </div>
    </div>

    <!-- 6. TOMBOL AKSI -->
    <div style="margin-top:20px;">
        <button type="submit" name="simpan" class="btn btn-primary btn-lg" id="adm-submit-btn" style="padding:10px 28px; font-weight:600;">
            <i class="fa fa-save"></i> <?php echo $is_edit ? 'Simpan Perubahan' : 'Simpan Video'; ?>
        </button>
        &nbsp;&nbsp;
        <a href="index.php?halaman=datagaleri" class="btn btn-default btn-lg" style="padding:10px 24px;">
            <i class="fa fa-arrow-left"></i> Kembali ke Data Galeri
        </a>
    </div>
</form>

<script>
// Tab switch
function admSwitchTab(tipe) {
    document.getElementById('adm_tipe_video').value = tipe;
    if (tipe === 'youtube') {
        document.getElementById('adm-panel-yt').style.display  = 'block';
        document.getElementById('adm-panel-mp4').style.display = 'none';
        document.getElementById('adm-btn-yt').classList.add('active');
        document.getElementById('adm-btn-mp4').classList.remove('active');
    } else {
        document.getElementById('adm-panel-yt').style.display  = 'none';
        document.getElementById('adm-panel-mp4').style.display = 'block';
        document.getElementById('adm-btn-yt').classList.remove('active');
        document.getElementById('adm-btn-mp4').classList.add('active');
    }
}

// Drop zone handler
function admDropZone(zoneId, inputId, labelId) {
    var zone  = document.getElementById(zoneId);
    var input = document.getElementById(inputId);
    var label = document.getElementById(labelId);
    if (!zone || !input) return;
    input.addEventListener('change', function() {
        if (this.files[0]) {
            var mb = (this.files[0].size/(1024*1024)).toFixed(1);
            label.textContent = '\u2705 ' + this.files[0].name + ' (' + mb + ' MB)';
        }
    });
    zone.addEventListener('dragover', function(e){ e.preventDefault(); zone.classList.add('dg-over'); });
    zone.addEventListener('dragleave', function(){ zone.classList.remove('dg-over'); });
    zone.addEventListener('drop', function(e){
        e.preventDefault(); zone.classList.remove('dg-over');
        if (e.dataTransfer.files[0]) {
            input.files = e.dataTransfer.files;
            var mb = (e.dataTransfer.files[0].size/(1024*1024)).toFixed(1);
            label.textContent = '\u2705 ' + e.dataTransfer.files[0].name + ' (' + mb + ' MB)';
        }
    });
}
admDropZone('adm-dz-video','adm-inp-video','adm-vfname');
admDropZone('adm-dz-thumb','adm-inp-thumb','adm-tfname');

// Form Submit Handling
var admForm = document.getElementById('form-galeri-admin');
if (admForm) {
    admForm.addEventListener('submit', function(e) {
        var tipe = document.getElementById('adm_tipe_video').value;
        if (tipe === 'youtube') {
            var ytInp = document.getElementById('adm-inp-yt');
            if (!ytInp || !ytInp.value.trim()) {
                alert('Mohon masukkan URL atau link video YouTube!');
                if (ytInp) ytInp.focus();
                e.preventDefault();
                return;
            }
            return; // Submit normal
        }

        // Tipe MP4
        var inpVideo = document.getElementById('adm-inp-video');
        var hasNewVideo = inpVideo && inpVideo.files && inpVideo.files.length > 0;
        var hasExistingVideo = <?php echo ($is_edit && !empty($video_val) && $edit_tipe === 'mp4') ? 'true' : 'false'; ?>;

        if (!hasExistingVideo && !hasNewVideo) {
            alert('Mohon pilih file video MP4 untuk diunggah!');
            e.preventDefault();
            return;
        }

        // Jika MP4 tapi tidak ada upload file video baru (hanya ganti judul/cover), submit normal tanpa AJAX progress
        if (!hasNewVideo) {
            return;
        }

        // Ada file video baru yang diunggah: gunakan AJAX dengan progress bar
        e.preventDefault();
        var progWrap = document.getElementById('adm-prog-wrap');
        var progFill = document.getElementById('adm-prog-fill');
        var progLbl  = document.getElementById('adm-prog-lbl');
        var btn      = document.getElementById('adm-submit-btn');
        progWrap.style.display = 'block';
        btn.disabled = true;
        btn.innerHTML = '<i class="fa fa-spinner fa-spin"></i> Mengupload Video...';

        var fd = new FormData(admForm);
        var xhr = new XMLHttpRequest();
        xhr.upload.addEventListener('progress', function(ev) {
            if (ev.lengthComputable) {
                var pct = Math.round(ev.loaded / ev.total * 100);
                progFill.style.width = pct + '%';
                var ldMB = (ev.loaded / (1024 * 1024)).toFixed(1);
                var ttMB = (ev.total / (1024 * 1024)).toFixed(1);
                progLbl.textContent = 'Mengupload ' + pct + '% (' + ldMB + ' MB / ' + ttMB + ' MB)';
            }
        });
        xhr.addEventListener('load', function() {
            progFill.style.width = '100%';
            progLbl.textContent = '\u2705 Berhasil disimpan! Memuat ulang...';
            setTimeout(function() {
                window.location.href = 'index.php?halaman=datagaleri';
            }, 1000);
        });
        xhr.addEventListener('error', function() {
            progLbl.textContent = '\u274C Gagal terhubung ke server saat mengupload.';
            btn.disabled = false;
            btn.innerHTML = '<i class="fa fa-save"></i> <?php echo $is_edit ? 'Simpan Perubahan' : 'Simpan Video'; ?>';
        });
        xhr.open('POST', window.location.href);
        xhr.send(fd);
    });
}
</script>
<?php
}
