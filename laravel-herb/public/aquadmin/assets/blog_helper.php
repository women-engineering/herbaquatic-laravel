<?php
/**
 * Helper CRUD untuk modul Blog / Cerita di panel aquadmin.
 */

function admin_ensure_blog_table($link) {
    $exists = mysqli_query($link, "SHOW TABLES LIKE 'blog'");
    $hadTable = ($exists && mysqli_num_rows($exists) > 0);

    $sql = "CREATE TABLE IF NOT EXISTS `blog` (
        `id_blog` INT UNSIGNED NOT NULL AUTO_INCREMENT,
        `judul` VARCHAR(255) NOT NULL,
        `kategori` VARCHAR(100) NOT NULL DEFAULT 'Catatan Lapangan',
        `penulis` VARCHAR(150) NOT NULL DEFAULT 'Tim Herbaquatic Indonesia',
        `tanggal` DATE NULL,
        `isi` LONGTEXT NOT NULL,
        `gambar` VARCHAR(255) NULL,
        `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
        `updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
        PRIMARY KEY (`id_blog`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci";
    mysqli_query($link, $sql);

    $sqlSettings = "CREATE TABLE IF NOT EXISTS `blog_settings` (
        `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
        `label_bagian` VARCHAR(150) NOT NULL DEFAULT 'JURNAL LAPANGAN & CERITA',
        `judul_bagian` VARCHAR(255) NOT NULL DEFAULT 'Blog & Cerita Herbaquatic',
        `subjudul_bagian` TEXT NULL,
        `updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
        PRIMARY KEY (`id`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci";
    mysqli_query($link, $sqlSettings);

    $cekSet = mysqli_query($link, "SELECT COUNT(*) FROM `blog_settings`");
    if ($cekSet && (int)mysqli_fetch_row($cekSet)[0] === 0) {
        mysqli_query($link, "INSERT INTO `blog_settings` (`id`, `label_bagian`, `judul_bagian`, `subjudul_bagian`) VALUES (1, 'JURNAL LAPANGAN & CERITA', 'Blog & Cerita Herbaquatic', 'Kisah ekspedisi habitat, catatan lapangan peneliti, serta pengalaman konservasi tumbuhan air Nusantara.')");
    }

    if (!$hadTable) {
        $samples = [
            [
                'judul' => 'Catatan Ekspedisi Sungai Arus Deras: Menemukan Populasi Bucephalandra di Pedalaman Kalimantan',
                'kategori' => 'Ekspedisi Habitat',
                'penulis' => 'Media Fitri Isma Nugraha',
                'tanggal' => '2026-10-14',
                'isi' => '<p>Perjalanan menyusuri aliran sungai berbatu di pedalaman Kalimantan selalu menghadirkan tantangan tersendiri. Di sela-sela bebatuan dengan arus air jernih dan sejuk, koloni <em>Bucephalandra</em> tumbuh menempel kuat menggunakan sistem perakaran reofitik yang khas.</p><p>Melalui dokumentasi lapangan yang tersimpan di Herbaquatic Indonesia, setiap spesimen dicatat parameter lingkungannya mulai dari pH air, suhu, intensitas naungan kanopi hutan, hingga karakter morfologi daun agar dapat menjadi rujukan konservasi jangka panjang.</p>',
            ],
            [
                'judul' => 'Danau Purba Matano dan Keunikan Flora Air Endemik Sulawesi Selatan',
                'kategori' => 'Kisah Konservasi',
                'penulis' => 'Tim Peneliti Herbaquatic',
                'tanggal' => '2026-11-02',
                'isi' => '<p>Kompleks Danau Malili—khususnya Danau Matano dan Towuti—merupakan ekosistem danau tektonik purba yang menyimpan kekayaan hayati luar biasa. Kandungan mineral alami perairan serta kejernihan airnya membentuk relung ekologi unik bagi spesies seperti <em>Ottelia</em> dan paku air endemik.</p><p>Upaya inventarisasi lintas lembaga antara BRIN dan perguruan tinggi terus dilakukan untuk memantau kondisi habitat in-situ dan menjaga keberlanjutan plasma nutfah perairan darat Nusantara.</p>',
            ],
            [
                'judul' => 'Mengapa Dokumentasi Morfologi Daun Penting untuk Pelestarian Tumbuhan Air Nusantara',
                'kategori' => 'Catatan Lapangan',
                'penulis' => 'Wening Enggarini',
                'tanggal' => '2026-11-20',
                'isi' => '<p>Variasi bentuk daun, tepi daun, ujung daun, hingga pola pertulangan menjadi kunci identifikasi awal di lapangan sebelum analisis molekuler dilakukan. Tanpa catatan morfologi yang terstandar, dua populasi dari aliran sungai berbeda sering kali sulit dibedakan secara cepat.</p><p>Repositori digital Herbaquatic membantu peneliti, mahasiswa, dan pecinta tanaman air membandingkan karakter morfologi dan data sekuens DNA secara terbuka dalam satu portal terpadu.</p>',
            ],
        ];
        foreach ($samples as $s) {
            $j = mysqli_real_escape_string($link, $s['judul']);
            $k = mysqli_real_escape_string($link, $s['kategori']);
            $p = mysqli_real_escape_string($link, $s['penulis']);
            $t = mysqli_real_escape_string($link, $s['tanggal']);
            $i = mysqli_real_escape_string($link, $s['isi']);
            mysqli_query($link, "INSERT INTO blog (judul, kategori, penulis, tanggal, isi) VALUES ('$j', '$k', '$p', '$t', '$i')");
        }
    }
}

function admin_datablog() {
    global $link;
    admin_ensure_blog_table($link);

    if (isset($_POST['tombol_header']) && $_POST['tombol_header'] === 'save_header') {
        $lbl = trim($_POST['label_bagian'] ?? 'JURNAL LAPANGAN & CERITA');
        $jdl = trim($_POST['judul_bagian'] ?? 'Blog & Cerita Herbaquatic');
        $sub = trim($_POST['subjudul_bagian'] ?? '');
        if ($jdl === '') {
            $_SESSION['blog_flash'] = [
                'type' => 'danger',
                'title' => 'Gagal!',
                'msg' => 'Judul bagian Blog tidak boleh kosong.'
            ];
        } else {
            $lEsc = mysqli_real_escape_string($link, $lbl);
            $jEsc = mysqli_real_escape_string($link, $jdl);
            $sEsc = mysqli_real_escape_string($link, $sub);
            $okHdr = mysqli_query($link, "INSERT INTO blog_settings (id, label_bagian, judul_bagian, subjudul_bagian) VALUES (1, '$lEsc', '$jEsc', '$sEsc') ON DUPLICATE KEY UPDATE label_bagian='$lEsc', judul_bagian='$jEsc', subjudul_bagian='$sEsc'");
            if ($okHdr) {
                $_SESSION['blog_flash'] = [
                    'type' => 'success',
                    'title' => 'Judul Bagian Disimpan!',
                    'msg' => 'Judul dan subjudul bagian Blog pada halaman website berhasil diperbarui.'
                ];
            } else {
                $_SESSION['blog_flash'] = [
                    'type' => 'danger',
                    'title' => 'Gagal!',
                    'msg' => mysqli_error($link)
                ];
            }
        }
        echo "<script>window.location.replace('index.php?halaman=datablog');</script>";
        return;
    }

    $blogHeader = [
        'label_bagian' => 'JURNAL LAPANGAN & CERITA',
        'judul_bagian' => 'Blog & Cerita Herbaquatic',
        'subjudul_bagian' => 'Kisah ekspedisi habitat, catatan lapangan peneliti, serta pengalaman konservasi tumbuhan air Nusantara.',
    ];
    $qHdr = mysqli_query($link, "SELECT label_bagian, judul_bagian, subjudul_bagian FROM blog_settings WHERE id=1 LIMIT 1");
    if ($qHdr && ($rHdr = mysqli_fetch_assoc($qHdr))) {
        $blogHeader = $rHdr;
    }

    if (isset($_GET['p']) && $_GET['p'] === 'hapus') {
        $pk = (int)($_GET['pk'] ?? 0);
        $delTitle = "ID #$pk";
        if ($pk > 0) {
            $qDel = mysqli_query($link, "SELECT judul FROM blog WHERE id_blog='$pk'");
            if ($qDel && ($rDel = mysqli_fetch_row($qDel)) && !empty($rDel[0])) {
                $delTitle = $rDel[0];
            }
        }
        $delOk = ($pk > 0) ? mysqli_query($link, "DELETE FROM blog WHERE id_blog='$pk'") : false;
        if ($delOk && mysqli_affected_rows($link) > 0) {
            $_SESSION['blog_flash'] = [
                'type' => 'success',
                'title' => 'Cerita Dihapus!',
                'msg' => 'Cerita "' . $delTitle . '" telah berhasil dihapus.'
            ];
        } else {
            $_SESSION['blog_flash'] = [
                'type' => 'danger',
                'title' => 'Gagal Menghapus!',
                'msg' => 'Cerita gagal dihapus atau tidak ditemukan.'
            ];
        }
        echo "<script>window.location.replace('index.php?halaman=datablog');</script>";
        return;
    }
?>
    <style>
        form.example input[type=text] { padding: 10px; font-size: 16px; border: 1px solid grey; float: left; background: #f1f1f1; }
        form.example button { float: left; padding: 10px; background: #134230; color: white; font-size: 16px; border: 1px solid grey; border-left: none; cursor: pointer; }
        form.example::after { content: ""; clear: both; display: table; }
        .blog-thumb-mini { width: 72px; height: 48px; object-fit: cover; border-radius: 6px; border: 1px solid #E4E2DF; }
    </style>

    <div class="row">
        <div class="col-md-12" id="input_blog_header">
            <h2>Blog &amp; Cerita</h2>
            <div style="display:flex; flex-wrap:wrap; align-items:center; gap:10px;">
                <a href="index.php?halaman=inputblog" class="btn btn-info"><i class="fa fa-plus-circle"></i> TAMBAH CERITA</a>
                <a href="../../#blog" target="_blank" rel="noopener" class="btn btn-default">
                    <i class="fa fa-external-link"></i> Lihat di Website
                </a>
            </div>
        </div>
    </div>
    <hr />
    <?php
        if (!empty($_SESSION['blog_flash'])) {
            $flash = $_SESSION['blog_flash'];
            unset($_SESSION['blog_flash']);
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
                    Pengaturan Judul &amp; Subjudul Bagian Blog (Tampil di Website)
                </div>
                <div class="panel-body">
                    <form action="index.php?halaman=datablog" method="post">
                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label>Label Kecil (Atas Judul)</label>
                                    <input type="text" class="form-control" name="label_bagian" value="<?php echo htmlspecialchars($blogHeader['label_bagian'] ?? '', ENT_QUOTES, 'UTF-8'); ?>" placeholder="JURNAL LAPANGAN & CERITA">
                                </div>
                            </div>
                            <div class="col-md-8">
                                <div class="form-group">
                                    <label>Judul Utama Bagian Blog</label>
                                    <input type="text" class="form-control" name="judul_bagian" required value="<?php echo htmlspecialchars($blogHeader['judul_bagian'] ?? '', ENT_QUOTES, 'UTF-8'); ?>" placeholder="Blog & Cerita Herbaquatic">
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label>Subjudul / Deskripsi Singkat</label>
                                    <textarea class="form-control" name="subjudul_bagian" rows="2" placeholder="Deskripsi singkat bagian blog..."><?php echo htmlspecialchars($blogHeader['subjudul_bagian'] ?? '', ENT_QUOTES, 'UTF-8'); ?></textarea>
                                </div>
                            </div>
                        </div>
                        <button type="submit" name="tombol_header" value="save_header" class="btn btn-primary"><i class="fa fa-save"></i> Simpan Judul Bagian</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-12">
            <div class="panel panel-default">
                <div class="panel-heading">
                    Daftar Cerita Blog
                </div>
                <div class="panel-body">
                    <form action="index.php?halaman=datablog" method="post" class="example">
                        <input type="text" placeholder="Cari judul, kategori, atau penulis..." name="search" autocomplete="off" value="<?php echo htmlspecialchars($_POST['search'] ?? '', ENT_QUOTES, 'UTF-8'); ?>">
                        <button type="submit" name="cari" value="cari"><i class="fa fa-search"></i></button>
                    </form>
                    <br>
                    <div class="table-responsive">
                        <table class="table table-striped table-bordered table-hover text-center" id="tabel_blog">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Judul Cerita</th>
                                    <th>Kategori</th>
                                    <th>Penulis</th>
                                    <th>Tanggal</th>
                                    <th>Sampul</th>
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
                                        $where = " WHERE judul LIKE '%$sEsc%' OR kategori LIKE '%$sEsc%' OR penulis LIKE '%$sEsc%' ";
                                    }

                                    $resCount = mysqli_query($link, "SELECT COUNT(*) FROM blog $where");
                                    $totalRows = $resCount ? (int)mysqli_fetch_row($resCount)[0] : 0;
                                    $totalPages = max(1, (int)ceil($totalRows / $perPage));
                                    $currentPage = max(1, min($totalPages, (int)($_GET['page'] ?? 1)));
                                    $offset = ($currentPage - 1) * $perPage;

                                    $q = mysqli_query($link, "SELECT id_blog, judul, kategori, penulis, tanggal, gambar FROM blog $where ORDER BY tanggal DESC, id_blog DESC LIMIT $offset, $perPage");
                                    $nomor = $offset + 1;
                                    if ($q && mysqli_num_rows($q) > 0) {
                                        while ($row = mysqli_fetch_assoc($q)) {
                                            $id = (int)$row['id_blog'];
                                            $judul = htmlspecialchars($row['judul'], ENT_QUOTES, 'UTF-8');
                                            $kat = htmlspecialchars($row['kategori'], ENT_QUOTES, 'UTF-8');
                                            $penulis = htmlspecialchars($row['penulis'], ENT_QUOTES, 'UTF-8');
                                            $tgl = htmlspecialchars($row['tanggal'] ?? '-', ENT_QUOTES, 'UTF-8');
                                            $imgHtml = '<span class="text-muted" style="font-size:12px;">Default</span>';
                                            if (!empty($row['gambar']) && file_exists("../foto/" . $row['gambar'])) {
                                                $v = filemtime("../foto/" . $row['gambar']);
                                                $imgHtml = '<img src="../foto/' . rawurlencode($row['gambar']) . '?v=' . $v . '" alt="Sampul" class="blog-thumb-mini">';
                                            }
                                            echo "<tr>
                                                <td>$nomor</td>
                                                <td style='text-align:left !important; max-width:300px;'><strong>$judul</strong></td>
                                                <td><span class='label label-success' style='background:#4D7358;'>$kat</span></td>
                                                <td>$penulis</td>
                                                <td>$tgl</td>
                                                <td>$imgHtml</td>
                                                <td>
                                                    <a href='index.php?halaman=editblog&amp;p=edit&amp;pk=$id' class='btn btn-success btn-sm'>Edit</a>
                                                    <button type='button' class='btn btn-danger btn-sm btn-hapus-blog' data-pk='$id' data-judul='$judul'>Hapus</button>
                                                </td>
                                            </tr>";
                                            $nomor++;
                                        }
                                    } else {
                                        echo "<tr><td colspan='7'>Belum ada cerita yang tersimpan.</td></tr>";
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
                            <li class="page-item"><a class="page-link" href="index.php?halaman=datablog&amp;page=<?php echo $currentPage - 1; ?>">«</a></li>
                        <?php endif; ?>
                        <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                            <li class="page-item <?php echo ($i === $currentPage) ? 'active' : ''; ?>">
                                <a class="page-link" href="index.php?halaman=datablog&amp;page=<?php echo $i; ?>"><?php echo $i; ?></a>
                            </li>
                        <?php endfor; ?>
                        <?php if ($currentPage < $totalPages): ?>
                            <li class="page-item"><a class="page-link" href="index.php?halaman=datablog&amp;page=<?php echo $currentPage + 1; ?>">»</a></li>
                        <?php endif; ?>
                    </ul>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <div class="modal fade" id="myModalBlog">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                    <h4 class="modal-title">Hapus Cerita</h4>
                </div>
                <div class="modal-body"></div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-success btn-sm" id="confirmHapusBlog">Ya</button>
                    <button type="button" class="btn btn-danger btn-sm" data-dismiss="modal">Tidak</button>
                </div>
            </div>
        </div>
    </div>

    <script>
        $(document).ready(function() {
            $('.btn-hapus-blog').on('click', function() {
                var pk = $(this).data('pk');
                var judul = $(this).data('judul');
                $('#myModalBlog .modal-body').text('Yakin ingin menghapus cerita "' + judul + '"?');
                $('#myModalBlog').modal('show');
                $('#confirmHapusBlog').off('click').on('click', function() {
                    window.location.href = 'index.php?halaman=datablog&p=hapus&pk=' + pk;
                });
            });
        });
    </script>
<?php
}

function admin_resolve_blog_category() {
    $selected = trim($_POST['kategori'] ?? 'Catatan Lapangan');
    if ($selected === '__lainnya__') {
        $custom = trim($_POST['kategori_lainnya'] ?? '');
        return $custom !== '' ? $custom : 'Lainnya';
    }
    return $selected !== '' ? $selected : 'Catatan Lapangan';
}

function admin_inputblog() {
    global $link;
    admin_ensure_blog_table($link);

    $judul = '';
    $kategori = 'Catatan Lapangan';
    $penulis = $_SESSION['user'] ?? 'Tim Herbaquatic Indonesia';
    $tanggal = date('Y-m-d');
    $isi = '';

    if (isset($_POST['tombol']) && $_POST['tombol'] === 'save') {
        $judul = trim($_POST['judul'] ?? '');
        $kategori = admin_resolve_blog_category();
        $penulis = trim($_POST['penulis'] ?? 'Tim Herbaquatic Indonesia');
        $tanggal = trim($_POST['tanggal'] ?? date('Y-m-d'));
        $isi = $_POST['isi'] ?? '';
        $gambar = '';
        $uploadErr = null;

        if (isset($_FILES['gambar']) && $_FILES['gambar']['error'] !== UPLOAD_ERR_NO_FILE) {
            if ($_FILES['gambar']['error'] !== UPLOAD_ERR_OK) {
                $uploadErr = "Gagal mengunggah gambar (kode error: " . (int)$_FILES['gambar']['error'] . ").";
            } else {
                $orig = basename($_FILES['gambar']['name']);
                $ext = strtolower(pathinfo($orig, PATHINFO_EXTENSION));
                if (!in_array($ext, ['jpg', 'jpeg', 'png', 'webp'])) {
                    $uploadErr = "Format gambar harus JPG, JPEG, PNG, atau WEBP.";
                } else {
                    $destDir = "../foto/";
                    if (!is_dir($destDir)) @mkdir($destDir, 0775, true);
                    $safeName = 'blog_' . time() . '_' . preg_replace('/[^a-zA-Z0-9._-]/', '_', $orig);
                    if (move_uploaded_file($_FILES['gambar']['tmp_name'], $destDir . $safeName)) {
                        $gambar = $safeName;
                    } else {
                        $uploadErr = "Gagal menyimpan gambar ke folder ../foto/.";
                    }
                }
            }
        }

        if ($uploadErr !== null) {
            echo '<div class="alert alert-danger alert-dismissible"><button type="button" class="close" data-dismiss="alert">&times;</button><strong>Gagal!</strong> ' . htmlspecialchars($uploadErr, ENT_QUOTES, 'UTF-8') . '</div>';
        } elseif ($judul === '') {
            echo '<div class="alert alert-danger alert-dismissible"><button type="button" class="close" data-dismiss="alert">&times;</button><strong>Gagal!</strong> Judul cerita wajib diisi.</div>';
        } else {
            $jEsc = mysqli_real_escape_string($link, $judul);
            $kEsc = mysqli_real_escape_string($link, $kategori);
            $pEsc = mysqli_real_escape_string($link, $penulis);
            $tEsc = mysqli_real_escape_string($link, $tanggal);
            $iEsc = mysqli_real_escape_string($link, $isi);
            $gEsc = mysqli_real_escape_string($link, $gambar);

            $ok = mysqli_query($link, "INSERT INTO blog (judul, kategori, penulis, tanggal, isi, gambar) VALUES ('$jEsc', '$kEsc', '$pEsc', '$tEsc', '$iEsc', '$gEsc')");
            if ($ok && mysqli_affected_rows($link) > 0) {
                $_SESSION['blog_flash'] = [
                    'type' => 'success',
                    'title' => 'Cerita Ditambahkan!',
                    'msg' => 'Cerita "' . $judul . '" berhasil dipublikasikan ke Blog.'
                ];
                echo "<script>window.location.replace('index.php?halaman=datablog');</script>";
                return;
            } else {
                echo '<div class="alert alert-danger alert-dismissible"><button type="button" class="close" data-dismiss="alert">&times;</button><strong>Gagal!</strong> ' . htmlspecialchars(mysqli_error($link), ENT_QUOTES, 'UTF-8') . '</div>';
            }
        }
    }
    admin_render_blog_form('TAMBAH CERITA BLOG', 'save', 0, $judul, $kategori, $penulis, $tanggal, $isi, '');
}

function admin_editblog() {
    global $link;
    admin_ensure_blog_table($link);

    $pk = isset($_GET['pk']) ? (int)$_GET['pk'] : (int)($_POST['pk'] ?? 0);
    $judul = '';
    $kategori = 'Catatan Lapangan';
    $penulis = '';
    $tanggal = date('Y-m-d');
    $isi = '';
    $gambar = '';

    if ($pk > 0) {
        $qOld = mysqli_query($link, "SELECT id_blog, judul, kategori, penulis, tanggal, isi, gambar FROM blog WHERE id_blog='$pk'");
        if ($qOld && ($row = mysqli_fetch_assoc($qOld))) {
            $judul = $row['judul'] ?? '';
            $kategori = $row['kategori'] ?? 'Catatan Lapangan';
            $penulis = $row['penulis'] ?? '';
            $tanggal = $row['tanggal'] ?? date('Y-m-d');
            $isi = $row['isi'] ?? '';
            $gambar = $row['gambar'] ?? '';
        }
    }

    if (isset($_POST['tombol']) && $_POST['tombol'] === 'update') {
        $judul = trim($_POST['judul'] ?? '');
        $kategori = admin_resolve_blog_category();
        $penulis = trim($_POST['penulis'] ?? 'Tim Herbaquatic Indonesia');
        $tanggal = trim($_POST['tanggal'] ?? date('Y-m-d'));
        $isi = $_POST['isi'] ?? '';
        $uploadErr = null;

        if (isset($_FILES['gambar']) && $_FILES['gambar']['error'] !== UPLOAD_ERR_NO_FILE) {
            if ($_FILES['gambar']['error'] !== UPLOAD_ERR_OK) {
                $uploadErr = "Gagal mengunggah gambar (kode error: " . (int)$_FILES['gambar']['error'] . ").";
            } else {
                $orig = basename($_FILES['gambar']['name']);
                $ext = strtolower(pathinfo($orig, PATHINFO_EXTENSION));
                if (!in_array($ext, ['jpg', 'jpeg', 'png', 'webp'])) {
                    $uploadErr = "Format gambar harus JPG, JPEG, PNG, atau WEBP.";
                } else {
                    $destDir = "../foto/";
                    if (!is_dir($destDir)) @mkdir($destDir, 0775, true);
                    $safeName = 'blog_' . time() . '_' . preg_replace('/[^a-zA-Z0-9._-]/', '_', $orig);
                    if (move_uploaded_file($_FILES['gambar']['tmp_name'], $destDir . $safeName)) {
                        $gambar = $safeName;
                    } else {
                        $uploadErr = "Gagal menyimpan gambar ke folder ../foto/.";
                    }
                }
            }
        }

        if ($uploadErr !== null) {
            echo '<div class="alert alert-danger alert-dismissible"><button type="button" class="close" data-dismiss="alert">&times;</button><strong>Gagal Mengedit!</strong> ' . htmlspecialchars($uploadErr, ENT_QUOTES, 'UTF-8') . '</div>';
        } elseif ($pk <= 0 || $judul === '') {
            echo '<div class="alert alert-danger alert-dismissible"><button type="button" class="close" data-dismiss="alert">&times;</button><strong>Gagal Mengedit!</strong> Data tidak valid atau judul kosong.</div>';
        } else {
            $jEsc = mysqli_real_escape_string($link, $judul);
            $kEsc = mysqli_real_escape_string($link, $kategori);
            $pEsc = mysqli_real_escape_string($link, $penulis);
            $tEsc = mysqli_real_escape_string($link, $tanggal);
            $iEsc = mysqli_real_escape_string($link, $isi);
            $gEsc = mysqli_real_escape_string($link, $gambar);

            $ok = mysqli_query($link, "UPDATE blog SET judul='$jEsc', kategori='$kEsc', penulis='$pEsc', tanggal='$tEsc', isi='$iEsc', gambar='$gEsc' WHERE id_blog='$pk'");
            if ($ok) {
                $_SESSION['blog_flash'] = [
                    'type' => 'success',
                    'title' => 'Cerita Berhasil Diedit!',
                    'msg' => 'Cerita "' . $judul . '" berhasil diperbarui.'
                ];
                echo "<script>window.location.replace('index.php?halaman=datablog');</script>";
                return;
            } else {
                echo '<div class="alert alert-danger alert-dismissible"><button type="button" class="close" data-dismiss="alert">&times;</button><strong>Gagal Mengedit!</strong> ' . htmlspecialchars(mysqli_error($link), ENT_QUOTES, 'UTF-8') . '</div>';
            }
        }
    }

    admin_render_blog_form('EDIT CERITA BLOG', 'update', $pk, $judul, $kategori, $penulis, $tanggal, $isi, $gambar);
}

function admin_render_blog_form($heading, $btnVal, $pk, $judul, $kategori, $penulis, $tanggal, $isi, $gambar) {
    $categories = ['Catatan Lapangan', 'Ekspedisi Habitat', 'Kisah Konservasi', 'Budidaya & Aquascape', 'Opini Peneliti'];
    $isCustomCat = ($kategori !== '' && !in_array($kategori, $categories, true));
?>
    <center><h2><?php echo htmlspecialchars($heading, ENT_QUOTES, 'UTF-8'); ?></h2></center>
    <br>
    <form method="post" action="index.php?halaman=<?php echo $btnVal === 'update' ? 'editblog&amp;p=edit&amp;pk=' . $pk : 'inputblog'; ?>" enctype="multipart/form-data" role="form">
        <input type="hidden" name="pk" value="<?php echo (int)$pk; ?>">
        <div class="box-body">
            <div class="row">
                <div class="col-md-8">
                    <div class="form-group">
                        <label>Judul Cerita</label>
                        <input type="text" class="form-control" name="judul" placeholder="Tulis judul cerita..." required value="<?php echo htmlspecialchars($judul, ENT_QUOTES, 'UTF-8'); ?>">
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="form-group">
                        <label>Kategori</label>
                        <select class="form-control" name="kategori" id="blogKategoriSelect">
                            <?php foreach ($categories as $cat): ?>
                                <option value="<?php echo htmlspecialchars($cat, ENT_QUOTES, 'UTF-8'); ?>" <?php echo (!$isCustomCat && $kategori === $cat) ? 'selected' : ''; ?>><?php echo htmlspecialchars($cat, ENT_QUOTES, 'UTF-8'); ?></option>
                            <?php endforeach; ?>
                            <option value="__lainnya__" <?php echo $isCustomCat ? 'selected' : ''; ?>>Lainnya (Ketik Sendiri)</option>
                        </select>
                        <div id="blogKategoriLainnyaWrap" style="margin-top: 8px; display: <?php echo $isCustomCat ? 'block' : 'none'; ?>;">
                            <input type="text" class="form-control" id="blogKategoriLainnyaInput" name="kategori_lainnya" placeholder="Ketik kategori baru..." value="<?php echo $isCustomCat ? htmlspecialchars($kategori, ENT_QUOTES, 'UTF-8') : ''; ?>" <?php echo $isCustomCat ? 'required' : ''; ?>>
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group">
                        <label>Penulis</label>
                        <input type="text" class="form-control" name="penulis" placeholder="Nama penulis" required value="<?php echo htmlspecialchars($penulis, ENT_QUOTES, 'UTF-8'); ?>">
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group">
                        <label>Tanggal Publikasi</label>
                        <input type="date" class="form-control" name="tanggal" required value="<?php echo htmlspecialchars($tanggal, ENT_QUOTES, 'UTF-8'); ?>">
                    </div>
                </div>
                <div class="col-md-12">
                    <div class="form-group">
                        <label>Gambar Sampul (Opsional)</label>
                        <?php if (!empty($gambar) && file_exists("../foto/" . $gambar)): ?>
                            <div style="margin-bottom: 10px;">
                                <img src="../foto/<?php echo rawurlencode($gambar) . '?v=' . filemtime('../foto/' . $gambar); ?>" alt="Sampul saat ini" style="max-height: 140px; border-radius: 10px; border: 1px solid #E4E2DF;">
                                <div class="help-block">Gambar saat ini: <strong><?php echo htmlspecialchars($gambar, ENT_QUOTES, 'UTF-8'); ?></strong></div>
                            </div>
                        <?php endif; ?>
                        <input type="file" class="form-control-file" name="gambar" accept=".jpg,.jpeg,.png,.webp,image/*">
                    </div>
                </div>
                <div class="col-md-12">
                    <div class="form-group">
                        <label>Isi Cerita</label>
                        <textarea class="form-control" id="isi_blog" name="isi" rows="10" required><?php echo htmlspecialchars($isi, ENT_QUOTES, 'UTF-8'); ?></textarea>
                    </div>
                </div>
            </div>
            <button type="submit" name="tombol" class="btn btn-primary" value="<?php echo htmlspecialchars($btnVal, ENT_QUOTES, 'UTF-8'); ?>"><i class="fa fa-save"></i> Simpan Cerita</button>
        </div>
    </form>
    <br>
    <a href="index.php?halaman=datablog"><i class="fa fa-backward"></i> Kembali ke Daftar Blog</a>
    <script>
        if (typeof CKEDITOR !== 'undefined') {
            CKEDITOR.replace('isi_blog');
        }
        (function() {
            var sel = document.getElementById('blogKategoriSelect');
            var wrap = document.getElementById('blogKategoriLainnyaWrap');
            var inp = document.getElementById('blogKategoriLainnyaInput');
            if (sel && wrap && inp) {
                sel.addEventListener('change', function() {
                    var isOther = sel.value === '__lainnya__';
                    wrap.style.display = isOther ? 'block' : 'none';
                    inp.required = isOther;
                    if (isOther) {
                        inp.focus();
                    }
                });
            }
        })();
    </script>
<?php
}
