<?php
class NamaContoh { public string $nama = 'Budi'; }
$asli = new NamaContoh();
$alias = $asli;
$alias->nama = 'Andi';
$salinan = clone $asli;
$salinan->nama = 'Siti';
echo $asli->nama . ' / ' . $salinan->nama;