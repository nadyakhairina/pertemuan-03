<?php

declare(strict_types=1);

require_once __DIR__ . '/Rekening.php';
require_once __DIR__ . '/Siswa.php';

// ==========================================
// CONTOH AKSES ILEGAL YANG DITOLAK PHP
// ==========================================
// 1) Mengakses properti private secara langsung dari luar class:
//    $rekA = new Rekening('001', 'Nadya Khairina');
//    $rekA->saldo = 99999999; // Fatal error: Uncaught Error: Cannot access private property Rekening::$saldo
//
// 2) Mengisi argumen dengan tipe data yang tidak sesuai saat declare(strict_types=1):
//    $siswa = new Siswa('Nadya', 'sembilan puluh'); // TypeError: Argument #2 ($nilai) must be of type int, string given

$rek1 = new Rekening('001', 'Nadya Khairina');
$rek2 = new Rekening('002', 'Budi Santoso');

$rek1->setor(100000);
$rek1->setor(-5);        // Ditolak -> false
$rek1->tarik(250000);    // Melebihi saldo -> false
$rek1->transfer($rek2, 40000);

echo "=== SALDO REKENING ===\n";
echo "Saldo Rek 001: " . $rek1->getSaldo() . "\n";
echo "Saldo Rek 002: " . $rek2->getSaldo() . "\n";

echo "\n=== RIWAYAT REKENING 001 ===\n";
foreach ($rek1->getRiwayat() as $log) {
    echo "- {$log}\n";
}

echo "\n=== DATA SISWA ===\n";
$siswa1 = new Siswa('Nadya Khairina', 92);
$validNilai = $siswa1->setNilai(150); // Ditolak (di luar 0-100) -> false
$validNama = $siswa1->setNama('   ');  // Ditolak (kosong) -> false

echo "Nama: {$siswa1->getNama()} | Nilai: {$siswa1->getNilai()}";
echo ' | Set nilai 150: ' . ($validNilai ? 'Berhasil' : 'Ditolak');
echo ' | Set nama kosong: ' . ($validNama ? 'Berhasil' : 'Ditolak') . "\n";
