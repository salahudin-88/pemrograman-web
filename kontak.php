<?php
// Proses formulir kontak (POST) dari halaman index.php?modul=kontak
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $namaKontak  = trim($_POST['nama']  ?? '');
    $emailKontak = trim($_POST['email'] ?? '');
    $pesanKontak = trim($_POST['pesan'] ?? '');

    if ($namaKontak === '' || $emailKontak === '' || $pesanKontak === '') {
        echo "<div class='alert alert-danger'>Nama, Email, dan Pesan wajib diisi.</div>";
    } elseif (!filter_var($emailKontak, FILTER_VALIDATE_EMAIL)) {
        echo "<div class='alert alert-danger'>Format Email tidak valid.</div>";
    } else {
        echo "<div class='alert alert-success'>Terima kasih, <strong>"
             . htmlspecialchars($namaKontak, ENT_QUOTES, 'UTF-8')
             . "</strong>. Pesan Anda sudah kami terima.</div>";
    }
}
?>

<div class="main-content">
    <h3 style="color:#2c3e50;">Formulir Kontak</h3>

    <form method="post" action="index.php?modul=kontak">
        <div class="mb-3">
            <label for="nama" class="form-label">Nama:</label>
            <input type="text" class="form-control" id="nama" name="nama"
                   placeholder="Masukkan nama Anda" required>
        </div>
        <div class="mb-3">
            <label for="email" class="form-label">Email:</label>
            <input type="email" class="form-control" id="email" name="email"
                   placeholder="Masukkan email Anda" required>
        </div>
        <div class="mb-3">
            <label for="pesan" class="form-label">Pesan:</label>
            <textarea class="form-control" id="pesan" name="pesan" rows="4"
                      placeholder="Tulis pesan Anda" required></textarea>
        </div>
        <button type="submit" class="btn btn-primary">Kirim</button>
    </form>
</div>
