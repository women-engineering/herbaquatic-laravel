<?php
/**
 * Tentang Helper for Aquadmin
 * Herbaquatic Indonesia
 */

function admin_kelolatentang() {
    global $link;

    // 1. Pastikan tabel `tentang` tersedia di database
    mysqli_query($link, "CREATE TABLE IF NOT EXISTS `tentang` (
        `id` INT(11) NOT NULL PRIMARY KEY,
        `badge_text` VARCHAR(255) DEFAULT 'DIDIRIKAN 17 AGUSTUS 2019',
        `judul` VARCHAR(255) DEFAULT 'Tentang Herbaquatic',
        `ringkasan` TEXT,
        `konten` TEXT,
        `katalog_judul` VARCHAR(255) DEFAULT 'Katalog Limnologi Nasional',
        `katalog_subjudul` VARCHAR(255) DEFAULT 'Dokumentasi Tumbuhan Air Nusantara',
        `region1_nama` VARCHAR(100) DEFAULT 'KALIMANTAN',
        `region1_spesies` VARCHAR(255) DEFAULT 'Bucephalandra',
        `region2_nama` VARCHAR(100) DEFAULT 'SULAWESI',
        `region2_spesies` VARCHAR(255) DEFAULT 'Ottelia & Eriocaulon',
        `region3_nama` VARCHAR(100) DEFAULT 'DUNIA',
        `region3_spesies` VARCHAR(255) DEFAULT 'Cryptocoryne sp.',
        `region4_nama` VARCHAR(100) DEFAULT 'GULMA',
        `region4_spesies` VARCHAR(255) DEFAULT 'Koleksi Gulma',
        `updated_at` DATETIME NULL
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

    // Pastikan kolom region4 tersedia untuk instalasi tabel lama
    $cekR4 = mysqli_query($link, "SHOW COLUMNS FROM `tentang` LIKE 'region4_nama'");
    if ($cekR4 && mysqli_num_rows($cekR4) === 0) {
        mysqli_query($link, "ALTER TABLE `tentang` ADD COLUMN `region4_nama` VARCHAR(100) DEFAULT 'GULMA' AFTER `region3_spesies`, ADD COLUMN `region4_spesies` VARCHAR(255) DEFAULT 'Koleksi Gulma' AFTER `region4_nama`");
    }

    // Inisialisasi default row jika tabel `tentang` masih kosong
    $checkT = mysqli_query($link, "SELECT id FROM `tentang` WHERE id=1");
    if (!$checkT || mysqli_num_rows($checkT) == 0) {
        mysqli_query($link, "INSERT INTO `tentang` (
            `id`, `badge_text`, `judul`, `ringkasan`, `konten`,
            `katalog_judul`, `katalog_subjudul`,
            `region1_nama`, `region1_spesies`,
            `region2_nama`, `region2_spesies`,
            `region3_nama`, `region3_spesies`,
            `updated_at`
        ) VALUES (
            1,
            'DIDIRIKAN 17 AGUSTUS 2019',
            'Tentang Herbaquatic',
            'Herbaquatic Indonesia merupakan pusat riset biosistematika, repositori herbarium digital, dan konservasi plasma nutfah tumbuhan perairan nusantara yang menyatukan peneliti Badan Riset dan Inovasi Nasional (BRIN), akademisi perguruan tinggi, serta penggiat lingkungan perairan.',
            'Herbaquatic Indonesia, yang didirikan pada 17 Agustus 2019 oleh Media Fitri Isma Nugraha, Helmy, dan Eni Dwi Wardhani, adalah basis data tumbuhan air nusantara dan dunia yang memuat informasi spesies serta data biologinya untuk mendukung potensi perairan Indonesia seluas 6.400.000 km², sekaligus berfungsi sebagai pusat informasi bagi masyarakat, mahasiswa, konservasionis, dan penghobi dalam mengenali tanaman air endemik maupun komersial.',
            'Katalog Limnologi Nasional',
            'Dokumentasi Tumbuhan Air Nusantara',
            'KALIMANTAN',
            'Bucephalandra',
            'SULAWESI',
            'Ottelia & Eriocaulon',
            'DUNIA',
            'Cryptocoryne sp.',
            NOW()
        )");
    }

    // Handle Simpan Form
    if (isset($_POST['simpan_tentang'])) {
        $badge_text       = trim($_POST['badge_text'] ?? '');
        $judul            = trim($_POST['judul'] ?? '');
        $ringkasan        = trim($_POST['ringkasan'] ?? '');
        $konten           = trim($_POST['konten'] ?? '');
        $katalog_judul    = trim($_POST['katalog_judul'] ?? '');
        $katalog_subjudul = trim($_POST['katalog_subjudul'] ?? '');
        $region1_nama     = trim($_POST['region1_nama'] ?? '');
        $region1_spesies  = trim($_POST['region1_spesies'] ?? '');
        $region2_nama     = trim($_POST['region2_nama'] ?? '');
        $region2_spesies  = trim($_POST['region2_spesies'] ?? '');
        $region3_nama     = trim($_POST['region3_nama'] ?? '');
        $region3_spesies  = trim($_POST['region3_spesies'] ?? '');
        $region4_nama     = trim($_POST['region4_nama'] ?? '');
        $region4_spesies  = trim($_POST['region4_spesies'] ?? '');

        $stmt = mysqli_prepare($link, "UPDATE `tentang` SET 
            `badge_text`=?, `judul`=?, `ringkasan`=?, `konten`=?, 
            `katalog_judul`=?, `katalog_subjudul`=?, 
            `region1_nama`=?, `region1_spesies`=?, 
            `region2_nama`=?, `region2_spesies`=?, 
            `region3_nama`=?, `region3_spesies`=?, 
            `region4_nama`=?, `region4_spesies`=?, 
            `updated_at`=NOW() WHERE `id`=1");

        if ($stmt) {
            mysqli_stmt_bind_param($stmt, "ssssssssssssss",
                $badge_text, $judul, $ringkasan, $konten,
                $katalog_judul, $katalog_subjudul,
                $region1_nama, $region1_spesies,
                $region2_nama, $region2_spesies,
                $region3_nama, $region3_spesies,
                $region4_nama, $region4_spesies
            );
            if (mysqli_stmt_execute($stmt)) {
                echo "<script>alert('Data Bagian Tentang Herbaquatic berhasil disimpan!'); window.location.replace('index.php?halaman=kelolatentang');</script>";
                exit;
            } else {
                echo "<div class='alert alert-danger'>Gagal menyimpan: " . htmlspecialchars(mysqli_error($link)) . "</div>";
            }
        } else {
            echo "<div class='alert alert-danger'>Prepare statement gagal: " . htmlspecialchars(mysqli_error($link)) . "</div>";
        }
    }

    // Ambil data terkini
    $q = mysqli_query($link, "SELECT * FROM `tentang` WHERE id=1 LIMIT 1");
    $t = mysqli_fetch_assoc($q);
    if (!$t) {
        $t = [
            'badge_text'       => 'DIDIRIKAN 17 AGUSTUS 2019',
            'judul'            => 'Tentang Herbaquatic',
            'ringkasan'        => 'Herbaquatic Indonesia merupakan pusat riset biosistematika, repositori herbarium digital, dan konservasi plasma nutfah tumbuhan perairan nusantara yang menyatukan peneliti Badan Riset dan Inovasi Nasional (BRIN), akademisi perguruan tinggi, serta penggiat lingkungan perairan.',
            'konten'           => 'Herbaquatic Indonesia, yang didirikan pada 17 Agustus 2019 oleh Media Fitri Isma Nugraha, Helmy, dan Eni Dwi Wardhani, adalah basis data tumbuhan air nusantara dan dunia yang memuat informasi spesies serta data biologinya untuk mendukung potensi perairan Indonesia seluas 6.400.000 km², sekaligus berfungsi sebagai pusat informasi bagi masyarakat, mahasiswa, konservasionis, dan penghobi dalam mengenali tanaman air endemik maupun komersial.',
            'katalog_judul'    => 'Katalog Limnologi Nasional',
            'katalog_subjudul' => 'Dokumentasi Tumbuhan Air Nusantara',
            'region1_nama'     => 'KALIMANTAN',
            'region1_spesies'  => 'Bucephalandra',
            'region2_nama'     => 'SULAWESI',
            'region2_spesies'  => 'Ottelia & Eriocaulon',
            'region3_nama'     => 'DUNIA',
            'region3_spesies'  => 'Cryptocoryne sp.'
        ];
    }
?>
    <div class="row">
        <div class="col-md-12">
            <h2>Kelola Bagian Tentang Herbaquatic</h2>
            <h5>Atur narasi pengantar, teks sorotan, kartu katalog limnologi, dan indikator wilayah yang tampil pada section <strong>Tentang Herbaquatic</strong> di halaman beranda.</h5>
        </div>
    </div>
    <hr />

    <form method="post" action="">
        <div class="row">
            <!-- Kolom Kiri: Narasi & Ringkasan -->
            <div class="col-md-6">
                <div class="panel panel-primary">
                    <div class="panel-heading" style="font-weight:bold; font-size:14px;">
                        <i class="fa fa-align-left"></i> Narasi &amp; Teks Pengantar Utama
                    </div>
                    <div class="panel-body">
                        <div class="form-group">
                            <label>Badge Label Atas <span class="text-danger">*</span></label>
                            <input type="text" name="badge_text" class="form-control" value="<?php echo htmlspecialchars($t['badge_text'] ?? ''); ?>" required placeholder="Contoh: DIDIRIKAN 17 AGUSTUS 2019">
                            <p class="help-block">Label kecil berwarna hijau di atas judul.</p>
                        </div>

                        <div class="form-group">
                            <label>Judul Bagian <span class="text-danger">*</span></label>
                            <input type="text" name="judul" class="form-control" value="<?php echo htmlspecialchars($t['judul'] ?? ''); ?>" required placeholder="Contoh: Tentang Herbaquatic">
                        </div>

                        <div class="form-group">
                            <label>Ringkasan Sorotan (Highlight / Quote Box) <span class="text-danger">*</span></label>
                            <textarea name="ringkasan" class="form-control" rows="4" required placeholder="Teks sorotan dengan garis aksen di sisi kiri..."><?php echo htmlspecialchars($t['ringkasan'] ?? ''); ?></textarea>
                            <p class="help-block">Tampil sebagai kotak bergaris aksen oranye/merah bata sebagai intisari profil.</p>
                        </div>

                        <div class="form-group">
                            <label>Paragraf Narasi Lengkap <span class="text-danger">*</span></label>
                            <textarea name="konten" class="form-control" rows="6" required placeholder="Tuliskan sejarah, inisiator pendiri, luas perairan, dan tujuan komunitas..."><?php echo htmlspecialchars($t['konten'] ?? ''); ?></textarea>
                            <p class="help-block">Paragraf penjelasan lengkap di bawah kotak sorotan.</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Kolom Kanan: Kartu Arsip & Indikator Wilayah -->
            <div class="col-md-6">
                <div class="panel panel-success">
                    <div class="panel-heading" style="font-weight:bold; font-size:14px;">
                        <i class="fa fa-map-marker"></i> Kartu Arsip &amp; 4 Indikator Kategori
                    </div>
                    <div class="panel-body">
                        <div class="form-group">
                            <label>Judul Kartu Arsip</label>
                            <input type="text" name="katalog_judul" class="form-control" value="<?php echo htmlspecialchars($t['katalog_judul'] ?? ''); ?>" required placeholder="Contoh: Katalog Limnologi Nasional">
                        </div>

                        <div class="form-group">
                            <label>Subjudul Kartu Arsip</label>
                            <input type="text" name="katalog_subjudul" class="form-control" value="<?php echo htmlspecialchars($t['katalog_subjudul'] ?? ''); ?>" required placeholder="Contoh: Dokumentasi Tumbuhan Air Nusantara">
                        </div>

                        <hr style="margin: 15px 0;">
                        <h5 style="font-weight:bold; color:#2e7d32; margin-bottom:12px;">
                            <i class="fa fa-th-large"></i> 4 Kotak Indikator Kategori &amp; Spesies
                        </h5>

                        <!-- Kategori 1 -->
                        <div class="well well-sm" style="background:#f4fbf7; border-color:#c8e6c9;">
                            <strong style="color:#1b5e20;">Kotak Kategori 1 (Kalimantan)</strong>
                            <div class="row" style="margin-top:8px;">
                                <div class="col-sm-6">
                                    <label style="font-size:12px;">Nama Kategori</label>
                                    <input type="text" name="region1_nama" class="form-control input-sm" value="<?php echo htmlspecialchars($t['region1_nama'] ?? ''); ?>" required placeholder="KALIMANTAN">
                                </div>
                                <div class="col-sm-6">
                                    <label style="font-size:12px;">Spesies Utama</label>
                                    <input type="text" name="region1_spesies" class="form-control input-sm" value="<?php echo htmlspecialchars($t['region1_spesies'] ?? ''); ?>" required placeholder="Bucephalandra">
                                </div>
                            </div>
                        </div>

                        <!-- Kategori 2 -->
                        <div class="well well-sm" style="background:#f4fbf7; border-color:#c8e6c9;">
                            <strong style="color:#1b5e20;">Kotak Kategori 2 (Sulawesi)</strong>
                            <div class="row" style="margin-top:8px;">
                                <div class="col-sm-6">
                                    <label style="font-size:12px;">Nama Kategori</label>
                                    <input type="text" name="region2_nama" class="form-control input-sm" value="<?php echo htmlspecialchars($t['region2_nama'] ?? ''); ?>" required placeholder="SULAWESI">
                                </div>
                                <div class="col-sm-6">
                                    <label style="font-size:12px;">Spesies Utama</label>
                                    <input type="text" name="region2_spesies" class="form-control input-sm" value="<?php echo htmlspecialchars($t['region2_spesies'] ?? ''); ?>" required placeholder="Ottelia & Eriocaulon">
                                </div>
                            </div>
                        </div>

                        <!-- Kategori 3 -->
                        <div class="well well-sm" style="background:#f4fbf7; border-color:#c8e6c9;">
                            <strong style="color:#1b5e20;">Kotak Kategori 3 (Dunia)</strong>
                            <div class="row" style="margin-top:8px;">
                                <div class="col-sm-6">
                                    <label style="font-size:12px;">Nama Kategori</label>
                                    <input type="text" name="region3_nama" class="form-control input-sm" value="<?php echo htmlspecialchars($t['region3_nama'] ?? ''); ?>" required placeholder="DUNIA">
                                </div>
                                <div class="col-sm-6">
                                    <label style="font-size:12px;">Spesies Utama</label>
                                    <input type="text" name="region3_spesies" class="form-control input-sm" value="<?php echo htmlspecialchars($t['region3_spesies'] ?? ''); ?>" required placeholder="Cryptocoryne sp.">
                                </div>
                            </div>
                        </div>

                        <!-- Kategori 4 -->
                        <div class="well well-sm" style="background:#f4fbf7; border-color:#c8e6c9;">
                            <strong style="color:#1b5e20;">Kotak Kategori 4 (Gulma)</strong>
                            <div class="row" style="margin-top:8px;">
                                <div class="col-sm-6">
                                    <label style="font-size:12px;">Nama Kategori</label>
                                    <input type="text" name="region4_nama" class="form-control input-sm" value="<?php echo htmlspecialchars($t['region4_nama'] ?? 'GULMA'); ?>" required placeholder="GULMA">
                                </div>
                                <div class="col-sm-6">
                                    <label style="font-size:12px;">Spesies / Keterangan</label>
                                    <input type="text" name="region4_spesies" class="form-control input-sm" value="<?php echo htmlspecialchars($t['region4_spesies'] ?? 'Koleksi Gulma'); ?>" required placeholder="Koleksi Gulma">
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-md-12">
                <button type="submit" name="simpan_tentang" class="btn btn-primary btn-lg" style="padding:10px 32px; font-weight:bold;">
                    <i class="fa fa-save"></i> Simpan Perubahan
                </button>
                &nbsp;&nbsp;
                <a href="../#tentang" target="_blank" class="btn btn-default btn-lg" style="padding:10px 24px;">
                    <i class="fa fa-external-link"></i> Lihat di Website
                </a>
            </div>
        </div>
    </form>
    <br><br>
<?php
}
