<?php
/**
 * Helper pengaturan judul & subjudul bagian (Tampil di Website)
 * Digunakan oleh modul Data Berita (`berita_settings`) dan Galeri (`galeri_settings`).
 */

function admin_ensure_section_settings_table($link, $table, $defaults) {
    $safeTable = preg_replace('/[^a-zA-Z0-9_]/', '', $table);
    $sql = "CREATE TABLE IF NOT EXISTS `$safeTable` (
        `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
        `label_bagian` VARCHAR(150) NOT NULL DEFAULT '',
        `judul_bagian` VARCHAR(255) NOT NULL DEFAULT '',
        `subjudul_bagian` TEXT NULL,
        `updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
        PRIMARY KEY (`id`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci";
    mysqli_query($link, $sql);

    $cek = mysqli_query($link, "SELECT COUNT(*) FROM `$safeTable`");
    if ($cek && (int)mysqli_fetch_row($cek)[0] === 0) {
        $l = mysqli_real_escape_string($link, $defaults['label_bagian'] ?? '');
        $j = mysqli_real_escape_string($link, $defaults['judul_bagian'] ?? '');
        $s = mysqli_real_escape_string($link, $defaults['subjudul_bagian'] ?? '');
        mysqli_query($link, "INSERT INTO `$safeTable` (`id`, `label_bagian`, `judul_bagian`, `subjudul_bagian`) VALUES (1, '$l', '$j', '$s')");
    }
}

function admin_render_section_settings_panel($link, $config) {
    $table        = $config['table'];
    $safeTable    = preg_replace('/[^a-zA-Z0-9_]/', '', $table);
    $redirectPage = $config['page'];
    $flashKey     = $config['flash_key'];
    $panelTitle   = $config['panel_title'];
    $titleLabel   = $config['title_label'];
    $submitName   = $config['submit_name'];
    $defaults     = $config['defaults'];

    admin_ensure_section_settings_table($link, $safeTable, $defaults);

    if (isset($_POST[$submitName]) && $_POST[$submitName] === 'save_header') {
        $lbl = trim($_POST['label_bagian'] ?? '');
        $jdl = trim($_POST['judul_bagian'] ?? '');
        $sub = trim($_POST['subjudul_bagian'] ?? '');

        if ($jdl === '') {
            $_SESSION[$flashKey] = [
                'type' => 'danger',
                'title' => 'Gagal!',
                'msg' => 'Judul utama bagian tidak boleh kosong.'
            ];
        } else {
            $lEsc = mysqli_real_escape_string($link, $lbl);
            $jEsc = mysqli_real_escape_string($link, $jdl);
            $sEsc = mysqli_real_escape_string($link, $sub);
            $ok = mysqli_query($link, "INSERT INTO `$safeTable` (`id`, `label_bagian`, `judul_bagian`, `subjudul_bagian`) VALUES (1, '$lEsc', '$jEsc', '$sEsc') ON DUPLICATE KEY UPDATE `label_bagian`='$lEsc', `judul_bagian`='$jEsc', `subjudul_bagian`='$sEsc'");
            if ($ok) {
                $_SESSION[$flashKey] = [
                    'type' => 'success',
                    'title' => 'Judul Bagian Disimpan!',
                    'msg' => 'Judul dan subjudul bagian pada halaman website berhasil diperbarui.'
                ];
            } else {
                $_SESSION[$flashKey] = [
                    'type' => 'danger',
                    'title' => 'Gagal!',
                    'msg' => mysqli_error($link)
                ];
            }
        }
        echo "<script>window.location.replace('index.php?halaman=" . htmlspecialchars($redirectPage, ENT_QUOTES, 'UTF-8') . "');</script>";
        return;
    }

    $headerData = $defaults;
    $qHdr = mysqli_query($link, "SELECT `label_bagian`, `judul_bagian`, `subjudul_bagian` FROM `$safeTable` WHERE `id`=1 LIMIT 1");
    if ($qHdr && ($rHdr = mysqli_fetch_assoc($qHdr))) {
        $headerData = $rHdr;
    }

    if (!empty($_SESSION[$flashKey])) {
        $flash = $_SESSION[$flashKey];
        unset($_SESSION[$flashKey]);
        $alertClass = ($flash['type'] ?? '') === 'success' ? 'alert-success' : 'alert-danger';
        $iconClass  = ($flash['type'] ?? '') === 'success' ? 'fa-check-circle' : 'fa-exclamation-triangle';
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
                    <?php echo htmlspecialchars($panelTitle, ENT_QUOTES, 'UTF-8'); ?>
                </div>
                <div class="panel-body">
                    <form action="index.php?halaman=<?php echo htmlspecialchars($redirectPage, ENT_QUOTES, 'UTF-8'); ?>" method="post">
                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label>Label Kecil (Atas Judul)</label>
                                    <input type="text" class="form-control" name="label_bagian" value="<?php echo htmlspecialchars($headerData['label_bagian'] ?? '', ENT_QUOTES, 'UTF-8'); ?>" placeholder="<?php echo htmlspecialchars($defaults['label_bagian'], ENT_QUOTES, 'UTF-8'); ?>">
                                </div>
                            </div>
                            <div class="col-md-8">
                                <div class="form-group">
                                    <label><?php echo htmlspecialchars($titleLabel, ENT_QUOTES, 'UTF-8'); ?></label>
                                    <input type="text" class="form-control" name="judul_bagian" required value="<?php echo htmlspecialchars($headerData['judul_bagian'] ?? '', ENT_QUOTES, 'UTF-8'); ?>" placeholder="<?php echo htmlspecialchars($defaults['judul_bagian'], ENT_QUOTES, 'UTF-8'); ?>">
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label>Subjudul / Deskripsi Singkat</label>
                                    <textarea class="form-control" name="subjudul_bagian" rows="2" placeholder="Deskripsi singkat bagian ini..."><?php echo htmlspecialchars($headerData['subjudul_bagian'] ?? '', ENT_QUOTES, 'UTF-8'); ?></textarea>
                                </div>
                            </div>
                        </div>
                        <button type="submit" name="<?php echo htmlspecialchars($submitName, ENT_QUOTES, 'UTF-8'); ?>" value="save_header" class="btn btn-primary"><i class="fa fa-save"></i> Simpan Judul Bagian</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <?php
}
