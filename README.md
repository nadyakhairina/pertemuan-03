## Pertemuan 3: Enkapsulasi: Visibility, Getter, dan Setter

### Identitas Mahasiswa
- **Nama:** Nadya Khairina
- **NIM:** 24.24.032832
- **Program Studi:** Pendidikan Teknologi Informasi
- **Fakultas:** Fakultas Bahasa Ilmu Pengetahuan dan Teknologi
- **Universitas:** Universitas Muhammadiyah Palangkaraya

### Struktur Folder
```text
pertemuan-03/
├── Rekening.php
├── Siswa.php
└── index.php
```

### Ringkasan Implementasi
- **`Rekening.php`**: Mengelola properti `private` (`$nomor`, `$pemilik`, `$saldo`, `$riwayat`) dengan validasi pada `setor()`, `tarik()`, dan `transfer()`, serta akses baca melalui `getSaldo()` dan `getRiwayat()`.
- **`Siswa.php`**: Menerapkan enkapsulasi dengan getter dan setter bervalidasi untuk `nama` (tidak kosong) dan `nilai` (rentang `0`–`100`).
- **`index.php`**: Menjalankan skenario transaksi rekening, validasi data siswa, dan mendokumentasikan contoh akses ilegal yang ditolak PHP di dalam komentar kode.

### Cara Menjalankan
Jalankan dari folder `pertemuan-03`:
```bash
php index.php
```
atau langsung dari akar repositori:
```bash
php pertemuan-03/index.php
```
