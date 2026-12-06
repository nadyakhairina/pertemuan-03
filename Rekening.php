<?php

declare(strict_types=1);

class Rekening
{
    private string $nomor;
    private string $pemilik;
    private float $saldo = 0.0;

    /** @var array<int, string> */
    private array $riwayat = [];

    public function __construct(string $nomor, string $pemilik)
    {
        $this->nomor = $nomor;
        $this->pemilik = $pemilik;
        $this->riwayat[] = "Rekening {$this->nomor} atas nama {$this->pemilik} dibuat (Saldo: 0)";
    }

    public function setor(float $jumlah): bool
    {
        if ($jumlah <= 0) {
            $this->riwayat[] = "Gagal setor Rp{$jumlah} (jumlah harus > 0)";
            return false;
        }

        $this->saldo += $jumlah;
        $this->riwayat[] = "Setor +Rp{$jumlah} (Saldo: Rp{$this->saldo})";

        return true;
    }

    public function tarik(float $jumlah): bool
    {
        if ($jumlah <= 0 || $jumlah > $this->saldo) {
            $this->riwayat[] = "Gagal tarik Rp{$jumlah} (Saldo: Rp{$this->saldo})";
            return false;
        }

        $this->saldo -= $jumlah;
        $this->riwayat[] = "Tarik -Rp{$jumlah} (Saldo: Rp{$this->saldo})";

        return true;
    }

    public function transfer(Rekening $tujuan, float $jumlah): bool
    {
        if ($jumlah <= 0 || $jumlah > $this->saldo) {
            $this->riwayat[] = "Gagal transfer Rp{$jumlah} ke {$tujuan->nomor} (Saldo: Rp{$this->saldo})";
            return false;
        }

        $this->saldo -= $jumlah;
        $tujuan->saldo += $jumlah;

        $this->riwayat[] = "Transfer keluar -Rp{$jumlah} ke {$tujuan->nomor} ({$tujuan->pemilik}) (Saldo: Rp{$this->saldo})";
        $tujuan->riwayat[] = "Transfer masuk +Rp{$jumlah} dari {$this->nomor} ({$this->pemilik}) (Saldo: Rp{$tujuan->saldo})";

        return true;
    }

    public function getSaldo(): float
    {
        return $this->saldo;
    }

    /** @return array<int, string> */
    public function getRiwayat(): array
    {
        return $this->riwayat;
    }
}
