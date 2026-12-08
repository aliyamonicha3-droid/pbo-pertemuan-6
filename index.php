
<?php
declare(strict_types=1);

// ======================================================
// LAB 6 - ABSTRACTION DAN POLYMORPHISM
// Nama         : Aliya Monicha
// Mata Kuliah  : Pemrograman Berorientasi Objek
// ======================================================


// ======================================================
// 1. ABSTRACT CLASS BANGUN DATAR
// ======================================================

abstract class BangunDatar
{
    abstract public function luas(): float;

    abstract public function keliling(): float;
}


// ======================================================
// 2. CLASS LINGKARAN
// ======================================================

class Lingkaran extends BangunDatar
{
    public function __construct(
        private float $r
    ) {
    }

    public function luas(): float
    {
        return pi() * $this->r * $this->r;
    }

    public function keliling(): float
    {
        return 2 * pi() * $this->r;
    }
}


// ======================================================
// 3. CLASS PERSEGI
// ======================================================

class Persegi extends BangunDatar
{
    public function __construct(
        private float $sisi
    ) {
    }

    public function luas(): float
    {
        return $this->sisi * $this->sisi;
    }

    public function keliling(): float
    {
        return 4 * $this->sisi;
    }
}


// ======================================================
// 4. CLASS PERSEGI PANJANG
// ======================================================

class PersegiPanjang extends BangunDatar
{
    public function __construct(
        private float $p,
        private float $l
    ) {
    }

    public function luas(): float
    {
        return $this->p * $this->l;
    }

    public function keliling(): float
    {
        return 2 * ($this->p + $this->l);
    }
}


// ======================================================
// 5. CLASS SEGITIGA
// ======================================================

class Segitiga extends BangunDatar
{
    public function __construct(
        private float $alas,
        private float $tinggi,
        private float $sisiA,
        private float $sisiB,
        private float $sisiC
    ) {
    }

    public function luas(): float
    {
        return 0.5 * $this->alas * $this->tinggi;
    }

    public function keliling(): float
    {
        return $this->sisiA + $this->sisiB + $this->sisiC;
    }
}


// ======================================================
// 6. INTERFACE NOTIFIKASI
// ======================================================

interface Notifikasi
{
    public function kirim(string $pesan): string;
}


// ======================================================
// 7. CLASS EMAIL
// ======================================================

class Email implements Notifikasi
{
    public function kirim(string $pesan): string
    {
        return "Email berhasil dikirim: " . $pesan;
    }
}


// ======================================================
// 8. CLASS WHATSAPP
// ======================================================

class WhatsApp implements Notifikasi
{
    public function kirim(string $pesan): string
    {
        return "WhatsApp berhasil dikirim: " . $pesan;
    }
}


// ======================================================
// 9. CLASS SMS
// ======================================================

class SMS implements Notifikasi
{
    public function kirim(string $pesan): string
    {
        return "SMS berhasil dikirim: " . $pesan;
    }
}


// ======================================================
// 10. FUNGSI KIRIM SEMUA (POLYMORPHISM)
// ======================================================

function kirimSemua(
    array $notifikasi,
    string $pesan
): array {
    $hasil = [];

    foreach ($notifikasi as $media) {
        if (!$media instanceof Notifikasi) {
            throw new InvalidArgumentException(
                "Semua objek harus mengimplementasikan Notifikasi."
            );
        }

        $hasil[] = $media->kirim($pesan);
    }

    return $hasil;
}


// ======================================================
// 11. PENGUJIAN BANGUN DATAR
// ======================================================

echo "====================================" . PHP_EOL;
echo "         HASIL BANGUN DATAR          " . PHP_EOL;
echo "====================================" . PHP_EOL;

$bangunDatar = [
    "Lingkaran" => new Lingkaran(7),
    "Persegi" => new Persegi(5),
    "Persegi Panjang" => new PersegiPanjang(8, 4),
    "Segitiga" => new Segitiga(6, 4, 5, 5, 6)
];

foreach ($bangunDatar as $nama => $bangun) {
    echo "Nama Bangun : " . $nama . PHP_EOL;
    echo "Luas        : " . number_format($bangun->luas(), 2) . PHP_EOL;
    echo "Keliling    : " . number_format($bangun->keliling(), 2) . PHP_EOL;
    echo "------------------------------------" . PHP_EOL;
}


// ======================================================
// 12. PENGUJIAN NOTIFIKASI
// ======================================================

echo PHP_EOL;
echo "====================================" . PHP_EOL;
echo "        HASIL PENGIRIMAN             " . PHP_EOL;
echo "====================================" . PHP_EOL;

$daftarNotifikasi = [
    new Email(),
    new WhatsApp(),
    new SMS()
];

$hasilKirim = kirimSemua(
    $daftarNotifikasi,
    "Halo, ini pesan dari sistem."
);

// Menampilkan hasil pengiriman
foreach ($hasilKirim as $hasil) {
    echo $hasil . PHP_EOL;
}

echo "====================================" . PHP_EOL;

?>
