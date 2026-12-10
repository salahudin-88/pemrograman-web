<?php
// Halaman Beranda: konten dinamis pada layout utama (header.php & footer.php)
?>
<div class="main-kontent">
    <center>
        <h4>Logo UIN Suka</h4>
        <br>
        <img src="logo-uin-suka.jpeg" alt="Logo UIN Suka" width="100" height="105">
    </center>
</div>
<br><br><br>

<div class="main-content">
    <h2 style="color:#2c3e50; margin-top:0;">Selamat Datang di Beranda Utama</h2>
    <p>Ini adalah halaman utama situs web dinamis yang dibangun menggunakan teknik routing URL parameter $_GET['modul'] dan fungsi include PHP.</p>
    <p>Silakan klik menu navigasi di atas untuk berpindah halaman secara dinamis tanpa melakukan reload struktur layout utama.</p>

    <h3 style="color:#2c3e50;">Fitur Utama:</h3>
    <ul>
        <li><strong>Data Mahasiswa:</strong> Menampilkan daftar mahasiswa aktif beserta NIM, nama lengkap, program studi, dan IPK (CRUD MySQLi).</li>
        <li><strong>KRS Mahasiswa:</strong> Menampilkan jadwal kuliah beserta nama dosen dari database.</li>
        <li><strong>Kontak:</strong> Formulir kontak untuk menghubungi sekretariat kampus.</li>
        <li><strong>Profil:</strong> Profil singkat perguruan tinggi beserta visi dan misi.</li>
    </ul>
    <p>Halaman ini menggunakan Bootstrap untuk styling dan tata letak yang responsif.</p>
</div>
