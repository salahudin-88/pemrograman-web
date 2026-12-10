<?php
class Sapaan {
    public string $nama = 'Budi';
    public function pesan(): string {
        return 'Halo, ' . $this->nama;
    }
}
$sapaan = new Sapaan();
echo $sapaan->pesan();