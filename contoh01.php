<?php
class NamaMahasiswaContoh {
    private string $nama;
    public function __construct(string $nama) {
        $nama = trim($nama);
        if ($nama === '') throw new InvalidArgumentException('Nama wajib diisi.');
        $this->nama = $nama;
    }
    public function getNama(): string { return $this->nama; }
}
$m = new NamaMahasiswaContoh(' Budi ');
echo $m->getNama();