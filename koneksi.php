<?php

    // Membuka koneksi ke database kita
    function open_connection() {
        $host = "localhost";
        $user = "root";
        $pass = "";
        $db = "belajar_php1";

        $koneksi = mysqli_connect($host, $user, $pass, $db);

        // Memeriksa apakah koneksi berhasil
        if (mysqli_connect_errno()) {
            die("Gagal melakukan koneksi ke MySQL: ". mysqli_connect_error());
        }

        return $koneksi;
    }

?>