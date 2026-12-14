<?php
/**
 * Helper pengaturan status akses publik (ON / OFF) per wilayah koleksi.
 * Tabel: `region_visibility` (region_key, is_visible, updated_at)
 */

function admin_ensure_visibility_table($link) {
    $sql = "CREATE TABLE IF NOT EXISTS `region_visibility` (
        `region_key` VARCHAR(32) NOT NULL,
        `is_visible` TINYINT(1) NOT NULL DEFAULT 1,
        `updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
        PRIMARY KEY (`region_key`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci";
    mysqli_query($link, $sql);

    // Default awal: Kalimantan, Dunia, Gulma = ON (1), Sulawesi = OFF (0)
    $defaults = [
        'kalimantan' => 1,
        'sulawesi'   => 0,
        'dunia'      => 1,
        'gulma'      => 1,
    ];
    foreach ($defaults as $key => $val) {
        $k = mysqli_real_escape_string($link, $key);
        mysqli_query($link, "INSERT IGNORE INTO `region_visibility` (`region_key`, `is_visible`) VALUES ('$k', $val)");
    }
}

function admin_is_region_visible($link, $regionKey) {
    admin_ensure_visibility_table($link);
    $k = mysqli_real_escape_string($link, $regionKey);
    $res = mysqli_query($link, "SELECT `is_visible` FROM `region_visibility` WHERE `region_key`='$k' LIMIT 1");
    if ($res && ($row = mysqli_fetch_assoc($res))) {
        return (int)$row['is_visible'] === 1;
    }
    return true;
}

function admin_handle_visibility_toggle($link, $regionKey, $redirectPage) {
    admin_ensure_visibility_table($link);
    if (isset($_GET['toggle_vis']) && $_GET['toggle_vis'] === $regionKey) {
        $current = admin_is_region_visible($link, $regionKey);
        $next = $current ? 0 : 1;
        $k = mysqli_real_escape_string($link, $regionKey);
        mysqli_query($link, "UPDATE `region_visibility` SET `is_visible`=$next WHERE `region_key`='$k'");
        echo "<script>window.location.replace('index.php?halaman=" . htmlspecialchars($redirectPage, ENT_QUOTES, 'UTF-8') . "');</script>";
        exit;
    }
}

function admin_render_visibility_button($link, $regionKey, $redirectPage) {
    $isOn = admin_is_region_visible($link, $regionKey);
    $label = $isOn ? 'Akses Publik: ON' : 'Akses Publik: OFF';
    $icon = $isOn ? 'fa-eye' : 'fa-eye-slash';
    $cls = $isOn ? 'btn-vis-toggle is-on' : 'btn-vis-toggle is-off';
    $confirmText = $isOn
        ? 'Matikan akses publik untuk kategori ini? Kartu tetap tampil di website, tetapi pengunjung tidak bisa membuka isinya.'
        : 'Aktifkan akses publik untuk kategori ini? Pengunjung akan dapat membuka isi koleksinya di website.';
    $url = 'index.php?halaman=' . urlencode($redirectPage) . '&toggle_vis=' . urlencode($regionKey);

    echo '<a href="' . htmlspecialchars($url, ENT_QUOTES, 'UTF-8') . '" class="' . $cls . '" onclick="return confirm(' . htmlspecialchars(json_encode($confirmText), ENT_QUOTES, 'UTF-8') . ');" title="Klik untuk mengubah status tampil / sembunyi di website">';
    echo '<i class="fa ' . $icon . '"></i> ';
    echo '<span>' . $label . '</span>';
    echo '</a>';
}
