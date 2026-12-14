<?php
    class dna {
        function koneksi () {
            $link=mysqli_connect("localhost","herbaqua_kkp","h3r842019","herbaqua_kkp");
            if(!$link) echo "DISCONNECT";
            return $link;
        }
        function user($user) {
            $link=$this->koneksi();
            $q=mysqli_query($link,"SELECT username FROM login WHERE user=\"$user\"");
            $d=mysqli_fetch_row($q);
            return $d[0];
        }
        function tampil($dnatanaman){
            $link=$this->koneksi();
            $q=mysqli_query($link,"SELECT $dnatanaman FROM data ORDER BY id DESC");
            $d=mysqli_fetch_row($q);
            $tampil=$d[0];
        }
        function spesies($id) {
            $q=mysqli_query($this->koneksi(),"SELECT nama_spesies FROM spesies WHERE id_spesies='$id'");
            $d=mysqli_fetch_row($q); 
            return $d[0];
        }
        function ujungdaun($id) {
            $q=mysqli_query($this->koneksi(),"SELECT bentuk_ujungdaun FROM ujungdaun WHERE id_ujungdaun='$id'");
            $d=mysqli_fetch_row($q);
            return $d[0];
        }
        function tepidaun($id) {
            $q=mysqli_query($this->koneksi(),"SELECT tepi_daun FROM tepidaun WHERE id_tepidaun='$id'");
            $d=mysqli_fetch_row($q);
            return $d[0];
        }
        function permukaandaun($id) {
            $q=mysqli_query($this->koneksi(),"SELECT permukaan_daun FROM permukaan WHERE id_permukaan='$id'");
            $d=mysqli_fetch_row($q);
            return $d[0];
        }
        function dudukandaun($id) {
            $q=mysqli_query($this->koneksi(),"SELECT dudukan_daun FROM dudukan WHERE id_dudukan='$id'");
            $d=mysqli_fetch_row($q);
            return $d[0];
        }
        function pangkaldaun($id) {
            $q=mysqli_query($this->koneksi(),"SELECT pangkal_daun FROM pangkal WHERE id_pangkal='$id'");
            $d=mysqli_fetch_row($q);
            return $d[0];
        }
        function bentukdaun($id) {
            $q=mysqli_query($this->koneksi(),"SELECT bentuk_daun FROM bentuk WHERE id_bentuk='$id'");
            $d=mysqli_fetch_row($q);
            return $d[0];
        }
        function tulangdaun($id) {
            $q=mysqli_query($this->koneksi(),"SELECT tulang_daun FROM tulang WHERE id_tulang='$id'");
            $d=mysqli_fetch_row($q);
            return $d[0];
        }
    }
    
?>