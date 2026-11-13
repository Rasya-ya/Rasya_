<?php
    require 'koneksi.php';

    $id = trim($_GET['id'] ?? '');

    if(!ctype_digit($id)) {
        echo '<p style="color: red;">!! ID tidak valid. !!</p>';
    } else {
        $stmt = mysqli_prepare($conn, 'DELETE FROM menu WHERE id = ?');
        mysqli_stmt_bind_param($stmt, 'i', $id);
        mysqli_stmt_execute($stmt);

        if (mysqli_stmt_affected_rows($stmt) > 0) {
            echo '<p>Data berhasil dihapus.</p>';
        } else {
            echo '<p style="color: red;">Data tidak ditemukan.</p>';
        }
    }

    echo '<a href="index.php">Kembali</a>';

?>