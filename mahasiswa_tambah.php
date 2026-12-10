<?php
// ============================================================
// Formulir Tambah Mahasiswa - data disimpan ke database db_web
// ============================================================

// Nilai default form (diisi ulang bila validasi gagal)
$nim   = '';
$nama  = '';
$prodi = '';
$ipk   = '';
$galat = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nim   = trim($_POST['nim']   ?? '');
    $nama  = trim($_POST['nama']  ?? '');
    $prodi = trim($_POST['prodi'] ?? '');
    $ipk   = trim($_POST['ipk']   ?? '');

    if ($nim === '' || $nama === '' || $prodi === '') {
        $galat = "NIM, Nama, dan Program Studi wajib diisi.";
    } elseif (!preg_match('/^[0-9]{8,20}$/', $nim)) {
        $galat = "NIM harus berupa angka dengan panjang 8 sampai 20 digit.";
    } elseif (nim_terpakai($conn, $nim)) {
        $galat = "NIM {$nim} sudah terdaftar di database db_web.";
    } elseif ($ipk === '' || !is_numeric($ipk) || $ipk < 0 || $ipk > 4) {
        $galat = "IPK harus berupa angka antara 0 sampai 4.";
    } else {
        $stmt = mysqli_prepare($conn,
            "INSERT INTO biodata_mhs (nim, nama, prodi, ipk) VALUES (?, ?, ?, ?)");
        mysqli_stmt_bind_param($stmt, "sssd", $nim, $nama, $prodi, $ipk);

        if (mysqli_stmt_execute($stmt)) {
            echo "<p style='color:green;'>Data mahasiswa berhasil ditambahkan ke db_web.</p>";
            echo "<script>setTimeout(function(){ window.location='index.php?modul=mahasiswa'; }, 800);</script>";
            $nim = $nama = $prodi = $ipk = '';
        } else {
            $galat = "Gagal menyimpan: " . mysqli_error($conn);
        }
        mysqli_stmt_close($stmt);
    }
}

// Daftar program studi diambil dari db_web.tbl_prodi
$listProdi = daftar_prodi($conn);

// Prodi lama yang tidak ada di tbl_prodi tetap ditampilkan agar data tidak hilang
$pilihanProdi = array_values(array_unique(array_merge($listProdi, [$prodi])));
$pilihanProdi = array_filter($pilihanProdi, function ($item) {
    return $item !== '';
});
?>

<h2 style="color:#2c3e50; margin-top:0;">Tambah Mahasiswa</h2>
<p>Isi formulir berikut untuk menambahkan data mahasiswa baru ke tabel
   <code>biodata_mhs</code> pada database <code>db_web</code>.</p>

<?php if ($galat !== ''): ?>
    <p style="color:red;"><?php echo htmlspecialchars($galat, ENT_QUOTES, 'UTF-8'); ?></p>
<?php endif; ?>

<form method="post" action="index.php?modul=mahasiswa_tambah" style="max-width:420px;">
  <label>NIM<br>
    <input type="text" name="nim" required value="<?php echo htmlspecialchars($nim, ENT_QUOTES, 'UTF-8'); ?>"
           style="width:100%;padding:6px;margin-bottom:10px;">
  </label><br>
  <label>Nama Lengkap<br>
    <input type="text" name="nama" required value="<?php echo htmlspecialchars($nama, ENT_QUOTES, 'UTF-8'); ?>"
           style="width:100%;padding:6px;margin-bottom:10px;">
  </label><br>
  <label>Program Studi<br>
    <select name="prodi" required style="width:100%;padding:6px;margin-bottom:10px;">
      <option value="">-- Pilih Program Studi --</option>
      <?php foreach ($pilihanProdi as $item): ?>
        <option value="<?php echo htmlspecialchars($item, ENT_QUOTES, 'UTF-8'); ?>"
          <?php echo ($item === $prodi) ? 'selected' : ''; ?>>
          <?php echo htmlspecialchars($item, ENT_QUOTES, 'UTF-8'); ?>
        </option>
      <?php endforeach; ?>
    </select>
  </label><br>
  <label>IPK<br>
    <input type="number" step="0.01" min="0" max="4" name="ipk" required
           value="<?php echo htmlspecialchars($ipk, ENT_QUOTES, 'UTF-8'); ?>"
           style="width:100%;padding:6px;margin-bottom:10px;">
  </label><br>
  <button type="submit"
          style="background:#27ae60;color:#fff;border:none;padding:8px 14px;border-radius:4px;font-weight:bold;cursor:pointer;">
    Simpan
  </button>
  <a href="index.php?modul=mahasiswa" style="margin-left:10px;color:#2980b9;text-decoration:none;">Batal</a>
</form>
