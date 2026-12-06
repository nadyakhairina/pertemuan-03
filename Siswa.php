<?php

declare(strict_types=1);

class Siswa
{
    private string $nama;
    private int $nilai = 0;

    public function __construct(string $nama, int $nilai = 0)
    {
        $this->setNama($nama);
        $this->setNilai($nilai);
    }

    public function setNama(string $nama): bool
    {
        $bersih = trim($nama);
        if ($bersih === '') {
            return false;
        }

        $this->nama = $bersih;

        return true;
    }

    public function getNama(): string
    {
        return $this->nama;
    }

    public function setNilai(int $nilai): bool
    {
        if ($nilai < 0 || $nilai > 100) {
            return false;
        }

        $this->nilai = $nilai;

        return true;
    }

    public function getNilai(): int
    {
        return $this->nilai;
    }
}
