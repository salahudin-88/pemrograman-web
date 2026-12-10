<?php
$host = "localhost";
$username = "root";
$password = "";
$dbname = "db_web";

// Membuat koneksi menggunakan MySQLi Prosedural ke database db_web
$conn = mysqli_connect($host, $username, $password, $dbname);

// Periksa apakah koneksi berhasil
if (!$conn) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}

// Set karakter koneksi ke UTF-8 agar data non-ASCII tersimpan/ditampilkan benar
mysqli_set_charset($conn, "utf8mb4");

/**
 * Mengambil daftar program studi dari tabel db_web.tbl_prodi
 * @return array daftar nama prodi
 */
function daftar_prodi($conn)
{
    $listProdi = [];
    $result = mysqli_query($conn, "SELECT `nama prodi` FROM tbl_prodi ORDER BY id ASC");

    if ($result) {
        while ($row = mysqli_fetch_assoc($result)) {
            $listProdi[] = $row['nama prodi'];
        }
        mysqli_free_result($result);
    }

    return $listProdi;
}

/**
 * Memeriksa apakah NIM sudah terdaftar di db_web.biodata_mhs
 * @param int $kecualiId id yang diabaikan (untuk proses edit)
 * @return bool true bila NIM sudah dipakai
 */
function nim_terpakai($conn, $nim, $kecualiId = 0)
{
    $stmt = mysqli_prepare(
        $conn,
        "SELECT COUNT(*) AS jml FROM biodata_mhs WHERE nim = ? AND id <> ?"
    );
    mysqli_stmt_bind_param($stmt, "si", $nim, $kecualiId);
    mysqli_stmt_execute($stmt);

    $row = mysqli_stmt_get_result($stmt)->fetch_assoc();
    mysqli_stmt_close($stmt);

    return (int)$row['jml'] > 0;
}
