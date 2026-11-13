<?php
    require 'koneksi.php';

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $nama_menu = trim($_POST['nama_menu'] ?? '');
        $kategori = trim($_POST['kategori'] ?? '');
        $harga = trim($_POST['harga'] ?? '');

        if ($nama_menu === '' || $kategori === '' || $harga === '') {
            echo '<P style="color: red;">!! Harap lengkapi semua field. !!</p>';
        } elseif (!ctype_digit($harga)) {
            echo '<P style="color: red;">!! Harga hanya boleh mengandung angka. !!</p>';
        } else {
            $stmt = mysqli_prepare($conn, 'INSERT INTO menu (nama_menu, katergori, harga) VALUES (?, ?, ?)');
            mysqli_stmt_bind_param($stmt, 'ssi', $nama_menu, $kategori, $harga);
            mysqli_stmt_execute($stmt);
            
            echo '<P>Data berhasil disimpan (' . mysqli_stmt_affected_rows($stmt) . ' baris).</p>';
        }
    }else {
        echo '<P>Silahkan isi formulir terlebih dahulu.</p>';
    }

    echo '<a href="index.xhtml">Kembali</a>';
?>