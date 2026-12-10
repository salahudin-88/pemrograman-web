<?php
class IdentitasContoh {
    public string $nama = '';
}
$pertama = new IdentitasContoh();
$kedua = new IdentitasContoh();
$pertama->nama = 'Budi';
$kedua->nama = 'Siti';
echo $pertama->nama . ' dan ' . $kedua->nama;