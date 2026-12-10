<?php
// Koneksi sudah tersedia dari index.php; require_once di bawah aman (tidak diduplikasi)
require_once __DIR__ . '/../koneksi.php';

// Pastikan koneksi valid
if (!isset($conn) || !$conn) {
    die("<p style='color:red;'>Koneksi database gagal.</p>");
}

$query  = "SELECT id, nama_dosen, matakuliah, jadwal 
           FROM krs_mahasiswa 
           ORDER BY id DESC";
$result = mysqli_query($conn, $query);

$listKrs = [];
if ($result) {
    while ($row = mysqli_fetch_assoc($result)) {
        $listKrs[] = $row;
    }
    mysqli_free_result($result);
} else {
    echo "<p style='color:red;'>Gagal memuat data: " 
         . htmlspecialchars(mysqli_error($conn), ENT_QUOTES, 'UTF-8') . "</p>";
}
?>

<h2 style="color:#2c3e50; margin-top:0;">
  Daftar Jadwal Kuliah Mahasiswa (Dari Database MySQL)
</h2>
<p>Data diambil secara dinamis menggunakan MySQLi.</p>

<table border="1" cellpadding="6" cellspacing="0" style="border-collapse:collapse; width:100%;">
  <thead>
    <tr style="background:#2c3e50; color:#fff;">
      <th>No</th>
      <th>Nama Dosen</th>
      <th>Matakuliah</th>
      <th>Jadwal</th>
    </tr>
  </thead>
  <tbody>
    <?php if (!empty($listKrs)): ?>
      <?php $no = 1; foreach ($listKrs as $m): ?>
        <tr>
          <td><?= $no++ ?></td>
          <td><strong><?= htmlspecialchars($m['nama_dosen'], ENT_QUOTES, 'UTF-8') ?></strong></td>
          <td><?= htmlspecialchars($m['matakuliah'], ENT_QUOTES, 'UTF-8') ?></td>
          <td><?= htmlspecialchars($m['jadwal'], ENT_QUOTES, 'UTF-8') ?></td>
        </tr>
      <?php endforeach; ?>
    <?php else: ?>
      <tr>
        <td colspan="4" style="text-align:center; color:red;">
          Belum ada rekaman data di database.
        </td>
      </tr>
    <?php endif; ?>
  </tbody>
</table>