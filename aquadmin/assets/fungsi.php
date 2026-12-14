<?php
class dna
{
    function koneksi()
    {
        try {
            $link = mysqli_connect("localhost", "root", "", "herbaqua_kkp");
            if (!$link) {
                die("Koneksi database gagal. Pastikan service MySQL di XAMPP sudah dijalankan (Start).");
            }
            return $link;
        } catch (mysqli_sql_exception $e) {
            die("Koneksi database gagal: service MySQL belum aktif. Silakan buka XAMPP Control Panel lalu klik Start pada modul MySQL, kemudian muat ulang halaman ini.");
        }
    }

    function spesies($id)
    {
        $q = mysqli_query($this->koneksi(), "SELECT nama_spesies FROM spesies WHERE id_spesies='$id'");
        if (!$q || mysqli_num_rows($q) == 0) {
            return "-"; // atau sesuaikan dengan tindakan yang sesuai
        }
        $d = mysqli_fetch_row($q);
        return $d[0];
    }
    function ujungdaun($id)
    {
        $q = mysqli_query($this->koneksi(), "SELECT bentuk_ujungdaun FROM ujungdaun WHERE id_ujungdaun='$id'");
        if (!$q || mysqli_num_rows($q) == 0) {
            return "-"; // atau sesuaikan dengan tindakan yang sesuai
        }
        $d = mysqli_fetch_row($q);
        return $d[0];
    }
    function tepidaun($id)
    {
        $q = mysqli_query($this->koneksi(), "SELECT tepi_daun FROM tepidaun WHERE id_tepidaun='$id'");
        if (!$q || mysqli_num_rows($q) == 0) {
            return "-"; // atau sesuaikan dengan tindakan yang sesuai
        }
        $d = mysqli_fetch_row($q);
        return $d[0];
    }
    function permukaandaun($id)
    {
        $q = mysqli_query($this->koneksi(), "SELECT permukaan_daun FROM permukaan WHERE id_permukaan='$id'");
        if (!$q || mysqli_num_rows($q) == 0) {
            return "-"; // atau sesuaikan dengan tindakan yang sesuai
        }
        $d = mysqli_fetch_row($q);
        return $d[0];
    }
    function dudukandaun($id)
    {
        $q = mysqli_query($this->koneksi(), "SELECT dudukan_daun FROM dudukan WHERE id_dudukan='$id'");
        if (!$q || mysqli_num_rows($q) == 0) {
            return "-"; // atau sesuaikan dengan tindakan yang sesuai
        }
        $d = mysqli_fetch_row($q);
        return $d[0];
    }
    function pangkaldaun($id)
    {
        $q = mysqli_query($this->koneksi(), "SELECT pangkal_daun FROM pangkal WHERE id_pangkal='$id'");
        if (!$q || mysqli_num_rows($q) == 0) {
            return "-"; // atau sesuaikan dengan tindakan yang sesuai
        }
        $d = mysqli_fetch_row($q);
        return $d[0];
    }
    function bentukdaun($id)
    {
        $q = mysqli_query($this->koneksi(), "SELECT bentuk_daun FROM bentuk WHERE id_bentuk='$id'");
        if (!$q || mysqli_num_rows($q) == 0) {
            return "-"; // atau sesuaikan dengan tindakan yang sesuai
        }
        $d = mysqli_fetch_row($q);
        return $d[0];
    }
    function tulangdaun($id)
    {
        $q = mysqli_query($this->koneksi(), "SELECT tulang_daun FROM tulang WHERE id_tulang='$id'");
        if (!$q || mysqli_num_rows($q) == 0) {
            return "-"; // atau sesuaikan dengan tindakan yang sesuai
        }
        $d = mysqli_fetch_row($q);
        return $d[0];
    }
}
