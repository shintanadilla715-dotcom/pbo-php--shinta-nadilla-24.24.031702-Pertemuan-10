<?php
// LAB 10 — Dari class diagram ke kode (agregasi)
// Diagram: Kelas "1" ◇—— "0..*" Siswa
// Spesifikasi:
//  - Siswa(string $nis, string $nama), getNama(): string
//  - Kelas(string $nama): tambahSiswa(Siswa $s): void, jumlahSiswa(): int, daftarNama(): array
// Kirim juga tautan file diagram (.png/.drawio) kelompok di kolom tautan.

class Siswa
{
    public function __construct(
        private string $nis,
        private string $nama
    ) {}
    
    public function getNis(): string
    {
        return $this->nis;
    }
    
    public function getNama(): string
    {
        return $this->nama;
    }
}

class Kelas
{
    private array $daftarSiswa = [];
    
    public function __construct(
        private string $nama
    ) {}
    
    public function getNama(): string
    {
        return $this->nama;
    }
    
    public function tambahSiswa(Siswa $s): void
    {
        $this->daftarSiswa[] = $s;
    }
    
    public function jumlahSiswa(): int
    {
        return count($this->daftarSiswa);
    }
    
    Public function daftarNama(): array
    {
        $hasil = [];
        foreach ($this->daftarSiswa as $siswa) {
            $hasil[] = $siswa->getNama();
        }
        return $hasil;
    }
}

//contoh pengujian
$kelas = new kelas("X RPL 1");
$kelas->tambahSiswa(new Siswa("2401", "andi"));
$kelas->tambahSiswa(new Siswa("2402", "budi"));

echo "jumlah siswa: " . $kelas->jumlahSiswa() . "\n";
echo implode(", ", $kelas->daftarNama()) . "\n";
