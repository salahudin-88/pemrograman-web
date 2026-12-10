<?php
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($id > 0) {
    $stmt = mysqli_prepare($conn, "DELETE FROM biodata_mhs WHERE id = ?");
    mysqli_stmt_bind_param($stmt, "i", $id);

    if (mysqli_stmt_execute($stmt)) {
        echo "<p style='color:green;'>Data mahasiswa berhasil dihapus.</p>";
    } else {
        echo "<p style='color:red;'>Gagal menghapus: " . mysqli_error($conn) . "</p>";
    }
    mysqli_stmt_close($stmt);
} else {
    echo "<p style='color:red;'>ID tidak valid.</p>";
}

echo "<script>setTimeout(function(){ window.location='index.php?modul=mahasiswa'; }, 800);</script>";