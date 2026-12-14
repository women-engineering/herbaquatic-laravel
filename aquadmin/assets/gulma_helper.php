<?php
/**
 * Helper CRUD untuk modul Data Gulma di panel aquadmin.
 * Mendukung deskripsi CKEditor dan atribut/keterangan dinamis (JSON).
 */

function admin_ensure_gulma_table($link) {
    $exists = mysqli_query($link, "SHOW TABLES LIKE 'data_gulma'");
    $hadTable = ($exists && mysqli_num_rows($exists) > 0);

    $sql = "CREATE TABLE IF NOT EXISTS `data_gulma` (
        `id_gulma` INT UNSIGNED NOT NULL AUTO_INCREMENT,
        `nama_gulma` VARCHAR(255) NOT NULL,
        `foto` VARCHAR(255) NULL,
        `deskripsi` LONGTEXT NULL,
        `atribut_dinamis` LONGTEXT NULL,
        `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
        `updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
        PRIMARY KEY (`id_gulma`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci";
    mysqli_query($link, $sql);

    if (!$hadTable) {
        $seedFile = __DIR__ . '/gulma_seed_data.json';
        if (file_exists($seedFile)) {
            $data = json_decode(file_get_contents($seedFile), true);
            if (is_array($data)) {
                foreach ($data as $item) {
                    $n = mysqli_real_escape_string($link, $item['nama_gulma'] ?? '');
                    $f = mysqli_real_escape_string($link, $item['foto'] ?? '');
                    if ($n !== '') {
                        mysqli_query($link, "INSERT INTO `data_gulma` (`nama_gulma`, `foto`, `deskripsi`, `atribut_dinamis`) VALUES ('$n', '$f', NULL, '[]')");
                    }
                }
            }
        }
    }
}

function admin_parse_gulma_attributes_post() {
    $labels = $_POST['attr_label'] ?? [];
    $values = $_POST['attr_value'] ?? [];
    $attrs = [];
    if (is_array($labels) && is_array($values)) {
        $count = max(count($labels), count($values));
        for ($i = 0; $i < $count; $i++) {
            $lbl = trim((string)($labels[$i] ?? ''));
            $val = trim((string)($values[$i] ?? ''));
            if ($lbl !== '' || $val !== '') {
                $attrs[] = [
                    'label' => $lbl !== '' ? $lbl : 'Keterangan',
                    'value' => $val,
                ];
            }
        }
    }
    return json_encode($attrs, JSON_UNESCAPED_UNICODE);
}

function admin_datagulma() {
    global $link;
    admin_ensure_gulma_table($link);

    if (isset($_GET['p']) && $_GET['p'] === 'hapus') {
        $pk = (int)($_GET['pk'] ?? 0);
        $delName = "ID #$pk";
        if ($pk > 0) {
            $qDel = mysqli_query($link, "SELECT nama_gulma FROM data_gulma WHERE id_gulma='$pk'");
            if ($qDel && ($rDel = mysqli_fetch_row($qDel)) && !empty($rDel[0])) {
                $delName = $rDel[0];
            }
        }
        $delOk = ($pk > 0) ? mysqli_query($link, "DELETE FROM data_gulma WHERE id_gulma='$pk'") : false;
        if ($delOk && mysqli_affected_rows($link) > 0) {
            $_SESSION['gulma_flash'] = [
                'type' => 'success',
                'title' => 'Data Dihapus!',
                'msg' => 'Data gulma "' . $delName . '" telah berhasil dihapus.'
            ];
        } else {
            $_SESSION['gulma_flash'] = [
                'type' => 'danger',
                'title' => 'Gagal Menghapus!',
                'msg' => 'Data gulma gagal dihapus atau tidak ditemukan.'
            ];
        }
        echo "<script>window.location.replace('index.php?halaman=datagulma');</script>";
        return;
    }
?>
    <style>
        form.example input[type=text] { padding: 10px; font-size: 16px; border: 1px solid grey; float: left; background: #f1f1f1; }
        form.example button { float: left; padding: 10px; background: #134230; color: white; font-size: 16px; border: 1px solid grey; border-left: none; cursor: pointer; }
        form.example::after { content: ""; clear: both; display: table; }
        .gulma-thumb-mini { width: 68px; height: 50px; object-fit: cover; border-radius: 6px; border: 1px solid #E4E2DF; }
    </style>

    <div class="row">
        <div class="col-md-12">
            <h2>Data Tanaman Gulma</h2>
            <div style="display:flex; flex-wrap:wrap; align-items:center; gap:10px;">
                <a href="index.php?halaman=inputgulma" class="btn btn-info"><i class="fa fa-plus-circle"></i> TAMBAH GULMA</a>
                <?php
                    require_once __DIR__ . '/visibility_helper.php';
                    admin_handle_visibility_toggle($link, 'gulma', 'datagulma');
                    admin_render_visibility_button($link, 'gulma', 'datagulma');
                ?>
                <a href="../../#jelajahi" target="_blank" rel="noopener" class="btn btn-default">
                    <i class="fa fa-external-link"></i> Lihat di Website
                </a>
            </div>
        </div>
    </div>
    <hr />
    <?php
        if (!empty($_SESSION['gulma_flash'])) {
            $flash = $_SESSION['gulma_flash'];
            unset($_SESSION['gulma_flash']);
            $alertClass = ($flash['type'] ?? '') === 'success' ? 'alert-success' : 'alert-danger';
            $iconClass = ($flash['type'] ?? '') === 'success' ? 'fa-check-circle' : 'fa-exclamation-triangle';
            echo '<div class="alert ' . $alertClass . ' alert-dismissible" role="alert" style="margin-bottom: 18px;">
                <button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                <i class="fa ' . $iconClass . '"></i> <strong>' . htmlspecialchars($flash['title'] ?? '', ENT_QUOTES, 'UTF-8') . '</strong> ' . htmlspecialchars($flash['msg'] ?? '', ENT_QUOTES, 'UTF-8') . '
            </div>';
        }
    ?>
    <div class="row">
        <div class="col-md-12">
            <div class="panel panel-default">
                <div class="panel-heading">
                    Daftar Koleksi Tanaman Gulma
                </div>
                <div class="panel-body">
                    <form action="index.php?halaman=datagulma" method="post" class="example">
                        <input type="text" placeholder="Cari nama gulma..." name="search" autocomplete="off" value="<?php echo htmlspecialchars($_POST['search'] ?? '', ENT_QUOTES, 'UTF-8'); ?>">
                        <button type="submit" name="cari" value="cari"><i class="fa fa-search"></i></button>
                    </form>
                    <br>
                    <div class="table-responsive">
                        <table class="table table-striped table-bordered table-hover text-center" id="tabel_gulma">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Foto</th>
                                    <th>Nama Spesies / Gulma</th>
                                    <th>Deskripsi</th>
                                    <th>Keterangan Tambahan</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                    $perPage = 10;
                                    $searchTerm = trim($_POST['search'] ?? '');
                                    $where = '';
                                    if (isset($_POST['cari']) && $searchTerm !== '') {
                                        $sEsc = mysqli_real_escape_string($link, $searchTerm);
                                        $where = " WHERE nama_gulma LIKE '%$sEsc%' OR deskripsi LIKE '%$sEsc%' ";
                                    }

                                    $resCount = mysqli_query($link, "SELECT COUNT(*) FROM data_gulma $where");
                                    $totalRows = $resCount ? (int)mysqli_fetch_row($resCount)[0] : 0;
                                    $totalPages = max(1, (int)ceil($totalRows / $perPage));
                                    $currentPage = max(1, min($totalPages, (int)($_GET['page'] ?? 1)));
                                    $offset = ($currentPage - 1) * $perPage;

                                    $q = mysqli_query($link, "SELECT id_gulma, nama_gulma, foto, deskripsi, atribut_dinamis FROM data_gulma $where ORDER BY id_gulma ASC LIMIT $offset, $perPage");
                                    $nomor = $offset + 1;
                                    if ($q && mysqli_num_rows($q) > 0) {
                                        while ($row = mysqli_fetch_assoc($q)) {
                                            $id = (int)$row['id_gulma'];
                                            $nama = htmlspecialchars($row['nama_gulma'], ENT_QUOTES, 'UTF-8');
                                            $imgHtml = '<span class="text-muted" style="font-size:12px;">-</span>';
                                            if (!empty($row['foto']) && file_exists("../foto/gulma/" . $row['foto'])) {
                                                $v = filemtime("../foto/gulma/" . $row['foto']);
                                                $imgHtml = '<img src="../foto/gulma/' . rawurlencode($row['foto']) . '?v=' . $v . '" alt="' . $nama . '" class="gulma-thumb-mini">';
                                            }
                                            $hasDesc = trim(strip_tags($row['deskripsi'] ?? '')) !== '';
                                            $descBadge = $hasDesc
                                                ? '<span class="label label-success" style="background:#134230;">Terisi</span>'
                                                : '<span class="label label-default">Belum diisi</span>';
                                            $attrs = json_decode($row['atribut_dinamis'] ?? '[]', true);
                                            $attrCount = is_array($attrs) ? count($attrs) : 0;
                                            $attrLabel = $attrCount > 0 ? "$attrCount kolom" : "0 kolom";
                                            echo "<tr>
                                                <td>$nomor</td>
                                                <td>$imgHtml</td>
                                                <td style='text-align:left !important;'><em><strong>$nama</strong></em></td>
                                                <td>$descBadge</td>
                                                <td>$attrLabel</td>
                                                <td>
                                                    <a href='index.php?halaman=editgulma&amp;p=edit&amp;pk=$id' class='btn btn-success btn-sm'>Edit</a>
                                                    <button type='button' class='btn btn-danger btn-sm btn-hapus-gulma' data-pk='$id' data-nama='$nama'>Hapus</button>
                                                </td>
                                            </tr>";
                                            $nomor++;
                                        }
                                    } else {
                                        echo "<tr><td colspan='6'>Belum ada data gulma.</td></tr>";
                                    }
                                ?>
                            </tbody>
                        </table>
                    </div>
                </div>
                <?php if ($totalPages > 1): ?>
                <div class="row">
                    <ul class="pagination">
                        <?php if ($currentPage > 1): ?>
                            <li class="page-item"><a class="page-link" href="index.php?halaman=datagulma&amp;page=<?php echo $currentPage - 1; ?>">«</a></li>
                        <?php endif; ?>
                        <?php
                            $start = max(1, $currentPage - 2);
                            $end = min($totalPages, $start + 4);
                            for ($i = $start; $i <= $end; $i++):
                        ?>
                            <li class="page-item <?php echo ($i === $currentPage) ? 'active' : ''; ?>">
                                <a class="page-link" href="index.php?halaman=datagulma&amp;page=<?php echo $i; ?>"><?php echo $i; ?></a>
                            </li>
                        <?php endfor; ?>
                        <?php if ($currentPage < $totalPages): ?>
                            <li class="page-item"><a class="page-link" href="index.php?halaman=datagulma&amp;page=<?php echo $currentPage + 1; ?>">»</a></li>
                        <?php endif; ?>
                    </ul>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <div class="modal fade" id="myModalGulma">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                    <h4 class="modal-title">Hapus Data Gulma</h4>
                </div>
                <div class="modal-body"></div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-success btn-sm" id="confirmHapusGulma">Ya</button>
                    <button type="button" class="btn btn-danger btn-sm" data-dismiss="modal">Tidak</button>
                </div>
            </div>
        </div>
    </div>

    <script>
        $(document).ready(function() {
            $('.btn-hapus-gulma').on('click', function() {
                var pk = $(this).data('pk');
                var nama = $(this).data('nama');
                $('#myModalGulma .modal-body').text('Yakin ingin menghapus data gulma "' + nama + '"?');
                $('#myModalGulma').modal('show');
                $('#confirmHapusGulma').off('click').on('click', function() {
                    window.location.href = 'index.php?halaman=datagulma&p=hapus&pk=' + pk;
                });
            });
        });
    </script>
<?php
}

function admin_inputgulma() {
    global $link;
    admin_ensure_gulma_table($link);

    $nama = '';
    $deskripsi = '';
    $atribut = [];

    if (isset($_POST['tombol']) && $_POST['tombol'] === 'save') {
        $nama = trim($_POST['nama_gulma'] ?? '');
        $deskripsi = $_POST['deskripsi'] ?? '';
        $attrJson = admin_parse_gulma_attributes_post();
        $atribut = json_decode($attrJson, true) ?: [];
        $foto = '';
        $uploadErr = null;

        if (isset($_FILES['foto']) && $_FILES['foto']['error'] !== UPLOAD_ERR_NO_FILE) {
            if ($_FILES['foto']['error'] !== UPLOAD_ERR_OK) {
                $uploadErr = "Gagal mengunggah foto (kode error: " . (int)$_FILES['foto']['error'] . ").";
            } else {
                $orig = basename($_FILES['foto']['name']);
                $ext = strtolower(pathinfo($orig, PATHINFO_EXTENSION));
                if (!in_array($ext, ['jpg', 'jpeg', 'png', 'webp'])) {
                    $uploadErr = "Format foto harus JPG, JPEG, PNG, atau WEBP.";
                } else {
                    $destDir = "../foto/gulma/";
                    if (!is_dir($destDir)) @mkdir($destDir, 0775, true);
                    $safeName = 'gulma_' . time() . '_' . preg_replace('/[^a-zA-Z0-9._-]/', '_', $orig);
                    if (move_uploaded_file($_FILES['foto']['tmp_name'], $destDir . $safeName)) {
                        $foto = $safeName;
                    } else {
                        $uploadErr = "Gagal menyimpan foto ke folder ../foto/gulma/.";
                    }
                }
            }
        }

        if ($uploadErr !== null) {
            echo '<div class="alert alert-danger alert-dismissible"><button type="button" class="close" data-dismiss="alert">&times;</button><strong>Gagal!</strong> ' . htmlspecialchars($uploadErr, ENT_QUOTES, 'UTF-8') . '</div>';
        } elseif ($nama === '') {
            echo '<div class="alert alert-danger alert-dismissible"><button type="button" class="close" data-dismiss="alert">&times;</button><strong>Gagal!</strong> Nama gulma wajib diisi.</div>';
        } else {
            $nEsc = mysqli_real_escape_string($link, $nama);
            $fEsc = mysqli_real_escape_string($link, $foto);
            $dEsc = mysqli_real_escape_string($link, $deskripsi);
            $aEsc = mysqli_real_escape_string($link, $attrJson);

            $ok = mysqli_query($link, "INSERT INTO data_gulma (nama_gulma, foto, deskripsi, atribut_dinamis) VALUES ('$nEsc', '$fEsc', '$dEsc', '$aEsc')");
            if ($ok && mysqli_affected_rows($link) > 0) {
                $_SESSION['gulma_flash'] = [
                    'type' => 'success',
                    'title' => 'Data Ditambahkan!',
                    'msg' => 'Data gulma "' . $nama . '" berhasil ditambahkan.'
                ];
                echo "<script>window.location.replace('index.php?halaman=datagulma');</script>";
                return;
            } else {
                echo '<div class="alert alert-danger alert-dismissible"><button type="button" class="close" data-dismiss="alert">&times;</button><strong>Gagal!</strong> ' . htmlspecialchars(mysqli_error($link), ENT_QUOTES, 'UTF-8') . '</div>';
            }
        }
    }

    admin_render_gulma_form('TAMBAH DATA GULMA', 'save', 0, $nama, '', $deskripsi, $atribut);
}

function admin_editgulma() {
    global $link;
    admin_ensure_gulma_table($link);

    $pk = isset($_GET['pk']) ? (int)$_GET['pk'] : (int)($_POST['pk'] ?? 0);
    $nama = '';
    $foto = '';
    $deskripsi = '';
    $atribut = [];

    if ($pk > 0) {
        $qOld = mysqli_query($link, "SELECT id_gulma, nama_gulma, foto, deskripsi, atribut_dinamis FROM data_gulma WHERE id_gulma='$pk'");
        if ($qOld && ($row = mysqli_fetch_assoc($qOld))) {
            $nama = $row['nama_gulma'] ?? '';
            $foto = $row['foto'] ?? '';
            $deskripsi = $row['deskripsi'] ?? '';
            $atribut = json_decode($row['atribut_dinamis'] ?? '[]', true);
            if (!is_array($atribut)) $atribut = [];
        }
    }

    if (isset($_POST['tombol']) && $_POST['tombol'] === 'update') {
        $nama = trim($_POST['nama_gulma'] ?? '');
        $deskripsi = $_POST['deskripsi'] ?? '';
        $attrJson = admin_parse_gulma_attributes_post();
        $atribut = json_decode($attrJson, true) ?: [];
        $uploadErr = null;

        if (isset($_FILES['foto']) && $_FILES['foto']['error'] !== UPLOAD_ERR_NO_FILE) {
            if ($_FILES['foto']['error'] !== UPLOAD_ERR_OK) {
                $uploadErr = "Gagal mengunggah foto (kode error: " . (int)$_FILES['foto']['error'] . ").";
            } else {
                $orig = basename($_FILES['foto']['name']);
                $ext = strtolower(pathinfo($orig, PATHINFO_EXTENSION));
                if (!in_array($ext, ['jpg', 'jpeg', 'png', 'webp'])) {
                    $uploadErr = "Format foto harus JPG, JPEG, PNG, atau WEBP.";
                } else {
                    $destDir = "../foto/gulma/";
                    if (!is_dir($destDir)) @mkdir($destDir, 0775, true);
                    $safeName = 'gulma_' . time() . '_' . preg_replace('/[^a-zA-Z0-9._-]/', '_', $orig);
                    if (move_uploaded_file($_FILES['foto']['tmp_name'], $destDir . $safeName)) {
                        $foto = $safeName;
                    } else {
                        $uploadErr = "Gagal menyimpan foto ke folder ../foto/gulma/.";
                    }
                }
            }
        }

        if ($uploadErr !== null) {
            echo '<div class="alert alert-danger alert-dismissible"><button type="button" class="close" data-dismiss="alert">&times;</button><strong>Gagal Mengedit!</strong> ' . htmlspecialchars($uploadErr, ENT_QUOTES, 'UTF-8') . '</div>';
        } elseif ($pk <= 0 || $nama === '') {
            echo '<div class="alert alert-danger alert-dismissible"><button type="button" class="close" data-dismiss="alert">&times;</button><strong>Gagal Mengedit!</strong> ID tidak valid atau nama gulma kosong.</div>';
        } else {
            $nEsc = mysqli_real_escape_string($link, $nama);
            $fEsc = mysqli_real_escape_string($link, $foto);
            $dEsc = mysqli_real_escape_string($link, $deskripsi);
            $aEsc = mysqli_real_escape_string($link, $attrJson);

            $ok = mysqli_query($link, "UPDATE data_gulma SET nama_gulma='$nEsc', foto='$fEsc', deskripsi='$dEsc', atribut_dinamis='$aEsc' WHERE id_gulma='$pk'");
            if ($ok) {
                $_SESSION['gulma_flash'] = [
                    'type' => 'success',
                    'title' => 'Data Berhasil Diedit!',
                    'msg' => 'Data gulma "' . $nama . '" beserta deskripsi dan keterangan tambahan berhasil diperbarui.'
                ];
                echo "<script>window.location.replace('index.php?halaman=datagulma');</script>";
                return;
            } else {
                echo '<div class="alert alert-danger alert-dismissible"><button type="button" class="close" data-dismiss="alert">&times;</button><strong>Gagal Mengedit!</strong> ' . htmlspecialchars(mysqli_error($link), ENT_QUOTES, 'UTF-8') . '</div>';
            }
        }
    }

    admin_render_gulma_form('EDIT DATA GULMA', 'update', $pk, $nama, $foto, $deskripsi, $atribut);
}

function admin_render_gulma_form($heading, $btnVal, $pk, $nama, $foto, $deskripsi, $atribut) {
?>
    <center><h2><?php echo htmlspecialchars($heading, ENT_QUOTES, 'UTF-8'); ?></h2></center>
    <br>
    <form method="post" action="index.php?halaman=<?php echo $btnVal === 'update' ? 'editgulma&amp;p=edit&amp;pk=' . $pk : 'inputgulma'; ?>" enctype="multipart/form-data" role="form">
        <input type="hidden" name="pk" value="<?php echo (int)$pk; ?>">
        <div class="box-body">
            <div class="row">
                <div class="col-md-7">
                    <div class="form-group">
                        <label>Nama Spesies / Gulma</label>
                        <input type="text" class="form-control" name="nama_gulma" placeholder="Contoh: Ageratum conyzoides" required value="<?php echo htmlspecialchars($nama, ENT_QUOTES, 'UTF-8'); ?>">
                    </div>
                </div>
                <div class="col-md-5">
                    <div class="form-group">
                        <label>Foto Tanaman (Opsional jika tidak diganti)</label>
                        <?php if (!empty($foto) && file_exists("../foto/gulma/" . $foto)): ?>
                            <div style="margin-bottom: 8px;">
                                <img src="../foto/gulma/<?php echo rawurlencode($foto) . '?v=' . filemtime('../foto/gulma/' . $foto); ?>" alt="Foto saat ini" style="max-height: 110px; border-radius: 10px; border: 1px solid #E4E2DF;">
                            </div>
                        <?php endif; ?>
                        <input type="file" class="form-control-file" name="foto" accept=".jpg,.jpeg,.png,.webp,image/*">
                    </div>
                </div>

                <div class="col-md-12">
                    <div class="form-group">
                        <label>Deskripsi Utama (Opsional)</label>
                        <textarea class="form-control" id="deskripsi_gulma" name="deskripsi" rows="6" placeholder="Tambahkan deskripsi tanaman gulma..."><?php echo htmlspecialchars($deskripsi, ENT_QUOTES, 'UTF-8'); ?></textarea>
                    </div>
                </div>

                <div class="col-md-12">
                    <div class="panel panel-default" style="margin-top: 10px;">
                        <div class="panel-heading">
                            <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:12px; width:100%;">
                                <span style="display:inline-flex; align-items:center; gap:8px; color:#082B1E; font-weight:700; font-size:14px;">
                                    <i class="fa fa-list-ul"></i> Keterangan / Kolom Tambahan Dinamis
                                </span>
                                <button type="button" class="btn btn-sm" id="btnAddGulmaAttr" style="display:inline-flex; align-items:center; justify-content:center; gap:6px; width:auto; flex-shrink:0; white-space:nowrap; padding:8px 16px; min-height:36px; border-radius:9px; font-size:13px; font-weight:600; line-height:1.2; background-color:#134230; border:1px solid #134230; color:#FFFFFF;">
                                    <i class="fa fa-plus"></i>
                                    <span>Tambah Keterangan</span>
                                </button>
                            </div>
                        </div>
                        <div class="panel-body">
                            <p class="help-block" style="margin-top:0; margin-bottom:14px;">Bebas menambahkan berapa pun keterangan khusus untuk tanaman ini (misalnya: <em>Famili</em>, <em>Habitat</em>, <em>Ciri Daun</em>, <em>Manfaat</em>, atau <em>Pengendalian</em>) tanpa perlu mengubah database atau kode.</p>
                            <div id="gulmaAttrRows">
                                <?php if (!empty($atribut)): ?>
                                    <?php foreach ($atribut as $attr): ?>
                                        <div class="row gulma-attr-row" style="margin-bottom: 10px; display:flex; align-items:center;">
                                            <div class="col-xs-4">
                                                <input type="text" class="form-control" name="attr_label[]" placeholder="Nama kolom (mis. Famili)" value="<?php echo htmlspecialchars($attr['label'] ?? '', ENT_QUOTES, 'UTF-8'); ?>">
                                            </div>
                                            <div class="col-xs-7">
                                                <input type="text" class="form-control" name="attr_value[]" placeholder="Isi / keterangan" value="<?php echo htmlspecialchars($attr['value'] ?? '', ENT_QUOTES, 'UTF-8'); ?>">
                                            </div>
                                            <div class="col-xs-1" style="padding-left:0; text-align:right;">
                                                <button type="button" class="btn btn-danger btn-sm btn-remove-attr" title="Hapus baris" style="width:36px; height:38px; padding:0; font-size:18px;">&times;</button>
                                            </div>
                                        </div>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <button type="submit" name="tombol" class="btn btn-primary" value="<?php echo htmlspecialchars($btnVal, ENT_QUOTES, 'UTF-8'); ?>"><i class="fa fa-save"></i> Simpan Data Gulma</button>
        </div>
    </form>
    <br>
    <a href="index.php?halaman=datagulma"><i class="fa fa-backward"></i> Kembali ke Data Gulma</a>

    <script>
        if (typeof CKEDITOR !== 'undefined') {
            CKEDITOR.replace('deskripsi_gulma');
        }
        (function() {
            var btnAdd = document.getElementById('btnAddGulmaAttr');
            var container = document.getElementById('gulmaAttrRows');
            if (btnAdd && container) {
                btnAdd.addEventListener('click', function() {
                    var row = document.createElement('div');
                    row.className = 'row gulma-attr-row';
                    row.style.marginBottom = '10px';
                    row.style.display = 'flex';
                    row.style.alignItems = 'center';
                    row.innerHTML =
                        '<div class="col-xs-4"><input type="text" class="form-control" name="attr_label[]" placeholder="Nama kolom (mis. Habitat)"></div>' +
                        '<div class="col-xs-7"><input type="text" class="form-control" name="attr_value[]" placeholder="Isi / keterangan"></div>' +
                        '<div class="col-xs-1" style="padding-left:0; text-align:right;"><button type="button" class="btn btn-danger btn-sm btn-remove-attr" title="Hapus baris" style="width:36px; height:38px; padding:0; font-size:18px;">&times;</button></div>';
                    container.appendChild(row);
                    row.querySelector('input').focus();
                });
                container.addEventListener('click', function(e) {
                    if (e.target.classList.contains('btn-remove-attr')) {
                        var row = e.target.closest('.gulma-attr-row');
                        if (row) row.remove();
                    }
                });
            }
        })();
    </script>
<?php
}

function admin_cetakgulma() {
    global $link;
    admin_ensure_gulma_table($link);

    $search = trim($_POST['search'] ?? $_GET['search'] ?? '');
    $where = '';
    if ($search !== '') {
        $esc = mysqli_real_escape_string($link, $search);
        $where = "WHERE nama_gulma LIKE '%$esc%'";
    }

    $limit = 10;
    $page = isset($_GET['page']) ? max(1, (int)$_GET['page']) : 1;
    $countRes = mysqli_query($link, "SELECT COUNT(*) FROM `data_gulma` $where");
    $totalRows = ($countRes && ($cr = mysqli_fetch_row($countRes))) ? (int)$cr[0] : 0;
    $totalPages = max(1, (int)ceil($totalRows / $limit));
    if ($page > $totalPages) {
        $page = $totalPages;
    }
    $offset = ($page - 1) * $limit;

    $q = mysqli_query($link, "SELECT id_gulma, nama_gulma FROM `data_gulma` $where ORDER BY id_gulma ASC LIMIT $offset, $limit");
?>
    <style>
        form.example input[type=text] { padding: 10px; font-size: 16px; border: 1px solid grey; float: left; background: #f1f1f1; }
        form.example button { float: left; padding: 10px; background: #134230; color: white; font-size: 16px; border: 1px solid grey; border-left: none; cursor: pointer; }
        form.example::after { content: ""; clear: both; display: table; }
    </style>
    <div class="row">
        <div class="col-md-12">
            <div class="panel panel-default">
                <div class="panel-heading">Cetak QR Code Tanaman Gulma</div>
                <div class="panel-body">
                    <form action="index.php?halaman=cetakgulma" method="post" class="example">
                        <input type="text" placeholder="Search.." name="search" value="<?php echo htmlspecialchars($search, ENT_QUOTES, 'UTF-8'); ?>" autocomplete="off">
                        <button type="submit" name="cari" value="cari"><i class="fa fa-search"></i></button>
                    </form>
                    <br>
                    <form id="formCetakGulma" action="cetak_qr_gulma.php" method="post" target="_blank">
                        <div class="table-responsive">
                            <table class="table table-striped table-bordered table-hover text-center">
                                <thead>
                                    <tr>
                                        <th style="width:80px;">NO</th>
                                        <th style="width:120px;">SELECT</th>
                                        <th>NAMA TANAMAN</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $no = $offset + 1;
                                    $found = false;
                                    while ($q && ($row = mysqli_fetch_assoc($q))) {
                                        $found = true;
                                        $idG = (int)$row['id_gulma'];
                                        $namaG = $row['nama_gulma'] ?? '';
                                    ?>
                                    <tr>
                                        <td><?php echo $no++; ?></td>
                                        <td>
                                            <input type="checkbox" class="gulma-qr-check" name="pilihan_gulma[]" value="<?php echo $idG; ?>" style="width:16px; height:16px; cursor:pointer;">
                                        </td>
                                        <td><em><?php echo htmlspecialchars($namaG, ENT_QUOTES, 'UTF-8'); ?></em></td>
                                    </tr>
                                    <?php } ?>
                                    <?php if (!$found): ?>
                                    <tr>
                                        <td colspan="3" class="text-muted">Tidak ada data gulma yang cocok.</td>
                                    </tr>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </form>
                </div>
                <div class="cetak-footer-bar">
                    <button type="submit" form="formCetakGulma" class="btn btn-primary" value="kirim">PRINT</button>
                    <?php if ($totalPages > 1): ?>
                    <ul class="pagination">
                        <?php
                        $searchParam = $search !== '' ? '&search=' . urlencode($search) : '';
                        if ($page > 1) {
                            echo '<li><a href="index.php?halaman=cetakgulma&page=' . ($page - 1) . $searchParam . '">«</a></li>';
                        } else {
                            echo '<li class="disabled"><span>«</span></li>';
                        }
                        for ($p = 1; $p <= $totalPages; $p++) {
                            $activeClass = ($p === $page) ? ' class="active"' : '';
                            echo '<li' . $activeClass . '><a href="index.php?halaman=cetakgulma&page=' . $p . $searchParam . '">' . $p . '</a></li>';
                        }
                        if ($page < $totalPages) {
                            echo '<li><a href="index.php?halaman=cetakgulma&page=' . ($page + 1) . $searchParam . '">»</a></li>';
                        } else {
                            echo '<li class="disabled"><span>»</span></li>';
                        }
                        ?>
                    </ul>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
<?php
}
